<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomUser;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Stevebauman\Purify\Facades\Purify;

class RoomController extends Controller
{
    public function create(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:30',
        ]);

        do {
            $code = strtoupper(Str::random(8));
        } while (Room::where('code', $code)->exists());

        $cleanedName = Purify::clean($validated['name']);

        $room = Room::create([
            'code' => $code,
            'expired_at' => Carbon::now()->addHours(24),
        ]);

        $roomUser = RoomUser::create([
            'room_id' => $room->id,
            'name' => $cleanedName,
            'last_seen' => Carbon::now(),
        ]);

        $room->messages()->create([
            'user_id' => $roomUser->id,
            'message' => "{$roomUser->name} joined the room",
        ]);

        session(['room_user_name' => $cleanedName]);

        return redirect()->route('room.show', $room->code);
    }

    public function show(Request $request, string $code): View|RedirectResponse
    {
        $room = Room::where('code', $code)->firstOrFail();

        if ($room->isExpired()) {
            return redirect('/')->with('error', 'Room has expired.');
        }

        $name = $request->session()->get('room_user_name');

        if (!$name) {
            return view('join', ['room' => $room]);
        }

        $roomUser = RoomUser::where('room_id', $room->id)
            ->where('name', $name)
            ->first();

        if (!$roomUser) {
            $name = $this->ensureUniqueName($room->id, $name);

            $roomUser = RoomUser::create([
                'room_id' => $room->id,
                'name' => $name,
                'last_seen' => Carbon::now(),
            ]);

            $room->messages()->create([
                'user_id' => $roomUser->id,
                'message' => "{$name} joined the room",
            ]);
        }

        $roomUser->update(['last_seen' => Carbon::now()]);

        return view('chat', [
            'room' => $room,
            'roomUser' => $roomUser,
        ]);
    }

    private function ensureUniqueName(int $roomId, string $name): string
    {
        $existing = RoomUser::where('room_id', $roomId)
            ->where('name', $name)
            ->exists();

        if (!$existing) {
            return $name;
        }

        $suffix = 2;
        while (RoomUser::where('room_id', $roomId)
            ->where('name', "{$name} ({$suffix})")
            ->exists()
        ) {
            $suffix++;
        }

        return "{$name} ({$suffix})";
    }
}
