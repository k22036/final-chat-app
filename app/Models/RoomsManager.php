<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class RoomsManager extends Model
{
    // use HasFactory;

    /**
     * open a room
     * 
     * @param string $room_id
     */
    public function openRoom($room_id, $name1, $name2, $user_id1, $user_id2)
    {
        DB::table('roomsManager')->insert([
            'room_id' => $room_id,
            'name1' => $name1,
            'name2' => $name2,
            'user_id1' => $user_id1,
            'user_id2' => $user_id2
        ]);
    }

    /**
     * update the room
     *
     * @param string $room_id
     */
    public function updateRoom($room_id)
    {
        DB::table('roomsManager')
            ->where('room_id', $room_id)
            ->update(['last_updated' => now()]);
    }

    public function roomsForUser(string $userId): Builder
    {
        return DB::table('roomsManager')
            ->where(function (Builder $query) use ($userId) {
                $query->where('user_id1', $userId)->orWhere('user_id2', $userId);
            });
    }

    public function findRoomIdBetween(string $firstUserId, string $secondUserId, ?string $roomId = null): ?string
    {
        return DB::table('roomsManager')
            ->where(function (Builder $query) use ($firstUserId, $secondUserId) {
                $query->where(['user_id1' => $firstUserId, 'user_id2' => $secondUserId])
                    ->orWhere(['user_id1' => $secondUserId, 'user_id2' => $firstUserId]);
            })
            ->when($roomId !== null, fn (Builder $query) => $query->where('room_id', $roomId))
            ->orderByDesc('last_updated')
            ->orderByDesc('id')
            ->value('room_id');
    }

    /**
     * Fetch the user's rooms with partner details and the latest message content, if available.
     *
     * @param User|array{user_id: string} $user
     * @return array<int, \stdClass>
     */
    public function fetchRoomsByUser($user)
    {
        $userId = $user['user_id'];
        $latestMessage = DB::table('rooms as latest_messages')
            ->select('latest_messages.content')
            ->whereColumn('latest_messages.room_id', 'roomsManager.room_id')
            ->where('latest_messages.content', '!=', '')
            ->orderByDesc('latest_messages.created_at')
            ->orderByDesc('latest_messages.id')
            ->limit(1);

        return $this->roomsForUser($userId)
            ->leftJoin('users as first_user', 'first_user.user_id', '=', 'roomsManager.user_id1')
            ->leftJoin('users as second_user', 'second_user.user_id', '=', 'roomsManager.user_id2')
            ->select('roomsManager.*', 'first_user.name as current_name1', 'second_user.name as current_name2')
            ->selectSub($latestMessage, 'last_message')
            ->orderByDesc('last_updated')
            ->get()
            ->map(function (\stdClass $room) use ($userId): \stdClass {
                $viewerIsFirst = $room->user_id1 === $userId;
                $room->partner_id = $viewerIsFirst ? $room->user_id2 : $room->user_id1;
                $room->partner_name = $viewerIsFirst
                    ? ($room->current_name2 ?? $room->name2)
                    : ($room->current_name1 ?? $room->name1);

                return $room;
            })
            ->toArray();
    }

    /**
     * delete rooms by userID
     * 
     * @param string $userID
     * return void
     */
    public function deleteRoomsByUserID($userID)
    {
        $this->roomsForUser($userID)->delete();
    }
}
