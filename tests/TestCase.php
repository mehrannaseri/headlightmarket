<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /** Creates payment_gateways as the migration seeds it, with only the given gateways active. */
    protected function createPaymentGateways(array $active)
    {
        require_once base_path('database/migrations/2026_12_09_200000_create_payment_gateways_table.php');
        (new \CreatePaymentGatewaysTable())->up();
        DB::table('payment_gateways')->update(['status' => 0]);
        DB::table('payment_gateways')->whereIn('name', $active)->update(['status' => 1]);
    }
}
