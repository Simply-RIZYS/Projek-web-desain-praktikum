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
            ['id' => 'L01', 'name' => 'Cukur Saja', 'category' => 'Cukur & Perawatan', 'active' => true],
        ];

        $this->assertSame(
            'Pilih minimal satu layanan.',
            $this->aturan->validasiLayanan([], $layanan)
        );
        $this->assertSame(
            'Paket tidak bisa digabung dengan layanan Cukur & Perawatan.',
            $this->aturan->validasiLayanan(['P01', 'L01'], $layanan)
        );
        $this->assertNull($this->aturan->validasiLayanan(['L01'], $layanan));
    }
}
