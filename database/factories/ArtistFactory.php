<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Artist>
 */
class ArtistFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'bio' => fake()->paragraph(),
            'genre' => fake()->randomElement(['Rock', 'Pop', 'Jazz', 'Hip Hop', 'Electronic', 'Classical']),
            // Use local images from public/images instead of external URLs
            'image' => fake()->randomElement([
                'images/artista_a.png',
                'images/monkey_pop.png', 
                'images/monkey_pop2.png'
            ]),
            'social_links' => fake()->url(),
        ];
    }
}
