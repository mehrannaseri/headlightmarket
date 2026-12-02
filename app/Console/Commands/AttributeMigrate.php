<?php

namespace App\Console\Commands;

use App\Models\Attribute;
use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AttributeMigrate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attribute:migrate';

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
        $attributes = DB::connection('wp')->table('wp_woocommerce_attribute_taxonomies')
            ->get();

        $this->output->progressStart(count($attributes));

        foreach ($attributes as $attr){

            Attribute::create([
                'name' => $attr->attribute_label
            ]);


            $this->output->progressAdvance();
        }
        $this->output->progressFinish();
    }
}
