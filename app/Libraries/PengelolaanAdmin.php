<?php

namespace App\Libraries;

/**
 * Pengelolaan katalog layanan dan data pencukur oleh admin.
 *
 * Class ini memegang aturan bisnis CRUD (validasi, pencarian, tulis data).
 * Controller hanya mengatur alur: menampilkan form, redirect, dan flash message.
 */
class PengelolaanAdmin
{
    private PenyimpananData $penyimpanan;

    public function __construct(?PenyimpananData $penyimpanan = null)
    {
        helper('als');

        $this->penyimpanan = $penyimpanan ?? new PenyimpananData();
    }

    /**
     * Simpan layanan (tambah atau edit).
     *
     * @param array<string, mixed> $input
     * @return array{galat: string|null, lama: array<string, mixed>, pesan: string|null}
     */
    public function simpanLayanan(array $input): array
    {
        $id         = trim((string) ($input['id'] ?? ''));
        $name       = trim((string) ($input['name'] ?? ''));
        $desc       = trim((string) ($input['desc'] ?? ''));
        $category   = trim((string) ($input['category'] ?? ''));
        $price      = (int) ($input['price'] ?? 0);
        $priceLabel = trim((string) ($input['priceLabel'] ?? ''));
        $active     = (bool) ($input['active'] ?? false);

        $lama = [
            'id'         => $id !== '' ? $id : null,
            'name'       => $name,
            'desc'       => $desc,
            'category'   => $category,
            'price'      => $price,
            'priceLabel' => $priceLabel,
            'active'     => $active,
        ];

        if ($name === '') {
            return ['galat' => 'Nama layanan wajib diisi.', 'lama' => $lama, 'pesan' => null];
        }

        $daftar = $this->penyimpanan->baca('layanan');

        if ($id !== '') {
            $ditemukan = false;

            foreach ($daftar as $i => $baris) {
                if ((string) $baris['id'] === $id) {
                    $daftar[$i] = array_merge($baris, $lama);
                    $ditemukan  = true;
                    break;
                }
            }

            if (!$ditemukan) {
                return ['galat' => 'Layanan yang akan diedit tidak ditemukan.', 'lama' => $lama, 'pesan' => null];
            }

            $pesan = 'Layanan berhasil diperbarui.';
        } else {
            $max = 0;

            foreach ($daftar as $baris) {
                $angka = (int) preg_replace('/\D/', '', (string) $baris['id']);
                if ($angka > $max) {
                    $max = $angka;
                }
            }

            $lama['id'] = 'L' . str_pad((string) ($max + 1), 2, '0', STR_PAD_LEFT);
            $daftar[]   = $lama;
            $pesan      = 'Layanan baru ditambahkan.';
        }

        $this->penyimpanan->tulis('layanan', $daftar);

        return ['galat' => null, 'lama' => $lama, 'pesan' => $pesan];
    }

    /**
     * @return array{galat: string|null, pesan: string|null}
     */
    public function hapusLayanan($id): array
    {
        $daftar = $this->penyimpanan->baca('layanan');
        $index  = $this->indexBerdasarkanId($daftar, $id);

        if ($index === null) {
            return ['galat' => 'Layanan tidak ditemukan.', 'pesan' => null];
        }

        foreach ($this->penyimpanan->baca('pemesanan') as $booking) {
            if (in_array((string) $id, id_layanan_booking($booking), true)) {
                return ['galat' => 'Layanan sudah dipakai pada booking sehingga tidak dapat dihapus.', 'pesan' => null];
            }
        }

        $nama = $daftar[$index]['name'];
        array_splice($daftar, $index, 1);
        $this->penyimpanan->tulis('layanan', $daftar);

        return ['galat' => null, 'pesan' => $nama . ' berhasil dihapus.'];
    }

    /**
     * Simpan pencukur (tambah atau edit) beserta jadwal mingguan.
     *
     * @param array<string, mixed> $input
     * @return array{galat: string|null, lama: array<string, mixed>, pesan: string|null}
     */
    public function simpanPencukur(array $input): array
    {
        $id     = trim((string) ($input['id'] ?? ''));
        $name   = trim((string) ($input['name'] ?? ''));
        $desc   = trim((string) ($input['desc'] ?? ''));
        $online = (bool) ($input['online'] ?? false);

        $buka  = is_array($input['buka'] ?? null) ? $input['buka'] : [];
        $mulai = is_array($input['mulai'] ?? null) ? $input['mulai'] : [];
        $tutup = is_array($input['selesai'] ?? null) ? $input['selesai'] : [];

        $schedule = [];
        $galat    = null;

        foreach (hari_indo() as $hari) {
            if (!isset($buka[$hari])) {
                $schedule[$hari] = null;
                continue;
            }

            $jamMulai = trim((string) ($mulai[$hari] ?? ''));
            $jamTutup = trim((string) ($tutup[$hari] ?? ''));

            if ($jamMulai === '' || $jamTutup === '') {
                $galat = $galat ?? ('Lengkapi jam buka dan tutup hari ' . $hari . '.');
                $schedule[$hari] = null;
                continue;
            }

            $awal  = (int) explode(':', $jamMulai)[0];
            $akhir = (int) explode(':', $jamTutup)[0];

            if ($akhir <= $awal) {
                $galat = $galat ?? ('Jam tutup hari ' . $hari . ' harus lebih besar dari jam buka.');
            }

            $schedule[$hari] = [$awal, $akhir];
        }

        $lama = [
            'id'       => $id !== '' ? (int) $id : null,
            'name'     => $name,
            'desc'     => $desc,
            'online'   => $online,
            'schedule' => $schedule,
        ];

        if ($name === '') {
            return ['galat' => 'Nama pencukur wajib diisi.', 'lama' => $lama, 'pesan' => null];
        }

        if ($galat !== null) {
            return ['galat' => $galat, 'lama' => $lama, 'pesan' => null];
        }

        $daftar = $this->penyimpanan->baca('pencukur');

        if ($id !== '') {
            $index = $this->indexBerdasarkanId($daftar, $id);

            if ($index === null) {
                return ['galat' => 'Pencukur yang akan diedit tidak ditemukan.', 'lama' => $lama, 'pesan' => null];
            }

            $userId = $daftar[$index]['userId'] ?? null;
            $daftar[$index] = array_merge($daftar[$index], [
                'name'     => $name,
                'desc'     => $desc,
                'online'   => $online,
                'schedule' => $schedule,
            ]);

            if ($userId !== null) {
                $pengguna = $this->penyimpanan->baca('pengguna');

                foreach ($pengguna as $i => $user) {
                    if ((int) $user['id'] === (int) $userId) {
                        $pengguna[$i]['name'] = $name;
                        break;
                    }
                }

                $this->penyimpanan->tulis('pengguna', $pengguna);
            }

            $pesan = 'Data pencukur diperbarui.';
        } else {
            $max = 0;

            foreach ($daftar as $baris) {
                if ((int) $baris['id'] > $max) {
                    $max = (int) $baris['id'];
                }
            }

            $daftar[] = [
                'id'       => $max + 1,
                'name'     => $name,
                'desc'     => $desc,
                'online'   => $online,
                'userId'   => null,
                'color'    => '#5b4a36',
                'emoji'    => '✂️',
                'schedule' => $schedule,
            ];
            $pesan = 'Pencukur baru ditambahkan.';
        }

        $this->penyimpanan->tulis('pencukur', $daftar);

        return ['galat' => null, 'lama' => $lama, 'pesan' => $pesan];
    }

    /**
     * @return array{galat: string|null, pesan: string|null}
     */
    public function hapusPencukur($id, int $penggunaId): array
    {
        $daftar = $this->penyimpanan->baca('pencukur');
        $index  = $this->indexBerdasarkanId($daftar, $id);

        if ($index === null) {
            return ['galat' => 'Pencukur tidak ditemukan.', 'pesan' => null];
        }

        $barber = $daftar[$index];

        if ((int) ($barber['userId'] ?? 0) === $penggunaId) {
            return ['galat' => 'Tidak dapat menghapus data pencukur yang sedang Anda gunakan.', 'pesan' => null];
        }

        foreach ($this->penyimpanan->baca('pemesanan') as $booking) {
            if ((int) ($booking['barberId'] ?? 0) === (int) $barber['id']) {
                return ['galat' => 'Pencukur masih memiliki riwayat booking.', 'pesan' => null];
            }
        }

        if (!empty($barber['userId'])) {
            $pengguna = $this->penyimpanan->baca('pengguna');
            $iUser    = $this->indexBerdasarkanId($pengguna, $barber['userId']);

            if ($iUser !== null) {
                array_splice($pengguna, $iUser, 1);
                $this->penyimpanan->tulis('pengguna', $pengguna);
            }

            (new PengelolaanNotifikasi($this->penyimpanan))->hapusMilik((int) $barber['userId']);
        }

        $nama = $barber['name'];
        array_splice($daftar, $index, 1);
        $this->penyimpanan->tulis('pencukur', $daftar);

        return ['galat' => null, 'pesan' => $nama . ' berhasil dihapus.'];
    }

    /**
     * @return array{galat: string|null, pesan: string|null}
     */
    public function ubahOnline($id): array
    {
        $daftar = $this->penyimpanan->baca('pencukur');
        $index  = $this->indexBerdasarkanId($daftar, $id);

        if ($index === null) {
            return ['galat' => 'Pencukur tidak ditemukan.', 'pesan' => null];
        }

        $daftar[$index]['online'] = empty($daftar[$index]['online']);
        $this->penyimpanan->tulis('pencukur', $daftar);

        $pesan = $daftar[$index]['name'] . ' sekarang ' . ($daftar[$index]['online'] ? 'Online' : 'Offline') . '.';

        return ['galat' => null, 'pesan' => $pesan];
    }

    private function indexBerdasarkanId(array $daftar, $id): ?int
    {
        foreach ($daftar as $index => $baris) {
            if (isset($baris['id']) && (string) $baris['id'] === (string) $id) {
                return $index;
            }
        }

        return null;
    }
}
