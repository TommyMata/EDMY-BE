<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Clear existing tours to avoid duplicates
        Tour::truncate();

        // Create admin user with password
        User::firstOrCreate(
            ['email' => 'admin@travelagency.com'],
            [
                'name' => 'Admin Agency',
                'password' => Hash::make('password123'),
                'email_verified_at' => now()
            ]
        );

        // Agua Blanca Adventures - Costa Rica Rafting & Kayaking Tours
        Tour::create([
            'name' => 'Family Rafting – Savegre River',
            'description' => 'The Savegre River is considered one of the cleanest rivers in Central America and offers the perfect balance between adventure, nature, and fun. Perfect for families, first-time rafters, children, couples, and anyone looking for a safe yet exciting experience.',
            'destination' => 'Manuel Antonio / Quepos, Costa Rica',
            'price' => 89.00,
            'duration_days' => 1,
            'max_capacity' => 30,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(5),
            'itinerary' => [
                'Morning: Pick-up from Manuel Antonio / Quepos',
                'Mid-morning: Safety briefing and class II-III rapid navigation',
                'Midday: Crystal-clear tributary visit and guided waterfall hike',
                'Afternoon: Riverside burrito bar lunch by the river',
                'Evening: Return to Manuel Antonio / Quepos'
            ],
            'included_services' => [
                'Round-trip transportation from Manuel Antonio & Quepos',
                'Professional, certified river guides',
                'Complete rafting equipment (helmet, life jacket, paddle)',
                'Safety briefing',
                'Snacks',
                'Guided walk to hidden waterfall',
                'Full River Lunch (riverside burrito bar)',
                'Fresh fruit & natural beverages'
            ],
            'image_url' => '/river-adventure.jpeg',
            'is_active' => true
        ]);

        Tour::create([
            'name' => 'Whitewater Adventure – Naranjo River (Chorro Section)',
            'description' => 'The Chorro Section of the Naranjo River is one of the most exciting, intense, and technical rafting runs in Costa Rica. This section is only navigable during the dry season. Features a narrow canyon with continuous rapids and fast-moving water. Delivers an unforgettable whitewater experience with big waves, steep drops, and dynamic rapids.',
            'destination' => 'Manuel Antonio / Quepos, Costa Rica',
            'price' => 85.00,
            'duration_days' => 1,
            'max_capacity' => 20,
            'start_date' => now()->addDays(8),
            'end_date' => now()->addDays(8),
            'itinerary' => [
                'Morning: Pick-up from Manuel Antonio / Quepos',
                'Mid-morning: Safety briefing and Class III-IV+ rapid navigation',
                'Peak experience: Narrow canyon with continuous rapids and technical maneuvers',
                'Afternoon: Optional cliff jump into deep natural river pool (weather permitting)',
                'Evening: Return to Manuel Antonio / Quepos with River Snack'
            ],
            'included_services' => [
                'Round-trip transportation from Manuel Antonio & Quepos',
                'Professional, certified rafting guides',
                'Complete rafting safety equipment (helmet, life jacket, paddle)',
                'Safety briefing',
                'River snack & hydration',
                'Optional cliff jump activity'
            ],
            'image_url' => '/whitewater-extreme.jpeg',
            'is_active' => true
        ]);

        Tour::create([
            'name' => 'Whitewater Rafting Adventure – Naranjo River (Classic Section)',
            'description' => 'The Classic Section of the Naranjo River is one of the most popular and exciting rafting trips in Costa Rica\'s Central Pacific region. Runs during the rainy season when upstream rainfall creates perfect water flow. Features continuous Class III and IV rapids with technical lines and dynamic sections.',
            'destination' => 'Manuel Antonio / Quepos, Costa Rica',
            'price' => 85.00,
            'duration_days' => 1,
            'max_capacity' => 25,
            'start_date' => now()->addDays(12),
            'end_date' => now()->addDays(12),
            'itinerary' => [
                'Morning: Pick-up from Manuel Antonio / Quepos',
                'Mid-morning: Safety briefing and river orientation',
                'Main event: Continuous Class III-IV rapids navigation',
                'Peak adventure: Technical lines and fast-moving water sections',
                'Afternoon: River Snack break and scenic tropical scenery',
                'Evening: Return to Manuel Antonio / Quepos'
            ],
            'included_services' => [
                'Round-trip transportation from Manuel Antonio & Quepos',
                'Professional certified river guides',
                'Complete rafting safety equipment (helmet, life jacket, paddle)',
                'Safety briefing',
                'River snack & hydration'
            ],
            'image_url' => '/whitewater-classic.jpeg',
            'is_active' => true
        ]);

        Tour::create([
            'name' => 'Whitewater Kayaking – Costa Rica',
            'description' => 'Fully customized whitewater kayaking tours designed for paddlers of all levels from first-time kayakers to expert paddlers. Choose your experience level and we create the perfect plan. We operate on Costa Rica\'s best rivers including commercial classics and exclusive sections rarely paddled by visitors.',
            'destination' => 'Manuel Antonio / Quepos, Costa Rica',
            'price' => 95.00,
            'duration_days' => 1,
            'max_capacity' => 16,
            'start_date' => now()->addDays(15),
            'end_date' => now()->addDays(15),
            'itinerary' => [
                'Morning: Pick-up and kayak selection based on skill level',
                'Morning session: Safety briefing and fundamentals instruction',
                'Mid-day: Navigation of selected river section (Beginner, Intermediate, Advanced, or Expert)',
                'Afternoon: Continued paddling with on-river coaching',
                'Late afternoon: Return to starting point'
            ],
            'included_services' => [
                'Professional certified kayak guides',
                'Full kayaking safety equipment rental (kayak, paddle, helmet, life jacket, spray skirt, throw bag)',
                'Round-trip transportation',
                'Complete logistics & trip planning',
                'Safety briefing & on-river coaching'
            ],
            'image_url' => '/kayak-adventure.jpeg',
            'is_active' => true
        ]);
    }
}

