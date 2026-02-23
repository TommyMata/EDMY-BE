<?php

namespace Database\Factories;

use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tour>
 */
class TourFactory extends Factory
{
    protected $model = Tour::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('+1 month', '+3 months');
        $endDate = (clone $startDate)->modify('+' . rand(3, 14) . ' days');

        return [
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'destination' => $this->faker->city() . ', ' . $this->faker->country(),
            'price' => $this->faker->randomFloat(2, 500, 3000),
            'duration_days' => rand(3, 14),
            'max_capacity' => rand(10, 50),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'itinerary' => [
                'Día 1: Llegada y recepción',
                'Día 2: Visitas turísticas',
                'Día 3: Actividades',
                'Día 4: Excursiones',
                'Día 5: Regreso'
            ],
            'included_services' => [
                'Hospedaje',
                'Desayuno',
                'Transporte'
            ],
            'image_url' => $this->faker->imageUrl(1200, 800),
            'is_active' => true
        ];
    }
}
