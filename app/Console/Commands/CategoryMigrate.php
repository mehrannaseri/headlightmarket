<?php

namespace App\Console\Commands;

use App\Libraries\Helper;
use App\Models\Category;
use App\Models\Comment;
use App\Models\File;
use App\Models\FileSize;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class CategoryMigrate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'category:migrate {id}';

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
        $parent = Category::find($this->argument('id'));
        $categories = DB::connection('wp')->table('wp_terms')
            ->join('wp_term_taxonomy', 'wp_term_taxonomy.term_id', '=', 'wp_terms.term_id')
            ->where('wp_term_taxonomy.taxonomy', 'product_cat')
            ->where('wp_terms.slug', '!=', 'uncategorized')
            ->get();

        $this->output->progressStart(count($categories));

        foreach ($categories as $category){
            $cat = Category::where('title', $category->name)->first();
            if(! $cat){
                $cat = Category::create([
                    'parent_id' => $parent->id,
                    'title' => $category->name,
                    'coding' => Helper::coding($parent),
                    'online_pay' => 1
                ]);
                $cat->metaTag()->create([
                    'flag' => $category->slug
                ]);

                if($category->description != ''){
                    $cat->seo_text()->create([
                        'text' => $category->description
                    ]);
                }
            }

            $mainImageAddress = 'https://storage.iran.liara.space/banehsara/janebi';


            $relations = DB::connection('wp')->table('wp_term_relationships')
                          ->where('term_taxonomy_id', $category->term_id)
                          ->get();

            foreach ($relations as $relation){
                $product = DB::connection('wp')->table('wp_posts')
                              ->where('post_type', 'product')
                              ->where('ID', $relation->object_id)
                              ->first();

                $my_product = Product::where('name', 'like', '%'.$product->post_title.'%')->first();

                if(is_null($my_product)){
                    $comments = DB::connection('wp')->table('wp_comments')
                                  ->where('comment_post_ID', $product->ID)
                                  ->where('comment_approved', '!=', 'spam')->get();

                    $title = DB::connection('wp')->table('wp_postmeta')
                               ->where('post_id', $product->ID)
                               ->where('meta_key', 'rank_math_title')->first();

                    $description = DB::connection('wp')->table('wp_postmeta')
                                     ->where('post_id', $product->ID)
                                     ->where('meta_key', 'rank_math_description')->first();

                    $model = DB::connection('wp')->table('wp_postmeta')
                               ->where('post_id', $product->ID)
                               ->where('meta_key', 'small_name_passazh')->first();

                    $price = DB::connection('wp')->table('wp_postmeta')
                                  ->where('post_id', $product->ID)
                                  ->where('meta_key', '_price')->first();

                    $pro = Product::create([
                        'name' => $product->post_title,
                        'model' => isset($model) ? $model->meta_value : null,
                        'detail' => $product->post_excerpt ?? null,
                    ]);

                    $pro->prices()->create([
                        'value' => $price->meta_value,
                        'start_at' => Carbon::now()
                    ]);

                    if($product->post_content != null || $product->post_content != ''){
                        $pro->advantage()->create([
                            'explain' => $product->post_content,
                            'type' => 'advantage'
                        ]);
                    }



                    $pro->metaTag()->create([
                        'flag' => str_replace(' ', '-', $product->post_title),
                        'title' => isset($title) ? $title->meta_value : null,
                        'description' => isset($description) ? $description->meta_value : null
                    ]);

                    if (!is_null($comments)) {

                        foreach ($comments as $comment){
                            $parent_id = null;
                            if($comment->comment_parent != 0){
                                $parent = Comment::where('wp_id', $comment->comment_parent)->first();
                                $parent_id = $parent->id;
                            }

                            $pro->comments()->create([
                                'parent_id' => $parent_id,
                                'name' => $comment->comment_author,
                                'email' => $comment->comment_author_email,
                                'explain' => $comment->comment_content,
                                'status' => $comment->comment_approved,
                                'created_at' => $comment->comment_date_gmt,
                                'updated_at' => $comment->comment_date_gmt,
                                'wp_id' => $comment->comment_ID,
                            ]);

                            $rate = DB::connection('wp')->table('wp_commentmeta')
                                      ->where('comment_id', $comment->comment_ID)
                                      ->where('meta_key', 'rating')->first();

                            if (!is_null($rate)) {
                                $pro->rates()->create([
                                    'value' => $rate->meta_value
                                ]);
                            }
                        }

                    }

                    $cover = DB::connection('wp')->table('wp_postmeta')
                               ->where('post_id', $product->ID)
                               ->where('meta_key', '_thumbnail_id')->first();

                    if(!is_null($cover)){
                        $image = DB::connection('wp')->table('wp_posts')
                                   ->join('wp_postmeta', 'wp_postmeta.post_id', '=', 'wp_posts.ID')
                                   ->where('post_type', 'attachment')
                                   ->where('wp_postmeta.meta_key', '_wp_attachment_image_alt')
                                   ->find($cover->meta_value);


                        if(!is_null($image)){
                            $extension = array_reverse(explode('/', $image->guid));

                            if ($extension[count($extension) - 3] == 'banesara.com') {
                                $extension[count($extension) - 3] = 'banehsara.com';
                            }

                            $guid = $mainImageAddress."/".$extension[0];


                            $file = file_get_contents($guid);
                            $name = str_replace(' ', '-', $image->meta_value);


                            $ext = explode('.', $extension[0]);

                            $filename = $name . '.' . $ext[1];

                            $file = $this->upload($image->meta_value, $filename, $file);

                            if (!is_null($file)) {
                                $pro->files()->create([
                                    'file_id' => $file->id
                                ]);
                            }



                        }
                    }



                    $other_images = DB::connection('wp')->table('wp_postmeta')
                                      ->where('post_id', $product->ID)
                                      ->where('meta_key', '_product_image_gallery')->first();

                    if (!is_null($other_images)) {
                        $galley = explode(',', $other_images->meta_value);

                        foreach ($galley as $gall) {
                            $image = DB::connection('wp')->table('wp_posts')
                                       ->join('wp_postmeta', 'wp_postmeta.post_id', '=', 'wp_posts.ID')
                                       ->where('post_type', 'attachment')
                                       ->where('wp_postmeta.meta_key', '_wp_attachment_image_alt')
                                       ->find($gall);

                            if(!is_null($image)){
                                $extension = array_reverse(explode('/', $image->guid));

                                if ($extension[count($extension) - 3] == 'banesara.com') {
                                    $extension[count($extension) - 3] = 'banehsara.com';
                                }

                                $guid = $mainImageAddress."/".$extension[0];


                                $file = @file_get_contents($guid);
                                if($file){
                                    $name = str_replace(' ', '-', $image->meta_value);


                                    $ext = explode('.', $extension[0]);

                                    $filename = $name . '.' . $ext[1];

                                    $file = $this->upload($image->meta_value, $filename, $file);

                                    if (!is_null($file)) {
                                        $pro->files()->create([
                                            'file_id' => $file->id
                                        ]);
                                    }
                                }



                            }


                        }
                    }

                    $cat->products()->attach($pro->id);
                }
            }


            $this->output->progressAdvance();
        }
        $this->output->progressFinish();

    }

    private function upload($alt, $filename, $files)
    {

        //$img = Image::make($files);

        // resize image to fixed size
        //$img->resize(800, 800);
        //$canvas = Image::canvas(800, 800, '#ffffff');
        //$canvas->insert($img, 'center');

        //$canvas->save(public_path('img/'. str_replace('/', '-', $filename)));
        @Storage::disk('s3')->put('img/'. $filename, $files);
        //unlink(public_path('img/'. str_replace('/', '-', $filename)));

        $file = File::create([
            'size_id' => 3,
            'alt' => $alt,
            'type' => 'IMAGE',
            'url' => $filename
        ]);

        return $file;



        return 'img/'.$filename;


    }
}
