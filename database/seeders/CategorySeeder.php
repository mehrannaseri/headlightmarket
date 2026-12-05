<?php

namespace Database\Seeders;

use App\Libraries\Helper;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Starter top-level categories (the part types of the vehicle finder).
     * Categories that already exist (by title) are left untouched.
     */
    public function run(): void
    {
        $categories = ['چراغ جلو', 'چراغ عقب', 'کاسه چراغ', 'طلق چراغ', 'چراغ مه‌شکن', 'لامپ LED', 'لامپ زنون', 'دیلایت'];

        foreach ($categories as $title) {
            if (Category::withTrashed()->where('title', $title)->exists())
                continue;

            $category = Category::create([
                'title' => $title,
                'coding' => Helper::coding(null),
                'in_menu' => 1,
                'in_finder' => 1,
                'online_pay' => 1,
            ]);
            // url: /products/چراغ-جلو ; title and description come from the SEO defaults
            $category->metaTag()->create(['flag' => str_replace([' ', "\u{200C}"], '-', $title)]);
        }

        cache()->forget('menu_cached');
    }
}
