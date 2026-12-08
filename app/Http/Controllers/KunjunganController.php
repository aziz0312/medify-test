<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\MasterItem;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\ResepItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $query = Kunjungan::with(['pasien', 'poli', 'dokter', 'billing']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('no_registrasi', 'LIKE', "%{$q}%")
                    ->orWhereHas('pasien', fn ($p) => $p->where('nama', 'LIKE', "%{$q}%")->orWhere('no_rm', 'LIKE', "%{$q}%"));
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kunjungans = $query->orderBy('id', 'desc')->get();
        return view('simrs.kunjungans.index', compact('kunjungans'));
    }

    public function create(Request $request)
    {
        $pasiens = Pasien::orderBy('nama')->get();
        $polis = Poli::orderBy('nama')->get();
        $dokters = Dokter::with('poli')->orderBy('nama')->get();
        $selectedPasienId = $request->pasien_id;

        return view('simrs.kunjungans.create', compact('pasiens', 'polis', 'dokters', 'selectedPasienId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'poli_id' => 'required|exists:polis,id',
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'nullable|string',
        ]);

        $next = (Kunjungan::withTrashed()->max('id') ?? 0) + 1;
        $kunjungan = Kunjungan::create([
            'no_registrasi' => 'REG-' . str_pad($next, 5, '0', STR_PAD_LEFT),
            'pasien_id' => $request->pasien_id,
            'poli_id' => $request->poli_id,
            'dokter_id' => $request->dokter_id,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'keluhan' => $request->keluhan,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('kunjungans.show', $kunjungan)->with('success', 'Kunjungan berhasil didaftarkan.');
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['pasien', 'poli', 'dokter', 'resepItems.masterItem', 'billing']);
        $items = MasterItem::orderBy('nama')->get();

        return view('simrs.kunjungans.show', compact('kunjungan', 'items'));
    }

    public function updateRekamMedis(Request $request, Kunjungan $kunjungan)
    {
        $request->validate([
            'keluhan' => 'nullable|string',
            'diagnosa' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'biaya_jasa' => 'required|integer|min:0',
            'status' => 'required|in:Menunggu,Diperiksa,Selesai',
        ]);

        $kunjungan->update($request->only(['keluhan', 'diagnosa', 'tindakan', 'biaya_jasa', 'status']));
        $this->syncBilling($kunjungan);

        return redirect()->route('kunjungans.show', $kunjungan)->with('success', 'Rekam medis & pemeriksaan diperbarui.');
    }

    public function addResep(Request $request, Kunjungan $kunjungan)
    {
        $request->validate([
            'master_item_id' => 'required|exists:master_items,id',
            'qty' => 'required|integer|min:1',
            'aturan_pakai' => 'nullable|string|max:255',
        ]);

        $item = MasterItem::findOrFail($request->master_item_id);
        $hargaJual = (int) round($item->harga_beli + ($item->harga_beli * $item->laba / 100));

        ResepItem::create([
            'kunjungan_id' => $kunjungan->id,
            'master_item_id' => $item->id,
            'qty' => $request->qty,
            'harga_satuan' => $hargaJual,
            'subtotal' => $hargaJual * $request->qty,
            'aturan_pakai' => $request->aturan_pakai,
        ]);

        $this->syncBilling($kunjungan);

        return redirect()->route('kunjungans.show', $kunjungan)->with('success', 'Obat berhasil ditambahkan ke resep.');
    }

    public function deleteResep(Kunjungan $kunjungan, ResepItem $resep)
    {
        if ($resep->kunjungan_id === $kunjungan->id) {
            $resep->delete();
            $this->syncBilling($kunjungan);
        }

        return redirect()->route('kunjungans.show', $kunjungan)->with('success', 'Item resep dihapus.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();
        return redirect()->route('kunjungans.index')->with('success', 'Kunjungan berhasil dihapus.');
    }

    public function exportPdf(Kunjungan $kunjungan)
    {
        $kunjungan->load(['pasien', 'poli', 'dokter', 'resepItems.masterItem']);
        $pdf = Pdf::loadView('simrs.pdf.rekam_medis', compact('kunjungan'));
        return $pdf->download('rekam-medis-' . $kunjungan->no_registrasi . '.pdf');
    }

    private function syncBilling(Kunjungan $kunjungan): void
    {
        if ($kunjungan->billing) {
            $totalObat = (int) $kunjungan->resepItems()->sum('subtotal');
            $totalJasa = (int) $kunjungan->biaya_jasa;
            $kunjungan->billing->update([
                'total_jasa' => $totalJasa,
                'total_obat' => $totalObat,
                'total_tagihan' => $totalJasa + $totalObat,
            ]);
        }
    }
}
