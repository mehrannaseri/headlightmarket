<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Payment gateways offered at checkout. `name` is the key App\ThirdParty\Payment\Payer knows;
 * `status` is switched on and off by hand in the database (there is no panel page).
 * Starts with what the checkout used to hard-code: Aqaye Pardakht and BitPay on, Zarinpal off,
 * TorobPay as TOROBPAY_ENABLED had it.
 */
class CreatePaymentGatewaysTable extends Migration
{
    public function up()
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name', 30)->unique();
            $table->string('title', 100);
            $table->string('description')->nullable();
            // path under public/img or a full URL
            $table->string('logo', 500)->nullable();
            // the gateway's verification page, opened in a popup from the logo
            $table->string('trust_link', 500)->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('status')->default(0);
            $table->timestamps();
        });

        $gateway = function ($data) {
            return $data + ['description' => 'پرداخت با کلیه کارت‌های عضو شتاب', 'logo' => null, 'trust_link' => null, 'created_at' => now(), 'updated_at' => now()];
        };
        DB::table('payment_gateways')->insert([
            $gateway(['name' => 'aqayepardakht', 'title' => 'پرداخت امن آقای پرداخت', 'logo' => 'https://cdn.aqayepardakht.ir/trustlogo/1.svg', 'trust_link' => 'https://panel.aqayepardakht.ir/trustGateway/103070', 'position' => 1, 'status' => 1]),
            $gateway(['name' => 'bitpay', 'title' => 'پرداخت امن بیت پی', 'logo' => 'site/bitpay-trusted-logo.svg', 'trust_link' => 'https://bitpay.ir/certificate-366623-moboplus-shop.ir', 'position' => 2, 'status' => 1]),
            $gateway(['name' => 'zarinpal', 'title' => 'پرداخت امن زرین پال', 'position' => 3, 'status' => 0]),
            $gateway(['name' => 'torobpay', 'title' => 'پرداخت اقساطی با ترب‌پی', 'description' => null, 'logo' => 'site/torobpay-logo.png', 'position' => 4, 'status' => config('payment.torobpay.enabled') ? 1 : 0]),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('payment_gateways');
    }
}
