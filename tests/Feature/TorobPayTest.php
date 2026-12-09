<?php
namespace Tests\Feature;

use Tests\TestCase;
use App\ThirdParty\Payment\TorobPay;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class TorobPayTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['payment.torobpay' => ['enabled' => true, 'client_id' => 'test', 'client_secret' => 'test', 'username' => 'test', 'password' => 'test']]);
        $this->createPaymentGateways(['torobpay']);
    }

    public function test_verifies_and_settles_payment()
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'jwt']),
            '*/status*' => Http::response(['successful' => true, 'response' => ['status' => 'PENDING', 'amount' => 1000000, 'transactionId' => 'order1']]),
            '*/verify' => Http::response(['successful' => true, 'response' => ['transactionId' => 'order1']]),
            '*/settle' => Http::response(['successful' => true, 'response' => ['transactionId' => 'order1']]),
        ]);
        $this->assertSame('order1', (new TorobPay)->verify(['token' => 'saved', 'transactionId' => 'order1'], 100000));
        Http::assertSentCount(4);
    }

    public function test_rejects_wrong_amount_without_settling()
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'jwt']),
            '*/status*' => Http::response(['successful' => true, 'response' => ['status' => 'SETTLE', 'amount' => 1, 'transactionId' => 'order1']]),
        ]);
        $this->expectException(\RuntimeException::class);
        (new TorobPay)->verify(['token' => 'saved', 'transactionId' => 'order1'], 100000);
    }

    public function test_settled_payment_can_be_recovered_without_double_settlement()
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'jwt']),
            '*/status*' => Http::response(['successful' => true, 'response' => ['status' => 'SETTLE', 'amount' => 1000000, 'transactionId' => 'order1']]),
        ]);
        $this->assertSame('order1', (new TorobPay)->verify(['token' => 'saved', 'transactionId' => 'order1'], 100000));
        Http::assertSentCount(2);
    }

    public function test_failed_payment_status_allows_retry_without_verifying_it()
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'jwt']),
            '*/status*' => Http::response(['successful' => true, 'response' => ['status' => 'REVERT', 'amount' => 1000000, 'transactionId' => 'old-attempt']]),
        ]);
        $result = (new TorobPay)->status(['token' => 'saved', 'transactionId' => 'old-attempt'], 100000);
        $this->assertSame('REVERT', $result['status']);
        Http::assertSentCount(2);
    }

    public function test_unknown_status_is_not_treated_as_failed()
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'jwt']),
            '*/status*' => Http::response(['successful' => true, 'response' => ['status' => 'UNKNOWN', 'amount' => 1000000, 'transactionId' => 'order1']]),
        ]);
        $this->expectException(\RuntimeException::class);
        (new TorobPay)->status(['token' => 'saved', 'transactionId' => 'order1'], 100000);
    }

    public function test_status_rejects_a_different_payment_attempt()
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'jwt']),
            '*/status*' => Http::response(['successful' => true, 'response' => ['status' => 'REVERT', 'amount' => 1000000, 'transactionId' => 'old-attempt']]),
        ]);
        $this->expectException(\RuntimeException::class);
        (new TorobPay)->status(['token' => 'saved', 'transactionId' => 'new-attempt'], 100000);
    }

    public function test_pending_payment_error_explains_stage_without_exposing_response()
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'jwt']),
            '*/status*' => Http::response(['successful' => true, 'response' => ['status' => 'PENDING', 'amount' => 1000000, 'transactionId' => 'order1']]),
            '*/verify' => Http::response(['successful' => false, 'error' => ['code' => 1053, 'message' => 'secret-response']], 400),
        ]);
        try {
            (new TorobPay)->verify(['token' => 'saved', 'transactionId' => 'order1'], 100000);
            $this->fail('Expected rejection');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('1053', $e->getMessage());
            $this->assertStringContainsString('هنوز قابل تأیید نیست', $e->getMessage());
            $this->assertStringNotContainsString('secret-response', $e->getMessage());
        }
        Http::assertSentCount(3);
    }

    public function test_real_provider_error_data_format_is_read()
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 'jwt']),
            '*/status*' => Http::response(['successful' => true, 'response' => ['status' => 'PENDING', 'amount' => 1000000, 'transactionId' => 'order1']]),
            '*/verify' => Http::response(['successful' => false, 'errorData' => ['errorCode' => '1053', 'message' => 'invalid order state', 'data' => []]], 400),
        ]);
        try {
            (new TorobPay)->verify(['token' => 'saved', 'transactionId' => 'order1'], 100000);
            $this->fail('Expected rejection');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('1053', $e->getMessage());
            $this->assertStringContainsString('هنوز قابل تأیید نیست', $e->getMessage());
        }
        Http::assertSentCount(3);
    }

    public function test_only_pending_payment_can_resume_its_saved_https_url()
    {
        $gateway = new TorobPay();
        $stored = ['paymentPageUrl' => 'https://cpg.torobpay.com/saved-page'];
        $this->assertSame($stored['paymentPageUrl'], $gateway->resumeUrl($stored, ['status' => 'PENDING']));
        foreach (['VERIFY', 'SETTLE', 'REVERT'] as $status) {
            $this->assertNull($gateway->resumeUrl($stored, ['status' => $status]));
        }
        $this->assertNull($gateway->resumeUrl([], ['status' => 'PENDING']));
        $this->assertNull($gateway->resumeUrl(['paymentPageUrl' => 'javascript:alert(1)'], ['status' => 'PENDING']));
    }

    public function test_disabled_gateway_makes_no_requests()
    {
        Http::fake();
        DB::table('payment_gateways')->where('name', 'torobpay')->update(['status' => 0]);
        $this->assertNull((new TorobPay)->eligible(100000));
        Http::assertNothingSent();
    }
}
