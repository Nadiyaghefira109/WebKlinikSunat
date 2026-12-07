<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\XenditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    protected XenditService $xenditService;

    public function __construct(XenditService $xenditService)
    {
        $this->xenditService = $xenditService;
    }

    /**
     * Halaman Instruksi Pembayaran (VA, E-Wallet, QRIS, COD)
     */
    public function instruksi(Request $request)
    {
        $ref = $request->query('ref');

        if (!$ref) {
            return redirect()->route('home')->with('error', 'Referensi transaksi tidak ditemukan.');
        }

        $payment = Payment::with(['order.items', 'order.pendaftaran.paketSunat', 'order.pendaftaran.dokter'])
            ->where('reference_id', $ref)
            ->firstOrFail();

        // Jika sudah dibayar, langsung arahkan ke halaman sukses
        if ($payment->isPaid()) {
            return redirect()->route('pembayaran.sukses', ['ref' => $ref]);
        }

        return view('pembayaran.instruksi', compact('payment'));
    }

    /**
     * Cek Status Transaksi secara Realtime (AJAX Polling)
     */
    public function checkStatus(string $referenceId): JsonResponse
    {
        $payment = Payment::where('reference_id', $referenceId)->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'reference_id' => $payment->reference_id,
            'payment_status' => $payment->payment_status,
            'is_paid' => $payment->isPaid(),
            'is_expired' => $payment->isExpired(),
            'paid_at' => $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i:s') : null,
            'redirect_url' => route('pembayaran.sukses', ['ref' => $payment->reference_id]),
        ]);
    }

    /**
     * Tombol Simulasi Pembayaran Sukses (Sandbox Testing Mode)
     */
    public function simulateSuccess(string $referenceId)
    {
        $payment = Payment::where('reference_id', $referenceId)->firstOrFail();

        $this->xenditService->simulatePaymentSuccess($payment);

        return redirect()->route('pembayaran.sukses', ['ref' => $referenceId])
            ->with('success', 'Simulasi Pembayaran Berhasil! Status pembayaran telah diperbarui menjadi PAID (LUNAS).');
    }

    /**
     * Halaman Simulasi Interaktif E-Wallet (DANA, GoPay, OVO, ShopeePay) di Sandbox Mode
     */
    public function ewalletSimulator(Request $request)
    {
        $ref = $request->query('ref');

        if (!$ref) {
            return redirect()->route('home');
        }

        $payment = Payment::with(['order.items', 'order.pendaftaran.paketSunat'])
            ->where('reference_id', $ref)
            ->firstOrFail();

        if ($payment->isPaid()) {
            return redirect()->route('pembayaran.sukses', ['ref' => $ref]);
        }

        return view('pembayaran.ewallet-simulator', compact('payment'));
    }

    /**
     * Halaman Konfirmasi Pembayaran Berhasil
     */
    public function sukses(Request $request)
    {
        $ref = $request->query('ref');

        if (!$ref) {
            return redirect()->route('home');
        }

        $payment = Payment::with(['order.items', 'order.pendaftaran.paketSunat', 'order.pendaftaran.dokter'])
            ->where('reference_id', $ref)
            ->firstOrFail();

        return view('pembayaran.sukses', compact('payment'));
    }
}
