<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LanguagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            ['name' => 'Italiano'],
            ['name' => 'Inglese'],
            ['name' => 'Giapponese']
        ];

        foreach ($languages as $language) {
            Language::create([
                'name' => $language['name']
            ]);
        }
    }
}
