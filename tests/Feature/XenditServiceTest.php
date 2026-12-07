<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Pendaftaran;
use App\Services\XenditService;
use Tests\TestCase;

class XenditServiceTest extends TestCase
{
    protected XenditService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new XenditService();
    }

    protected function createSampleOrder(): Order
    {
        $pendaftaran = Pendaftaran::first();

        $order = Order::create([
            'pendaftaran_id' => $pendaftaran ? $pendaftaran->id : null,
            'customer_name' => 'Bapak Test Xendit',
            'customer_email' => 'test@elnara.com',
            'customer_phone' => '081234567890',
            'shipping_address' => 'Bandar Lampung',
            'total_amount' => 1500000,
            'order_status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_name' => 'Paket Sunat Super Klamp',
            'quantity' => 1,
            'price' => 1500000,
            'subtotal' => 1500000,
        ]);

        return $order;
    }

    public function test_create_virtual_account_payment(): void
    {
        $order = $this->createSampleOrder();

        $payment = $this->service->createPayment($order, 'virtual_account', 'BCA');

        $this->assertEquals('virtual_account', $payment->payment_method);
        $this->assertEquals('BCA', $payment->channel_code);
        $this->assertEquals('pending', $payment->payment_status);
        $this->assertNotEmpty($payment->virtual_account);
        $this->assertNotEmpty($payment->provider_payment_id);
        $this->assertNotNull($payment->expired_at);
        $this->assertEquals(1, $payment->logs()->count());

        $order->delete();
    }

    public function test_create_qris_payment(): void
    {
        $order = $this->createSampleOrder();

        $payment = $this->service->createPayment($order, 'qris', 'QRIS');

        $this->assertEquals('qris', $payment->payment_method);
        $this->assertEquals('QRIS', $payment->channel_code);
        $this->assertEquals('pending', $payment->payment_status);
        $this->assertNotEmpty($payment->qr_string);
        $this->assertNotNull($payment->expired_at);

        $order->delete();
    }

    public function test_create_ewallet_payment(): void
    {
        $order = $this->createSampleOrder();

        $payment = $this->service->createPayment($order, 'ewallet', 'DANA');

        $this->assertEquals('ewallet', $payment->payment_method);
        $this->assertEquals('DANA', $payment->channel_code);
        $this->assertEquals('pending', $payment->payment_status);
        $this->assertNotEmpty($payment->checkout_url);

        $order->delete();
    }

    public function test_create_cod_payment(): void
    {
        $order = $this->createSampleOrder();

        $payment = $this->service->createPayment($order, 'cod');

        $this->assertEquals('cod', $payment->payment_method);
        $this->assertEquals('offline', $payment->provider);
        $this->assertEquals('unpaid', $payment->payment_status);
        $this->assertEquals('menunggu_konfirmasi', $order->fresh()->order_status);

        $order->delete();
    }

    public function test_webhook_processing_updates_order_and_pendaftaran(): void
    {
        $order = $this->createSampleOrder();
        $payment = $this->service->createPayment($order, 'virtual_account', 'BNI');

        // Simulasi Webhook Sukses dari Xendit
        $webhookPayload = [
            'event' => 'payment.succeeded',
            'id' => 'evt-test-12345',
            'data' => [
                'id' => $payment->provider_payment_id,
                'payment_request_id' => $payment->provider_payment_id,
                'reference_id' => $payment->reference_id,
                'status' => 'SUCCEEDED',
                'amount' => $payment->amount,
            ],
        ];

        $updatedPayment = $this->service->processWebhook($webhookPayload, config('services.xendit.webhook_token'));

        $this->assertNotNull($updatedPayment);
        $this->assertEquals('paid', $updatedPayment->payment_status);
        $this->assertNotNull($updatedPayment->paid_at);
        $this->assertEquals('processing', $order->fresh()->order_status);

        if ($order->pendaftaran) {
            $this->assertEquals('lunas', $order->pendaftaran->fresh()->status_pembayaran);
            $this->assertEquals('dikonfirmasi', $order->pendaftaran->fresh()->status);
        }

        // Test Idempotensi: Kirim notifikasi yang sama kedua kali
        $idempotentPayment = $this->service->processWebhook($webhookPayload, config('services.xendit.webhook_token'));
        $this->assertEquals('paid', $idempotentPayment->payment_status);

        // Test Invalid Callback Token Rejection
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid Webhook Callback Token.');
        $this->service->processWebhook($webhookPayload, 'wrong_token');

        $order->delete();
    }
}
