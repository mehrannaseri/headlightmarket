<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectMiddleware;
use App\Models\Cart;
use App\Models\User;
use App\ThirdParty\Payment\Payer;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CheckoutStockTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        $this->withoutMiddleware(RedirectMiddleware::class);
        $this->mock(Payer::class)->shouldNotReceive('generate');
        $_COOKIE[config('setting.cookie_name')] = 'checkout-stock-test';
        $this->createPaymentGateways(['aqayepardakht', 'bitpay']);

        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->integer('status')->default(1);
            $table->unsignedInteger('amount')->default(200);
        });
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cart_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->integer('quantity');
            $table->unsignedInteger('amount')->default(200);
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('quantity');
            $table->softDeletes();
        });
        Schema::create('prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->integer('value')->nullable();
            $table->timestamp('end_at')->nullable();
        });
        Schema::create('values', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('attribute_id')->default(1);
            $table->string('value');
        });
        Schema::create('attributes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('product_variant_attributes', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('attribute_id');
            $table->unsignedTinyInteger('position')->default(0);
        });
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('combination');
            $table->integer('quantity');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('product_variant_value', function (Blueprint $table) {
            $table->unsignedBigInteger('product_variant_id');
            $table->unsignedBigInteger('value_id');
        });
        Schema::create('file_model', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('model_id');
            $table->string('model_type');
            $table->unsignedBigInteger('file_id');
        });

        DB::table('carts')->insert(['id' => 1, 'session_id' => 'checkout-stock-test']);
        DB::table('products')->insert(['id' => 1, 'name' => 'شارژر', 'quantity' => 5]);
        DB::table('cart_items')->insert(['id' => 1, 'cart_id' => 1, 'product_id' => 1, 'quantity' => 2]);
    }

    protected function tearDown(): void
    {
        unset($_COOKIE[config('setting.cookie_name')]);
        parent::tearDown();
    }

    public function test_product_that_sells_out_blocks_checkout_entry_and_payment_request()
    {
        DB::table('products')->where('id', 1)->update(['quantity' => 0]);

        foreach (['GET', 'POST'] as $method) {
            $this->call($method, '/payment')
                ->assertRedirect('/cart')
                ->assertSessionHasErrors();
            $this->assertStringContainsString('شارژر', session('errors')->first());
            $this->assertStringContainsString('موجود نیست', session('errors')->first());
            $this->assertSame(0, DB::transactionLevel());
            $this->assertGuest('customer');
        }
    }

    public function test_selected_variant_that_sells_out_blocks_payment()
    {
        $this->addVariant(0);

        $this->post('/payment')->assertRedirect('/cart')->assertSessionHasErrors();
        $this->assertStringContainsString('شارژر - مشکی', session('errors')->first());
    }

    public function test_removed_variant_is_unavailable_instead_of_causing_a_server_error()
    {
        $this->addVariant(3);
        DB::table('product_variants')->update(['deleted_at' => '2026-11-06 00:00:00']);

        $this->post('/payment')->assertRedirect('/cart')->assertSessionHasErrors();
    }

    public function test_deleted_product_blocks_payment()
    {
        DB::table('products')->where('id', 1)->update(['deleted_at' => '2026-11-06 00:00:00']);

        $this->post('/payment')->assertRedirect('/cart')->assertSessionHasErrors();
    }

    public function test_insufficient_stock_reports_the_remaining_quantity()
    {
        DB::table('products')->where('id', 1)->update(['quantity' => 1]);

        $this->post('/payment')->assertRedirect('/cart')->assertSessionHasErrors();
        $this->assertStringContainsString('فقط 1 عدد', session('errors')->first());
    }

    public function test_stock_is_reloaded_after_the_cart_was_loaded()
    {
        $cart = Cart::getActive();
        $this->assertSame([], $cart->stockErrors());
        DB::table('products')->where('id', 1)->update(['quantity' => 0]);

        $this->assertCount(1, $cart->stockErrors());
    }

    public function test_available_variant_has_no_stock_errors()
    {
        $this->addVariant(2);

        $this->assertSame([], Cart::getActive()->stockErrors());
    }

    public function test_available_cart_continues_to_payment_form_validation()
    {
        $this->from('/payment')->post('/payment')
            ->assertRedirect('/payment')
            ->assertSessionHasErrors(['name', 'mobile', 'detail']);
    }

    public function test_empty_cart_cannot_proceed_to_payment()
    {
        DB::table('cart_items')->delete();
        $this->post('/payment')->assertRedirect('/cart')->assertSessionHasErrors();

        DB::table('carts')->delete();
        $this->get('/payment')->assertRedirect('/cart')->assertSessionHasErrors();
    }

    /** @dataProvider invalidCartSessions */
    public function test_missing_or_invalid_cart_session_cannot_select_another_cart($sessionId)
    {
        if ($sessionId === null) {
            unset($_COOKIE[config('setting.cookie_name')]);
        } else {
            $_COOKIE[config('setting.cookie_name')] = $sessionId;
        }

        // An available cart still exists, but it is not identified by this request.
        $this->assertNull(Cart::getActive());
        foreach (['GET', 'POST'] as $method) {
            $this->call($method, '/payment')->assertRedirect('/cart')->assertSessionHasErrors();
            $this->assertStringContainsString('نشست سبد خرید', session('errors')->first());
            $this->assertSame(0, DB::transactionLevel());
        }
    }

    public static function invalidCartSessions(): array
    {
        return [
            'missing cookie' => [null],
            'empty cookie' => [''],
            'blank cookie' => ['   '],
            'malformed cookie' => [['unexpected']],
            'expired or unknown session' => ['expired-cart-session'],
        ];
    }

    public function test_session_lost_after_checkout_was_opened_blocks_payment()
    {
        $this->assertSame([], Cart::getActive()->checkoutErrors());
        unset($_COOKIE[config('setting.cookie_name')]);

        $this->post('/payment')->assertRedirect('/cart')->assertSessionHasErrors();
        $this->assertStringContainsString('نشست سبد خرید', session('errors')->first());
    }

    public function test_logged_in_customer_can_use_their_own_cart_without_a_guest_cookie()
    {
        $user = new User();
        $user->id = 7;
        $this->actingAs($user, 'customer');
        unset($_COOKIE[config('setting.cookie_name')]);

        // The unrelated guest cart must not be selected for this account.
        $this->assertNull(Cart::getActive());
        DB::table('carts')->where('id', 1)->update(['user_id' => 7]);
        $this->assertSame(1, Cart::getActive()->id);
        $this->assertSame([], Cart::getActive()->checkoutErrors());
    }

    public function test_zero_product_total_cannot_be_paid_as_shipping_only()
    {
        config(['setting.shipping_cost' => 50000, 'setting.free_shipping' => 1000000]);
        DB::table('carts')->where('id', 1)->update(['amount' => 0]);

        foreach (['GET', 'POST'] as $method) {
            $this->call($method, '/payment')->assertRedirect('/cart')->assertSessionHasErrors();
        }
    }

    public function test_zero_item_total_blocks_payment_even_when_cached_cart_total_is_positive()
    {
        DB::table('cart_items')->where('id', 1)->update(['amount' => 0]);

        $this->post('/payment')->assertRedirect('/cart')->assertSessionHasErrors();
    }

    public function test_zero_quantity_item_cannot_make_an_empty_cart_payable()
    {
        DB::table('cart_items')->where('id', 1)->update(['quantity' => 0]);

        $this->post('/payment')->assertRedirect('/cart')->assertSessionHasErrors();
    }

    private function addVariant($stock)
    {
        DB::table('attributes')->insert(['id' => 1, 'name' => 'رنگ']);
        DB::table('values')->insert(['id' => 1, 'attribute_id' => 1, 'value' => 'مشکی']);
        DB::table('product_variant_attributes')->insert(['product_id' => 1, 'attribute_id' => 1]);
        DB::table('product_variants')->insert(['id' => 1, 'product_id' => 1, 'combination' => '1', 'quantity' => $stock]);
        DB::table('product_variant_value')->insert(['product_variant_id' => 1, 'value_id' => 1]);
        DB::table('prices')->insert(['product_id' => 1, 'variant_id' => 1, 'value' => 200]);
        DB::table('cart_items')->where('id', 1)->update(['variant_id' => 1]);
    }
}
