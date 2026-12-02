<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\PujaBell::query()->updateOrCreate(
            ['puja_name' => 'Puja 1'],
            [
                'puja_name' => 'Puja 1',
                'next_on' => '2026-12-02 07:30',
                'deity' => 'Deity 1',
                'lamp_person' => 'Who lights the lamp 1',
                'weekly' => true,
                'home_name' => 'Home 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\PujaBell::query()->updateOrCreate(
            ['puja_name' => 'Puja 2'],
            [
                'puja_name' => 'Puja 2',
                'next_on' => '2026-12-03 08:30',
                'deity' => 'Deity 2',
                'lamp_person' => 'Who lights the lamp 2',
                'weekly' => false,
                'home_name' => 'Home 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\PujaBell::query()->updateOrCreate(
            ['puja_name' => 'Puja 3'],
            [
                'puja_name' => 'Puja 3',
                'next_on' => '2026-12-04 09:30',
                'deity' => 'Deity 3',
                'lamp_person' => 'Who lights the lamp 3',
                'weekly' => true,
                'home_name' => 'Home 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Pujabell Temple',
                'reach' => 'desk1@puja-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Pujabell Temple',
                'reach' => 'desk2@puja-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Pujabell Temple',
                'reach' => 'desk3@puja-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
