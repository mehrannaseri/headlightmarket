<?php
namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PendingOrderNotificationTest extends TestCase
{
    public function test_alerts_cover_active_fulfilment_statuses_and_badge_counts_pending_only()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->integer('status');
        });
        DB::table('orders')->insert(array_map(function ($status) { return ['status' => $status]; }, [0, 1, 1, 2, 3, 4, -1]));
        $admin = new Admin();
        $admin->full_access = 1;
        $this->actingAs($admin, 'admin');
        DB::enableQueryLog();
        $alert = view('panel.part.pending-orders', ['variant' => 'alert'])->render();
        $badge = view('panel.part.pending-orders', ['variant' => 'badge'])->render();
        $this->assertStringContainsString('2 سفارش در انتظار تأیید', $alert);
        $this->assertStringContainsString('status=pending', $alert);
        $this->assertStringContainsString('2 سفارش در انتظار تأیید', $badge);
        $this->assertStringContainsString('1 سفارش تأییدشده', $alert);
        $this->assertStringContainsString('1 سفارش ارسال‌شده', $alert);
        $this->assertStringContainsString('status=accepted', $alert);
        $this->assertStringContainsString('status=shipping', $alert);
        $this->assertSame(3, substr_count($alert, 'role="alert"'));
        $this->assertCount(1, DB::getQueryLog());
        // a status with nothing waiting gets no box
        request()->attributes->remove('panel_follow_up_order_counts');
        DB::table('orders')->whereIn('status', [2, 3])->update(['status' => 4]);
        $somePending = view('panel.part.pending-orders')->render();
        $this->assertSame(1, substr_count($somePending, 'role="alert"'));
        $this->assertStringContainsString('2 سفارش در انتظار تأیید', $somePending);
        $this->assertStringNotContainsString('سفارش تأییدشده', $somePending);
        $this->assertStringNotContainsString('سفارش ارسال‌شده', $somePending);

        // no orders to follow up: no order text at all
        request()->attributes->remove('panel_follow_up_order_counts');
        DB::table('orders')->update(['status' => 4]);
        $this->assertSame('', trim(view('panel.part.pending-orders')->render()));
        DB::table('orders')->delete();
        request()->attributes->remove('panel_follow_up_order_counts');
        $this->assertSame('', trim(view('panel.part.pending-orders')->render()));
        Schema::drop('orders');
    }

    public function test_restricted_admin_does_not_query_or_see_notifications()
    {
        $admin = new Admin();
        $admin->full_access = 3;
        $this->actingAs($admin, 'admin');
        $this->assertSame('', trim(view('panel.part.pending-orders')->render()));
    }
}
