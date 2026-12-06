<?php

namespace App\Libraries;

/**
 * Pengelolaan notifikasi per pengguna.
 *
 * Notifikasi disimpan di assets/data/notifikasi.json. Class ini hanya
 * mengurus data (tambah, daftar, tandai dibaca, hapus); controller
 * mengatur akses dan tampilan.
 */
class PengelolaanNotifikasi
{
    private PenyimpananData $penyimpanan;

    public function __construct(?PenyimpananData $penyimpanan = null)
    {
        $this->penyimpanan = $penyimpanan ?? new PenyimpananData();
    }

    /**
     * Tambah satu notifikasi untuk pengguna.
     */
    public function tambah(int $userId, string $teks): bool
    {
        $teks = trim($teks);

        if ($userId <= 0 || $teks === '') {
            return false;
        }

        $daftar = $this->penyimpanan->baca('notifikasi');

        array_unshift($daftar, [
            'id'     => $this->idBerikutnya($daftar),
            'userId' => $userId,
            'text'   => $teks,
            'time'   => date('Y-m-d\TH:i:s'),
            'read'   => false,
        ]);

        $this->penyimpanan->tulis('notifikasi', $daftar);

        return true;
    }

    /**
     * Kirim notifikasi ke semua pengguna dengan peran tertentu.
     */
    public function tambahUntukPeran(string $peran, string $teks): void
    {
        foreach ($this->penyimpanan->baca('pengguna') as $pengguna) {
            if (($pengguna['role'] ?? '') === $peran) {
                $this->tambah((int) ($pengguna['id'] ?? 0), $teks);
            }
        }
    }

    /**
     * @return list<array<string, mixed>> Terbaru lebih dulu.
     */
    public function milik(int $userId): array
    {
        $hasil = [];

        foreach ($this->penyimpanan->baca('notifikasi') as $baris) {
            if ((int) ($baris['userId'] ?? 0) === $userId) {
                $hasil[] = $baris;
            }
        }

        usort(
            $hasil,
            static fn (array $a, array $b): int => (int) ($b['id'] ?? 0) <=> (int) ($a['id'] ?? 0)
        );

        return $hasil;
    }

    public function jumlahBelumDibaca(int $userId): int
    {
        $jumlah = 0;

        foreach ($this->penyimpanan->baca('notifikasi') as $baris) {
            if ((int) ($baris['userId'] ?? 0) === $userId && empty($baris['read'])) {
                $jumlah++;
            }
        }

        return $jumlah;
    }

    public function tandaiSemuaDibaca(int $userId): int
    {
        $daftar = $this->penyimpanan->baca('notifikasi');
        $ubah   = 0;

        foreach ($daftar as $i => $baris) {
            if ((int) ($baris['userId'] ?? 0) === $userId && empty($baris['read'])) {
                $daftar[$i]['read'] = true;
                $ubah++;
            }
        }

        if ($ubah > 0) {
            $this->penyimpanan->tulis('notifikasi', $daftar);
        }

        return $ubah;
    }

    public function hapusMilik(int $userId): int
    {
        $daftar = $this->penyimpanan->baca('notifikasi');
        $sisa   = [];
        $hapus  = 0;

        foreach ($daftar as $baris) {
            if ((int) ($baris['userId'] ?? 0) === $userId) {
                $hapus++;
                continue;
            }

            $sisa[] = $baris;
        }

        if ($hapus > 0) {
            $this->penyimpanan->tulis('notifikasi', $sisa);
        }

        return $hapus;
    }

    private function idBerikutnya(array $daftar): int
    {
        $max = 0;

        foreach ($daftar as $baris) {
            $id = (int) ($baris['id'] ?? 0);
            if ($id > $max) {
                $max = $id;
            }
        }

        return $max + 1;
    }
}
