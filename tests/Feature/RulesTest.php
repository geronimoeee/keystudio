<?php

use App\Livewire\Explore;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class RulesTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $name, array $extra = []): User
    {
        $user = User::create(['name' => $name, 'email' => strtolower($name).'@example.com', 'password' => 'rahasia123']);
        $user->forceFill($extra)->save();

        return $user->fresh();
    }

    private function work(User $by, string $title): Project
    {
        $work = $by->projects()->create(['slug' => Project::slugFor($title), 'title' => $title, 'type' => Project::TYPES[0], 'category' => Project::CATEGORIES[0],
            'summary' => 's', 'description' => 'd', 'platforms' => [], 'members' => []]);
        $work->forceFill(['verified' => true])->save();

        return $work;
    }

    private function service(User $by): Service
    {
        $service = $by->services()->create(['slug' => 'jasa-web', 'title' => 'Jasa Web', 'category' => 'jasa_web', 'price_type' => 'fixed', 'price' => 1000, 'description' => 'Asli', 'whatsapp' => '081234567890']);
        $service->forceFill(['verified' => true])->save();

        return $service;
    }

    public function test_an_accepted_teammate_makes_a_work_a_team_work(): void
    {
        $maker = $this->person('Rina');
        $mate = $this->person('Budi');
        $team = $this->work($maker, 'Karya Bersama');
        $this->work($maker, 'Karya Sendiri');
        $team->invitees()->attach($mate->id);

        Livewire::test(Explore::class)->set('onlyTeam', true)->assertDontSee('Karya Bersama');
        $team->invitees()->updateExistingPivot($mate->id, ['accepted_at' => now()]);
        Livewire::test(Explore::class)->set('onlyTeam', true)->assertSee('Karya Bersama')->assertDontSee('Karya Sendiri');
        $this->assertSame(['Budi'], array_column($team->fresh()->team(), 'name'));
        $this->get('/')->assertOk()->assertSee('TEAM');
    }

    public function test_a_new_session_does_not_add_another_view(): void
    {
        $work = $this->work($this->person('Rina'), 'Karya');
        foreach (range(1, 3) as $ignored) {
            $this->flushSession()->get('/project/'.$work->slug)->assertOk();
        }
        $this->assertSame(1, (int) $work->fresh()->views);

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.2'])->get('/project/'.$work->slug);
        $this->assertSame(2, (int) $work->fresh()->views);
    }

    public function test_a_live_service_goes_back_to_review_unless_only_the_price_changed(): void
    {
        $seller = $this->person('Rina');
        $service = $this->service($seller);
        $data = ['title' => 'Jasa Web', 'category' => 'jasa_web', 'price_type' => 'fixed', 'price' => 2000, 'description' => 'Asli', 'whatsapp' => '081234567890'];

        $this->actingAs($seller)->put('/kreator/services/jasa-web', $data)->assertSessionHasNoErrors();
        $this->assertTrue($service->fresh()->verified);
        $this->assertTrue($service->fresh()->needs_recheck);

        $this->put('/kreator/services/jasa-web', ['description' => 'Barang lain'] + $data)->assertSessionHasNoErrors();
        $this->assertFalse($service->fresh()->verified);
        $this->assertSame(1, Service::pending()->count());
    }

    public function test_a_client_may_review_after_a_week_but_only_finished_orders_pay_xp(): void
    {
        $seller = $this->person('Rina');
        $client = $this->person('Budi');
        $service = $this->service($seller);
        $review = ['rating' => 5, 'body' => 'Lumayan'];

        $this->actingAs($client)->get('/services/jasa-web/wa');
        $this->post('/services/jasa-web/review', $review)->assertForbidden();
        $this->travel(8)->days();
        $xp = $seller->xp();
        $this->post('/services/jasa-web/review', $review)->assertRedirect();
        $this->assertSame($xp, $seller->xp());
        $this->get('/services/jasa-web')->assertSee('Lumayan')->assertDontSee('Order selesai</span>', false);

        $service->contacts()->updateExistingPivot($client->id, ['completed_at' => now()]);
        $this->assertSame($xp + 15 + 25, $seller->xp());
        $this->get('/services/jasa-web')->assertSee('Order selesai</span>', false);
    }

    public function test_a_creator_may_delete_but_not_edit_a_verified_work(): void
    {
        $maker = $this->person('Rina');
        $work = $this->work($maker, 'Karya Tayang');

        $this->actingAs($this->person('Budi'))->delete('/kreator/projects/'.$work->id)->assertForbidden();
        $this->flushSession()->actingAs($maker)->get('/kreator/projects/'.$work->id.'/edit')->assertForbidden();
        $this->get('/kreator/my-projects')->assertSee('Hapus permanen');
        $this->delete('/kreator/projects/'.$work->id)->assertRedirect('/kreator/my-projects');
        $this->assertSame(0, Project::count());
    }

    public function test_lists_do_not_query_more_as_members_join(): void
    {
        $star = User::factory()->create();
        $join = function (int $people) use ($star): void {
            foreach (User::factory()->count($people)->create() as $member) {
                $star->followers()->attach($member);
                $work = $member->projects()->make(['slug' => 'karya-'.$member->id, 'title' => 'Karya', 'type' => 'Web Application', 'category' => Project::CATEGORIES[0], 'summary' => 's', 'description' => 'd']);
                $work->forceFill(['verified' => true])->save();
            }
        };
        $queries = function (string $url): int {
            DB::flushQueryLog();
            $this->get($url)->assertOk();

            return count(DB::getQueryLog());
        };
        $pages = ['/leaderboard', '/kreator', '/explore', '/u/'.$star->id];
        DB::enableQueryLog();
        // The first visit of the day also records a view.
        array_map($queries, $pages);

        $join(3);
        $few = array_map($queries, $pages);
        $join(6);

        $this->assertSame($few, array_map($queries, $pages));
    }

    public function test_the_leaderboard_gives_each_member_their_own_xp(): void
    {
        [$maker, $fan, $writer] = User::factory()->count(3)->create();
        $work = $maker->projects()->make(['slug' => 'karya', 'title' => 'Karya', 'type' => 'Web Application', 'category' => Project::CATEGORIES[0], 'summary' => 's', 'description' => 'd']);
        $work->forceFill(['verified' => true])->save();
        $work->likers()->attach([$fan->id, $maker->id]);
        $work->reviews()->create(['user_id' => $writer->id, 'rating' => 5, 'body' => 'Bagus']);
        foreach (range(1, 4) as $i) {
            $writer->devlogs()->create(['category' => 'koding', 'body' => "Progres $i"]);
        }

        $people = $this->get('/leaderboard')->assertOk()->viewData('people');

        $this->assertSame([$maker->id => 185, $writer->id => 65, $fan->id => 50], $people->mapWithKeys(fn (User $u) => [$u->id => $u->xp()])->all());
    }

    public function test_a_link_on_another_site_does_not_count_as_a_contact(): void
    {
        $seller = User::factory()->create();
        $service = $seller->services()->make(['slug' => 'jasa', 'title' => 'Jasa', 'category' => 'jasa_web', 'price_type' => 'fixed', 'price' => 1000, 'description' => 'd', 'whatsapp' => '081234567890']);
        $service->forceFill(['verified' => true])->save();

        $this->actingAs(User::factory()->create())->withHeader('Sec-Fetch-Site', 'cross-site')->get('/services/jasa/wa')->assertRedirect('https://wa.me/6281234567890');

        $this->assertSame(0, $service->contacts()->count());
    }
}
