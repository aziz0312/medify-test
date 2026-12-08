<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $query = Billing::with(['kunjungan.pasien', 'kunjungan.poli']);
        if ($request->filled('status_bayar')) {
            $query->where('status_bayar', $request->status_bayar);
        }
        $billings = $query->orderBy('id', 'desc')->get();
        return view('simrs.billings.index', compact('billings'));
    }

    public function generate(Kunjungan $kunjungan)
    {
        $totalObat = (int) $kunjungan->resepItems()->sum('subtotal');
        $totalJasa = (int) $kunjungan->biaya_jasa;
        $totalTagihan = $totalJasa + $totalObat;

        $billing = $kunjungan->billing;
        if (!$billing) {
            $next = (Billing::max('id') ?? 0) + 1;
            $billing = Billing::create([
                'no_invoice' => 'INV-' . str_pad($next, 5, '0', STR_PAD_LEFT),
                'kunjungan_id' => $kunjungan->id,
                'total_jasa' => $totalJasa,
                'total_obat' => $totalObat,
                'total_tagihan' => $totalTagihan,
                'status_bayar' => 'Belum Lunas',
            ]);
        } else {
            $billing->update([
                'total_jasa' => $totalJasa,
                'total_obat' => $totalObat,
                'total_tagihan' => $totalTagihan,
            ]);
        }

        return redirect()->route('billings.show', $billing)->with('success', 'Invoice billing berhasil dibuat/diperbarui.');
    }

    public function show(Billing $billing)
    {
        $billing->load(['kunjungan.pasien', 'kunjungan.poli', 'kunjungan.dokter', 'kunjungan.resepItems.masterItem']);
        return view('simrs.billings.show', compact('billing'));
    }

    public function pay(Request $request, Billing $billing)
    {
        $request->validate([
            'metode_bayar' => 'required|in:Tunai,Transfer,BPJS',
        ]);

        $billing->update([
            'status_bayar' => 'Lunas',
            'metode_bayar' => $request->metode_bayar,
            'tanggal_bayar' => now(),
        ]);

        $billing->kunjungan->update(['status' => 'Selesai']);

        return redirect()->route('billings.show', $billing)->with('success', 'Pembayaran berhasil dicatat (Lunas).');
    }

    public function exportPdf(Billing $billing)
    {
        $billing->load(['kunjungan.pasien', 'kunjungan.poli', 'kunjungan.dokter', 'kunjungan.resepItems.masterItem']);
        $pdf = Pdf::loadView('simrs.pdf.invoice', compact('billing'));
        return $pdf->download('invoice-' . $billing->no_invoice . '.pdf');
    }
}
