<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\Http\Request;

class PoliController extends Controller
{
    public function index(Request $request)
    {
        $query = Poli::withCount('dokters');
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('kode', 'LIKE', "%{$q}%")->orWhere('nama', 'LIKE', "%{$q}%");
            });
        }
        $polis = $query->orderBy('id', 'desc')->get();
        return view('simrs.polis.index', compact('polis'));
    }

    public function create()
    {
        return view('simrs.polis.form', ['poli' => null]);
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        $next = (Poli::withTrashed()->max('id') ?? 0) + 1;
        Poli::create([
            'kode' => 'POL-' . str_pad($next, 3, '0', STR_PAD_LEFT),
            'nama' => $request->nama,
        ]);
        return redirect()->route('polis.index')->with('success', 'Poli berhasil ditambahkan.');
    }

    public function edit(Poli $poli)
    {
        return view('simrs.polis.form', compact('poli'));
    }

    public function update(Request $request, Poli $poli)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        $poli->update(['nama' => $request->nama]);
        return redirect()->route('polis.index')->with('success', 'Poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli)
    {
        $poli->delete();
        return redirect()->route('polis.index')->with('success', 'Poli berhasil dihapus.');
    }
}
