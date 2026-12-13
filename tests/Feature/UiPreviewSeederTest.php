<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Database\Seeders\UiPreviewSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UiPreviewSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_reseeding_preserves_the_time_of_messages_sent_after_initial_seeding(): void
    {
        $owner = User::factory()->create([
            'email' => env('UI_PREVIEW_OWNER_EMAIL') ?: 'owner@example.test',
        ]);
        $room = new Room();

        $this->freezeTime(function () use ($owner, $room) {
            $this->seed(UiPreviewSeeder::class);
            $partner = User::where('email', 'ui-preview-misaki@example.test')->firstOrFail();
            $roomId = $room->getRoomID($owner, $partner);

            $this->travel(5)->minutes();
            $room->addContent($roomId, 'Sent after seeding', $owner);
            $updatedAt = now()->toDateTimeString();
            $messageCount = DB::table('rooms')->where('room_id', $roomId)->count();

            $this->seed(UiPreviewSeeder::class);

            $this->assertDatabaseHas('roomsManager', ['room_id' => $roomId, 'last_updated' => $updatedAt]);
            $this->assertSame($messageCount, DB::table('rooms')->where('room_id', $roomId)->count());
        });
    }
}
