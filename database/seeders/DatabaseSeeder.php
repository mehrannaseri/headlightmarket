<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Every seeder is safe to re-run: existing rows are kept, not duplicated.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            ProvinceSeeder::class,
            FileSizeSeeder::class,
            VehicleSeeder::class,
            CategorySeeder::class,
            AdminSeeder::class,
            HomeSectionSeeder::class,
        ]);
    }
}
