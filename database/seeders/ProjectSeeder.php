<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Project;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Project::create([
            'title' => 'E-Commerce Platform',
            'description' => 'A robust online shopping platform featuring dynamic product catalogs, a persistent shopping cart, and mock payment gateway integration.',
            'image_url' => null,
            'tech_stack' => 'Laravel, PHP, MySQL, JavaScript, CSS',
            'project_url' => 'https://example.com/ecommerce',
            'github_url' => 'https://github.com/example/ecommerce',
            'order' => 1
        ]);

        Project::create([
            'title' => 'Task Management System',
            'description' => 'A collaborative kanban-style project manager where teams can assign tasks, set deadlines, and track real-time progress.',
            'image_url' => null,
            'tech_stack' => 'Laravel, SQLite, Alpine.js, Tailwind',
            'project_url' => 'https://example.com/tasks',
            'github_url' => 'https://github.com/example/tasks',
            'order' => 2
        ]);

        Project::create([
            'title' => 'Portfolio Developer Template',
            'description' => 'A beautiful glassmorphic developer portfolio showing skills, timelines, and projects with a dynamic message board dashboard.',
            'image_url' => null,
            'tech_stack' => 'Laravel 8, PHP 8.0, Vanilla CSS, JS',
            'project_url' => 'https://example.com/portfolio',
            'github_url' => 'https://github.com/example/portfolio',
            'order' => 3
        ]);
    }
}
