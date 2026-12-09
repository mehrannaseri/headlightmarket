<?php
namespace Tests\Feature;

use App\ThirdParty\Payment\TorobPayProductOffer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TorobPayProductOfferTest extends TestCase
{
    private $eligible = true;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        config(['payment.torobpay' => ['enabled' => true, 'settlement_ratio' => 0.824,
            'client_id' => 'test', 'client_secret' => 'test', 'username' => 'test', 'password' => 'test']]);
        $this->createPaymentGateways(['torobpay']);
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'test']),
            '*/eligible*' => function () { return Http::response(['successful' => true, 'response' => ['eligible' => $this->eligible]]); },
        ]);
    }

    public function test_sends_displayed_price_without_surcharge_and_caches_by_price_and_variant()
    {
        $service = new TorobPayProductOffer();
        $offer = $service->estimate(1, null, 1000000);
        $this->assertSame([250000, 250000, 250000, 250000], $offer['installments']);
        $this->assertTrue($offer['estimated']);
        $this->assertSame(1000000, $offer['cash_price']);
        $this->assertSame($offer['cash_price'] + $offer['fee'], $offer['total']);
        $this->assertSame($offer['total'], array_sum($offer['installments']));
        Http::assertSent(function ($request) {
            return strpos($request->url(), '/eligible') !== false && $request['amount'] === 10000000;
        });
        $this->assertSame($offer, $service->estimate(1, null, 1000000));
        Http::assertSentCount(2);
        $service->estimate(1, null, 2000000);
        Http::assertSentCount(4);
        $service->estimate(1, 2, 2000000);
        Http::assertSentCount(6);
        config(['payment.torobpay.settlement_ratio' => 1]);
        $offer = $service->estimate(1, 2, 2000001);
        $this->assertSame(2000001, array_sum($offer['installments']));
        $this->assertSame(0, $offer['fee']);
        Http::assertSentCount(8);
    }

    public function test_ineligible_response_is_cached_and_hidden()
    {
        $this->eligible = false;
        $service = new TorobPayProductOffer();
        $this->assertNull($service->estimate(1, null, 100000));
        $this->assertNull($service->estimate(1, null, 100000));
        Http::assertSentCount(2);
    }

    public function test_disabled_gateway_or_invalid_price_makes_no_external_requests()
    {
        $service = new TorobPayProductOffer();
        $this->assertNull($service->estimate(1, null, 0));
        DB::table('payment_gateways')->where('name', 'torobpay')->update(['status' => 0]);
        $this->assertNull($service->estimate(1, null, 100000));
        Http::assertNothingSent();
    }
}
