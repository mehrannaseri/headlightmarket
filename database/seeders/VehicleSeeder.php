<?php

namespace Database\Seeders;

use App\Models\CarBrand;
use App\Models\PartType;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Starter list of car brands/models and part types for the vehicle finder.
     * Existing rows are left untouched, so edits made in the panel survive a re-run.
     */
    public function run(): void
    {
        $vehicles = [
            ['ایران‌خودرو', 'Iran Khodro', ['پژو 206', 'پژو 207', 'پژو 405', 'پژو پارس', 'سمند', 'دنا', 'رانا', 'تارا', 'هایما']],
            ['سایپا', 'Saipa', ['پراید', 'تیبا', 'ساینا', 'کوییک', 'شاهین', 'اطلس']],
            ['کیا', 'Kia', ['سراتو', 'اسپورتیج', 'اپتیما', 'ریو']],
            ['هیوندای', 'Hyundai', ['النترا', 'سوناتا', 'توسان', 'آزرا', 'اکسنت']],
            ['تویوتا', 'Toyota', ['کمری', 'کرولا', 'پرادو', 'یاریس']],
            ['رنو', 'Renault', ['ال90', 'ساندرو', 'مگان', 'کپچر']],
            ['ام‌وی‌ام', 'MVM', ['X22', 'X33', 'MVM 315', 'MVM 110']],
            ['چری', 'Chery', ['تیگو 7', 'تیگو 5', 'آریزو 5']],
            ['جک', 'JAC', ['S5', 'J4', 'S3']],
        ];
        $popular = ['پژو 206', 'پژو 405', 'پراید', 'سمند', 'دنا', 'تیبا', 'پژو پارس', 'ساینا', 'رانا', 'کوییک', 'تارا', 'شاهین'];
        $parts = ['چراغ جلو', 'چراغ عقب', 'کاسه چراغ', 'طلق چراغ', 'چراغ مه‌شکن', 'لامپ LED', 'لامپ زنون', 'دیلایت'];

        foreach ($vehicles as $brandPosition => [$name, $nameEn, $models]) {
            $brand = CarBrand::firstOrCreate(['name' => $name], ['name_en' => $nameEn, 'position' => $brandPosition]);
            foreach ($models as $position => $model) {
                $brand->models()->firstOrCreate(['name' => $model], [
                    'position' => $position,
                    'is_popular' => in_array($model, $popular),
                ]);
            }
        }

        foreach ($parts as $position => $name) {
            PartType::firstOrCreate(['name' => $name], ['position' => $position]);
        }
    }
}
