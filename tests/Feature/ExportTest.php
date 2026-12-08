<?php

namespace Tests\Feature;

use App\Models\KategoriItem;
use App\Models\MasterItem;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ExportTest extends TestCase
{
    use DatabaseTransactions;

    public function test_kategori_pdf_and_master_items_excel_download()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $kategori = KategoriItem::create([
            'kode' => 'KAT-TEST',
            'nama' => 'Kategori Uji',
        ]);

        $item = MasterItem::create([
            'kode' => '99999',
            'nama' => 'Obat Uji',
            'harga_beli' => 10000,
            'laba' => 25,
            'supplier' => 'Tokopaedi',
            'jenis' => 'Obat',
        ]);
        $item->kategoris()->attach($kategori->id);

        $pdfResponse = $this->actingAs($admin)->get('/kategori-items/pdf/' . $kategori->kode);
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdfResponse->getContent());

        $excelResponse = $this->actingAs($admin)->get('/master-items/excel');
        $excelResponse->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            $excelResponse->headers->get('content-type')
        );
        $this->assertStringStartsWith('PK', $excelResponse->streamedContent());
    }
}
