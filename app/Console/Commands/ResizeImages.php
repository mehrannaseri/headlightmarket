<?php

namespace App\Console\Commands;

use App\Models\File;
use App\Models\FileModel;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ResizeImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:resize';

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

        $products = FileModel::with('data')->where('model_type', 'App\Models\Product')
            ->get();


        $this->output->progressStart(count($products));

        foreach ($products as $image){


            if(! Storage::disk('s3')->exists('Product/'. $image->data->url) and Storage::disk('s3')->exists('img/'. $image->data->url)){
                $file = Storage::disk('s3')->get('img/'.$image->data->url);
                $img = Image::make($file);

                // resize image to fixed size
                $img->resize(800, 800, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $canvas = Image::canvas(800, 800, '#ffffff');
                $canvas->insert($img, 'center');
//                $canvas->save(public_path('img/'. $fileName));
                Storage::disk('s3')->put('Product/'. $image->data->url, $canvas);
//                unlink(public_path('img/'. $fileName));

                Storage::disk('s3')->delete('img/'. $image->data->url);
            }

            $this->output->progressAdvance();
        }
        $this->output->progressFinish();
    }
}
