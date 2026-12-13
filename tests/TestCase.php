<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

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

    /** A bare errors/404 view in front of the real one, which needs the whole storefront database. */
    protected function stubNotFoundPage()
    {
        $views = sys_get_temp_dir().'/headlight-views-'.uniqid();
        File::makeDirectory($views.'/errors', 0777, true);
        File::put($views.'/errors/404.blade.php', 'یافت نشد');
        app('view')->getFinder()->prependLocation($views);
        $this->beforeApplicationDestroyed(function () use ($views) {
            File::deleteDirectory($views);
        });
    }
}
