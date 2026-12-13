<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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

    /**
     * Fetch the user's rooms with the latest message content, if available.
     *
     * @param User|array{user_id: string, email: string} $user
     * @return array<int, \stdClass>
     */
    public function fetchRoomsByUser($user)
    {
        $target = hash('sha256', $user['user_id'] . $user['email']);
        $latestMessage = DB::table('rooms as latest_messages')
            ->select('latest_messages.content')
            ->whereColumn('latest_messages.room_id', 'roomsManager.room_id')
            ->where('latest_messages.content', '!=', '')
            ->orderByDesc('latest_messages.created_at')
            ->orderByDesc('latest_messages.id')
            ->limit(1);

        return DB::table('roomsManager')
            ->select('roomsManager.*')
            ->selectSub($latestMessage, 'last_message')
            ->where(function ($query) use ($target) {
                $query->where('room_id', 'like', $target . '%')
                    ->orWhere('room_id', 'like', '%' . $target);
            })
            ->orderByDesc('last_updated')
            ->get()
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
        DB::table('roomsManager')
            ->where('user_id1', $userID)
            ->orWhere('user_id2', $userID)
            ->delete();
    }
}
