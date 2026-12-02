<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if(Province::exists())
            return;

        $provinces = file_get_contents(public_path('cities.json'));
        $provinces = json_decode($provinces);
        foreach ($provinces as $pro){
            $province = Province::create([
                'title' => $pro->province
            ]);
            foreach ($pro->cities as $city){
                City::create([
                    'province_id' => $province->id,
                    'title' => $city
                ]);
            }
        }
    }
}
