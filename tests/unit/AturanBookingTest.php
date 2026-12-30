<?php

use App\Libraries\AturanBooking;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AturanBookingTest extends CIUnitTestCase
{
    private AturanBooking $aturan;

    protected function setUp(): void
    {
        parent::setUp();
        helper('als');

        $this->aturan = new AturanBooking();
    }

    public function testTanggalHarusValidDanTidakBolehDiMasaLalu(): void
    {
        $kemarin = date('Y-m-d', strtotime('-1 day'));

        $this->assertTrue($this->aturan->tanggalValid(date('Y-m-d')));
        $this->assertFalse($this->aturan->tanggalValid($kemarin));
        $this->assertFalse($this->aturan->tanggalValid('2026-02-30'));
    }

    public function testSlotYangSudahDipesanTetapDitandaiPenuh(): void
    {
        $tanggal = date('Y-m-d', strtotime('+30 days'));
        $hari    = hari_indo()[(int) date('w', strtotime($tanggal))];
        $barber  = [
            'id'       => 5,
            'name'     => 'Contoh Barber',
            'schedule' => [$hari => [9, 10]],
        ];
        $pemesanan = [
            [
                'barberId' => 5,
                'date'     => $tanggal,
                'time'     => '09:00',
                'status'   => 'Diterima',
            ],
            [
                'barberId' => 5,
                'date'     => $tanggal,
                'time'     => '09:30',
                'status'   => 'Dibatalkan',
            ],
        ];

        $hasil = $this->aturan->hitungSlot($barber, $tanggal, $pemesanan);

        $this->assertSame('', $hasil['pesan']);
        $this->assertCount(2, $hasil['slots']);
        $this->assertTrue($hasil['slots'][0]['penuh']);
        $this->assertFalse($hasil['slots'][1]['penuh']);
    }

    public function testLayananHarusDipilihDanBolehDigabung(): void
    {
        $layanan = [
            ['id' => 'P01', 'name' => 'Paket Hemat', 'category' => 'Paket', 'active' => true],
            ['id' => 'P02', 'name' => 'Paket Royal', 'category' => 'Paket', 'active' => true],
            ['id' => 'L01', 'name' => 'Cukur Saja', 'category' => 'Cukur & Perawatan', 'active' => true],
            ['id' => 'L04', 'name' => 'Basic Color', 'category' => 'Warna & Styling Rambut', 'active' => true],
            ['id' => 'L05', 'name' => 'Perming', 'category' => 'Warna & Styling Rambut', 'active' => true],
            ['id' => 'L08', 'name' => 'Smoothing', 'category' => 'Warna & Styling Rambut', 'active' => true],
            ['id' => 'L10', 'name' => 'Highlight', 'category' => 'Warna & Styling Rambut', 'active' => true],
            ['id' => 'L11', 'name' => 'Warna Full', 'category' => 'Warna & Styling Rambut', 'active' => true],
            ['id' => 'L13', 'name' => 'Keramas', 'category' => 'Cukur & Perawatan', 'active' => true],
            ['id' => 'L14', 'name' => 'Keramas + Styling Produk', 'category' => 'Cukur & Perawatan', 'active' => true],
        ];

        $this->assertSame(
            'Pilih minimal satu layanan.',
            $this->aturan->validasiLayanan([], $layanan)
        );
        $this->assertSame(
            'Paket tidak bisa digabung dengan layanan Cukur & Perawatan.',
            $this->aturan->validasiLayanan(['P01', 'L01'], $layanan)
        );
        $this->assertSame(
            'Hanya satu paket yang boleh dipilih dalam satu booking.',
            $this->aturan->validasiLayanan(['P01', 'P02'], $layanan)
        );
        $this->assertSame(
            'Layanan yang sama tidak boleh dipilih lebih dari sekali.',
            $this->aturan->validasiLayanan(['L01', 'L01'], $layanan)
        );
        $this->assertNull($this->aturan->validasiLayanan(['L01'], $layanan));
        $this->assertSame(
            'Hanya satu layanan dari kategori Warna & Styling Rambut yang boleh dipilih.',
            $this->aturan->validasiLayanan(['L04', 'L05'], $layanan)
        );
        $this->assertSame(
            'Perming atau Smoothing sudah termasuk cukur gratis, jadi Cukur Saja tidak perlu dipilih.',
            $this->aturan->validasiLayanan(['L01', 'L05'], $layanan)
        );
        $this->assertSame(
            'Perming atau Smoothing sudah termasuk cukur gratis, jadi Cukur Saja tidak perlu dipilih.',
            $this->aturan->validasiLayanan(['L01', 'L08'], $layanan)
        );
        $this->assertNull($this->aturan->validasiLayanan(['L04'], $layanan));
        $this->assertSame(
            'Keramas + Styling sudah termasuk keramas, jadi Keramas tidak bisa dipilih.',
            $this->aturan->validasiLayanan(['L13', 'L14'], $layanan)
        );
    }
}
