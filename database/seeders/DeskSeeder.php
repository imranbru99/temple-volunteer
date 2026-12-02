<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SevaShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 1'],
            [
                'volunteer' => 'Volunteer 1',
                'shift_on' => '2026-12-02',
                'duty' => 'darshan',
                'temple_name' => 'Temple 1',
                'confirmed' => true,
                'hours' => 3,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SevaShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 2'],
            [
                'volunteer' => 'Volunteer 2',
                'shift_on' => '2026-12-03',
                'duty' => 'kitchen',
                'temple_name' => 'Temple 2',
                'confirmed' => false,
                'hours' => 7,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SevaShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 3'],
            [
                'volunteer' => 'Volunteer 3',
                'shift_on' => '2026-12-04',
                'duty' => 'shoes',
                'temple_name' => 'Temple 3',
                'confirmed' => true,
                'hours' => 11,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Sevamandir Temple',
                'reach' => 'desk1@temple-volunteer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Sevamandir Temple',
                'reach' => 'desk2@temple-volunteer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Sevamandir Temple',
                'reach' => 'desk3@temple-volunteer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
