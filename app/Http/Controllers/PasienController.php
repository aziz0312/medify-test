<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $query = Pasien::query();
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('no_rm', 'LIKE', "%{$q}%")
                    ->orWhere('nama', 'LIKE', "%{$q}%")
                    ->orWhere('nik', 'LIKE', "%{$q}%");
            });
        }
        $pasiens = $query->orderBy('id', 'desc')->get();
        return view('simrs.pasiens.index', compact('pasiens'));
    }

    public function create()
    {
        return view('simrs.pasiens.form', ['pasien' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'nullable|string|max:30',
            'alamat' => 'nullable|string',
        ]);
        $next = (Pasien::withTrashed()->max('id') ?? 0) + 1;
        Pasien::create([
            'no_rm' => 'RM-' . str_pad($next, 5, '0', STR_PAD_LEFT),
            'nama' => $request->nama,
            'nik' => $request->nik,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);
        return redirect()->route('pasiens.index')->with('success', 'Pasien berhasil didaftarkan.');
    }

    public function show(Pasien $pasien)
    {
        $pasien->load(['kunjungans.poli', 'kunjungans.dokter', 'kunjungans.billing']);
        return view('simrs.pasiens.show', compact('pasien'));
    }

    public function edit(Pasien $pasien)
    {
        return view('simrs.pasiens.form', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'nullable|string|max:30',
            'alamat' => 'nullable|string',
        ]);
        $pasien->update($request->only(['nama', 'nik', 'tanggal_lahir', 'jenis_kelamin', 'no_hp', 'alamat']));
        return redirect()->route('pasiens.index')->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('pasiens.index')->with('success', 'Pasien berhasil dihapus.');
    }
}
