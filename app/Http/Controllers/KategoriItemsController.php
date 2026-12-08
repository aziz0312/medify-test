<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KategoriItemsController extends Controller
{
    public function index()
    {
        return view('kategori_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $query = KategoriItem::withCount('masterItems');

        if (!empty($kode)) {
            $query->where('kode', 'LIKE', '%' . $kode . '%');
        }
        if (!empty($nama)) {
            $query->where('nama', 'LIKE', '%' . $nama . '%');
        }

        $data = $query->orderBy('id')->get();

        return response()->json([
            'status' => 200,
            'data' => $data,
        ]);
    }

    public function formView($method, $id = 0)
    {
        $kategori = $method === 'new' ? null : KategoriItem::findOrFail($id);

        return view('kategori_items.form.index', [
            'kategori' => $kategori,
            'method' => $method,
        ]);
    }

    public function singleView($kode)
    {
        $data = KategoriItem::with('masterItems')->where('kode', $kode)->firstOrFail();

        return view('kategori_items.single.index', compact('data'));
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        if ($method === 'new') {
            $kategori = new KategoriItem;
            $nextNumber = (KategoriItem::withTrashed()->max('id') ?? 0) + 1;
            $kategori->kode = 'KAT-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        } else {
            $kategori = KategoriItem::findOrFail($id);
        }

        $kategori->nama = $request->nama;
        $kategori->save();

        return redirect('kategori-items');
    }

    public function delete($id)
    {
        KategoriItem::findOrFail($id)->delete();
        return redirect('kategori-items');
    }

    public function exportPdf($kode)
    {
        $data = KategoriItem::with('masterItems')->where('kode', $kode)->firstOrFail();
        $pdf = Pdf::loadView('kategori_items.pdf.single', compact('data'));
        return $pdf->download('kategori-' . $data->kode . '.pdf');
    }
}
