<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Trust seals and licences (Enamad, Samandehi, payment gateways, ...) shown in the footer.
 * Starts with the badges that used to be hard-coded there; the commented-out ones come in inactive.
 */
class CreateTrustBadgesTable extends Migration
{
    public function up()
    {
        Schema::create('trust_badges', function (Blueprint $table) {
            $table->id();
            $table->string('title', 80);
            // image: picture + optional link, code: the HTML snippet the issuer hands out
            $table->string('type', 10)->default('image');
            $table->string('image', 500)->nullable();
            $table->string('link', 500)->nullable();
            $table->boolean('popup')->default(0);
            $table->text('code')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });

        $badge = function ($data) {
            return $data + ['type' => 'image', 'image' => null, 'link' => null, 'popup' => 0, 'code' => null, 'created_at' => now(), 'updated_at' => now()];
        };
        DB::table('trust_badges')->insert([
            $badge(['title' => 'نماد اعتماد الکترونیکی', 'image' => 'site/ENAMAD.png', 'link' => 'https://trustseal.enamad.ir/?id=7716723&Code=HWce1IfnlZmZLTgRNaC6hgVU2csZ33Ef', 'position' => 1, 'status' => 1]),
            $badge(['title' => 'بیت پی', 'image' => 'site/bitpay-trusted-logo.svg', 'link' => 'https://bitpay.ir/certificate-366623-moboplus-shop.ir', 'popup' => 1, 'position' => 2, 'status' => 1]),
            $badge(['title' => 'نماد ساماندهی', 'image' => 'https://logo.samandehi.ir/logo.aspx?id=369930&p=qftiwlbqbsiybsiyqftilyma', 'link' => 'https://logo.samandehi.ir/Verify.aspx?id=369930&p=xlaogvkapfvlpfvlxlaoobpd', 'popup' => 1, 'position' => 3, 'status' => 0]),
            $badge(['title' => 'زرین پال', 'type' => 'code', 'code' => '<script src="https://www.zarinpal.com/webservice/TrustCode" type="text/javascript"></script>', 'position' => 4, 'status' => 0]),
            $badge(['title' => 'آقای پرداخت', 'image' => 'site/aqayepardakht-trustlogo.svg', 'link' => 'https://panel.aqayepardakht.ir/trustGateway/34705', 'popup' => 1, 'position' => 5, 'status' => 0]),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('trust_badges');
    }
}
