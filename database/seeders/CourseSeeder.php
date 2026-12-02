<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'code' => 'CRS001',
                'name' => 'Web Development Fundamentals',
                'description' => 'Pembelajaran dasar pengembangan website menggunakan HTML, CSS, dan JavaScript.',
                'fee' => 450000,
                'quota' => 30,
                'start_date' => '2026-12-10',
                'status' => 'open',
            ],
            [
                'code' => 'CRS002',
                'name' => 'Full Stack Web Development',
                'description' => 'Pembelajaran pengembangan aplikasi web frontend dan backend menggunakan teknologi modern.',
                'fee' => 1250000,
                'quota' => 20,
                'start_date' => '2026-12-15',
                'status' => 'open',
            ],
            [
                'code' => 'CRS003',
                'name' => 'Laravel Web Application',
                'description' => 'Pengembangan aplikasi web menggunakan Laravel, MVC, routing, middleware, dan Eloquent ORM.',
                'fee' => 950000,
                'quota' => 25,
                'start_date' => '2026-12-18',
                'status' => 'open',
            ],
            [
                'code' => 'CRS004',
                'name' => 'React JS Development',
                'description' => 'Mempelajari React, component, hooks, state management, dan pengembangan antarmuka interaktif.',
                'fee' => 850000,
                'quota' => 25,
                'start_date' => '2026-12-20',
                'status' => 'open',
            ],
            [
                'code' => 'CRS005',
                'name' => 'JavaScript Programming',
                'description' => 'Pembelajaran pemrograman JavaScript mulai dari fundamental hingga asynchronous programming.',
                'fee' => 600000,
                'quota' => 30,
                'start_date' => '2026-12-22',
                'status' => 'open',
            ],
            [
                'code' => 'CRS006',
                'name' => 'Python Programming',
                'description' => 'Pembelajaran Python untuk pemrograman dasar, pengolahan data, dan automasi.',
                'fee' => 700000,
                'quota' => 25,
                'start_date' => '2026-12-28',
                'status' => 'open',
            ],
            [
                'code' => 'CRS007',
                'name' => 'Database Management with MySQL',
                'description' => 'Mempelajari desain database relasional, SQL, relasi tabel, query, dan optimasi database.',
                'fee' => 650000,
                'quota' => 20,
                'start_date' => '2027-01-05',
                'status' => 'open',
            ],
            [
                'code' => 'CRS008',
                'name' => 'UI/UX Design Fundamentals',
                'description' => 'Pembelajaran desain antarmuka, user experience, wireframe, prototyping, dan usability.',
                'fee' => 750000,
                'quota' => 25,
                'start_date' => '2027-01-08',
                'status' => 'open',
            ],
            [
                'code' => 'CRS009',
                'name' => 'Graphic Design with Figma',
                'description' => 'Mempelajari desain digital menggunakan Figma, komponen, layout, dan design system.',
                'fee' => 550000,
                'quota' => 30,
                'start_date' => '2026-11-15',
                'status' => 'closed',
            ],
            [
                'code' => 'CRS010',
                'name' => 'Mobile Application Development',
                'description' => 'Pembelajaran dasar pengembangan aplikasi mobile, desain antarmuka, dan integrasi backend.',
                'fee' => 1100000,
                'quota' => 20,
                'start_date' => '2027-01-12',
                'status' => 'open',
            ],
            [
                'code' => 'CRS011',
                'name' => 'Unity Game Development',
                'description' => 'Mempelajari pengembangan game menggunakan Unity, C#, gameplay mechanics, dan UI game.',
                'fee' => 1000000,
                'quota' => 15,
                'start_date' => '2026-11-20',
                'status' => 'closed',
            ],
            [
                'code' => 'CRS012',
                'name' => 'Roblox Game Development',
                'description' => 'Pembelajaran Roblox Studio, scripting Lua, game mechanics, dan pengembangan pengalaman interaktif.',
                'fee' => 500000,
                'quota' => 25,
                'start_date' => '2027-01-15',
                'status' => 'open',
            ],
            [
                'code' => 'CRS013',
                'name' => 'Blender 3D Modeling',
                'description' => 'Pembelajaran pemodelan objek 3D, material, lighting, dan rendering menggunakan Blender.',
                'fee' => 800000,
                'quota' => 15,
                'start_date' => '2027-01-20',
                'status' => 'draft',
            ],
            [
                'code' => 'CRS014',
                'name' => 'Cyber Security Fundamentals',
                'description' => 'Pengenalan keamanan informasi, keamanan aplikasi web, autentikasi, dan praktik keamanan digital.',
                'fee' => 900000,
                'quota' => 20,
                'start_date' => '2027-01-25',
                'status' => 'draft',
            ],
            [
                'code' => 'CRS015',
                'name' => 'Digital Marketing Fundamentals',
                'description' => 'Pembelajaran strategi pemasaran digital, SEO, social media marketing, dan analisis performa.',
                'fee' => 400000,
                'quota' => 35,
                'start_date' => '2026-11-10',
                'status' => 'closed',
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['code' => $course['code']],
                $course
            );
        }
    }
}
