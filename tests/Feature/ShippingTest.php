<?php

namespace Tests\Feature;

use App\Libraries\Shipping;
use Tests\TestCase;

class ShippingTest extends TestCase
{
    public function test_shipping_is_fixed_regardless_of_cart_amount_or_environment()
    {
        $this->assertSame(200000, config('setting.shipping_cost'));
        foreach (['local', 'production'] as $environment) {
            $this->app->instance('env', $environment);
            foreach ([100000, 2000000, 10000000] as $amount) {
                $this->assertSame(200000, Shipping::cost((object)['amount' => $amount]));
            }
        }
        $this->assertSame(0, Shipping::cost(null));
    }
}
