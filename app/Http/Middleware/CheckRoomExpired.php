<?php

namespace App\Http\Middleware;

use App\Models\Room;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoomExpired
{
    public function handle(Request $request, Closure $next): Response
    {
        $code = $request->route('code');
        $room = Room::where('code', $code)->first();

        if (!$room || Carbon::now()->greaterThan($room->expired_at)) {
            return redirect('/')->with('error', 'Room has expired or does not exist.');
        }

        return $next($request);
    }
}
