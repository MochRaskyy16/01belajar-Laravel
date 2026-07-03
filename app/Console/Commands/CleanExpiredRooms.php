<?php

namespace App\Console\Commands;

use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('rooms:clean-expired')]
#[Description('Delete expired rooms and all associated data')]
class CleanExpiredRooms extends Command
{
    public function handle()
    {
        $count = Room::where('expired_at', '<=', Carbon::now())->delete();

        $this->info("Deleted {$count} expired room(s).");
    }
}
