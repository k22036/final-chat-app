<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Room;
use App\Models\RoomsManager;


class ChatController extends Controller
{
    public function chat(Request $request)
    {
        return $this->showConversation($request);
    }

    public function addContent(Request $request)
    {
        if (!$request->has(['room_id', 'content'])) {
            return view('pages.error');
        }

        $validated = $request->validate(['room_id' => 'required|string', 'content' => 'nullable|string']);

        return $this->showConversation($request, $validated['content']);
    }

    private function showConversation(Request $request, ?string $content = null)
    {
        if (!$request->has('target')) {
            return view('pages.error');
        }

        $validated = $request->validate(['target' => 'required|string', 'room_id' => 'nullable|string']);
        $user = (new User())->fetchUser($validated['target']);
        $me = $request->user();
        $room = new Room();
        $roomsManager = new RoomsManager();
        $selectedRoomId = $validated['room_id'] ?? null;
        $roomId = $roomsManager->findRoomIdBetween($me->user_id, $user['user_id'], $selectedRoomId);

        if ($roomId === null) {
            if ($selectedRoomId !== null) {
                return view('pages.error');
            }

            $roomId = $room->createRoom($me, $user);
        }

        if (!empty($content)) {
            $room->addContent($roomId, $content, $me);
        }

        return view('pages.chat', [
            'user' => $user,
            'room_id' => $roomId,
            'contents' => $room->fetchContents($roomId),
            'rooms' => $roomsManager->fetchRoomsByUser($me),
        ]);
    }
}
