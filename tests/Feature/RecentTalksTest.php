<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecentTalksTest extends TestCase
{
    use RefreshDatabase;

    public function test_recent_talks_show_the_partner_after_the_viewer_changes_their_name(): void
    {
        $this->withoutVite();
        $viewer = User::factory()->create(['name' => 'Former viewer name']);
        $partner = User::factory()->create(['name' => 'Conversation partner']);

        (new Room())->createRoom($viewer, $partner);
        $viewer->update(['name' => 'Current viewer name']);

        $this->actingAs($viewer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('aria-label="Conversation partnerさんとのトークを開く"', false)
            ->assertDontSeeText('Former viewer name');

        $this->post(route('chat'), ['target' => hash('sha256', $partner->user_id)])
            ->assertOk()
            ->assertSeeTextInOrder(['最近のトーク', 'Conversation partner', 'プロフィール'])
            ->assertDontSeeText('Former viewer name');
    }
}
