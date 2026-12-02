<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\ThirdParty\Shipping\Post;
use Illuminate\Console\Command;

class UpdateOrdersThatArrive extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'order:complete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected    $description = 'get the info from iran post and update order status if received to the customer';
    private Post $post;



    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(Post $post)
    {
        parent::__construct();
        $this->post = $post;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $orders = Order::where('status', OrderStatus::SHIPPING)->cursor();
        foreach ($orders as $order){
            $this->post->fetch($order->tracking);
        }
    }
}
