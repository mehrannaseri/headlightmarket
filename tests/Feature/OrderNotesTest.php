<?php

namespace Tests\Feature;

use App\Models\Order;
use Tests\TestCase;

class OrderNotesTest extends TestCase
{
    public function test_nested_payment_notes_render_without_exposing_payment_credentials()
    {
        $order = new Order(['notes' => [
            'torobpay' => ['token' => 'private-token', 'paymentPageUrl' => 'https://example.com/private-link', 'amount' => 5991880],
            'gateway_fee' => 798880, 'gateway_fee_percent' => 16,
            'description' => '<script>alert(1)</script>', 'cancelReason' => 'دلیل نمونه',
            'unexpected' => ['nested' => 'value'],
        ]]);
        $html = view('panel.order.notes', compact('order'))->render();
        $this->assertStringNotContainsString('798,880', $html);
        $this->assertStringNotContainsString('16٪', $html);
        $this->assertStringContainsString('دلیل نمونه', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString('private-token', $html);
        $this->assertStringNotContainsString('private-link', $html);
        $this->assertSame(['description', 'cancelReason'], array_keys($order->displayNotes()));
    }

    public function test_empty_and_legacy_notes_render()
    {
        foreach ([null, [], ['description' => 'توضیح قدیمی'], ['gateway_fee' => 0]] as $notes) {
            $order = new Order(['notes' => $notes]);
            $html = view('panel.order.notes', compact('order'))->render();
            $this->assertStringNotContainsString('کارمزد ترب‌پی', $html);
            if (isset($notes['description'])) $this->assertStringContainsString($notes['description'], $html);
        }
    }
}
