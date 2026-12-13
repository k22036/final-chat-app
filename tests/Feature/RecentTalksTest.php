<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\RoomsManager;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecentTalksTest extends TestCase
{
    use RefreshDatabase;

    public function test_existing_history_is_available_to_both_users_after_an_email_change(): void
    {
        $this->withoutVite();
        $viewer = User::factory()->create();
        $partner = User::factory()->create();
        $room = new Room();
        $roomId = $this->createLegacyRoom($viewer, $partner);
        $room->addContent($roomId, 'Before the email change', $partner);

        $this->actingAs($partner)
            ->patch(route('profile.update'), ['email' => 'updated@example.test', 'name' => $partner->name])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.edit'));

        foreach ([[$viewer, $partner], [$partner, $viewer]] as [$member, $other]) {
            $this->actingAs($member)->get(route('home'))->assertOk()->assertSeeText('Before the email change');

            $this->post(route('chat'), ['target' => hash('sha256', $other->user_id)])
                ->assertOk()
                ->assertViewHas('room_id', $roomId)
                ->assertSeeText('Before the email change');
        }

        $this->post(route('add-content'), [
            'target' => hash('sha256', $viewer->user_id),
            'room_id' => $roomId,
            'content' => 'After the email change',
        ])->assertOk()->assertViewHas('room_id', $roomId);

        $this->assertDatabaseHas('rooms', ['room_id' => $roomId, 'content' => 'After the email change']);
        $this->assertDatabaseCount('roomsManager', 1);
    }

    public function test_each_previously_split_room_can_be_opened_from_the_recent_talks(): void
    {
        $this->withoutVite();
        $viewer = User::factory()->create();
        $partner = User::factory()->create();
        $room = new Room();
        $before = $this->createLegacyRoom($viewer, $partner);
        $room->addContent($before, 'Older history', $viewer);

        $partner->update(['email' => 'updated@example.test']);
        $after = $this->createLegacyRoom($partner, $viewer);
        $room->addContent($after, 'Newer history', $partner);

        $this->actingAs($viewer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('name="room_id" value="'.$before.'"', false)
            ->assertSee('name="room_id" value="'.$after.'"', false);

        foreach ([$before => 'Older history', $after => 'Newer history'] as $roomId => $message) {
            $this->post(route('chat'), ['target' => hash('sha256', $partner->user_id), 'room_id' => $roomId])
                ->assertOk()
                ->assertViewHas('room_id', $roomId)
                ->assertSeeText($message);
        }
    }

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

    public function test_recent_talks_show_the_partners_current_name(): void
    {
        $this->withoutVite();
        $viewer = User::factory()->create(['name' => 'Viewer']);
        $partner = User::factory()->create(['name' => 'Former partner name']);
        $roomId = (new Room())->createRoom($partner, $viewer);
        $partner->update(['name' => 'Current partner name']);

        $this->actingAs($viewer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('aria-label="Current partner nameさんとのトークを開く"', false)
            ->assertDontSeeText('Former partner name');

        $this->post(route('chat'), ['target' => hash('sha256', $partner->user_id), 'room_id' => $roomId])
            ->assertOk()
            ->assertSeeTextInOrder(['最近のトーク', 'Current partner name', 'プロフィール'])
            ->assertDontSeeText('Former partner name');
    }

    private function createLegacyRoom(User $first, User $second): string
    {
        $users = collect([$first, $second])->sortBy('user_id');
        $roomId = $users->map(fn (User $user) => hash('sha256', $user->user_id.$user->email))->implode('');
        (new RoomsManager())->openRoom($roomId, $first->name, $second->name, $first->user_id, $second->user_id);

        return $roomId;
    }
}
