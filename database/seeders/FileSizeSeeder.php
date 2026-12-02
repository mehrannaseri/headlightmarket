<?php

namespace Database\Seeders;

use App\Models\FileSize;
use Illuminate\Database\Seeder;

class FileSizeSeeder extends Seeder
{
    /**
     * Image sizes offered when uploading files in the panel.
     */
    public function run(): void
    {
        $sizes = [
            ['name' => 'دسته بندی', 'width' => 128, 'height' => 128],
            ['name' => 'اسلایدر', 'width' => 1920, 'height' => 580],
            ['name' => 'محصول بزرگ', 'width' => 800, 'height' => 800],
            ['name' => 'محصول', 'width' => 400, 'height' => 400],
            ['name' => 'بلاگ', 'width' => 800, 'height' => 400],
            ['name' => 'عکس صفحه دسته بندی', 'width' => 1181, 'height' => 280],
        ];

        foreach ($sizes as $size){
            FileSize::firstOrCreate(['name' => $size['name']], $size);
        }
    }
}
