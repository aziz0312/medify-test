<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index(Request $request)
    {
        $query = Dokter::with('poli');
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('kode', 'LIKE', "%{$q}%")
                    ->orWhere('nama', 'LIKE', "%{$q}%")
                    ->orWhere('spesialis', 'LIKE', "%{$q}%");
            });
        }
        $dokters = $query->orderBy('id', 'desc')->get();
        return view('simrs.dokters.index', compact('dokters'));
    }

    public function create()
    {
        $polis = Poli::orderBy('nama')->get();
        return view('simrs.dokters.form', ['dokter' => null, 'polis' => $polis]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'spesialis' => 'required|string|max:255',
            'poli_id' => 'nullable|exists:polis,id',
            'no_hp' => 'nullable|string|max:30',
        ]);
        $next = (Dokter::withTrashed()->max('id') ?? 0) + 1;
        Dokter::create([
            'kode' => 'DOK-' . str_pad($next, 3, '0', STR_PAD_LEFT),
            'nama' => $request->nama,
            'spesialis' => $request->spesialis,
            'poli_id' => $request->poli_id,
            'no_hp' => $request->no_hp,
        ]);
        return redirect()->route('dokters.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function edit(Dokter $dokter)
    {
        $polis = Poli::orderBy('nama')->get();
        return view('simrs.dokters.form', compact('dokter', 'polis'));
    }

    public function update(Request $request, Dokter $dokter)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'spesialis' => 'required|string|max:255',
            'poli_id' => 'nullable|exists:polis,id',
            'no_hp' => 'nullable|string|max:30',
        ]);
        $dokter->update($request->only(['nama', 'spesialis', 'poli_id', 'no_hp']));
        return redirect()->route('dokters.index')->with('success', 'Dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return redirect()->route('dokters.index')->with('success', 'Dokter berhasil dihapus.');
    }
}
