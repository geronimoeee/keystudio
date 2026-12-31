<?php

use App\Livewire\Creators;
use App\Livewire\Explore;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use App\Models\Vacancy;
use App\Notifications\Activity;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HolesTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $name, array $extra = [], ?string $email = null): User
    {
        $user = User::create(['name' => $name, 'email' => $email ?? strtolower($name).'@example.com', 'password' => 'rahasia123']);
        $user->forceFill($extra)->save();

        return $user->fresh();
    }

    private function work(User $by, array $extra = []): Project
    {
        $work = $by->projects()->create($extra + ['slug' => Project::slugFor('Karya'), 'title' => 'Karya', 'type' => Project::TYPES[0], 'category' => Project::CATEGORIES[0],
            'summary' => 's', 'description' => 'd', 'platforms' => ['Web'], 'members' => []]);
        // The column defaults to true for imported works; members' uploads start unverified.
        $work->forceFill(['verified' => false])->save();

        return $work->fresh();
    }

    private function service(User $by, array $extra = []): Service
    {
        $service = $by->services()->create($extra + ['slug' => 'jasa-'.$by->id.'-'.uniqid(), 'title' => 'Jasa Web', 'category' => 'jasa_web', 'price_type' => 'fixed', 'price' => 1000, 'description' => 'Asli', 'whatsapp' => '081234567890']);

        return $service->fresh();
    }

    private function owner(): User
    {
        return $this->person('Boss', ['role' => 'owner']);
    }

    public function test_a_video_link_cannot_carry_a_script(): void
    {
        $this->assertSame('https://www.youtube.com/watch?v=abcdefghijk', Project::youtubeLink('javascript:alert(1)//v=abcdefghijk'));
        $this->assertSame('https://www.youtube.com/watch?v=abcdefghijk', Project::youtubeLink('abcdefghijk'));
        $this->assertNull(Project::youtubeLink('javascript:alert(1)'));

        $seller = $this->person('Rina');
        $data = ['title' => 'Jasa', 'category' => 'jasa_web', 'price_type' => 'fixed', 'price' => 5, 'description' => 'x', 'whatsapp' => '081234567890'];
        $this->actingAs($seller)->post('/kreator/services', $data + ['youtube_url' => 'javascript:alert(1)'])->assertSessionHasErrors('youtube_url');
        $this->post('/kreator/services', $data + ['youtube_url' => 'https://youtu.be/abcdefghijk'])->assertSessionHasNoErrors();
        $this->assertSame('https://www.youtube.com/watch?v=abcdefghijk', Service::sole()->youtube_url);
    }

    public function test_approval_cannot_land_on_unseen_content_or_flip_back(): void
    {
        $work = $this->work($this->person('Rina'));
        $this->actingAs($this->owner());
        $seen = $work->fingerprint();
        $work->update(['title' => 'Diam-diam diganti']);

        $this->post('/admin/works/'.$work->id.'/verify', ['on' => 1, 'seen' => $seen])->assertSessionHasErrors('seen');
        $this->assertFalse($work->fresh()->verified);
        $this->post('/admin/works/'.$work->id.'/reject', ['note' => 'Kurang jelas', 'seen' => $seen])->assertSessionHasErrors('seen');
        $this->assertNull($work->fresh()->review_note);

        $seen = $work->fresh()->fingerprint();
        $this->post('/admin/works/'.$work->id.'/verify', ['on' => 1, 'seen' => $seen])->assertSessionHasNoErrors();
        $this->post('/admin/works/'.$work->id.'/verify', ['on' => 1, 'seen' => $seen]);
        $this->assertTrue($work->fresh()->verified);
        $this->get('/admin?tab=karya')->assertSee('name="seen" value="'.$work->fresh()->fingerprint().'"', false);
    }

    public function test_owner_cannot_move_to_an_address_that_would_swallow_the_code(): void
    {
        config(['mail.default' => 'smtp']);
        $this->actingAs($this->owner())->post('/kreator/account/email', ['email' => 'baru@studio.test', 'current_password' => 'rahasia123'])->assertSessionHasErrors('email');
    }

    public function test_a_blocked_mailbox_cannot_come_back(): void
    {
        $bad = $this->person('Nakal', [], 'na.kal@gmail.com');
        $this->actingAs($this->owner())->delete('/admin/users/'.$bad->id, ['ban' => 1]);
        $this->assertTrue(User::mailboxBanned('nakal+lagi@gmail.com'));

        $this->flushSession();
        auth()->logout();
        $this->withSession(['captcha' => 2])->post('/kreator/register', ['name' => 'Baru', 'gender' => 'Laki-laki', 'email' => 'nakal@gmail.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'captcha' => 2])->assertSessionHasErrors('email');

        $this->artisan('hub:unblock', ['email' => 'nakal@gmail.com']);
        $this->assertFalse(User::mailboxBanned('nakal@gmail.com'));
    }

    public function test_deleting_a_work_clears_bell_entries_and_tells_the_creator(): void
    {
        $maker = $this->person('Rina');
        $work = $this->work($maker);
        $maker->notify(new Activity('Budi menyukai Karya.', $work->url()));

        $this->actingAs($this->owner())->delete('/admin/works/'.$work->id);
        $texts = $maker->notifications()->get()->pluck('data.text')->all();
        $this->assertSame(['Karya dihapus oleh Key.'], $texts);
    }

    public function test_service_page_offers_nothing_it_would_refuse(): void
    {
        $seller = $this->person('Rina');
        $service = $this->service($seller, ['price_type' => 'starting_from']);
        $this->assertSame('Mulai Rp 1.000', $service->priceLabel());
        $this->actingAs($seller)->get($service->url())->assertOk()->assertSee('menunggu verifikasi Key')
            ->assertDontSee('KONSULTASI &amp; ORDER WA', false)->assertDontSee('KONSULTASI & ORDER WA', false)->assertDontSee('sudah dicek Key');
        $service->forceFill(['verified' => true])->save();
        $this->get($service->url())->assertSee('ORDER WA')->assertSee('sudah dicek Key');
    }

    public function test_negotiable_is_not_the_cheapest(): void
    {
        $seller = $this->person('Rina');
        foreach ([['Murah', 'fixed', 10], ['Nego', 'negotiable', 0]] as [$title, $type, $price]) {
            $this->service($seller, ['title' => $title, 'price_type' => $type, 'price' => $price])->forceFill(['verified' => true])->save();
        }
        $this->get('/services?sortBy=price_low')->assertSeeInOrder(['Murah', 'Nego / Konsultasi']);
    }

    public function test_lists_show_real_numbers(): void
    {
        $seller = $this->person('Rina');
        $this->service($seller)->forceFill(['verified' => true])->save();
        Livewire::test(Creators::class)->assertViewHas('users', fn ($users) => $users->first()->services_count === 1)
            ->set('filter', 'top_xp')->assertSee('aria-pressed="true"', false);

        $work = $this->work($seller);
        $work->forceFill(['verified' => true])->save();
        Livewire::test(Explore::class)->set('platform', 'web')->assertSee('Karya');
    }

    public function test_unverified_work_stays_out_of_the_cv(): void
    {
        $maker = $this->person('Rina');
        $this->work($maker, ['summary' => 'RINGKASAN-BELUM-TAYANG']);
        $html = $this->actingAs($maker)->get('/u/'.$maker->id)->assertOk()->getContent();
        $cv = substr($html, strpos($html, 'id="cv"'), strpos($html, "x-show=\"tab==='gallery'\" x-cloak") - strpos($html, 'id="cv"'));
        $this->assertStringNotContainsString('RINGKASAN-BELUM-TAYANG', $cv);
        $this->assertStringContainsString('RINGKASAN-BELUM-TAYANG', $html);
    }

    public function test_an_old_vacancy_opens_from_its_link_and_pages_cannot_be_framed(): void
    {
        $poster = $this->person('Rina');
        foreach (range(1, 12) as $i) {
            $poster->vacancies()->create(['title' => "Lowongan nomor $i.", 'description' => 'x', 'whatsapp' => '081234567890'])
                ->forceFill(['created_at' => now()->subDays(20 - $i)])->save();
        }
        $first = Vacancy::orderBy('id')->first();
        $this->actingAs($poster)->get($first->url())->assertSee('Lowongan nomor 1.')->assertDontSee('Lowongan nomor 12.')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Content-Security-Policy', "base-uri 'self'; object-src 'none'; frame-ancestors 'self'");
    }

    public function test_failed_logins_do_not_block_the_password_reset(): void
    {
        foreach (range(1, 10) as $i) {
            $this->post('/kreator/login', [])->assertRedirect();
        }
        $this->post('/kreator/login', [])->assertTooManyRequests();

        $this->post('/kreator/forgot-password', ['email' => 'siapa@gmail.com'])->assertRedirect('/kreator/reset-password');
    }

    public function test_team_searches_do_not_block_an_email_change(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (range(1, 6) as $i) {
            $this->get('/kreator/creators?q=ab')->assertOk();
        }

        $this->post('/kreator/account/email', [])->assertSessionHasErrors('email');
    }

    public function test_two_accounts_cannot_hold_one_username(): void
    {
        User::factory()->create(['username' => 'rina']);

        $this->expectException(UniqueConstraintViolationException::class);
        User::factory()->create(['username' => 'rina']);
    }

    public function test_only_a_trusted_proxy_may_name_the_visitor(): void
    {
        $login = fn (int $i) => $this->withHeader('X-Forwarded-For', '203.0.113.'.$i)->post('/kreator/login', []);

        foreach (range(1, 10) as $i) {
            $login($i)->assertRedirect();
        }
        $login(11)->assertTooManyRequests();

        config(['trustedproxy.proxies' => '127.0.0.1']);
        $login(11)->assertRedirect();
    }
}
