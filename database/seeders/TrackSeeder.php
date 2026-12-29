<?php

namespace Database\Seeders;

use App\Models\Track;
use Illuminate\Database\Seeder;

class TrackSeeder extends Seeder
{
    public function run(): void
    {
        $tracks = [
            'Medicine and Life Sciences',
            'Engineering and Computer Science',
            'Business',
            'Arts and Humanities',
        ];

        foreach ($tracks as $name) {
            Track::firstOrCreate(['name' => $name]);
        }
    }
}
