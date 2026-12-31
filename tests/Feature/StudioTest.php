<?php

use App\Livewire\Explore;
use App\Livewire\GlobalSearch;
use App\Livewire\ProjectShow;
use App\Models\Article;
use App\Models\Photo;
use App\Models\Project;
use App\Models\Report;
use App\Models\Reward;
use App\Models\Service;
use App\Models\User;
use App\Models\Vacancy;
use App\Notifications\OtpCode;
use App\Notifications\Welcome;
use App\Support\Otp;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class StudioTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages(): void
    {
        $this->seed();
        $project = Project::first();

        foreach (['/', '/explore', '/project/'.$project->slug, '/u/'.$project->user_id, '/kreator/login', '/kreator/register', '/about'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('septalabs', false);
        }
    }

    public function test_work_lifecycle(): void
    {
        Storage::fake('public');
        Notification::fake();
        $this->get('/kreator/register');
        $this->post('/kreator/register', [
            'name' => 'Tes', 'gender' => 'Laki-laki', 'email' => 'tes@gmail.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'captcha' => session('captcha'),
        ])->assertRedirect('/kreator/verify');
        $this->assertGuest();
        $this->assertSame(0, User::where('email', 'tes@gmail.com')->count());
        $this->post('/kreator/verify', ['otp' => '000000'])->assertSessionHasErrors('otp');
        $this->post('/kreator/verify', ['otp' => $this->codeSentTo('tes@gmail.com')])->assertRedirect('/kreator/dashboard');
        $this->assertAuthenticated();

        $data = ['title' => 'Karya Tes', 'category' => Project::CATEGORIES[0], 'type' => Project::TYPES[0], 'summary' => 'r', 'description' => 'd', 'platforms' => 'Android, Web', 'youtube_url' => 'dQw4w9WgXcQ', 'demo_url' => 'https://example.com'];
        $this->post('/kreator/projects', $data + $this->workFields())->assertSessionHasNoErrors();
        $project = Project::sole();
        $this->assertSame(['Android', 'Web'], $project->platforms);
        Storage::disk('public')->assertExists($project->thumbnail);

        $this->get('/kreator/my-projects')->assertOk()->assertSee('Karya Tes');
        $this->get('/kreator/projects/create')->assertOk();
        $this->get('/kreator/projects/'.$project->id.'/edit')->assertOk();
        $this->put('/kreator/projects/'.$project->id, ['title' => 'Baru'] + $data)->assertRedirect();
        $this->assertSame('Baru', $project->fresh()->title);

        $this->delete('/kreator/projects/'.$project->id)->assertRedirect('/kreator/my-projects');
        $this->assertSame(0, Project::count());
        Storage::disk('public')->assertMissing($project->thumbnail);
    }

    public function test_guards(): void
    {
        $this->seed();
        $this->get('/kreator/login');
        $this->post('/kreator/login', ['email' => 'demo@example.com', 'password' => 'password123', 'captcha' => 999])->assertSessionHasErrors('captcha');
        $this->assertGuest();

        $project = Project::first();
        $other = User::where('id', '!=', $project->user_id)->first();
        $this->actingAs($other)->delete('/kreator/projects/'.$project->id)->assertForbidden();
    }

    public function test_gallery_likes_reviews(): void
    {
        $this->seed();
        Livewire::test(Explore::class)->set('search', 'Kasir')->assertSee('Kasir Warung')->assertDontSee('Jejak Kota')
            ->call('resetFilters')->call('filterByType', 'Web Application')->assertSee('Stok Toko')->assertDontSee('Kasir Warung')
            ->call('setViewMode', 'compact')->assertSee('Stok Toko');

        $project = Project::first();
        Livewire::test(ProjectShow::class, ['projectId' => $project->id])->call('toggleLike')->assertRedirect('/kreator/login');

        Livewire::actingAs(User::where('id', '!=', $project->user_id)->first())->test(ProjectShow::class, ['projectId' => $project->id])
            ->call('toggleLike')->call('setTab', 'reviews')->set('body', 'Mantap')->call('addReview')->assertSee('Mantap');
        $this->assertSame(1, $project->likers()->count());
    }

    public function test_key_hub_is_for_the_owner_only(): void
    {
        $this->seed();
        $creator = User::first();
        $project = Project::where('user_id', $creator->id)->first();
        $owner = User::create(['name' => 'Key', 'email' => 'key@example.com', 'password' => 'rahasia123']);
        $owner->forceFill(['role' => 'owner'])->save();

        $this->get('/admin')->assertRedirect('/kreator/login');
        $this->actingAs($creator)->get('/admin')->assertForbidden();
        $this->actingAs($creator)->delete('/admin/works/'.$project->id)->assertForbidden();
        $this->flushSession();

        $this->actingAs($owner)->get('/admin')->assertOk()->assertSee($project->title);
        $this->post('/admin/works/'.$project->id.'/verify')->assertRedirect();
        $this->assertFalse((bool) $project->fresh()->verified);
        $this->post('/admin/works/'.$project->id.'/feature');
        $this->assertTrue((bool) $project->fresh()->featured);
        $this->delete('/admin/users/'.$owner->id)->assertForbidden();
        $this->delete('/admin/users/'.$creator->id)->assertRedirect();
        $this->assertNull($project->fresh());
    }

    public function test_public_pages_open(): void
    {
        $this->seed();
        foreach (['/', '/explore', '/kreator', '/leaderboard', '/services', '/articles', '/about',
            '/guidelines', '/terms-of-service', '/privacy-policy', '/event', '/kreator/forgot-password'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/leaderboard')->assertSee(User::where('role', 'kreator')->first()->name);
    }

    public function test_a_wrong_otp_survives_a_cache_that_serializes(): void
    {
        // The real cache writes to disk and refuses to rebuild objects, unlike the default test cache.
        config(['cache.stores.array.serialize' => true]);
        Cache::forgetDriver('array');
        Notification::fake();
        $this->assertNull(Otp::send('register', 'tes@gmail.com', 'pendaftaran'));
        $code = $this->codeSentTo('tes@gmail.com');

        $this->assertFalse(Otp::check('register', 'tes@gmail.com', '000000'));
        $this->assertFalse(Otp::check('register', 'tes@gmail.com', '000000'));
        $this->assertTrue(Otp::check('register', 'tes@gmail.com', $code));
    }

    public function test_sign_up_greets_by_first_name_limits_resends_and_welcomes(): void
    {
        Notification::fake();
        $this->get('/kreator/register');
        $this->post('/kreator/register', [
            'name' => 'Rani Contoh', 'gender' => 'Perempuan', 'email' => 'rani.baru@gmail.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'captcha' => session('captcha'),
        ])->assertRedirect('/kreator/verify');
        $this->get('/kreator/verify')->assertOk()->assertSee('data-left="', false);

        $this->post('/kreator/verify/resend');
        Notification::assertSentOnDemandTimes(OtpCode::class, 1);
        $this->travel(61)->seconds();
        $this->post('/kreator/verify/resend');
        Notification::assertSentOnDemandTimes(OtpCode::class, 2);

        $code = '';
        Notification::assertSentOnDemand(OtpCode::class, function (OtpCode $n) use (&$code) {
            $code = $n->code;
            $this->assertStringContainsString('Halo, Rani!', (string) $n->toMail(new stdClass)->render());

            return true;
        });
        $this->post('/kreator/verify', ['otp' => $code])->assertRedirect('/kreator/dashboard');
        Notification::assertSentOnDemandTimes(Welcome::class, 1);
        $this->assertStringContainsString('Rani', (string) (new Welcome('Rani Contoh'))->toMail(new stdClass)->render());

        $this->assertSame('Klik', OtpCode::firstName('Klik http://jahat.example sekarang'));
        $this->assertSame('httpjahatexample', OtpCode::firstName('http://jahat.example'));
    }

    private function codeSentTo(string $email): string
    {
        $code = '';
        Notification::assertSentOnDemand(OtpCode::class, function (OtpCode $n, array $channels, object $to) use ($email, &$code) {
            if ($to->routes['mail'] !== $email) {
                return false;
            }
            $code = $n->code;

            return true;
        });

        return $code;
    }

    private function person(string $name, array $extra = []): User
    {
        $user = User::create(['name' => $name, 'email' => strtolower($name).'@example.com', 'password' => 'rahasia123']);
        $user->forceFill($extra)->save();

        return $user->fresh();
    }

    public function test_password_can_be_reset_with_the_emailed_otp(): void
    {
        Notification::fake();
        $this->withoutMiddleware(ThrottleRequests::class);
        $user = $this->person('Lupa');
        $form = fn (string $otp) => ['email' => $user->email, 'otp' => $otp, 'password' => 'barubanget1', 'password_confirmation' => 'barubanget1'];
        $request = function () use ($user): string {
            $this->post('/kreator/forgot-password', ['email' => $user->email])->assertRedirect('/kreator/reset-password');

            return $this->codeSentTo($user->email);
        };

        $this->post('/kreator/forgot-password', ['email' => 'tidakada@example.com'])->assertRedirect('/kreator/reset-password');
        Notification::assertNothingSent();

        $code = $request();
        $this->assertStringContainsString($code, (string) (new OtpCode($code, 'x'))->toMail($user)->render());
        $this->get('/kreator/reset-password')->assertOk()->assertSee('name="otp"', false);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/kreator/reset-password', $form('000000'))->assertSessionHasErrors('otp');
        }
        $this->post('/kreator/reset-password', $form($code))->assertSessionHasErrors('otp');

        $code = $request();
        $this->post('/kreator/reset-password', $form($code))->assertRedirect('/kreator/login');
        $this->assertTrue(Hash::check('barubanget1', $user->fresh()->password));
        $this->post('/kreator/reset-password', $form($code))->assertSessionHasErrors('otp');

        // Five an hour, then the page says so instead of claiming a code was sent. Same for unknown emails.
        foreach ([$user->email, 'hantu@example.com'] as $email) {
            for ($i = 0; $i < 5; $i++) {
                $this->post('/kreator/forgot-password', ['email' => $email]);
            }
            $this->post('/kreator/forgot-password', ['email' => $email]);
            $this->assertStringContainsString('Terlalu sering', session('status'));
        }
    }

    public function test_code_mail_really_leaves_without_gmail_settings(): void
    {
        config(['mail.default' => 'array']);
        $user = $this->person('Lupa');
        $this->post('/kreator/forgot-password', ['email' => $user->email])->assertRedirect('/kreator/reset-password');

        $sent = app('mailer')->getSymfonyTransport()->messages();
        $this->assertCount(1, $sent);
        $this->assertStringContainsString('@', $sent[0]->getOriginalMessage()->getFrom()[0]->getAddress());
    }

    public function test_private_fields_are_hidden_from_others(): void
    {
        $owner = $this->person('Pemilik', ['role' => 'owner']);
        $user = $this->person('Rina');
        $other = $this->person('Budi');

        $this->get('/u/'.$user->id)->assertOk()->assertDontSee('rina@example.com');
        $this->actingAs($other)->get('/u/'.$user->id)->assertDontSee('rina@example.com');
        $this->flushSession();
        $this->actingAs($owner)->get('/u/'.$user->id)->assertDontSee('rina@example.com');
        $this->flushSession();
        $this->actingAs($user)->get('/u/'.$user->id)->assertSee('rina@example.com');
    }

    public function test_new_work_waits_for_the_owner(): void
    {
        $owner = $this->person('Pemilik', ['role' => 'owner']);
        $author = $this->person('Rina');
        Storage::fake('public');
        $data = ['title' => 'Aplikasi Rahasia', 'category' => Project::CATEGORIES[0], 'type' => Project::TYPES[0], 'summary' => 'r', 'description' => 'd', 'youtube_url' => 'dQw4w9WgXcQ', 'demo_url' => 'https://example.com'];
        $this->actingAs($author)->post('/kreator/projects', $data + $this->workFields())->assertSessionHasNoErrors();
        $project = Project::sole();
        $this->assertFalse($project->verified);
        $this->assertSame(50, $author->xp());
        $this->get('/project/'.$project->slug)->assertOk()->assertSee('Menunggu verifikasi');
        $this->get('/kreator/my-projects')->assertSee('Menunggu');

        auth()->logout();
        $this->flushSession();
        $this->get('/project/'.$project->slug)->assertNotFound();
        foreach (['/', '/explore', '/leaderboard', '/u/'.$author->id] as $url) {
            $this->get($url)->assertOk()->assertDontSee('Aplikasi Rahasia');
        }
        Livewire::test(GlobalSearch::class)->set('query', 'Rahasia')->assertDontSee('Aplikasi Rahasia');

        $this->actingAs($owner)->post('/admin/works/'.$project->id.'/verify');
        $this->assertSame(150, $author->xp());
        auth()->logout();
        $this->flushSession();
        $this->get('/project/'.$project->slug)->assertOk();
        $this->get('/explore')->assertSee('Aplikasi Rahasia');

        // A verified work is frozen for its author.
        $this->actingAs($author)->put('/kreator/projects/'.$project->id, $data)->assertForbidden();
        $this->flushSession();
        $this->actingAs($owner);

        // A rejected work tells its author why, and an edit puts it back in the queue.
        $this->post('/admin/works/'.$project->id.'/reject', ['note' => 'Gambar kurang jelas']);
        $this->assertSame(0, Project::pending()->count());
        $this->flushSession();
        $this->actingAs($author)->get('/kreator/my-projects')->assertSee('Gambar kurang jelas');
        $this->put('/kreator/projects/'.$project->id, $data);
        $this->assertSame(1, Project::pending()->count());
    }

    public function test_nobody_can_like_or_review_their_own_work(): void
    {
        $author = $this->person('Rina');
        $fan = $this->person('Budi');
        $project = $author->projects()->create(['slug' => 'x', 'title' => 'X', 'category' => 'Lainnya', 'type' => 'Web Application', 'summary' => 's', 'description' => 'd']);

        Livewire::actingAs($author)->test(ProjectShow::class, ['projectId' => $project->id])
            ->call('toggleLike')->set('body', 'keren')->call('addReview')->assertSee('–');
        $this->assertSame(0, $project->likers()->count() + $project->reviews()->count());

        Livewire::actingAs($fan)->test(ProjectShow::class, ['projectId' => $project->id])
            ->call('toggleLike')->set('body', 'bagus')->set('rating', 5)->call('addReview');
        // 50 register + 100 work + 10 like + 25 good review
        $this->assertSame(185, $author->xp());
    }

    public function test_daily_xp_counts_once_a_day(): void
    {
        $user = $this->person('Rina');
        $this->actingAs($user)->post('/kreator/daily-xp');
        $this->post('/kreator/daily-xp');
        $this->assertSame(60, $user->fresh()->xp());
        $this->actingAs($user->fresh());
        $this->get('/u/'.$user->id)->assertSee('SUDAH DIKLAIM');
        $this->actingAs($this->person('Budi'))->get('/u/'.$user->id)->assertDontSee('daily-xp');
        $this->actingAs($user->fresh());

        $this->travel(1)->days();
        $this->post('/kreator/daily-xp');
        $this->assertSame(70, $user->fresh()->xp());
    }

    public function test_account_password_and_email(): void
    {
        Notification::fake();
        $user = $this->person('Rina');
        $this->actingAs($user)->get('/kreator/account')->assertOk();

        $new = ['password' => 'barubanget1', 'password_confirmation' => 'barubanget1'];
        $this->post('/kreator/account/password', $new + ['current_password' => 'salah'])->assertSessionHasErrors('current_password');
        $this->post('/kreator/account/password', $new + ['current_password' => 'rahasia123'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('barubanget1', $user->fresh()->password));
        $this->get('/kreator/account')->assertOk();

        $this->post('/kreator/account/email', ['email' => 'rina.baru@gmail.com', 'current_password' => 'barubanget1']);
        $this->assertSame('rina@example.com', $user->fresh()->email);
        $this->post('/kreator/account/email/confirm', ['otp' => $this->codeSentTo('rina.baru@gmail.com')])->assertSessionHasNoErrors();
        $this->assertSame('rina.baru@gmail.com', $user->fresh()->email);
    }

    public function test_profile_fields_and_owner_in_the_directory(): void
    {
        $owner = $this->person('Pemilik', ['role' => 'owner']);
        $creator = $this->person('Rina');

        $this->actingAs($creator)->get('/')->assertDontSee('Key Hub');
        $this->post('/kreator/profile', ['name' => 'Rina', 'username' => 'rina_dev', 'headline' => 'Game Dev', 'gender' => 'Perempuan',
            'socials' => ['github' => 'https://github.com/rina', 'linkedin' => '']])->assertSessionHasNoErrors();
        $this->assertSame([['url' => 'https://github.com/rina', 'title' => 'GitHub', 'icon' => 'fa-brands fa-github']], $creator->fresh()->socials);
        $this->get('/u/'.$creator->id)->assertSee('rina_dev')->assertSee('https://github.com/rina');

        $this->assertFalse(User::creators()->whereKey($owner->id)->exists());
        $owner->projects()->create(['slug' => 'k', 'title' => 'Karya Key', 'category' => 'Lainnya', 'type' => 'Web Application', 'summary' => 's', 'description' => 'd']);
        $this->assertTrue(User::creators()->whereKey($owner->id)->exists());
        $this->get('/leaderboard')->assertSee('Pemilik');

        $this->flushSession();
        $this->actingAs($owner)->get('/')->assertSee('Key Hub')->assertSee('href="/admin"', false);
    }

    private function visit(array $urls): void
    {
        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_every_page_renders_with_no_data(): void
    {
        $owner = $this->person('Pemilik', ['role' => 'owner']);
        $user = $this->person('Rina');
        $public = ['/', '/explore', '/kreator', '/leaderboard', '/services', '/articles', '/event', '/about', '/guidelines', '/terms-of-service', '/privacy-policy', '/u/'.$user->id, '/u/'.$owner->id];
        $this->visit($public);
        $this->visit(['/kreator/login', '/kreator/register', '/kreator/forgot-password', '/kreator/reset-password']);
        $this->actingAs($user)->withoutVite();
        $this->visit(['/kreator/dashboard', '/kreator/account', '/kreator/jobs', '/kreator/rewards', '/kreator/projects/create', '/kreator/services/create', '/u/'.$user->id]);
        $this->flushSession();
        $this->actingAs($owner);
        $this->visit(['/admin', '/admin/content/articles', '/admin/content/events', '/admin/content/rewards']);
    }

    public function test_services_from_draft_to_contact(): void
    {
        Storage::fake('public');
        $owner = $this->person('Pemilik', ['role' => 'owner']);
        $seller = $this->person('Rina');
        $buyer = $this->person('Budi');
        $data = ['title' => 'Jasa Website Toko', 'category' => 'jasa_web', 'price_type' => 'fixed', 'price' => 150000,
            'description' => 'Bikin web', 'whatsapp' => '0812 3456 7890', 'thumbnail' => UploadedFile::fake()->image('s.jpg')];

        $this->actingAs($seller)->post('/kreator/services', $data)->assertSessionHasNoErrors();
        $service = Service::sole();
        $this->assertFalse($service->verified);
        $this->visit(['/services/'.$service->slug, '/kreator/services/'.$service->slug.'/edit']);
        $this->get('/kreator/services')->assertSee('Jasa Website Toko')->assertSee('Menunggu verifikasi Key');
        $this->flushSession();
        $this->actingAs($buyer)->get('/services/'.$service->slug)->assertNotFound();
        $this->get('/services/'.$service->slug.'/wa')->assertNotFound();
        $this->get('/services')->assertDontSee('Jasa Website Toko');

        $this->flushSession();
        $this->actingAs($owner)->get('/')->assertSee('rounded-full">1</span>', false);
        $this->get('/admin')->assertSee('Jasa Website Toko');
        $this->post('/admin/services/'.$service->slug.'/verify');
        $this->assertSame(100, $seller->xp());
        $this->assertSame(15, $seller->coins());

        $this->flushSession();
        $this->actingAs($buyer);
        $this->get('/services')->assertSee('Jasa Website Toko')->assertSee('Rp 150.000');
        $this->get('/services?category=kuliner')->assertDontSee('Jasa Website Toko');
        $this->get('/services?category=jasa_web&priceType=fixed&sortBy=price_low&search=toko&verified=0')->assertSee('Jasa Website Toko');
        $this->get('/')->assertSee('Jasa Website Toko');
        $this->get('/services/'.$service->slug.'/wa')->assertRedirect('https://wa.me/6281234567890');
        $this->get('/services/'.$service->slug.'/wa');
        // Clicking WhatsApp is not an order: no XP, no review.
        $this->assertSame(100, $seller->xp());
        $this->post('/services/'.$service->slug.'/review', ['rating' => 5, 'body' => 'Rapi sekali'])->assertForbidden();

        $this->flushSession()->actingAs($seller)->get('/kreator/services')->assertSee('Tandai order selesai');
        $this->post('/kreator/services/'.$service->slug.'/orders/'.$buyer->id)->assertRedirect();
        $this->assertSame(115, $seller->xp());

        $this->flushSession()->actingAs($buyer)->post('/services/'.$service->slug.'/review', ['rating' => 5, 'body' => 'Rapi sekali']);
        // A reviewed order cannot be unmarked, and only the creator may mark one.
        $this->post('/kreator/services/'.$service->slug.'/orders/'.$buyer->id)->assertForbidden();
        $this->flushSession()->actingAs($seller)->post('/kreator/services/'.$service->slug.'/orders/'.$buyer->id);
        $this->assertTrue($service->orderedBy($buyer));
        $this->flushSession()->actingAs($buyer)->get('/services/'.$service->slug)->assertSee('Rapi sekali')->assertSee('5.0')->assertDontSee('$service', false);
        // +15 finished order +25 good review
        $this->assertSame(140, $seller->xp());
        $this->delete('/kreator/services/'.$service->slug)->assertForbidden();

        $this->flushSession();
        $this->actingAs($seller)->post('/services/'.$service->slug.'/review', ['rating' => 5, 'body' => 'x'])->assertForbidden();
        $this->get('/u/'.$seller->id)->assertSee('Jasa Website Toko');
        $this->delete('/kreator/services/'.$service->slug)->assertRedirect('/kreator/services');
        $this->assertSame(0, Service::count());
        $this->assertSame([], Storage::disk('public')->allFiles('services'));
    }

    public function test_owner_content_reaches_the_public_pages(): void
    {
        Storage::fake('public');
        $owner = $this->person('Pemilik', ['role' => 'owner']);
        $this->actingAs($this->person('Rina'))->get('/admin/content/articles')->assertForbidden();
        $this->flushSession();
        $this->actingAs($owner);

        $this->post('/admin/content/articles', ['title' => 'Belajar Laravel', 'category' => 'Tutorial', 'excerpt' => 'Ringkas', 'body' => '<script>alert(1)</script> isi', 'image' => UploadedFile::fake()->image('a.jpg')])->assertSessionHasNoErrors();
        $this->post('/admin/content/articles', ['title' => 'Tips Desain', 'category' => 'Desain', 'excerpt' => 'Warna', 'body' => 'isi']);
        $article = Article::where('title', 'Belajar Laravel')->sole();
        $this->get('/articles')->assertSee('Belajar Laravel')->assertSee('/articles/'.$article->slug);
        $this->get('/articles?category=Desain')->assertSee('Tips Desain')->assertDontSee('Belajar Laravel');
        $this->get('/articles?search=Laravel')->assertDontSee('Tips Desain');
        $this->get('/articles/'.$article->slug)->assertOk()->assertSee('Belajar Laravel')->assertSee('Tips Desain')->assertDontSee('<script>alert', false)->assertDontSee('$article', false);
        $this->get('/admin/content/articles?edit='.$article->id)->assertSee('Ringkas');
        $this->post('/admin/content/articles/'.$article->id, ['title' => 'Laravel Lanjut', 'category' => 'Tutorial', 'excerpt' => 'r', 'body' => 'b']);
        $this->assertSame('Laravel Lanjut', $article->fresh()->title);
        $this->delete('/admin/content/articles/'.$article->id);
        $this->assertSame(1, Article::count());
        $this->assertSame([], Storage::disk('public')->allFiles('articles'));

        $this->post('/admin/content/events', ['title' => 'Pameran Karya', 'starts_on' => now()->addWeek()->toDateString(), 'location' => 'Online', 'description' => 'd'])->assertSessionHasNoErrors();
        $this->get('/event')->assertSee('Pameran Karya');
        $this->get('/admin/content/events?edit=1')->assertSee('Pameran Karya');

        $this->post('/admin/content/rewards', ['name' => 'Bingkai Emas', 'kind' => 'frame', 'value' => 'merah', 'cost' => 10, 'description' => 'd'])->assertSessionHasErrors('value');
        $this->post('/admin/content/rewards', ['name' => 'Bingkai Emas', 'kind' => 'frame', 'value' => '#ffcc00', 'cost' => 10, 'description' => 'd'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Bingkai Emas');
    }

    public function test_coins_buy_cosmetics_once(): void
    {
        $user = $this->person('Rina');
        $frame = Reward::create(['name' => 'Bingkai Emas', 'kind' => 'frame', 'value' => '#ffcc00', 'cost' => 20, 'description' => 'd']);
        $pet = Reward::create(['name' => 'Kucing', 'kind' => 'pet', 'value' => 'MEONG', 'cost' => 20, 'description' => 'd']);

        $this->actingAs($user)->post('/kreator/rewards/'.$frame->id);
        $this->assertSame(0, $user->rewards()->count());

        $user->projects()->create(['slug' => 'x', 'title' => 'X', 'category' => 'Lainnya', 'type' => 'Web Application', 'summary' => 's', 'description' => 'd']);
        $this->post('/kreator/rewards/'.$frame->id);
        $this->post('/kreator/rewards/'.$frame->id);
        $this->post('/kreator/rewards/'.$pet->id);
        $this->assertSame(5, $user->coins());
        $this->assertSame(1, $user->rewards()->count());
        $this->get('/kreator/rewards')->assertSee('LEPAS');
        $this->get('/u/'.$user->id)->assertSee('border-color:#ffcc00', false)->assertSee('Bingkai Emas');
    }

    public function test_jobs_gallery_and_profile_extras(): void
    {
        Storage::fake('public');
        $user = $this->person('Rina');
        $other = $this->person('Budi');

        $this->actingAs($user)->post('/kreator/jobs', ['title' => 'Desainer Logo', 'description' => 'Butuh logo', 'whatsapp' => '12345'])->assertSessionHasErrors('whatsapp');
        $this->post('/kreator/jobs', ['title' => 'Desainer Logo', 'description' => 'Butuh logo', 'whatsapp' => '081234567890'])->assertSessionHasNoErrors();
        $this->post('/kreator/photos', ['photo' => UploadedFile::fake()->image('f.jpg'), 'caption' => 'Pameran pertama'])->assertSessionHasNoErrors();
        $this->post('/kreator/profile', ['name' => 'Rina', 'skills' => 'Figma, Unity', 'domicile' => 'Tangerang', 'open_to_collab' => '1'])->assertSessionHasNoErrors();
        $this->get('/u/'.$user->id)->assertSee('Pameran pertama')->assertSee('Figma')->assertSee('Unity')->assertSee('SIAP KOLABORASI')->assertSee('Tangerang')->assertDontSee('PHP / Laravel');

        $photo = Photo::sole();
        $job = Vacancy::sole();
        $this->flushSession();
        $this->actingAs($other)->get('/kreator/jobs')->assertSee('Desainer Logo');
        $this->delete('/kreator/jobs/'.$job->id)->assertForbidden();
        $this->delete('/kreator/photos/'.$photo->id)->assertForbidden();
        $this->get('/u/'.$other->id)->assertDontSee('PHP / Laravel')->assertDontSee('SIAP KOLABORASI')->assertSee('Belum diisi');

        $this->flushSession();
        $this->actingAs($user)->delete('/kreator/jobs/'.$job->id);
        $this->delete('/kreator/photos/'.$photo->id);
        $this->assertSame(0, Vacancy::count() + Photo::count());
        $this->assertSame([], Storage::disk('public')->allFiles('photos'));
    }

    public function test_names_are_protected_and_handles_unique(): void
    {
        $a = $this->person('Rina');
        $b = User::create(['name' => 'Rina', 'email' => 'rina2@example.com', 'password' => 'rahasia123']);
        $this->assertSame(['rina', 'rina2'], [$a->username, $b->username]);
        $this->actingAs($b)->post('/kreator/profile', ['name' => 'Rina', 'username' => 'RINA'])->assertSessionHasErrors('username');
        $this->post('/kreator/profile', ['name' => 'K E Y'])->assertSessionHasErrors('name');
        $this->post('/kreator/profile', ['name' => 'Rina', 'username' => 'admin'])->assertSessionHasErrors('username');
        $this->get('/u/'.$b->id)->assertSee('Kreator')->assertDontSee('>kreator<', false);

        auth()->logout();
        $this->flushSession();
        $this->get('/kreator/register');
        $this->from('/kreator/register')->post('/kreator/register', ['name' => 'Key', 'gender' => 'Perempuan', 'email' => 'z@gmail.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'captcha' => session('captcha')])->assertSessionHasErrors('name');
        $this->get('/kreator/register')->assertSee('value="Perempuan" selected', false);
    }

    public function test_about_counts_are_real_and_nothing_mentions_school(): void
    {
        $this->get('/about')->assertDontSee('122,087')->assertDontSee('1,188');
        foreach (['/', '/about', '/guidelines', '/terms-of-service', '/privacy-policy', '/articles', '/services', '/explore', '/kreator', '/leaderboard', '/kreator/register', '/kreator/login'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsString('number_format', $html, $url);
            $this->assertDoesNotMatchRegularExpression('/student|mahasiswa|dosen|kampus|jurusan|kuliah|\bskripsi|akademi|\bjoki\b/i', $html, $url);
        }
        $user = $this->person('Rina');
        $user->projects()->create(['slug' => 'kasir', 'title' => 'Kasir', 'category' => 'Lainnya', 'type' => 'Web Application', 'summary' => 's', 'description' => 'd', 'platforms' => ['Web', 'Android']]);
        $this->get('/u/'.$this->person('Budi')->id)->assertSee('Belum ada karya.');
    }

    private function work(User $owner, bool $verified = true): Project
    {
        $p = $owner->projects()->create(['slug' => 'w'.uniqid(), 'title' => 'Kasir', 'category' => 'Lainnya', 'type' => 'Web Application', 'summary' => 's', 'description' => 'd']);
        $p->forceFill(['verified' => $verified])->save();

        return $p;
    }

    public function test_reports_reach_the_owner_and_edits_are_not_buried(): void
    {
        $owner = $this->person('Boss', ['role' => 'owner']);
        $maker = $this->person('Rina');
        $visitor = $this->person('Budi');
        $work = $this->work($maker);

        $this->actingAs($maker)->post('/project/'.$work->slug.'/report', ['reason' => 'x'])->assertForbidden();
        $this->flushSession()->actingAs($visitor)->get('/project/'.$work->slug)->assertSee('Laporkan');
        $this->flushSession()->actingAs($visitor)->post('/project/'.$work->slug.'/report', ['reason' => 'Jiplakan'])->assertRedirect();
        $this->flushSession()->actingAs($owner)->get('/admin')->assertSee('Laporan Masuk')->assertSee('Jiplakan');
        $this->flushSession()->actingAs($owner)->delete('/admin/reports/'.Report::first()->id)->assertRedirect();
        $this->assertSame(0, Report::count());

        $work->forceFill(['needs_recheck' => true])->save();
        $this->assertSame(1, Project::needsOwner()->count());
    }

    public function test_own_views_do_not_count_and_own_profile_has_no_follow_button(): void
    {
        $maker = $this->person('Rina');
        $work = $this->work($maker);
        $this->actingAs($maker)->get('/project/'.$work->slug)->assertOk();
        $this->assertSame(0, (int) $work->fresh()->views);
        $this->get('/u/'.$maker->id)->assertSee('Edit Profil')->assertDontSee('IKUTI KREATOR');
    }

    public function test_one_mailbox_cannot_open_two_accounts(): void
    {
        User::create(['name' => 'A', 'email' => 'nama.saya@gmail.com', 'password' => 'rahasia123']);
        $this->assertTrue(User::mailboxTaken('namasaya+dua@gmail.com'));
        $this->assertFalse(User::mailboxTaken('namalain@gmail.com'));
        $this->assertFalse(User::mailboxTaken('nama.saya@example.com'));
    }

    public function test_cosmetics_can_be_taken_off(): void
    {
        $user = $this->person('Rina', ['base_coins' => 100]);
        $frame = Reward::create(['name' => 'Emas', 'kind' => 'frame', 'value' => '#ffcc00', 'cost' => 20, 'description' => 'd']);
        $this->flushSession()->actingAs($user)->post('/kreator/rewards/'.$frame->id);
        $this->assertNotNull($user->equipped('frame'));
        $this->flushSession()->actingAs($user)->get('/kreator/rewards')->assertSee('LEPAS');
        $this->flushSession()->actingAs($user)->post('/kreator/rewards/'.$frame->id, ['off' => 1]);
        $this->assertNull($user->equipped('frame'));
        $this->assertSame(80, $user->coins());
    }

    public function test_an_account_can_be_deleted_with_its_files(): void
    {
        Storage::fake('public');
        $owner = $this->person('Boss', ['role' => 'owner']);
        $user = $this->person('Rina');
        Storage::disk('public')->put('thumbnails/a.png', 'x');
        $this->work($user)->forceFill(['thumbnail' => 'thumbnails/a.png'])->save();

        $this->flushSession()->actingAs($owner)->delete('/kreator/account', ['current_password' => 'rahasia123'])->assertForbidden();
        $this->flushSession()->actingAs($user)->delete('/kreator/account', ['current_password' => 'salah'])->assertSessionHasErrors('current_password');
        $this->flushSession()->actingAs($user)->delete('/kreator/account', ['current_password' => 'rahasia123'])->assertRedirect('/');
        $this->assertNull($user->fresh());
        $this->assertSame(0, Project::count());
        Storage::disk('public')->assertMissing('thumbnails/a.png');
    }

    public function test_services_take_gallery_photos_and_a_video(): void
    {
        Storage::fake('public');
        $user = $this->person('Rina');
        $this->flushSession()->actingAs($user)->post('/kreator/services', ['title' => 'Jasa Web', 'category' => 'jasa_web', 'price_type' => 'negotiable', 'description' => 'd', 'whatsapp' => '081234567890',
            'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ', 'screenshots' => [UploadedFile::fake()->image('1.png'), UploadedFile::fake()->image('2.png')]])->assertSessionHasNoErrors();
        $service = Service::first();
        $this->assertCount(2, $service->screenshots);
        $this->get('/services/'.$service->slug)->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false)->assertSee($service->screenshots[0]);
        $this->flushSession()->actingAs($user)->delete('/kreator/services/'.$service->slug);
        Storage::disk('public')->assertMissing($service->screenshots[0]);
    }

    public function test_no_ad_account_is_loaded(): void
    {
        $this->get('/')->assertDontSee('adsense', false);
        $this->get('/privacy-policy')->assertDontSee('AdSense');
    }

    public function test_creators_need_gmail_and_only_the_owner_may_use_studio_test(): void
    {
        $this->get('/kreator/register');
        $this->post('/kreator/register', ['name' => 'Tes', 'gender' => 'Perempuan', 'email' => 'orang@studio.test', 'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123', 'captcha' => session('captcha')])->assertSessionHasErrors('email');

        $creator = $this->person('Rina');
        $this->actingAs($creator)->post('/kreator/account/email', ['email' => 'rina@studio.test', 'current_password' => 'rahasia123'])->assertSessionHasErrors('email');

        $owner = $this->person('Boss', ['role' => 'owner']);
        $this->flushSession()->actingAs($owner)->post('/kreator/account/email', ['email' => 'key@studio.test', 'current_password' => 'rahasia123'])->assertSessionHasNoErrors();
    }

    public function test_owner_codes_go_to_the_recovery_address(): void
    {
        Notification::fake();
        $creator = $this->person('Rina');
        $this->actingAs($creator)->post('/kreator/account/recovery', ['recovery_email' => 'x@gmail.com', 'current_password' => 'rahasia123'])->assertForbidden();

        $owner = $this->person('Boss', ['role' => 'owner', 'email' => 'key@studio.test']);
        $this->flushSession()->actingAs($owner)->post('/kreator/account/recovery', ['recovery_email' => 'asli@gmail.com', 'current_password' => 'rahasia123']);
        $this->assertNull($owner->fresh()->recovery_email);
        $this->post('/kreator/account/recovery/confirm', ['otp' => $this->codeSentTo('asli@gmail.com')])->assertSessionHasNoErrors();
        $this->assertSame('asli@gmail.com', $owner->fresh()->recovery_email);

        auth()->logout();
        $this->flushSession();
        $this->post('/kreator/forgot-password', ['email' => 'key@studio.test']);
        $this->post('/kreator/reset-password', ['email' => 'key@studio.test', 'otp' => $this->codeSentTo('asli@gmail.com'),
            'password' => 'barubanget1', 'password_confirmation' => 'barubanget1'])->assertRedirect('/kreator/login');
    }

    public function test_profiles_and_vacancies_can_be_reported_and_reports_follow_deletions(): void
    {
        $rina = $this->person('Rina');
        $budi = $this->person('Budi');
        $job = $rina->vacancies()->create(['title' => 'Cari Desainer', 'description' => 'x', 'whatsapp' => '081234567890']);

        $this->actingAs($budi)->get('/u/'.$rina->id)->assertSee('/u/'.$rina->id.'/report');
        $this->get('/kreator/jobs')->assertSee('/kreator/jobs/'.$job->id.'/report');
        $this->post('/u/'.$rina->id.'/report', ['reason' => 'spam'])->assertRedirect();
        $this->post('/kreator/jobs/'.$job->id.'/report', ['reason' => 'penipuan'])->assertRedirect();
        $this->post('/u/'.$budi->id.'/report', ['reason' => 'x'])->assertForbidden();
        $this->assertSame(2, Report::count());

        $job->delete();
        $this->assertSame(1, Report::count());
        $rina->purge();
        $this->assertSame(0, Report::count());
    }

    public function test_every_key_hub_tab_shows_its_data(): void
    {
        $owner = $this->person('Boss', ['role' => 'owner']);
        $rina = $this->person('Rina');
        $budi = $this->person('Budi');
        $work = $rina->projects()->make(['slug' => Project::slugFor('Karya Hub'), 'title' => 'Karya Hub', 'category' => Project::CATEGORIES[0],
            'type' => Project::TYPES[0], 'summary' => 's', 'description' => 'd']);
        $work->forceFill(['verified' => false])->save();
        $service = $rina->services()->make(['slug' => Project::slugFor('Jasa Hub'), 'title' => 'Jasa Hub', 'category' => 'jasa_web',
            'price_type' => 'fixed', 'price' => 1000, 'description' => 'd', 'whatsapp' => '081234567890']);
        $service->forceFill(['verified' => false])->save();
        $work->reviews()->create(['user_id' => $budi->id, 'rating' => 5, 'body' => 'Ulasan karya hub']);
        $service->reviews()->create(['user_id' => $budi->id, 'rating' => 4, 'body' => 'Ulasan jasa hub']);
        $rina->vacancies()->create(['title' => 'Lowongan Hub', 'description' => 'x', 'whatsapp' => '081234567890']);
        Report::create(['user_id' => $budi->id, 'url' => $work->url(), 'title' => 'Karya Hub', 'reason' => 'Alasan hub']);

        $this->actingAs($owner);
        foreach (['' => 'Perlu tindakan', '?tab=karya&status=pending' => 'Karya Hub', '?tab=jasa&q=Hub' => 'Jasa Hub', '?tab=laporan' => 'Alasan hub',
            '?tab=ulasan' => 'Ulasan jasa hub', '?tab=lowongan' => 'Lowongan Hub', '?tab=pengguna&q=rina' => 'rina@example.com'] as $query => $text) {
            $this->get('/admin'.$query)->assertOk()->assertSee($text);
        }
        $this->get('/admin?tab=karya&status=published')->assertOk()->assertSee('Tidak ada data');
    }

    public function test_errors_speak_indonesian_and_demo_accounts_stay_off_live_servers(): void
    {
        $this->get('/tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan.');
        $this->post('/kreator/forgot-password', [])->assertSessionHasErrors(['email' => 'Email wajib diisi.']);

        $this->app['env'] = 'production';
        (new DatabaseSeeder)->run();
        $this->assertSame(0, User::count());
    }

    public function test_avatar_and_banner_change_from_the_profile(): void
    {
        Storage::fake('public');
        $rina = $this->person('Rina');
        $budi = $this->person('Budi');

        $this->actingAs($rina)->get('/u/'.$rina->id)->assertSee('Ganti sampul')->assertSee('Ganti foto');
        $this->post('/kreator/profile/image', ['avatar' => UploadedFile::fake()->image('a.jpg')])->assertSessionHasNoErrors();
        $first = $rina->fresh()->avatar;
        Storage::disk('public')->assertExists($first);
        $this->post('/kreator/profile/image', ['avatar' => UploadedFile::fake()->image('b.jpg')]);
        Storage::disk('public')->assertMissing($first);
        $this->post('/kreator/profile/image', ['cover' => UploadedFile::fake()->image('c.jpg')])->assertSessionHasNoErrors();
        $this->assertNotNull($rina->fresh()->cover);
        $this->post('/kreator/profile/image', [])->assertSessionHasErrors('avatar');

        $this->flushSession()->actingAs($budi)->get('/u/'.$rina->id)->assertDontSee('Ganti sampul');
    }
}
