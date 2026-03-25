<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'city',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // Relasi dengan matches (sebagai home team)
    public function homeMatches()
    {
        return $this->hasMany(Game::class, 'home_team_id');
    }

    // Relasi dengan matches (sebagai away team)
    public function awayMatches()
    {
        return $this->hasMany(Game::class, 'away_team_id');
    }
}
