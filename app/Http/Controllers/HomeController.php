<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HeroSlide;
use App\Models\Game;
use App\Models\MembershipPlan;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil hero slides aktif dari database
        $heroSlides = HeroSlide::active()->get()->map(function ($slide) {
            return [
                'category' => $slide->category,
                'title' => $slide->title,
                'description' => $slide->description,
                'date' => $slide->date->format('d F Y H:i'),
                'image' => asset($slide->image),
                'link' => $slide->link
            ];
        });

        // Ambil pertandingan mendatang dari database
        $upcomingMatches = Game::with(['league', 'homeTeam', 'awayTeam'])
            ->upcoming()
            ->limit(5)
            ->get()
            ->map(function ($match) {
                return [
                    'league' => $match->league->name,
                    'league_logo' => $match->league->logo,
                    'day' => $match->match_datetime->locale('id')->isoFormat('dddd'),
                    'full_date' => $match->match_datetime->locale('id')->isoFormat('D MMMM Y'),
                    'date_display' => $match->match_datetime->format('d M'),
                    'time' => $match->match_datetime->format('H:i'),
                    'stadium' => $match->stadium,
                    'home_team' => $match->homeTeam->name,
                    'home_team_logo' => $match->homeTeam->logo,
                    'away_team' => $match->awayTeam->name,
                    'away_team_logo' => $match->awayTeam->logo,
                    'match_datetime' => $match->match_datetime->format('Y-m-d H:i:s')
                ];
            });

        // Ambil pertandingan pertama untuk countdown
        $nextMatch = $upcomingMatches->first();

        // Ambil membership plan aktif dari database
        $membershipPlan = MembershipPlan::with('benefits')
            ->where('is_active', true)
            ->first();

        $membership = [
            'title' => $membershipPlan->title,
            'subtitle' => $membershipPlan->subtitle,
            'price' => $membershipPlan->formatted_price,
            'buy_link' => $membershipPlan->buy_link,
            'learn_more_link' => $membershipPlan->learn_more_link,
            'benefits' => $membershipPlan->benefits->pluck('benefit')->toArray()
        ];

        return view('pages.home', compact('heroSlides', 'upcomingMatches', 'nextMatch', 'membership'));
    }
}
