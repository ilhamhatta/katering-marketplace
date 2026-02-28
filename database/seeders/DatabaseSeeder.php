<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\CategoryTableSeeder;

use Database\Seeders\TagsTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            UsersTableSeeder::class,
            CategoryTableSeeder::class,
            TagsTableSeeder::class,
        ]);

        Menu::factory()
            ->count(50000)
            ->make()
            ->chunk(1000)
            ->each(function ($chunk) {
                Menu::insert($chunk->toArray());
            });
    }
}
