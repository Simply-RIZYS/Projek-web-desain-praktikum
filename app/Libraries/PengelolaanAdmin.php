<?php

namespace App\Libraries;

class PengelolaanAdmin
{
    private PenyimpananData $penyimpanan;

    public function __construct(?PenyimpananData $penyimpanan = null)
    {
        helper('als');

        $this->penyimpanan = $penyimpanan ?? new PenyimpananData();
    }

    /**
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

    /**
     * @return list<string>
     */
    public function daftarFotoFolder(): array
    {
        $dir = FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'Foto';
        if (!is_dir($dir)) {
            return [];
        }

        $items = scandir($dir);
        if (!is_array($items)) {
            return [];
        }

        $hasil = [];
        foreach ($items as $file) {
            if ($file === '.' || $file === '..' || strtolower($file) === 'logo.png') {
                continue;
            }
            if (!is_file($dir . DIRECTORY_SEPARATOR . $file)) {
                continue;
            }
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                $hasil[] = $file;
            }
        }

        natsort($hasil);

        return array_values($hasil);
    }

    /**
     * @param array<string, mixed> $input
     * @return array{galat: string|null, pesan: string|null}
     */
    public function simpanModel(array $input): array
    {
        $id             = trim((string) ($input['id'] ?? ''));
        $nama           = trim((string) ($input['nama'] ?? ''));
        $kategori       = trim((string) ($input['kategori'] ?? ''));
        $deskripsi      = trim((string) ($input['deskripsi'] ?? ''));
        $urutan         = (int) ($input['urutan'] ?? 0);
        $aktif          = (bool) ($input['aktif'] ?? false);
        $fotoPilih      = basename(trim((string) ($input['foto'] ?? '')));
        $fotoUploadData = trim((string) ($input['fotoUploadData'] ?? ''));

        if ($nama === '') {
            return ['galat' => 'Nama model cukuran wajib diisi.', 'pesan' => null];
        }

        if (!in_array($kategori, ['Laki-laki', 'Perempuan'], true)) {
            return ['galat' => 'Kategori model harus Laki-laki atau Perempuan.', 'pesan' => null];
        }

        $fotoFinal = '';
        if ($fotoUploadData !== '') {
            if (!preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,[A-Za-z0-9+\/=]+$/', $fotoUploadData)
                || strlen($fotoUploadData) > 2 * 1024 * 1024) {
                return ['galat' => 'Format foto unggahan tidak valid atau ukurannya melebihi batas.', 'pesan' => null];
            }
            $fotoFinal = $fotoUploadData;
        } elseif ($fotoPilih !== '') {
            $fotoFinal = $fotoPilih;
        }

        $daftar = $this->penyimpanan->baca('model-cukuran');

        if ($id !== '') {
            $index = $this->indexBerdasarkanId($daftar, $id);
            if ($index === null) {
                return ['galat' => 'Model cukuran yang akan diedit tidak ditemukan.', 'pesan' => null];
            }

            if ($fotoFinal === '') {
                $fotoFinal = (string) ($daftar[$index]['foto'] ?? '');
            }
            if ($fotoFinal === '') {
                return ['galat' => 'Pilih foto dari folder Foto atau unggah foto baru.', 'pesan' => null];
            }

            $urutanLama     = (int) ($daftar[$index]['urutan'] ?? ($index + 1));
            $urutanBaru     = $urutan > 0 ? $urutan : $urutanLama;
            $daftar[$index] = [
                'id'        => $id,
                'nama'      => $nama,
                'kategori'  => $kategori,
                'foto'      => $fotoFinal,
                'deskripsi' => $deskripsi,
                'aktif'     => $aktif,
                'urutan'    => $urutanBaru,
            ];
            $pesan = 'Model cukuran "' . $nama . '" berhasil diperbarui.';
        } else {
            if ($fotoFinal === '') {
                return ['galat' => 'Pilih foto dari folder Foto atau unggah foto baru.', 'pesan' => null];
            }

            $maxId     = 0;
            $maxUrutan = 0;
            foreach ($daftar as $baris) {
                $angka = (int) preg_replace('/\D/', '', (string) ($baris['id'] ?? ''));
                if ($angka > $maxId) {
                    $maxId = $angka;
                }
                $u = (int) ($baris['urutan'] ?? 0);
                if ($u > $maxUrutan) {
                    $maxUrutan = $u;
                }
            }

            $id        = 'M' . str_pad((string) ($maxId + 1), 2, '0', STR_PAD_LEFT);
            $daftar[]  = [
                'id'        => $id,
                'nama'      => $nama,
                'kategori'  => $kategori,
                'foto'      => $fotoFinal,
                'deskripsi' => $deskripsi,
                'aktif'     => $aktif,
                'urutan'    => $urutan > 0 ? $urutan : ($maxUrutan + 1),
            ];
            $pesan = 'Model cukuran baru "' . $nama . '" ditambahkan.';
        }

        $daftar = $this->rapikanUrutanModel($daftar, $id);
        $this->penyimpanan->tulis('model-cukuran', $daftar);

        return ['galat' => null, 'pesan' => $pesan];
    }

    /**
     * @return array{galat: string|null, pesan: string|null}
     */
    public function ubahUrutanModel(string $id, string $arah): array
    {
        $daftar = $this->rapikanUrutanModel($this->penyimpanan->baca('model-cukuran'));
        $index  = $this->indexBerdasarkanId($daftar, $id);

        if ($index === null) {
            return ['galat' => 'Model cukuran tidak ditemukan.', 'pesan' => null];
        }

        $target = $arah === 'naik' ? $index - 1 : $index + 1;
        if ($target < 0 || $target >= count($daftar)) {
            return ['galat' => null, 'pesan' => 'Urutan model sudah di posisi paling ' . ($arah === 'naik' ? 'atas.' : 'bawah.')];
        }

        $sementara       = $daftar[$index];
        $daftar[$index]  = $daftar[$target];
        $daftar[$target] = $sementara;

        foreach ($daftar as $i => $item) {
            $daftar[$i]['urutan'] = $i + 1;
        }

        $this->penyimpanan->tulis('model-cukuran', $daftar);

        return ['galat' => null, 'pesan' => 'Urutan model "' . $sementara['nama'] . '" diperbarui.'];
    }

    /**
     * @return array{galat: string|null, pesan: string|null}
     */
    public function toggleAktifModel(string $id): array
    {
        $daftar = $this->penyimpanan->baca('model-cukuran');
        $index  = $this->indexBerdasarkanId($daftar, $id);

        if ($index === null) {
            return ['galat' => 'Model cukuran tidak ditemukan.', 'pesan' => null];
        }

        $daftar[$index]['aktif'] = empty($daftar[$index]['aktif']);
        $this->penyimpanan->tulis('model-cukuran', $daftar);

        $status = !empty($daftar[$index]['aktif']) ? 'Aktif' : 'Nonaktif';

        return ['galat' => null, 'pesan' => 'Model "' . $daftar[$index]['nama'] . '" sekarang ' . $status . '.'];
    }

    /**
     * @return array{galat: string|null, pesan: string|null}
     */
    public function hapusModel(string $id): array
    {
        $daftar = $this->penyimpanan->baca('model-cukuran');
        $index  = $this->indexBerdasarkanId($daftar, $id);

        if ($index === null) {
            return ['galat' => 'Model cukuran tidak ditemukan.', 'pesan' => null];
        }

        $nama = (string) ($daftar[$index]['nama'] ?? $id);

        foreach ($this->penyimpanan->baca('pemesanan') as $booking) {
            if ((string) ($booking['modelId'] ?? '') === (string) $id) {
                return [
                    'galat' => 'Model "' . $nama . '" sudah pernah dipakai pada booking sehingga tidak dapat dihapus permanen. Gunakan tombol Nonaktifkan agar riwayat booking tetap aman.',
                    'pesan' => null,
                ];
            }
        }

        array_splice($daftar, $index, 1);
        $daftar = $this->rapikanUrutanModel($daftar);
        $this->penyimpanan->tulis('model-cukuran', $daftar);

        return ['galat' => null, 'pesan' => 'Model "' . $nama . '" berhasil dihapus.'];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function rapikanUrutanModel(array $daftar, ?string $prioritasId = null): array
    {
        usort($daftar, static function (array $a, array $b) use ($prioritasId): int {
            $cmp = (int) ($a['urutan'] ?? 999) <=> (int) ($b['urutan'] ?? 999);
            if ($cmp !== 0) {
                return $cmp;
            }
            if ($prioritasId !== null) {
                if ((string) ($a['id'] ?? '') === $prioritasId) {
                    return -1;
                }
                if ((string) ($b['id'] ?? '') === $prioritasId) {
                    return 1;
                }
            }

            return strcmp((string) ($a['id'] ?? ''), (string) ($b['id'] ?? ''));
        });

        foreach ($daftar as $i => $item) {
            $daftar[$i]['urutan'] = $i + 1;
        }

        return array_values($daftar);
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
