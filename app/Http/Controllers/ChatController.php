<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomUser;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Stevebauman\Purify\Facades\Purify;

class ChatController extends Controller
{
    public function online(string $code): JsonResponse
    {
        $room = Room::where('code', $code)->firstOrFail();

        $count = $room->roomUsers()
            ->online()
            ->count();

        return response()->json(['online' => $count]);
    }

    public function typingStore(Request $request, string $code): JsonResponse
    {
        $room = Room::where('code', $code)->firstOrFail();

        $name = $request->session()->get('room_user_name');
        if (!$name) {
            return response()->json(['error' => 'Not authenticated.'], 401);
        }

        $roomUser = RoomUser::where('room_id', $room->id)
            ->where('name', $name)
            ->firstOrFail();

        $roomUser->update([
            'typing_at' => Carbon::now(),
            'last_seen' => Carbon::now(),
        ]);

        return response()->json(['ok' => true]);
    }

    public function typingStatus(string $code): JsonResponse
    {
        $room = Room::where('code', $code)->firstOrFail();

        $typingUsers = $room->roomUsers()
            ->typing()
            ->pluck('name');

        return response()->json(['typing' => $typingUsers]);
    }

    public function join(Request $request, string $code): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:30',
        ]);

        $request->session()->put('room_user_name', Purify::clean($validated['name']));

        return redirect()->route('room.show', $code);
    }

    public function leave(Request $request, string $code): RedirectResponse
    {
        $room = Room::where('code', $code)->firstOrFail();

        $name = $request->session()->get('room_user_name');
        if ($name) {
            $roomUser = RoomUser::where('room_id', $room->id)
                ->where('name', $name)
                ->first();

            if ($roomUser) {
                $room->messages()->create([
                    'user_id' => $roomUser->id,
                    'message' => "{$roomUser->name} left the room",
                ]);

                $roomUser->delete();
            }
        }

        $request->session()->forget('room_user_name');

        return redirect('/');
    }
}
