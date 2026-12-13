<?php

namespace App\Console\Commands;

use App\Libraries\Helper;
use App\Libraries\Seo;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Console\Command;
use SimpleXMLElement;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SiteMapGenerator extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:sitemap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $categories = Category::getForMenu();
        $product_ids = [];
        $blogs =  Blog::getList()->get();

        $sitemap = Sitemap::create();

        // pages without a model, as far as they are indexable (panel/setting)
        foreach (Seo::indexablePages() as $path){
            $sitemap->add(Url::create($path)
                ->setLastModificationDate(Carbon::today())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority($path === '/' ? 1 : 0.5));
        }
        // noindex pages stay out of the sitemap; the date is when the page last changed
        $add = function ($model, $priority, $image = null) use ($sitemap){
            if (! $model->isIndexable() || ! ($url = Helper::link($model)))
                return;
            $entry = Url::create($url)
                ->setLastModificationDate($model->updated_at ?: Carbon::today())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority($priority);
            if ($image)
                $entry->addImage(Helper::image($image), $model->name ?? $model->title);
            $sitemap->add($entry);
        };

        foreach ($categories as $item){

            $child = Category::where('coding', 'LIKE', $item->coding.'%')->get();

            $product = Product::with('metaTag')->whereHas('categories', function($query) use ($item, $child){
                $query->whereIn('id', array_merge([$item->id], $child->pluck('id')->toArray()));
            })->orderByDesc('created_at')->get()->pluck('id')->toArray();

            $product_ids = array_merge($product_ids, $product);

            $add($item, 0.8);

            foreach ($item->child as $child){
                $add($child, 0.8);
            }
        }

        $products = Product::with('metaTag', 'file.data')->whereIn('id', $product_ids)->orderByDesc('created_at')->get();

        foreach ($products as $item){
            $add($item, 1, optional(optional($item->file)->data)->url);
        }

        foreach ($blogs as $item){
            $add($item, 0.8);
        }


        $sitemap->writeToFile(public_path('sitemap.xml'));
        echo "sitemap generated at". Carbon::now()->format('Y-m-d H:i:s').PHP_EOL;

    }
}
