<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaketSunat;
use App\Models\Payment;
use App\Models\Pendaftaran;
use Tests\TestCase;

class PaymentCheckoutTest extends TestCase
{
    public function test_checkout_pendaftaran_with_virtual_account(): void
    {
        $paket = PaketSunat::first();

        $response = $this->post('/daftar-sunat', [
            'nama_anak' => 'Ananda Rafka Alfarizqi',
            'tanggal_lahir' => '2016-08-20',
            'jenis_kelamin' => 'Laki-laki',
            'nama_orang_tua' => 'Ibu Marlina',
            'no_whatsapp' => '082198765432',
            'alamat' => 'Jl. Raden Intan No. 5, Bandar Lampung',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => date('Y-m-d', strtotime('+3 days')),
            'sesi_waktu' => 'Sesi Pagi (08:00 - 12:00)',
            'payment_method' => 'virtual_account',
            'channel_code' => 'BCA',
            'metode_pembayaran' => 'BCA Virtual Account',
        ]);

        $pendaftaran = Pendaftaran::where('nama_anak', 'Ananda Rafka Alfarizqi')->latest()->first();
        $this->assertNotNull($pendaftaran);

        $order = Order::where('pendaftaran_id', $pendaftaran->id)->first();
        $this->assertNotNull($order);
        $this->assertEquals(1, $order->items()->count());

        $payment = Payment::where('order_id', $order->id)->first();
        $this->assertNotNull($payment);
        $this->assertEquals('virtual_account', $payment->payment_method);
        $this->assertEquals('BCA', $payment->channel_code);
        $this->assertEquals('pending', $payment->payment_status);

        // Redirects directly to e-tiket & bukti pendaftaran
        $response->assertRedirect(route('pendaftaran.tiket', $pendaftaran->token));

        // Test Instruction Page renders
        $instruksiRes = $this->get(route('pembayaran.instruksi', ['ref' => $payment->reference_id]));
        $instruksiRes->assertStatus(200);
        $instruksiRes->assertSee('BCA Virtual Account');
        $instruksiRes->assertSee($payment->virtual_account);

        // Test Realtime Status API
        $statusRes = $this->get(route('pembayaran.status', $payment->reference_id));
        $statusRes->assertStatus(200);
        $statusRes->assertJson([
            'success' => true,
            'payment_status' => 'pending',
            'is_paid' => false,
        ]);

        // Test Sandbox Simulate Success
        $simRes = $this->post(route('pembayaran.simulasi', $payment->reference_id));
        $simRes->assertRedirect(route('pembayaran.sukses', ['ref' => $payment->reference_id]));

        $this->assertEquals('paid', $payment->fresh()->payment_status);
        $this->assertEquals('lunas', $pendaftaran->fresh()->status_pembayaran);
        $this->assertEquals('dikonfirmasi', $pendaftaran->fresh()->status);

        // Test Success Page renders
        $suksesRes = $this->get(route('pembayaran.sukses', ['ref' => $payment->reference_id]));
        $suksesRes->assertStatus(200);
        $suksesRes->assertSee('Pembayaran Diterima!');

        $order->delete();
        $pendaftaran->delete();
    }

    public function test_checkout_pendaftaran_with_ewallet_and_simulator(): void
    {
        $paket = PaketSunat::first();

        $response = $this->post('/daftar-sunat', [
            'nama_anak' => 'Ananda Daffa Pratama',
            'tanggal_lahir' => '2018-05-12',
            'jenis_kelamin' => 'Laki-laki',
            'nama_orang_tua' => 'Bapak Rudi',
            'no_whatsapp' => '085211223344',
            'alamat' => 'Kedaton, Bandar Lampung',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => date('Y-m-d', strtotime('+4 days')),
            'sesi_waktu' => 'Sesi Pagi (08:00 - 12:00)',
            'payment_method' => 'ewallet',
            'channel_code' => 'DANA',
            'metode_pembayaran' => 'DANA E-Wallet',
        ]);

        $pendaftaran = Pendaftaran::where('nama_anak', 'Ananda Daffa Pratama')->latest()->first();
        $this->assertNotNull($pendaftaran);

        $payment = Payment::where('order_id', $pendaftaran->order->id)->first();
        $this->assertNotNull($payment);
        $this->assertEquals('ewallet', $payment->payment_method);
        $this->assertEquals('DANA', $payment->channel_code);

        // Simulator page renders 200 OK
        $simPageRes = $this->get(route('pembayaran.ewallet.simulator', ['ref' => $payment->reference_id]));
        $simPageRes->assertStatus(200);
        $simPageRes->assertSee('DANA');
        $simPageRes->assertSee('Rumah Sunat Elnara');

        $pendaftaran->order->delete();
        $pendaftaran->delete();
    }

    public function test_checkout_pendaftaran_with_qris_and_renders_qr_code(): void
    {
        $paket = PaketSunat::first();

        $response = $this->post('/daftar-sunat', [
            'nama_anak' => 'Ananda Alif Hidayat',
            'tanggal_lahir' => '2017-03-10',
            'jenis_kelamin' => 'Laki-laki',
            'nama_orang_tua' => 'Bapak Hendra',
            'no_whatsapp' => '085299887766',
            'alamat' => 'Sukarame, Bandar Lampung',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => date('Y-m-d', strtotime('+5 days')),
            'sesi_waktu' => 'Sesi Sore (15:00 - 18:00)',
            'payment_method' => 'qris',
            'channel_code' => 'QRIS',
            'metode_pembayaran' => 'QRIS (Semua Bank & E-Wallet)',
        ]);

        $pendaftaran = Pendaftaran::where('nama_anak', 'Ananda Alif Hidayat')->latest()->first();
        $this->assertNotNull($pendaftaran);

        $payment = Payment::where('order_id', $pendaftaran->order->id)->first();
        $this->assertNotNull($payment);
        $this->assertEquals('qris', $payment->payment_method);
        $this->assertNotNull($payment->qr_string);

        // Instruction page renders 200 OK and contains QR canvas & fallback elements
        $instruksiRes = $this->get(route('pembayaran.instruksi', ['ref' => $payment->reference_id]));
        $instruksiRes->assertStatus(200);
        $instruksiRes->assertSee('qris-qrcode');
        $instruksiRes->assertSee('qris-fallback-img');
        $instruksiRes->assertSee('js/qrcode.min.js');
        $instruksiRes->assertSee('Salin String QRIS');

        $pendaftaran->order->delete();
        $pendaftaran->delete();
    }

    public function test_checkout_seabank_and_dana_displays_direct_accounts_and_png_download(): void
    {
        $paket = PaketSunat::first();

        // 1. Uji Registrasi dengan SeaBank (No Rekening 901814432242)
        $response = $this->post('/daftar-sunat', [
            'nama_anak' => 'Ananda Fatih Azzam',
            'tanggal_lahir' => '2017-06-15',
            'jenis_kelamin' => 'Laki-laki',
            'nama_orang_tua' => 'Bapak Ahmad',
            'no_whatsapp' => '081367365235',
            'alamat' => 'Rajabasa, Bandar Lampung',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => date('Y-m-d', strtotime('+3 days')),
            'sesi_waktu' => 'Sesi Pagi (08:00 - 12:00)',
            'payment_method' => 'virtual_account',
            'channel_code' => 'SEABANK',
            'metode_pembayaran' => 'SeaBank Transfer (No. 901814432242)',
        ]);

        $pendaftaran = Pendaftaran::where('nama_anak', 'Ananda Fatih Azzam')->latest()->first();
        $this->assertNotNull($pendaftaran);

        $payment = Payment::where('order_id', $pendaftaran->order->id)->first();
        $this->assertNotNull($payment);
        $this->assertEquals('SEABANK', $payment->channel_code);
        $this->assertEquals('901814432242', $payment->virtual_account);

        // Halaman instruksi pembayaran menampilkan No Rekening SeaBank 901814432242 & DANA 081367365235
        $instruksiRes = $this->get(route('pembayaran.instruksi', ['ref' => $payment->reference_id]));
        $instruksiRes->assertStatus(200);
        $instruksiRes->assertSee('901814432242');
        $instruksiRes->assertSee('081367365235');
        $instruksiRes->assertSee('Unduh Bukti Pesanan (PNG)');
        $instruksiRes->assertSee('html2canvas');

        // Halaman E-Tiket / Bukti Pendaftaran menyediakan tombol Unduh Bukti Pesanan dan deskripsi metode bayar terpilih (tanpa blok daftar rekening ganda)
        $tiketRes = $this->get(route('pendaftaran.tiket', $pendaftaran->token));
        $tiketRes->assertStatus(200);
        $tiketRes->assertSee('Unduh Bukti Pesanan');
        $tiketRes->assertDontSee('Unduh Bukti Pesanan (PNG)');
        $tiketRes->assertSee('SeaBank Transfer (No. 901814432242)');
        $tiketRes->assertDontSee('Rekening Pembayaran &amp; E-Wallet Resmi Rumah Sunat', false);
        $tiketRes->assertSee('html2canvas');

        // Halaman form registrasi memuat nomor SeaBank & opsi QRIS (tanpa E-Wallet)
        $formRes = $this->get(route('pendaftaran.create'));
        $formRes->assertStatus(200);
        $formRes->assertSee('901814432242');
        $formRes->assertSee('QRIS');
        $formRes->assertDontSee('081367365235');
        $formRes->assertSee('Buat Pesanan');
        $formRes->assertDontSee('Unduh Bukti (PNG)');
        $formRes->assertSee('elnara_pendaftaran_draft_v1');

        $pendaftaran->order->delete();
        $pendaftaran->delete();
    }
}
