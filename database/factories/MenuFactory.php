<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Menu>
 */
class MenuFactory extends Factory
{
    public function definition(): array
    {
        static $images = null;

        if ($images === null) {
            $files = File::files(storage_path('app/public/menus'));
            $images = collect($files)
                ->map(fn($file) => $file->getFilename())
                ->toArray();
        }

        return [
            'user_id' => User::inRandomOrder()->value('id'),
            'category_id' => Category::inRandomOrder()->value('id'),
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(10000, 50000),
            'image_url' => 'menus/' . $images[array_rand($images)],
            'slug' => Str::uuid(), // jauh lebih cepat dari slug custom kamu
            'is_available' => fake()->boolean(),
        ];
    }
}
