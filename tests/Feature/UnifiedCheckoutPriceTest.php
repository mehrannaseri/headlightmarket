<?php
namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Http\Middleware\RedirectMiddleware;
use App\Models\Order;
use App\ThirdParty\Payment\Payer;
use App\ThirdParty\Payment\AbstractPaymentGateway;
use App\ThirdParty\Sms\SmsSender;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UnifiedCheckoutPriceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(RedirectMiddleware::class);
        config(['setting.product_settlement_ratio' => 0.824, 'setting.shipping_cost' => 200000]);
        $definitions = [
            'users' => ['name','mobile','password'],
            'cities' => ['title'],
            'addresses' => ['user_id','zip_code','city_id','detail'],
            'carts' => ['session_id','user_id','status','amount','discount'],
            'cart_items' => ['cart_id','product_id','variant_id','quantity','amount','discount','unit_price'],
            'products' => ['name','quantity'],
            'prices' => ['product_id','variant_id','value','detail','end_at'],
            'discounts' => ['product_id','value','expire_at'],
            'attributes' => ['name','display'],
            'values' => ['attribute_id','value','color'],
            'product_variant_attributes' => ['product_id','attribute_id','position'],
            'product_variants' => ['product_id','combination','quantity'],
            'product_variant_value' => ['product_variant_id','value_id'],
            'file_model' => ['model_id','model_type','file_id'],
            'orders' => ['cart_id','address_id','factor_code','amount','discount','shipping','payable','gateway','status','customer','notes'],
            'transactions' => ['order_id','user_id','amount','gateway','reference_code'],
        ];
        foreach ($definitions as $name => $fields) {
            Schema::create($name, function (Blueprint $table) use ($fields, $name) {
                $table->id();
                foreach ($fields as $field) {
                    if ($field === 'status') $table->integer($field)->nullable();
                    else $table->string($field)->nullable();
                }
                $table->timestamps();
                if (in_array($name, ['products', 'product_variants'])) $table->softDeletes();
            });
        }
        $this->createPaymentGateways(['torobpay', 'bitpay', 'aqayepardakht']);
        $_COOKIE[config('setting.cookie_name')] = 'unified-checkout';
        DB::table('cities')->insert(['id'=>1,'title'=>'تهران']);
        DB::table('products')->insert(['id'=>1,'name'=>'محصول تست','quantity'=>10]);
        DB::table('prices')->insert(['product_id'=>1,'value'=>4993000]);
        // A stale cart must be repriced before payment.
        DB::table('carts')->insert(['id'=>1,'session_id'=>'unified-checkout','status'=>1,'amount'=>4993000,'discount'=>0]);
        DB::table('cart_items')->insert(['cart_id'=>1,'product_id'=>1,'quantity'=>1,'unit_price'=>4993000,'amount'=>4993000,'discount'=>0]);
        $this->mock(SmsSender::class)->shouldReceive('send')->andReturnNull();
    }

    protected function tearDown(): void
    {
        unset($_COOKIE[config('setting.cookie_name')]);
        parent::tearDown();
    }

    /** @dataProvider gateways */
    public function test_same_amount_reaches_gateway_order_and_transaction($name)
    {
        $gateway = \Mockery::mock(AbstractPaymentGateway::class);
        $gateway->shouldReceive('request')->once()->with(6302185, $name, \Mockery::type('string'))->andReturn('https://example.com/payment');
        $gateway->shouldReceive('verify')->once()->with(\Mockery::any(), 6302185)->andReturn('verified-reference');
        $this->mock(Payer::class)->shouldReceive('generate')->with($name)->andReturn($gateway);
        app(Payer::class)->shouldReceive('getToken')->with($name)->andReturn('token');
        $this->post('/payment', ['name'=>'مشتری تست','mobile'=>'09120000000','detail'=>'آدرس تست',
            'zip_code'=>'1234567890','city'=>1,'gateway'=>$name])->assertRedirect('https://example.com/payment');
        $order = Order::firstOrFail();
        $this->assertSame(6102185, (int)$order->amount);
        $this->assertSame(6302185, (int)$order->payable);
        $this->assertSame(0, $order->notes['gateway_fee']);
        $this->assertSame(6102185, (int)$order->cart->items->first()->unit_price);
        if ($name === 'torobpay') {
            $order->update(['notes'=>['gateway_fee'=>0,'torobpay'=>['token'=>'token','amount'=>6302185,'transactionId'=>'attempt']]]);
        }
        $this->post('/payment/callback/'.$name.'/'.$order->factor_code, ['transactionId'=>'attempt'])
            ->assertRedirect('/payment/success/'.$order->factor_code);
        $order->refresh();
        $this->assertSame(OrderStatus::PENDING, $order->status);
        $this->assertSame(6302185, (int)$order->transaction->amount);
        $this->assertSame(6102185, (int)$order->cart->items->first()->amount);
    }

    public function test_gateway_switched_off_in_the_database_is_refused()
    {
        DB::table('payment_gateways')->where('name', 'bitpay')->update(['status' => 0]);
        $this->mock(Payer::class)->shouldNotReceive('generate');
        foreach (['bitpay', 'zarinpal', 'unknown'] as $name) {
            $this->post('/payment', ['name'=>'مشتری تست','mobile'=>'09120000000','detail'=>'آدرس تست',
                'zip_code'=>'1234567890','city'=>1,'gateway'=>$name])->assertSessionHasErrors('gateway');
        }
        $this->assertSame(0, Order::count());
    }

    public static function gateways(): array
    {
        return [['torobpay'], ['bitpay'], ['aqayepardakht']];
    }
}
