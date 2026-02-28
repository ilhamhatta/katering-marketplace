<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\CategoryTableSeeder;

use Database\Seeders\MenusTableSeeder;
use Database\Seeders\TagsTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Database\Seeder;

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
            MenusTableSeeder::class,
        ]);
    }
}
