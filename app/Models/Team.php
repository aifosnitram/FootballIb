<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    use HasFactory;
    protected $fillable = [
        'team_name',
        'stadium_id',
    ];

    public function stadium(): BelongsTo
    {
        return $this->belongsTo(Stadium::class);
    }

    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    public function localEvents(): HasMany
    {
        return $this->hasMany(Event::class, 'local_team_id');
    }

    public function visitorEvents(): HasMany
    {
        return $this->hasMany(Event::class, 'visitor_team_id');
    }
}
