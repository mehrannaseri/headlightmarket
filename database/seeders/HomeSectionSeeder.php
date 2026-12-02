<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\HomeSection;
use App\Models\HomeSectionContent;
use Illuminate\Database\Seeder;

class HomeSectionSeeder extends Seeder
{
    /**
     * "Recent articles" home section, filled with the latest blogs.
     * Skipped until there is at least one blog, since an empty section has nothing to show.
     */
    public function run(): void
    {
        $blogs = Blog::orderByDesc('publication_at')->limit(3)->get();
        if($blogs->isEmpty())
            return;

        $home_section = HomeSection::firstOrCreate(['title' => 'مقالات اخیر'], ['position' => 2]);

        $blogs->each(function($blog) use ($home_section){
            HomeSectionContent::firstOrCreate([
                'home_section_id' => $home_section->id,
                'content_id' => $blog->id,
                'content_type' => get_class($blog)
            ]);
        });
    }
}
