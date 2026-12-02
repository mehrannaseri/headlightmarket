<?php

namespace App\Console\Commands;

use App\Libraries\Helper;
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

        $sitemap->add(Url::create('/')
            ->setLastModificationDate(Carbon::yesterday())
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
            ->setPriority(1));

        $sitemap->add(Url::create('/blog')
            ->setLastModificationDate(Carbon::yesterday())
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
            ->setPriority(0.5));

        foreach ($categories as $item){

            $child = Category::where('coding', 'LIKE', $item->coding.'%')->get();

            $product = Product::with('metaTag')->whereHas('categories', function($query) use ($item, $child){
                $query->whereIn('id', array_merge([$item->id], $child->pluck('id')->toArray()));
            })->orderByDesc('created_at')->get()->pluck('id')->toArray();

            $product_ids = array_merge($product_ids, $product);

            $sitemap->add(Url::create(Helper::link($item))
                ->setLastModificationDate(Carbon::yesterday())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(0.8));

            foreach ($item->child as $child){
                $sitemap->add(Url::create(Helper::link($child))
                    ->setLastModificationDate(Carbon::yesterday())
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                    ->setPriority(0.8));
            }
        }

        $products = Product::with('metaTag')->whereIn('id', $product_ids)->orderByDesc('created_at')->get();

        foreach ($products as $item){
            $sitemap->add(Url::create(Helper::link($item))
                ->setLastModificationDate(Carbon::yesterday())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(1));
        }

        foreach ($blogs as $item){
            $sitemap->add(Url::create(Helper::link($item))
                ->setLastModificationDate(Carbon::yesterday())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                ->setPriority(0.8));
        }


        $sitemap->writeToFile(public_path('sitemap.xml'));
        echo "sitemap generated at". Carbon::now()->format('Y-m-d H:i:s').PHP_EOL;

    }
}
