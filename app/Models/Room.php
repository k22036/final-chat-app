<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'content',
        'created_by',
    ];

    /**
     * Resolve a saved room ID or derive a stable ID for a new room.
     *
     * @param User|array{user_id: string} $user1
     * @param User|array{user_id: string} $user2
     */
    public function getRoomID($user1, $user2): string
    {
        $firstId = $user1['user_id'];
        $secondId = $user2['user_id'];

        return (new RoomsManager())->findRoomIdBetween($firstId, $secondId)
            ?? $this->newRoomId($firstId, $secondId);
    }

    private function newRoomId(string $firstId, string $secondId): string
    {
        return hash('sha256', min($firstId, $secondId)) . hash('sha256', max($firstId, $secondId));
    }

    /**
     * Open a room, reusing an existing one if another request opened it first.
     *
     * @param User|array{user_id: string, name: string} $user1 The current user.
     * @param User|array{user_id: string, name: string} $user2 The conversation partner.
     */
    public function createRoom($user1, $user2): string
    {
        $firstId = $user1['user_id'];
        $secondId = $user2['user_id'];

        return DB::transaction(function () use ($user1, $user2, $firstId, $secondId): string {
            // Both participants lock the same user row before checking for an existing room.
            User::query()->where('user_id', min($firstId, $secondId))->lockForUpdate()->firstOrFail();

            $manager = new RoomsManager();
            $roomId = $manager->findRoomIdBetween($firstId, $secondId);

            if ($roomId !== null) {
                return $roomId;
            }

            $roomId = $this->newRoomId($firstId, $secondId);
            $manager->openRoom($roomId, $user1['name'], $user2['name'], $firstId, $secondId);
            self::create(['room_id' => $roomId, 'content' => '', 'created_by' => $firstId]);

            return $roomId;
        }, 3);
    }

    /**
     * Fetch the contents of the room
     *
     * @param string $roomID
     * @return string
     */
    public function fetchContents($roomID)
    {
        $contents = Room::where('room_id', $roomID)->get()->sortBy('created_at')->toArray();
        $res = array_filter($contents, function ($content) {
            return $content['content'];
        });
        return $res;
    }

    /**
     * Add content to the room
     *
     * @param string $roomID
     * @param string $content
     * @param array<string, string> $user
     * @return void
     */
    public function addContent($roomID, $content, $user)
    {
        $room = new Room();
        $room->room_id = $roomID;
        $room->content = $content;
        $room->created_by = $user['user_id'];

        $manager = new RoomsManager();
        $manager->updateRoom($room->room_id);

        $room->save();
    }

    /**
     * Delete messages in the user's rooms, including rooms opened under an old email address.
     *
     * @param User|array{user_id: string} $user
     */
    public function deleteContentsByUser($user): void
    {
        $rooms = (new RoomsManager())->roomsForUser($user['user_id'])->select('room_id');
        self::whereIn('room_id', $rooms)->delete();
    }
}
