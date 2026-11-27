<?php

namespace Database\Factories;

use App\Models\Prompt;
use Illuminate\Database\Eloquent\Factories\Factory;

class PromptFactory extends Factory
{
    protected $model = Prompt::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'content' => $this->faker->paragraphs(2, true),
            'kategori' => $this->faker->randomElement(['Coding', 'Marketing', 'Writing', 'Bisnis', 'Lainnya']),
            'tags' => [$this->faker->word(), $this->faker->word()],
            'is_favorite' => $this->faker->boolean(20), // 20% kemungkinan menjadi favorite
            'user_id' => 8, // Ganti dengan ID user kamu nanti jika perlu
        ];
    }
}
