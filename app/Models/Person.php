<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Person extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'date_of_birth',
        'nationality',
    ];

    public function player(): HasOne
    {
        return $this->hasOne(Player::class);
    }

    public function referee(): HasOne
    {
        return $this->hasOne(Referee::class);
    }
}
