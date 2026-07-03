<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomUser extends Model
{
    protected $fillable = ['room_id', 'name', 'last_seen', 'typing_at'];

    protected function casts(): array
    {
        return [
            'last_seen' => 'datetime',
            'typing_at' => 'datetime',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function scopeOnline(Builder $query): void
    {
        $query->where('last_seen', '>=', Carbon::now()->subSeconds(30));
    }

    public function scopeTyping(Builder $query): void
    {
        $query->where('typing_at', '>=', Carbon::now()->subSeconds(3));
    }
}
