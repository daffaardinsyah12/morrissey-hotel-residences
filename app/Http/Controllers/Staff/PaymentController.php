<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function verify(Request $request, Payment $payment)
    {
        if ($payment->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        $payment->update(['status' => 'terverifikasi', 'diverifikasi_oleh' => $request->user()->id, 'catatan' => null]);

        $reservation = $payment->reservation;
        if ($reservation->status === 'pending') {
            $reservation->update(['status' => 'confirmed']);
        }

        return back()->with('success', 'Pembayaran diverifikasi. Reservasi terkonfirmasi.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $data = $request->validate(['catatan' => ['required', 'string', 'max:200']]);

        if ($payment->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        $payment->update(['status' => 'ditolak', 'diverifikasi_oleh' => $request->user()->id, 'catatan' => $data['catatan']]);

        return back()->with('success', 'Pembayaran ditolak. Tamu bisa mengunggah ulang bukti bayar.');
    }
}
