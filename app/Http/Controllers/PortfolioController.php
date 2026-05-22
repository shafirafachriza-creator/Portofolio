<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    public function index()
    {
        $about = [
            'bio' => 'Hi there! I am Shafira Nur Fachriza, an Electronic Engineering student passionate about multimedia broadcasting and technology.',
            'contact' => [
                ['icon' => '✉', 'value' => 'shafira@email.com'],
                ['icon' => '📍', 'value' => 'Surabaya, Indonesia'],
                ['icon' => '📞', 'value' => '+62 812-3456-7890'],
            ],
        ];

        $education = [
            ['year' => '2024 – Now',  'title' => 'Electronic Engineering', 'subtitle' => 'Polytechnic Institute of Surabaya · Diploma II Multimedia Broadcasting'],
            ['year' => '2021 – 2024', 'title' => 'State Vocational High School 2 Kediri', 'subtitle' => 'Multimedia Major'],
        ];

        $experience = [
            ['year' => '2025', 'title' => 'Coding Extracurricular Teacher', 'subtitle' => 'SD Muhammadiyah 4 Surabaya'],
            ['year' => '2025', 'title' => 'Coding Extracurricular Teacher', 'subtitle' => 'SMP Al Uswah, Surabaya City'],
            ['year' => '2023', 'title' => 'Internship at Radio Andika', 'subtitle' => 'Kediri City · Radio Journalist'],
            ['year' => '2023', 'title' => 'Journalism Organization', 'subtitle' => 'State Vocational High School 2 Kediri'],
        ];

        $projects = [
            ['name' => '3D Hallway',       'description' => 'Interactive 3D environment created using Blender.', 'color' => '#1a1a2e', 'icon' => '🏛️'],
            ['name' => 'Typography Poster', 'description' => 'Creative typographic poster design with bold composition.', 'color' => '#2d1b69', 'icon' => '🖋️'],
            ['name' => '3D Character',      'description' => 'Fully rigged 3D character model built in Blender.', 'color' => '#4a1b8c', 'icon' => '🧍'],
            ['name' => 'Room Interior',     'description' => 'Realistic 3D room interior visualization.', 'color' => '#0f3460', 'icon' => '🛋️'],
            ['name' => 'Galaxy Art',        'description' => 'Digital space illustration with nebulae and stars.', 'color' => '#16213e', 'icon' => '🌌'],
        ];

        return view('portfolio', compact('about', 'education', 'experience', 'projects'));
    }
}