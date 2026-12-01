<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // php artisan db:seed  runs all the seeders of order-service
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
            // Mariah adds OrderSeeder::class here
        ]);
    }
}
