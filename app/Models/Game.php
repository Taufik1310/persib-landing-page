<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'league_id',
        'home_team_id',
        'away_team_id',
        'match_datetime',
        'stadium',
        'home_score',
        'away_score',
        'status'
    ];

    protected $casts = [
        'match_datetime' => 'datetime'
    ];

    // Relasi dengan league
    public function league()
    {
        return $this->belongsTo(League::class);
    }

    // Relasi dengan home team
    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    // Relasi dengan away team
    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    // Scope untuk pertandingan mendatang
    public function scopeUpcoming($query)
    {
        return $query->where('match_datetime', '>', now())
            ->where('status', 'scheduled')
            ->orderBy('match_datetime', 'asc');
    }

    // Accessor untuk format tanggal
    public function getFormattedDateAttribute()
    {
        return $this->match_datetime->format('d M Y H:i');
    }
}
