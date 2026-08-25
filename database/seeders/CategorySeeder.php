<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Web Development' => 'Web applications, websites, dashboards, portals, and online tools.',
            'UI/UX Design' => 'Interface, interaction, wireframe, prototype, and usability work.',
            'Graphic Design' => 'Branding, posters, social media graphics, and visual design.',
            'Mobile App' => 'Android, iOS, or cross-platform application projects.',
            'Student Project' => 'School projects, capstones, research prototypes, and classroom outputs.',
            'Portfolio' => 'Personal portfolios, resumes, and showcase websites.',
            'Game Development' => 'Web, mobile, desktop, and prototype games.',
            'Creative Project' => 'Other creative or experimental work.',
        ];

        foreach ($categories as $name => $description) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description, 'is_active' => true],
            );
        }
    }
}
