<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentLog;
use App\Models\Pendaftaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentArchitectureTest extends TestCase
{
    public function test_xendit_configuration_exists(): void
    {
        $this->assertNotEmpty(config('services.xendit.base_url'));
        $this->assertEquals('https://api.xendit.co', config('services.xendit.base_url'));
        $this->assertArrayHasKey('secret_key', config('services.xendit'));
        $this->assertArrayHasKey('webhook_token', config('services.xendit'));
    }

    public function test_order_and_payment_relationships(): void
    {
        $pendaftaran = Pendaftaran::first();

        $order = Order::create([
            'pendaftaran_id' => $pendaftaran ? $pendaftaran->id : null,
            'customer_name' => 'Bapak Test Order',
            'customer_email' => 'test@order.com',
            'customer_phone' => '081234567890',
            'shipping_address' => 'Bandar Lampung',
            'total_amount' => 1500000,
            'order_status' => 'pending',
        ]);

        $this->assertStringStartsWith('ORD-', $order->order_number);

        $item = OrderItem::create([
            'order_id' => $order->id,
            'product_name' => 'Layanan Khitan Modern',
            'quantity' => 1,
            'price' => 1500000,
            'subtotal' => 1500000,
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'provider' => 'xendit',
            'payment_method' => 'virtual_account',
            'channel_code' => 'BCA',
            'provider_payment_id' => 'pr-test-123',
            'virtual_account' => '88081234567890',
            'amount' => 1500000,
            'payment_status' => 'pending',
        ]);

        $this->assertStringStartsWith('PAY-', $payment->reference_id);

        $log = PaymentLog::create([
            'payment_id' => $payment->id,
            'event_type' => 'test.created',
            'payload' => ['foo' => 'bar'],
        ]);

        $this->assertEquals(1, $order->items()->count());
        $this->assertEquals(1, $order->payments()->count());
        $this->assertEquals($order->id, $payment->order->id);
        $this->assertEquals(1, $payment->logs()->count());
        $this->assertEquals(['foo' => 'bar'], $log->payload);

        $order->delete();
    }
}
