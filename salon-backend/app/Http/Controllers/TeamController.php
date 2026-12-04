<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TeamController extends Controller
{
    public function getFeaturedTeam()
    {
        $cacheKey = 'featured_team';
        $cacheTime = 60; // in minutes

        $featuredTeams = Cache::remember($cacheKey, $cacheTime, function () {
            return Team::where('featured', true)->get();
        });

        return response()->json([
            'status' => true,
            'data' => $featuredTeams
        ]);
    }
    public function index()
    {
        return response()->json(Team::all());
    }
    public function show($id)
    {
        $team = Team::with('recentWorks')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $team
        ]);
    }

}
