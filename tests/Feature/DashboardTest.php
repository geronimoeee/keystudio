<?php

namespace Tests\Feature;

use App\Livewire\FollowButton;
use App\Livewire\ProjectShow;
use App\Models\Devlog;
use App\Models\Project;
use App\Models\Report;
use App\Models\User;
use App\Support\Analytics;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ThrottleRequests::class);
    }

    private function person(string $name, array $extra = []): User
    {
        $user = User::create(['name' => $name, 'email' => strtolower($name).'@example.com', 'password' => 'rahasia123']);
        $user->forceFill($extra)->save();

        return $user->fresh();
    }

    private function work(User $owner, string $title = 'Karya Contoh'): Project
    {
        return $owner->projects()->create(['slug' => Project::slugFor($title), 'title' => $title, 'category' => Project::CATEGORIES[0],
            'type' => Project::TYPES[0], 'summary' => 'r', 'description' => 'd']);
    }

    public function test_devlog_list_keeps_pages_and_a_way_back(): void
    {
        $writer = $this->person('Rina');
        foreach (range(1, 11) as $i) {
            $writer->devlogs()->create(['category' => 'koding', 'body' => "Progres nomor $i"]);
        }
        $this->actingAs($writer)->get('/kreator/dashboard')->assertOk()->assertSee('page=2', false)->assertDontSee('Lihat semua devlog');
        $this->get('/kreator/dashboard?devlog='.Devlog::first()->id)->assertSee('Lihat semua devlog');
    }

    public function test_profile_page_matches_and_collab_switch_lives_on_account(): void
    {
        $user = $this->person('Rina', ['username' => 'rina']);
        $this->actingAs($user)->get('/kreator/profile')->assertOk()->assertSee('GitHub Profile')->assertDontSee('open_to_collab')->assertDontSee('garis-menu" aria', false);
        $this->get('/kreator/dashboard')->assertSee('href="/kreator/profile"', false)->assertSee('garis-menu" aria', false);
        $this->post('/kreator/account/collab', ['open_to_collab' => '1'])->assertSessionHasNoErrors();
        $this->assertTrue($user->fresh()->open_to_collab);
        $this->post('/kreator/account/collab', ['open_to_collab' => '0']);
        $this->assertFalse($user->fresh()->open_to_collab);
    }

    public function test_devlog_journal(): void
    {
        $writer = $this->person('Rina');
        $this->actingAs($writer)->get('/kreator/dashboard')->assertOk()->assertSee('Belum ada devlog')->assertSee('Analitik Portofolio');
        foreach (range(1, 4) as $i) {
            $this->post('/kreator/devlogs', ['category' => 'koding', 'body' => "Progres nomor $i"])->assertSessionHasNoErrors();
        }
        // Only three posts a day earn XP.
        $this->assertSame(50 + 3 * Devlog::XP, $writer->fresh()->xp());
        $this->get('/kreator/dashboard?q=nomor+2')->assertSee('Progres nomor 2')->assertDontSee('Progres nomor 3');
        $this->get('/kreator/dashboard?kategori=riset')->assertSee('Tidak ada yang cocok');
        $this->get('/kreator/dashboard?q[]=x&kategori[]=y')->assertOk();
        $this->post('/kreator/devlogs', ['category' => 'lain', 'body' => 'x'])->assertSessionHasErrorsIn('devlog', 'category');

        $other = $this->person('Budi');
        $hidden = $this->work($writer);
        $hidden->forceFill(['verified' => false])->save();
        $this->post('/kreator/devlogs', ['category' => 'wip', 'body' => 'x', 'project_id' => $hidden->id])->assertSessionHasErrorsIn('devlog', 'project_id');

        $log = Devlog::first();
        $this->flushSession()->actingAs($other)->delete('/kreator/devlogs/'.$log->id)->assertForbidden();
        $this->post('/kreator/devlogs/'.$log->id.'/report', ['reason' => 'spam'])->assertRedirect($log->url());
        $this->assertSame(1, Report::count());
        $this->flushSession()->actingAs($writer)->delete('/kreator/devlogs/'.$log->id)->assertRedirect();
        $this->assertSame(0, Report::count());
    }

    public function test_check_in_streak_pays_a_bonus_on_the_seventh_day(): void
    {
        $user = $this->person('Rina');
        $this->actingAs($user);
        foreach (range(1, 7) as $day) {
            $this->post('/kreator/daily-xp')->assertRedirect();
            $this->post('/kreator/daily-xp');
            $this->assertSame($day, $user->fresh()->streak());
            if ($day < 7) {
                $this->travel(1)->days();
            }
        }
        $this->assertSame(50 + 7 * 10 + 30, $user->fresh()->xp());
        // 7 x 5 coins, the 25 bonus and the On Fire achievement.
        $this->assertSame(35 + 25 + 250, $user->fresh()->coins());
        $this->travel(2)->days();
        $this->assertSame(0, $user->fresh()->streak());
        $this->assertSame(310, $user->fresh()->coins());
    }

    public function test_team_invitation(): void
    {
        $lead = $this->person('Rina');
        $mate = $this->person('Budi');
        $data = ['title' => 'Karya Tim', 'category' => Project::CATEGORIES[0], 'type' => Project::TYPES[0], 'summary' => 'r', 'description' => 'd'] + $this->workFields();
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->actingAs($lead)->post('/kreator/projects', $data + ['invites' => 'siapa'])->assertSessionHasErrors('invites');
        $this->assertSame(0, Project::count());
        $this->post('/kreator/projects', $data + ['invites' => '@'.$mate->username.', '.$lead->username])->assertSessionHasNoErrors();
        $project = Project::sole();
        $this->assertSame([$mate->id], $project->invitees()->pluck('users.id')->all());
        $this->assertSame(1, $mate->unreadNotifications()->count());
        $this->get('/kreator/projects/'.$project->id.'/edit')->assertSee($mate->username);

        $this->flushSession()->actingAs($mate)->get('/kreator/dashboard')->assertSee('menunggu jawabanmu');
        $this->post('/kreator/invites/'.$project->id, ['action' => 'accept'])->assertRedirect();
        $this->assertNotNull($project->invitees()->first()->pivot->accepted_at);
        $project->forceFill(['verified' => true])->save();
        Livewire::test(ProjectShow::class, ['projectId' => $project->id])->call('setTab', 'team')
            ->assertSee('TIM PENGEMBANG (2)')->assertSee('Budi');
        $this->post('/kreator/invites/'.$project->id, ['action' => 'decline']);
        $this->assertSame(0, $project->invitees()->count());
        $this->post('/kreator/invites/'.$project->id, ['action' => 'accept'])->assertNotFound();
    }

    public function test_profile_page_saves_details_and_cv(): void
    {
        Storage::fake('public');
        $user = $this->person('Rina');
        $this->actingAs($user)->get('/kreator/profile')->assertOk()->assertSee('Data Pribadi')->assertSee('Belum ada CV');
        $form = ['name' => 'Rina', 'languages' => 'Indonesia', 'experience' => 'Magang di studio', 'whatsapp' => '0812 3456 7890'];
        $this->post('/kreator/profile', $form + ['resume' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf')])->assertSessionHasNoErrors();
        $first = $user->fresh()->resume;
        Storage::disk('public')->assertExists($first);
        $this->assertSame('https://wa.me/6281234567890', $user->fresh()->socials[0]['url']);
        $this->get('/kreator/profile')->assertSee('6281234567890');
        $this->get('/u/'.$user->id)->assertSee('Magang di studio')->assertSee($first);

        // Saving again keeps the CV; ticking "remove" deletes the file.
        $this->post('/kreator/profile', $form);
        $this->assertSame($first, $user->fresh()->resume);
        $this->post('/kreator/profile', $form + ['remove_resume' => '1']);
        $this->assertNull($user->fresh()->resume);
        Storage::disk('public')->assertMissing($first);
        $this->post('/kreator/profile', ['name' => 'Rina', 'resume' => UploadedFile::fake()->create('x.php', 1, 'text/x-php')])->assertSessionHasErrors('resume');
        $this->post('/kreator/profile', ['name' => 'Rina', 'whatsapp' => '12'])->assertSessionHasErrors('whatsapp');
    }

    public function test_bell_views_and_achievements(): void
    {
        $owner = $this->person('Rina');
        $fan = $this->person('Budi');
        $project = $this->work($owner);

        $this->actingAs($fan);
        Livewire::test(ProjectShow::class, ['projectId' => $project->id])->call('toggleLike')->call('toggleLike')->call('toggleLike');
        Livewire::test(FollowButton::class, ['userId' => $owner->id])->call('toggleFollow');
        $this->get('/u/'.$owner->id);
        $this->get('/u/'.$owner->id);
        $this->assertSame(2, $owner->unreadNotifications()->count());

        $note = $owner->unreadNotifications()->first();
        $this->get('/kreator/notifications/'.$note->id)->assertNotFound();

        $this->flushSession()->actingAs($owner)->get('/u/'.$owner->id);
        $today = Analytics::week($owner)[today()->toDateString()];
        $this->assertSame(1, $today['views']);
        // Register 50, work 100, one like 10.
        $this->assertSame(160, $today['xp']);
        $this->assertSame(160, $owner->fresh()->xp());

        $this->get('/kreator/dashboard')->assertSee('Didapat!');
        $this->get('/kreator/dashboard');
        $this->assertSame(1, DB::table('achievements')->where('user_id', $owner->id)->count());
        // Work 25, like 5, First Blood 100.
        $this->assertSame(130, $owner->fresh()->coins());

        $this->get('/kreator/notifications/'.$note->id)->assertRedirect($note->data['url']);
        $this->post('/kreator/notifications/read');
        $this->assertSame(0, $owner->unreadNotifications()->count());
    }
}
