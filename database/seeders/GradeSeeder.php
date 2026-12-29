<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        $grades = [
            ['primary', 1],
            ['primary', 2],
            ['primary', 3],
            ['primary', 4],
            ['primary', 5],
            ['primary', 6],
            ['preparatory', 1],
            ['preparatory', 2],
            ['preparatory', 3],
            ['secondary', 1],
            ['secondary', 2],
            ['secondary', 3],
        ];

        foreach ($grades as [$level, $number]) {
            Grade::firstOrCreate(
                ['level' => $level, 'number' => $number],
            );
        }
    }
}
