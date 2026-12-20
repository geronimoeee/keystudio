<?php

namespace Tests\Feature;

use App\Livewire\GlobalSearch;
use App\Models\Event;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_ticket_and_notification_subscription(): void
    {
        $this->get('/event')->assertOk()->assertSee('Belum ada event.')->assertSee('Get Notified');
        $this->post('/event/notify')->assertRedirect();

        $owner = User::factory()->create()->forceFill(['role' => 'owner']);
        $owner->save();
        $fan = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($fan)->post('/event/notify')->assertRedirect('/event#kabar');
        $this->assertTrue((bool) $fan->fresh()->event_alerts);

        $this->flushSession()->actingAs($owner)->post('/admin/content/events', [
            'title' => 'Pameran Perdana', 'starts_on' => today()->addWeek()->toDateString(), 'location' => 'Online',
            'subtitle' => 'Showcase', 'tags' => 'Web, Game', 'description' => 'Isi acara.', 'link' => 'https://example.com/tiket',
        ])->assertRedirect();

        $this->assertSame(1, $fan->notifications()->count());
        $this->assertSame(0, $other->notifications()->count());
        $this->get('/event')->assertSee('Pameran Perdana')->assertSee('Tukar Tiket')->assertSee('Game')
            ->assertSee('NO. '.Event::first()->starts_on->format('md'));
    }

    public function test_search_finds_published_services(): void
    {
        $user = User::factory()->create();
        $service = new Service(['slug' => 'servis-laptop', 'title' => 'Servis Laptop', 'category' => 'jasa_web', 'price_type' => 'negotiable', 'description' => 'x', 'whatsapp' => '6281234567890']);
        $user->services()->save($service);
        $service->forceFill(['verified' => true])->save();

        Livewire::test(GlobalSearch::class)->set('query', 'Servis')->assertSee('/services/servis-laptop', false);

        $this->get('/services?verified=1')->assertSee('Mitra Terverifikasi')->assertSee('/services/servis-laptop', false);
        $service->forceFill(['needs_recheck' => true])->save();
        $this->get('/services?verified=1')->assertDontSee('/services/servis-laptop', false);
        $this->get('/services')->assertSee('/services/servis-laptop', false);
    }
}
