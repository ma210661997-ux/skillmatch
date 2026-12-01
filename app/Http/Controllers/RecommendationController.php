<?php

namespace App\Http\Controllers;

use App\Services\RecommendationService;

class RecommendationController extends Controller
{
    public function index(RecommendationService $service)
    {
        $user = auth()->user();
        abort_unless($user->role === 'candidate', 403);

        $user->load('skills');

        return view('recommendations.index', [
            'offers' => $service->forUser($user),
            'hasSkills' => $user->skills->isNotEmpty(),
        ]);
    }
}