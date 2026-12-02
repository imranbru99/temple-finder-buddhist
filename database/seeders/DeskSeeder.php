<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ViharaCard::query()->updateOrCreate(
            ['center_name' => 'Center 1'],
            [
                'center_name' => 'Center 1',
                'tradition' => 'theravada',
                'city_name' => 'City 1',
                'checked_on' => '2026-12-02',
                'schedule' => 'Schedule 1',
                'visited' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\ViharaCard::query()->updateOrCreate(
            ['center_name' => 'Center 2'],
            [
                'center_name' => 'Center 2',
                'tradition' => 'zen',
                'city_name' => 'City 2',
                'checked_on' => '2026-12-03',
                'schedule' => 'Schedule 2',
                'visited' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\ViharaCard::query()->updateOrCreate(
            ['center_name' => 'Center 3'],
            [
                'center_name' => 'Center 3',
                'tradition' => 'pure land',
                'city_name' => 'City 3',
                'checked_on' => '2026-12-04',
                'schedule' => 'Schedule 3',
                'visited' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Viharanear Center',
                'reach' => 'desk1@temple-finder-buddhist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Viharanear Center',
                'reach' => 'desk2@temple-finder-buddhist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Viharanear Center',
                'reach' => 'desk3@temple-finder-buddhist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
