<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Seed the projects from the original HTML/CSS portfolio.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'WashEase',
                'description' => 'A web-based laundry pickup and delivery management system designed to help small laundry businesses manage customer bookings and orders.',
                'category' => 'Web Application',
                'project_url' => 'https://github.com/megan-hub-arc/washease',
                'technologies' => 'Laravel, PHP, MySQL, Next.js',
                'image_url' => '/images/washease.png',
            ],
            [
                'title' => 'Personal Portfolio',
                'description' => 'A personal website showcasing my background, skills, projects, and experiences as an Information Systems student.',
                'category' => 'Website',
                'project_url' => 'https://github.com/megan-hub-arc/Portfolio_Project',
                'technologies' => 'HTML, CSS',
                'image_url' => '/images/portfolio.png',
            ],
            [
                'title' => 'CanteenHub (Prototype)',
                'description' => 'A proposed campus canteen finder that helps students discover food stalls, browse menus, and compare available food options around campus.',
                'category' => 'Prototype',
                'project_url' => 'https://megan-hub-arc.github.io/canteenhub/',
                'technologies' => 'HTML, CSS',
                'image_url' => '/images/canteenhub.png',
            ],
        ];

        foreach ($projects as $project) {
            Project::firstOrCreate(['title' => $project['title']], $project);
        }
    }
}
