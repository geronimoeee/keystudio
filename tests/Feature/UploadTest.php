<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use App\Support\RichText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadTest extends TestCase
{
    use RefreshDatabase;

    private function creator(string $name, string $role = 'kreator'): User
    {
        $user = User::factory()->create(['name' => $name]);
        $user->forceFill(['role' => $role, 'username' => strtolower($name)])->save();

        return $user;
    }

    public function test_draft_then_send_then_locked(): void
    {
        Storage::fake('public');
        $owner = $this->creator('Boss', 'owner');
        $maker = $this->creator('Rina');
        $mate = $this->creator('Budi');
        $data = ['title' => 'Karya Setengah', 'category' => Project::CATEGORIES[0], 'type' => Project::TYPES[0]];

        // A draft may leave both dropdowns unpicked; sending may not.
        $this->actingAs($maker)->post('/kreator/projects', ['title' => 'Belum Pilih', 'category' => '', 'type' => '', 'action' => 'draft'])->assertSessionHasNoErrors();
        $this->assertSame('', Project::where('title', 'Belum Pilih')->sole()->type);
        Project::where('title', 'Belum Pilih')->delete();
        $this->post('/kreator/projects', ['title' => 'Belum Pilih', 'category' => '', 'type' => '', 'action' => 'send'])->assertSessionHasErrors(['category', 'type']);

        $this->actingAs($maker)->post('/kreator/projects', $data + ['action' => 'send'])
            ->assertSessionHasErrors(['summary', 'description', 'youtube_url', 'demo_url', 'thumbnail', 'logo', 'screenshots']);
        $this->post('/kreator/projects', $data + ['action' => 'draft', 'invites' => 'budi'])->assertRedirect('/kreator/my-projects');
        $work = Project::sole();
        $this->assertTrue($work->draft);
        $this->assertSame(0, Project::pending()->count());
        $this->assertSame(0, $mate->notifications()->count());
        $this->get('/project/'.$work->slug)->assertOk()->assertDontSee('Menunggu verifikasi');
        $this->get('/kreator/my-projects?status=draft')->assertOk()->assertSee('Karya Setengah')->assertSee('Total: 1 project');
        $this->flushSession()->actingAs($mate)->get('/kreator/dashboard')->assertDontSee('Karya Setengah');
        $this->flushSession()->actingAs($owner)->get('/admin?tab=karya')->assertDontSee('Karya Setengah');

        $full = $data + ['summary' => 'Ringkas', 'description' => '<div>Halo <strong>dunia</strong><script>alert(1)</script></div>', 'action' => 'send', 'invites' => 'budi'] + $this->workFields();
        $this->flushSession()->actingAs($maker)->put('/kreator/projects/'.$work->id, $full)->assertSessionHasNoErrors();
        $work->refresh();
        $this->assertFalse($work->draft);
        $this->assertSame(1, Project::pending()->count());
        $this->assertSame(1, $mate->notifications()->count());
        $this->assertStringNotContainsString('script', $work->description);
        $this->assertSame('https://www.youtube.com/watch?v=dQw4w9WgXcQ', $work->youtube_url);
        Storage::disk('public')->assertExists($work->logo);

        $this->flushSession()->actingAs($owner)->post('/admin/works/'.$work->id.'/verify');
        $this->flushSession()->actingAs($maker)->get('/kreator/my-projects')->assertSee('Diverifikasi')->assertSee('Karya terverifikasi dikunci');
        $this->get('/kreator/projects/'.$work->id.'/edit')->assertForbidden();
        $this->get('/project/'.$work->slug)->assertOk()->assertSee('<strong>dunia</strong>', false)->assertDontSee('EDIT KARYA');
        $this->get('/project/'.$work->slug)->assertSee('<img src="/uploads/'.$work->logo.'"', false);
        $this->get('/explore')->assertOk()->assertSee('Halo dunia')->assertDontSee('u003Cstrong', false);
        $this->get('/kreator/my-projects?peran=member')->assertSee('Belum ada karya.');
    }

    public function test_formatted_text_keeps_only_safe_markup(): void
    {
        $dirty = '<div onclick="x()"><a href="javascript:alert(1)">a</a><a href="https://example.com" style="x">b</a><img src=x onerror=alert(1)><iframe></iframe><custom>isi</custom></div>';
        $clean = RichText::clean($dirty);

        foreach (['onclick', 'javascript', 'style=', '<img', 'iframe', '<custom'] as $bad) {
            $this->assertStringNotContainsString($bad, $clean);
        }
        $this->assertStringContainsString('href="https://example.com"', $clean);
        $this->assertStringContainsString('isi', $clean);
        $this->assertSame("a &lt; b<br>\nc", RichText::render("a < b\nc"));
        $this->assertStringContainsString('é — ok', html_entity_decode(RichText::clean('<div>é — ok</div>')));
    }

    public function test_services_gallery_and_team_picker_pages(): void
    {
        Storage::fake('public');
        $maker = $this->creator('Rina');
        $this->creator('Budi');

        $this->actingAs($maker)->get('/kreator/services')->assertOk()->assertSee('Belum ada listing jasa')->assertSee('WhatsApp leads');
        $this->get('/kreator/gallery')->assertOk()->assertSee('0 / 12 FOTO')->assertSee('Belum ada foto');
        foreach (range(1, 13) as $i) {
            $response = $this->post('/kreator/photos', ['photo' => UploadedFile::fake()->image($i.'.jpg')]);
        }
        $response->assertSessionHasErrors('photo');
        $this->assertSame(12, $maker->photos()->count());
        $this->get('/kreator/gallery')->assertSee('12 / 12 FOTO');

        $this->getJson('/kreator/creators?q=bud')->assertOk()->assertJsonPath('0.username', 'budi')->assertJsonMissingPath('0.email');
        $this->getJson('/kreator/creators?q=b')->assertExactJson([]);
        $this->get('/kreator/projects/create')->assertOk()->assertSee('Undang teman')->assertSee('Kirim Sekarang');
    }
}
