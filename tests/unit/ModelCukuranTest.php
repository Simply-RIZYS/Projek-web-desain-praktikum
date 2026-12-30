<?php

use App\Libraries\PengelolaanAdmin;
use App\Libraries\PenyimpananData;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ModelCukuranTest extends CIUnitTestCase
{
    private string $tempDir;
    private PenyimpananData $store;
    private PengelolaanAdmin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        helper('als');

        $this->tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'als_model_test_' . bin2hex(random_bytes(4));
        mkdir($this->tempDir, 0777, true);

        $this->store = new PenyimpananData($this->tempDir);
        $this->admin = new PengelolaanAdmin($this->store);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->tempDir . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        if (is_dir($this->tempDir)) {
            rmdir($this->tempDir);
        }

        parent::tearDown();
    }

    public function testResolveFotoUrlDanUrutanModel(): void
    {
        $this->assertStringContainsString('assets/Foto/01-quiff-fade.png', resolve_foto_url('01-quiff-fade.png'));
        $dataUrl = 'data:image/jpeg;base64,AAAA';
        $this->assertSame($dataUrl, resolve_foto_url($dataUrl));

        $terurut = model_terurut([
            ['id' => 'M02', 'nama' => 'B', 'aktif' => false, 'urutan' => 1],
            ['id' => 'M03', 'nama' => 'C', 'aktif' => true, 'urutan' => 3],
            ['id' => 'M01', 'nama' => 'A', 'aktif' => true, 'urutan' => 2],
        ], true);

        $this->assertCount(2, $terurut);
        $this->assertSame('M01', $terurut[0]['id']);
        $this->assertSame('M03', $terurut[1]['id']);
    }

    public function testCrudDanProteksiHapusModelTerpakai(): void
    {
        $res1 = $this->admin->simpanModel([
            'nama'      => 'Textured Quiff Fade',
            'kategori'  => 'Laki-laki',
            'foto'      => '01-quiff-fade.png',
            'deskripsi' => 'Potongan quiff rapi',
            'urutan'    => 1,
            'aktif'     => true,
        ]);
        $this->assertNull($res1['galat']);

        $res2 = $this->admin->simpanModel([
            'nama'      => 'Pixie Cut',
            'kategori'  => 'Perempuan',
            'foto'      => '03-pixie-cut.png',
            'deskripsi' => 'Potongan pendek wanita',
            'urutan'    => 2,
            'aktif'     => true,
        ]);
        $this->assertNull($res2['galat']);

        $ubahUrutan = $this->admin->ubahUrutanModel('M02', 'naik');
        $this->assertNull($ubahUrutan['galat']);
        $daftar = $this->store->baca('model-cukuran');
        $this->assertSame('M02', $daftar[0]['id']);
        $this->assertSame(1, $daftar[0]['urutan']);

        $toggle = $this->admin->toggleAktifModel('M02');
        $this->assertNull($toggle['galat']);
        $this->assertFalse($this->store->baca('model-cukuran')[0]['aktif']);

        $this->store->tulis('pemesanan', [
            ['id' => 101, 'modelId' => 'M02'],
        ]);

        $hapusTerpakai = $this->admin->hapusModel('M02');
        $this->assertNotNull($hapusTerpakai['galat']);
        $this->assertStringContainsString('Nonaktifkan', $hapusTerpakai['galat']);

        $hapusAman = $this->admin->hapusModel('M01');
        $this->assertNull($hapusAman['galat']);
        $this->assertCount(1, $this->store->baca('model-cukuran'));
    }
}
