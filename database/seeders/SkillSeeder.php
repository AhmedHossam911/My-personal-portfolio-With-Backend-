<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run()
    {
        $technicalSkills = [
            ['name' => 'PHP', 'icon' => '🐘', 'proficiency' => 90],
            ['name' => 'Laravel', 'icon' => '📐', 'proficiency' => 85],
            ['name' => 'SQL', 'icon' => '🗄️', 'proficiency' => 80],
            ['name' => 'Python', 'icon' => '🐍', 'proficiency' => 70],
            ['name' => 'GitHub', 'icon' => '🐙', 'proficiency' => 85],
            ['name' => 'REST APIs', 'icon' => '🌐', 'proficiency' => 90],
            ['name' => 'HTML & CSS', 'icon' => '🎨', 'proficiency' => 85],
            ['name' => 'Photoshop', 'icon' => '🖼️', 'proficiency' => 60],
            ['name' => 'MS Office', 'icon' => '📊', 'proficiency' => 95],
        ];

        foreach ($technicalSkills as $index => $skill) {
            Skill::create([
                'name' => $skill['name'],
                'category' => 'technical',
                'icon' => $skill['icon'],
                'proficiency' => $skill['proficiency'],
                'order' => $index,
                'is_visible' => true,
            ]);
        }

        $softSkills = [
            'Communication Skills',
            'Public Speaking',
            'Team Leadership',
            'Problem Solving',
            'Time Management',
            'Event Planning',
        ];

        foreach ($softSkills as $index => $skillName) {
            Skill::create([
                'name' => $skillName,
                'category' => 'soft',
                'icon' => '⭐', // Default icon for soft skills
                'proficiency' => 0,
                'order' => $index,
                'is_visible' => true,
            ]);
        }
    }
}
