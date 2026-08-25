<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            'strength' => ['Great UX', 'Clean Layout', 'Strong Visual Hierarchy', 'Easy to Navigate', 'Good Typography', 'Strong Branding', 'Good Color Balance', 'Mobile Friendly', 'Fast Feel', 'Clear Call-to-Action', 'Good Functionality', 'Creative Concept', 'Strong Presentation'],
            'suggestion' => ['Needs Polish', 'Color Scheme Off', 'Typography Needs Work', 'Spacing Inconsistent', 'Missing Validation', 'Weak Error Messages', 'Feature Unclear'],
            'warning' => ['Confusing Navigation', 'Too Much Going On', 'Mobile Issue', 'Performance Concern', 'Accessibility Concern'],
        ];

        foreach ($badges as $type => $names) {
            foreach ($names as $name) {
                Badge::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name, 'type' => $type, 'is_active' => true],
                );
            }
        }
    }
}
