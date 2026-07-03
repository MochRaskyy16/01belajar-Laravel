<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomUser;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Stevebauman\Purify\Facades\Purify;

class MessageController extends Controller
{
    public function index(Request $request, string $code): JsonResponse
    {
        $room = Room::where('code', $code)->firstOrFail();

        $messages = $room->messages()
            ->with('user')
            ->oldest()
            ->get()
            ->map(fn ($msg) => [
                'id' => $msg->id,
                'message' => $msg->message,
                'time' => $msg->created_at->format('H:i'),
                'user_id' => $msg->user_id,
                'user_name' => $msg->user->name ?? 'Unknown',
                'is_system' => str_contains($msg->message, 'joined the room') || str_contains($msg->message, 'left the room'),
            ]);

        return response()->json($messages);
    }

    public function store(Request $request, string $code): JsonResponse
    {
        $room = Room::where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $name = $request->session()->get('room_user_name');
        if (!$name) {
            return response()->json(['error' => 'Not authenticated.'], 401);
        }

        $roomUser = RoomUser::where('room_id', $room->id)
            ->where('name', $name)
            ->firstOrFail();

        $rateKey = "message:{$room->id}:{$roomUser->id}";
        if (RateLimiter::tooManyAttempts($rateKey, 1)) {
            return response()->json(['error' => 'Too many messages. Wait a moment.'], 429);
        }
        RateLimiter::hit($rateKey, 1);

        $message = $room->messages()->create([
            'user_id' => $roomUser->id,
            'message' => Purify::clean($validated['message']),
        ]);

        $roomUser->update(['last_seen' => Carbon::now()]);

        return response()->json([
            'id' => $message->id,
            'message' => $message->message,
            'time' => $message->created_at->format('H:i'),
            'user_id' => $message->user_id,
            'user_name' => $roomUser->name,
        ]);
    }
}
