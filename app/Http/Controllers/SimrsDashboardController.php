<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\MasterItem;
use App\Models\Pasien;
use App\Models\Poli;

class SimrsDashboardController extends Controller
{
    public function index()
    {
        return view('simrs.dashboard', [
            'totalPasien' => Pasien::count(),
            'totalDokter' => Dokter::count(),
            'totalPoli' => Poli::count(),
            'totalKunjungan' => Kunjungan::count(),
            'billingBelumLunas' => Billing::where('status_bayar', 'Belum Lunas')->count(),
            'totalMasterItem' => MasterItem::count(),
            'kunjunganTerbaru' => Kunjungan::with(['pasien', 'poli', 'dokter'])->orderBy('id', 'desc')->limit(5)->get(),
        ]);
    }
}
