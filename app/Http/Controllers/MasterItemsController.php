<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use App\Models\MasterItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $data_search = $this->buildFilteredQuery($request)
            ->select('id', 'kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'foto')
            ->orderBy('id')
            ->get()
            ->map(function ($item) {
                return [
                    'kode' => $item->kode,
                    'nama' => $item->nama,
                    'jenis' => $item->jenis,
                    'harga_beli' => $item->harga_beli,
                    'laba' => $item->laba,
                    'supplier' => $item->supplier,
                    'foto' => $item->foto ? asset('storage/' . $item->foto) : null,
                    'kategoris' => $item->kategoris->pluck('nama')->values(),
                ];
            });

        return response()->json([
            'status' => 200,
            'data' => $data_search,
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = null;
            $selectedKategoris = [];
        } else {
            $item = MasterItem::with('kategoris')->findOrFail($id);
            $selectedKategoris = $item->kategoris->pluck('id')->toArray();
        }

        $data['item'] = $item;
        $data['method'] = $method;
        $data['kategoris'] = KategoriItem::orderBy('nama')->get();
        $data['selectedKategoris'] = $selectedKategoris;

        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::with('kategoris')->where('kode', $kode)->firstOrFail();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga_beli' => 'required|integer|min:0',
            'laba' => 'required|integer|min:0',
            'supplier' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'kategoris' => 'nullable|array',
            'kategoris.*' => 'exists:kategori_items,id',
        ]);

        if ($method == 'new') {
            $data_item = new MasterItem;
            $nextNumber = (MasterItem::withTrashed()->max('id') ?? 0) + 1;
            $kode = str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = MasterItem::findOrFail($id);
            $kode = $data_item->kode;
        }

        if ($request->hasFile('foto')) {
            if ($data_item->foto && Storage::disk('public')->exists($data_item->foto)) {
                Storage::disk('public')->delete($data_item->foto);
            }
            $data_item->foto = $request->file('foto')->store('master_items', 'public');
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;
        $data_item->save();

        $data_item->kategoris()->sync($request->input('kategoris', []));

        return redirect('master-items');
    }

    public function delete($id)
    {
        MasterItem::findOrFail($id)->delete();
        return redirect('master-items');
    }

    public function exportPdf(Request $request)
    {
        $items = $this->buildFilteredQuery($request)->orderBy('id')->get();
        $pdf = Pdf::loadView('master_items.pdf.list', compact('items'));
        return $pdf->download('master-items.pdf');
    }

    public function exportExcel(Request $request)
    {
        $items = $this->buildFilteredQuery($request)->orderBy('id')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Master Items');

        $headers = ['No', 'Nama Kategori', 'Nama Items', 'Nama Supplier', 'Harga', 'Laba', 'Harga Jual'];
        $sheet->fromArray($headers, null, 'A1');

        $row = 2;
        foreach ($items as $index => $item) {
            $kategoriNames = $item->kategoris->pluck('nama')->implode(', ');
            $hargaJual = (int) round($item->harga_beli + ($item->harga_beli * $item->laba / 100));

            $sheet->fromArray([
                $index + 1,
                $kategoriNames,
                $item->nama,
                $item->supplier,
                $item->harga_beli,
                $item->laba,
                $hargaJual,
            ], null, 'A' . $row);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'master-items.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportSinglePdf($kode)
    {
        $data = MasterItem::with('kategoris')->where('kode', $kode)->firstOrFail();
        $pdf = Pdf::loadView('master_items.pdf.single', compact('data'));
        return $pdf->download('master-item-' . $data->kode . '.pdf');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach ($data as $item) {
            $kode = str_pad($item->id, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }

        return redirect('master-items');
    }

    private function buildFilteredQuery(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $query = MasterItem::with('kategoris');

        if (!empty($kode)) {
            $query->where('kode', 'LIKE', '%' . $kode . '%');
        }
        if (!empty($nama)) {
            $query->where('nama', 'LIKE', '%' . $nama . '%');
        }
        if ($hargamin !== null && $hargamin !== '') {
            $query->where('harga_beli', '>=', $hargamin);
        }
        if ($hargamax !== null && $hargamax !== '') {
            $query->where('harga_beli', '<=', $hargamax);
        }

        return $query;
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];
        return $array[rand(0, 4)];
    }

    private function getRandomJenis()
    {
        $array = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];
        return $array[rand(0, 4)];
    }
}
