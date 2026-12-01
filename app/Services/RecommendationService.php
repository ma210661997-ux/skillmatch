<?php

namespace App\Services;

use App\Models\JobOffer;
use App\Models\User;
use Illuminate\Support\Collection;

class RecommendationService
{
    /**
     * Devuelve las ofertas activas ordenadas por afinidad con el candidato.
     */
    public function forUser(User $user): Collection
    {
        $levels = $user->skills->pluck('pivot.level', 'id');

        return JobOffer::with(['company', 'skills'])
            ->where('is_active', true)
            ->get()
            ->map(function (JobOffer $offer) use ($levels) {
                $required = $offer->skills;
                $points = 0;
                $matched = collect();
                $missing = collect();

                foreach ($required as $skill) {
                    if ($levels->has($skill->id)) {
                        $points += $levels[$skill->id] / 5;
                        $matched->push($skill);
                    } else {
                        $missing->push($skill);
                    }
                }

                $offer->match_score = $required->count() > 0
                    ? (int) round($points / $required->count() * 100)
                    : 0;
                $offer->matched_skills = $matched;
                $offer->missing_skills = $missing;

                return $offer;
            })
            ->sortByDesc('match_score')
            ->values();
    }
}