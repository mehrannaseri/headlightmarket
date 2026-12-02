<?php

namespace App\Console\Commands;

use App\Libraries\FileManager;
use App\Models\Blog;
use App\Models\Comment;
use App\Models\File;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class BlogMigrate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'blog:migrate';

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
//        DB::beginTransaction();
//        try{
        $products = DB::connection('wp')->table('wp_posts')
            ->where('post_type', 'post')
            ->orderBy('ID')
            ->get();

        $this->output->progressStart(count($products));

        foreach ($products as $product){

            $my_product = Blog::where('title', 'like', '%'.$product->post_title.'%')->first();

                $cover = DB::connection('wp')->table('wp_postmeta')
                    ->where('post_id', $product->ID)
                    ->where('meta_key', '_thumbnail_id')->first();

                $uploaded_file = null;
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

                        $guid = implode('/', array_reverse($extension));

                        $file = file_get_contents($guid);
                        $name = str_replace(' ', '-', $image->meta_value);


                        $ext = explode('.', $extension[0]);

                        $filename = $name . '.' . $ext[1];

                        $uploaded = $this->upload($image->meta_value, $filename, $file);

                        if(!is_null($uploaded))
                            $uploaded_file = $uploaded->id;

                    }
                }


            $this->output->progressAdvance();
        }
        $this->output->progressFinish();

//            DB::commit();
//        }
//        catch (\Exception $e){
//            DB::rollBack();
//            dd($e->getMessage().' '.$e->getFile().' '.$e->getLine());
//        }

    }

    private function upload($alt, $filename, $files)
    {
//        $files->save(public_path('img/'. $fileName));
        if(! Storage::disk('s3')->exists('img/'.$filename, $files)){
//            @file_put_contents('public/img/'.$filename, $files);
            Storage::disk('s3')->put('img/'.$filename, $files);
            $type = 'IMAGE';
        }

        return null;


    }
}
