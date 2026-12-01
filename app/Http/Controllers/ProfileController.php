<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = $this->candidate();
        $profile = $user->candidateProfile()->firstOrCreate([]);

        return view('profile.edit', [
            'profile' => $profile,
            'skills' => Skill::orderBy('name')->get(),
            'levels' => $user->skills->pluck('pivot.level', 'id'),
        ]);
    }

    public function update(Request $request)
    {
        $user = $this->candidate();

        $data = $request->validate([
            'headline' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'location' => 'nullable|string|max:255',
            'levels' => 'nullable|array',
            'levels.*' => 'nullable|integer|between:1,5',
        ]);

        $user->candidateProfile()->updateOrCreate([], [
            'headline' => $data['headline'] ?? null,
            'bio' => $data['bio'] ?? null,
            'location' => $data['location'] ?? null,
        ]);

        $validIds = Skill::pluck('id')->all();
        $sync = [];

        foreach (($data['levels'] ?? []) as $skillId => $level) {
            if ($level !== null && in_array((int) $skillId, $validIds)) {
                $sync[(int) $skillId] = ['level' => (int) $level];
            }
        }

        $user->skills()->sync($sync);

        return redirect()->route('profile.edit')->with('status', 'Perfil actualizado.');
    }

    private function candidate()
    {
        $user = auth()->user();
        abort_unless($user->role === 'candidate', 403);

        return $user;
    }
}