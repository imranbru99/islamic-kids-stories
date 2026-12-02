<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ChildSeerah::query()->updateOrCreate(
            ['story_title' => 'Story 1'],
            [
                'story_title' => 'Story 1',
                'age_band' => '4to6',
                'moral_line' => 'Moral 1',
                'told_on' => '2026-12-02',
                'told' => true,
                'teller' => 'Teller 1',
                'script' => 'Notes for script on record 1.'
            ]
        );
        \App\Models\ChildSeerah::query()->updateOrCreate(
            ['story_title' => 'Story 2'],
            [
                'story_title' => 'Story 2',
                'age_band' => '7to9',
                'moral_line' => 'Moral 2',
                'told_on' => '2026-12-03',
                'told' => false,
                'teller' => 'Teller 2',
                'script' => 'Notes for script on record 2.'
            ]
        );
        \App\Models\ChildSeerah::query()->updateOrCreate(
            ['story_title' => 'Story 3'],
            [
                'story_title' => 'Story 3',
                'age_band' => '10to12',
                'moral_line' => 'Moral 3',
                'told_on' => '2026-12-04',
                'told' => true,
                'teller' => 'Teller 3',
                'script' => 'Notes for script on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Littledeen Masjid',
                'reach' => 'desk1@islamic-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Littledeen Masjid',
                'reach' => 'desk2@islamic-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Littledeen Masjid',
                'reach' => 'desk3@islamic-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
