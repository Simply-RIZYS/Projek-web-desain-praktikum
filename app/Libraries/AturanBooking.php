<?php

namespace App\Libraries;

/**
 * Aturan bisnis untuk tanggal, slot waktu, dan pilihan layanan booking.
 *
 * Class ini tidak menyentuh session atau redirect. Tugasnya hanya
 * memvalidasi dan menghitung, sehingga mudah diuji dan dijelaskan.
 */
class AturanBooking
{
    /** Status yang masih mengunci slot. */
    private const STATUS_AKTIF = ['Diterima', 'Hadir', 'Sedang Dilayani'];

    public function tanggalValid(string $tanggal): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return false;
        }

        $waktu = strtotime($tanggal . ' 00:00:00');
        if ($waktu === false || date('Y-m-d', $waktu) !== $tanggal) {
            return false;
        }

        return $tanggal >= date('Y-m-d');
    }

    /**
     * @return array{pesan: string, slots: list<array{jam: string, tampil: string, penuh: bool, lewat: bool}>}
     */
    public function hitungSlot(array $barber, string $tanggal, array $pemesanan): array
    {
        $waktuTanggal = strtotime($tanggal . ' 00:00:00');
        $hari         = hari_indo()[(int) date('w', $waktuTanggal)];
        $jadwal       = $barber['schedule'][$hari] ?? null;

        if (!$jadwal) {
            return [
                'pesan' => $barber['name'] . ' libur setiap hari ' . $hari . '.',
                'slots' => [],
            ];
        }

        $terpakai = $this->slotTerpakai($pemesanan, (int) $barber['id'], $tanggal);
        $sekarang = time();
        $hariIni  = $tanggal === date('Y-m-d');
        $slots    = [];

        for ($jam = (int) $jadwal[0]; $jam < (int) $jadwal[1]; $jam++) {
            for ($menit = 0; $menit < 60; $menit += 30) {
                $nilai = sprintf('%02d:%02d', $jam, $menit);
                $waktu = strtotime($tanggal . ' ' . $nilai . ':00');

                $slots[] = [
                    'jam'    => $nilai,
                    'tampil' => jam_tampil($nilai),
                    'penuh'  => in_array($nilai, $terpakai, true),
                    'lewat'  => $hariIni && $waktu <= $sekarang,
                ];
            }
        }

        return ['pesan' => '', 'slots' => $slots];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function layananTerpilih(array $ids, array $layanan): array
    {
        $hasil = [];

        foreach ($ids as $id) {
            $ditemukan = cari_layanan($layanan, $id);
            if ($ditemukan !== null) {
                $hasil[] = $ditemukan;
            }
        }

        return $hasil;
    }

    /**
     * @param list<string> $ids
     */
    public function validasiLayanan(array $ids, array $layanan): ?string
    {
        if ($ids === []) {
            return 'Pilih minimal satu layanan.';
        }

        if (count($ids) > 3) {
            return 'Maksimal 3 layanan dalam satu booking.';
        }

        $terpilih = $this->layananTerpilih($ids, $layanan);

        if (count($terpilih) !== count($ids)) {
            return 'Ada layanan yang tidak ditemukan.';
        }

        $paket           = [];
        $warna           = [];
        $idSet           = [];
        $adaCukurPerawat = false;

        foreach ($terpilih as $item) {
            if (empty($item['active'])) {
                return 'Layanan "' . $item['name'] . '" sedang tidak aktif.';
            }

            $idSet[] = (string) $item['id'];

            if (($item['category'] ?? '') === 'Paket') {
                $paket[] = $item;
            }

            if (($item['category'] ?? '') === 'Cukur & Perawatan') {
                $adaCukurPerawat = true;
            }

            if (in_array((string) $item['id'], ['L04', 'L10', 'L11'], true)) {
                $warna[] = $item;
            }
        }

        if (count($paket) > 1) {
            return 'Hanya satu paket yang boleh dipilih dalam satu booking.';
        }

        if ($paket !== [] && $adaCukurPerawat) {
            return 'Paket tidak bisa digabung dengan layanan Cukur & Perawatan.';
        }

        if (count($warna) > 1) {
            return 'Hanya satu layanan pewarnaan: Basic Color, Highlight, atau Warna Full.';
        }

        if (in_array('L08', $idSet, true) && (in_array('L01', $idSet, true) || in_array('L05', $idSet, true))) {
            return 'Smoothing sudah termasuk cukur gratis, jadi Cukur Saja dan Perming tidak bisa dipilih.';
        }

        if (in_array('L14', $idSet, true) && in_array('L13', $idSet, true)) {
            return 'Keramas + Styling sudah termasuk keramas, jadi Keramas tidak bisa dipilih.';
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private function slotTerpakai(array $pemesanan, int $barberId, string $tanggal): array
    {
        $hasil = [];

        foreach ($pemesanan as $booking) {
            if ((int) ($booking['barberId'] ?? 0) === $barberId
                && ($booking['date'] ?? '') === $tanggal
                && in_array($booking['status'] ?? '', self::STATUS_AKTIF, true)) {
                $hasil[] = (string) ($booking['time'] ?? '');
            }
        }

        return $hasil;
    }
}
