<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Devotion::query()->updateOrCreate(
            ['devotion_title' => 'Title 1'],
            [
                'devotion_title' => 'Title 1',
                'sat_on' => '2026-12-02',
                'reading_ref' => 'Reading 1',
                'wrote_prayer' => true,
                'minutes' => 3,
                'season_tone' => 'advent',
                'prayer_text' => 'Notes for prayer on record 1.'
            ]
        );
        \App\Models\Devotion::query()->updateOrCreate(
            ['devotion_title' => 'Title 2'],
            [
                'devotion_title' => 'Title 2',
                'sat_on' => '2026-12-03',
                'reading_ref' => 'Reading 2',
                'wrote_prayer' => false,
                'minutes' => 7,
                'season_tone' => 'lent',
                'prayer_text' => 'Notes for prayer on record 2.'
            ]
        );
        \App\Models\Devotion::query()->updateOrCreate(
            ['devotion_title' => 'Title 3'],
            [
                'devotion_title' => 'Title 3',
                'sat_on' => '2026-12-04',
                'reading_ref' => 'Reading 3',
                'wrote_prayer' => true,
                'minutes' => 11,
                'season_tone' => 'ordinary',
                'prayer_text' => 'Notes for prayer on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Morningmercy Ministry',
                'reach' => 'desk1@christian-devotional.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Morningmercy Ministry',
                'reach' => 'desk2@christian-devotional.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Morningmercy Ministry',
                'reach' => 'desk3@christian-devotional.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
