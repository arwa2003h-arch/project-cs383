<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // php artisan db:seed  runs all the seeders of notification-service
    public function run(): void
    {
        $this->call([
            NotificationSeeder::class,
        ]);
    }
}
