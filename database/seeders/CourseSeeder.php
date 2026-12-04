<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::create([
            'title' => 'Охрана труда',
            'type' => 'Курс по охране труда',
            'description' => 'Базовый курс по охране труда.',
        ]);

        Course::create([
            'title' => 'Повышение квалификации разработчика',
            'type' => 'Курс повышения квалификации',
            'description' => 'Современные фреймворки и инструменты.',
        ]);

        Course::create([
            'title' => 'Переподготовка: веб-разработчик',
            'type' => 'Курс переподготовки',
            'description' => 'Полный цикл обучения профессии.',
        ]);
    }
}