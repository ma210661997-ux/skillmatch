<?php

namespace Database\Seeders;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            'PHP', 'Laravel', 'JavaScript', 'HTML5', 'CSS3', 'Bootstrap', 'MySQL',
            'Git', 'React', 'Node.js', 'Python', 'Java', 'SQL', 'Scrum',
            'Inglés', 'Trabajo en equipo', 'Comunicación', 'Docker',
        ];

        foreach ($skills as $name) {
            Skill::firstOrCreate(['name' => $name]);
        }

        User::firstOrCreate(
            ['email' => 'admin@skillmatch.test'],
            ['name' => 'Administrador', 'password' => 'password', 'role' => 'admin']
        );
    }
}