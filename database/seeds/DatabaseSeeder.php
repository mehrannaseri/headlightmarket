<?php

use App\Models\Blog;
use App\Models\File;
use App\Models\HomeSection;
use App\Models\HomeSectionContent;
use App\Models\Price;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Morilog\Jalali\Jalalian;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
//         $this->call(UsersTableSeeder::class);
//        factory(\App\Models\User::class, 10)->create();
//        factory(\App\Models\Category::class, 5)->create()->each(function($cat){
//            $cat->products()->saveMany(factory(Product::class, 10))->create()->each(function($product){
//                $product->files()->saveMany(factory(File::class, 3))->create();
//                $product->prices()->saveMany(factory(Price::class, 2))->create();
//            });
//        });
//        factory(\App\Models\Banner::class, 14)->create();

        $home_section = HomeSection::create([
            'title' => 'مقالات اخیر',
            'position' => 2
        ]);

        $blogs = Blog::with('active_comments', 'file', 'metaTag')
            ->orderByDesc('publication_at')->limit(3)->get();

        if(! is_null($blogs)){
            $blogs->each(function($blog) use ($home_section){
//                dd($home_section->contents());
                HomeSectionContent::create([
                    'home_section_id' => $home_section->id,
                    'content_id' => $blog->id,
                    'content_type' => get_class($blog)
                ]);
            });

        }
    }
}
