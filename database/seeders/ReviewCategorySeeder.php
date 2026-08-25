<?php

namespace Database\Seeders;

use App\Models\ReviewCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ReviewCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['UI / Visual Design', 20, 'Layout, typography, spacing, colors, consistency'],
            ['UX / Usability', 20, 'Ease of use, navigation, clarity, and task flow'],
            ['Functionality', 20, 'Whether features work as intended'],
            ['Performance', 10, 'Loading, responsiveness, and perceived speed'],
            ['Accessibility', 10, 'Contrast, keyboard focus, alternatives, and readability'],
            ['Mobile / Responsive', 10, 'Behaviour across phone and tablet sizes'],
            ['Originality / Presentation', 10, 'Distinctiveness and overall presentation'],
        ];

        foreach ($categories as $position => [$name, $weight, $description]) {
            ReviewCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'default_weight' => $weight,
                    'is_active' => true,
                    'sort_order' => $position + 1,
                ],
            );
        }
    }
}
