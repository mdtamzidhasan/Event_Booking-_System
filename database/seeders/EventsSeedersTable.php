<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventsSeedersTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::create([
            'title' => 'Event 1',
            'description' => 'An evening of classical music performances.',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(10)->addHours(3)
            
        ]);

        Event::create([
            'title' => 'Event 2',
            'description' => 'An evening of classical music performances.',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(10)->addHours(3)
            
        ]);

        Event::create([
            'title' => 'Event 3',
            'description' => 'An evening of classical music performances.',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(10)->addHours(3)
            
        ]);
    }
}