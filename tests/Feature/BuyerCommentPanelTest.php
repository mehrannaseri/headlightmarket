<?php

namespace Tests\Feature;

use App\Http\Middleware\RedirectMiddleware;
use App\Models\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BuyerCommentPanelTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(RedirectMiddleware::class);
        foreach (['buyers_comments', 'orders', 'carts', 'cart_items', 'products', 'users', 'comments'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->timestamps();
                if (in_array($name, ['buyers_comments', 'comments', 'orders'])) $table->integer('status')->default(1);
                if ($name === 'buyers_comments') {
                    $table->integer('order_id');
                    $table->integer('cart_item_id');
                    $table->integer('suggest_buying')->nullable();
                    $table->integer('satisfaction_percentage')->nullable();
                    $table->text('description')->nullable();
                }
                if ($name === 'orders') {
                    $table->integer('cart_id');
                    $table->string('factor_code');
                    $table->text('customer')->nullable();
                }
                if ($name === 'carts') $table->integer('user_id');
                if ($name === 'cart_items') $table->integer('product_id');
                if (in_array($name, ['products', 'users'])) $table->string('name');
                if ($name === 'users') $table->string('mobile');
                if (in_array($name, ['products', 'comments'])) $table->softDeletes();
            });
        }
        DB::table('users')->insert(['id' => 1, 'name' => 'خریدار نمونه', 'mobile' => '09120000000']);
        DB::table('carts')->insert(['id' => 1, 'user_id' => 1]);
        DB::table('products')->insert(['id' => 1, 'name' => 'کالای نمونه']);
        DB::table('cart_items')->insert(['id' => 1, 'product_id' => 1]);
        DB::table('orders')->insert(['id' => 1, 'cart_id' => 1, 'factor_code' => 'FACTOR-123']);
        foreach ([2, 3, 1] as $id => $status) {
            DB::table('buyers_comments')->insert(['id' => $id + 1, 'order_id' => 1, 'cart_item_id' => 1,
                'status' => $status, 'description' => '<script>alert(1)</script>', 'satisfaction_percentage' => 90]);
        }
        $admin = new Admin(['name' => 'مدیر']);
        $admin->id = 1;
        $admin->full_access = 1;
        $this->actingAs($admin, 'admin');
    }

    public function test_list_shows_order_product_and_escaped_comment_and_filters_status()
    {
        $this->get('/panel/buyer-comments?status=2&order_id=1')->assertOk()
            ->assertSee('FACTOR-123')->assertSee('خریدار نمونه')->assertSee('کالای نمونه')
            ->assertSee('/panel/orders/detail/1', false)
            ->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false)
            ->assertViewHas('comments', function ($comments) { return $comments->total() === 1; });
        $this->get('/panel/buyer-comments?order_id=999')->assertOk()->assertSee('نظری برای نمایش وجود ندارد.');
    }

    public function test_moderation_and_validation()
    {
        $this->patch('/panel/buyer-comments/1', ['status' => 3])->assertRedirect();
        $this->assertDatabaseHas('buyers_comments', ['id' => 1, 'status' => 3]);
        $this->patch('/panel/buyer-comments/1', ['status' => 2])->assertRedirect();
        $this->assertDatabaseHas('buyers_comments', ['id' => 1, 'status' => 2]);
        $this->patchJson('/panel/buyer-comments/1', ['status' => 1])->assertStatus(422);
        $this->patchJson('/panel/buyer-comments/3', ['status' => 3])->assertStatus(422);
        $this->patchJson('/panel/buyer-comments/999', ['status' => 3])->assertNotFound();
    }

    public function test_access_requires_an_authorized_admin()
    {
        auth('admin')->user()->full_access = 3;
        $this->get('/panel/buyer-comments')->assertForbidden();
        $this->patch('/panel/buyer-comments/1', ['status' => 3])->assertForbidden();
        auth('admin')->logout();
        $this->getJson('/panel/buyer-comments')->assertUnauthorized();
        $this->patchJson('/panel/buyer-comments/1', ['status' => 3])->assertUnauthorized();
    }

    public function test_reminders_count_only_submitted_comments_and_share_one_query()
    {
        DB::enableQueryLog();
        $alert = view('panel.part.pending-buyer-comments', ['variant' => 'alert'])->render();
        $badge = view('panel.part.pending-buyer-comments', ['variant' => 'badge'])->render();
        $this->assertStringContainsString('1 دیدگاه خریداران در انتظار تأیید', $alert);
        $this->assertStringContainsString('status=2', $alert);
        $this->assertStringContainsString('1 دیدگاه خریداران در انتظار تأیید', $badge);
        $this->assertCount(1, DB::getQueryLog());

        DB::table('buyers_comments')->where('status', 2)->update(['status' => 3]);
        request()->attributes->remove('panel_pending_buyer_comment_count');
        $this->assertSame('', trim(view('panel.part.pending-buyer-comments', ['variant' => 'badge'])->render()));
        $this->assertStringContainsString('0 دیدگاه خریداران در انتظار تأیید', view('panel.part.pending-buyer-comments')->render());
    }

    public function test_restricted_admin_and_guest_do_not_query_or_see_comment_reminders()
    {
        auth('admin')->user()->full_access = 3;
        DB::enableQueryLog();
        $this->assertSame('', trim(view('panel.part.pending-buyer-comments')->render()));
        $this->assertSame('', trim(view('panel.part.pending-buyer-comments', ['variant' => 'badge'])->render()));
        auth('admin')->logout();
        $this->assertSame('', trim(view('panel.part.pending-buyer-comments')->render()));
        $this->assertCount(0, DB::getQueryLog());
    }
}
