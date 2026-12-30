<?php

if (!function_exists('hari_indo')) {
    function hari_indo(): array
    {
        return ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    }
}

if (!function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (!function_exists('tanggal_indo')) {
    function tanggal_indo(?string $iso): string
    {
        if (!$iso) {
            return '-';
        }

        $waktu = strtotime($iso . ' 00:00:00');
        if ($waktu === false) {
            return '-';
        }

        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return hari_indo()[(int) date('w', $waktu)] . ', ' . date('j', $waktu) . ' ' . $bulan[(int) date('n', $waktu) - 1] . ' ' . date('Y', $waktu);
    }
}

if (!function_exists('waktu_indo')) {
    function waktu_indo(?string $waktu): string
    {
        if (!$waktu) {
            return '-';
        }

        $detik = strtotime($waktu);
        if ($detik === false) {
            return '-';
        }

        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return date('j', $detik) . ' ' . $bulan[(int) date('n', $detik) - 1] . ' ' . date('Y', $detik) . ', ' . date('H:i', $detik);
    }
}

if (!function_exists('jam_rentang')) {
    function jam_rentang(array $jam): string
    {
        return sprintf('%02d.00–%02d.00', (int) $jam[0], (int) $jam[1]);
    }
}

if (!function_exists('jam_tampil')) {
    function jam_tampil(string $jam): string
    {
        return str_replace(':', '.', $jam);
    }
}

if (!function_exists('label_status')) {
    function label_status(string $status): string
    {
        return $status === 'Dibatalkan' ? 'Batal' : $status;
    }
}

if (!function_exists('tag_status')) {
    function tag_status(string $status): string
    {
        $warna = [
            'Diterima'         => 'blue',
            'Hadir'            => 'green',
            'Sedang Dilayani'  => 'orange',
            'Selesai'          => 'green',
            'Dibatalkan'       => 'red',
        ];

        return '<span class="tag ' . ($warna[$status] ?? 'gray') . '">' . esc(label_status($status)) . '</span>';
    }
}

if (!function_exists('label_peran')) {
    function label_peran(string $peran): string
    {
        $label = ['customer' => 'Pelanggan', 'barber' => 'Barber', 'admin' => 'Pemilik'];

        return $label[$peran] ?? $peran;
    }
}

if (!function_exists('harga_layanan')) {
    function harga_layanan(array $layanan): string
    {
        return $layanan['priceLabel'] ?? rupiah($layanan['price'] ?? 0);
    }
}

if (!function_exists('total_layanan')) {
    function total_layanan(array $daftar): string
    {
        $total = 0;
        $mulai = false;

        foreach ($daftar as $layanan) {
            $total += (int) ($layanan['price'] ?? 0);
            if (str_starts_with((string) ($layanan['priceLabel'] ?? ''), 'Mulai')) {
                $mulai = true;
            }
        }

        return ($mulai ? 'Mulai ' : '') . rupiah($total);
    }
}

if (!function_exists('cari_pengguna')) {
    function cari_pengguna(array $daftar, $id): ?array
    {
        foreach ($daftar as $pengguna) {
            if ((int) $pengguna['id'] === (int) $id) {
                return $pengguna;
            }
        }

        return null;
    }
}

if (!function_exists('cari_pencukur')) {
    function cari_pencukur(array $daftar, $id): ?array
    {
        foreach ($daftar as $pencukur) {
            if ((int) $pencukur['id'] === (int) $id) {
                return $pencukur;
            }
        }

        return null;
    }
}

if (!function_exists('cari_layanan')) {
    function cari_layanan(array $daftar, $id): ?array
    {
        foreach ($daftar as $layanan) {
            if ((string) $layanan['id'] === (string) $id) {
                return $layanan;
            }
        }

        return null;
    }
}

if (!function_exists('id_layanan_booking')) {
    function id_layanan_booking(array $booking): array
    {
        if (!empty($booking['serviceIds']) && is_array($booking['serviceIds'])) {
            return $booking['serviceIds'];
        }

        return !empty($booking['serviceId']) ? [$booking['serviceId']] : [];
    }
}

if (!function_exists('layanan_booking')) {
    function layanan_booking(array $booking, array $semuaLayanan): array
    {
        $hasil = [];
        foreach (id_layanan_booking($booking) as $id) {
            $layanan = cari_layanan($semuaLayanan, $id);
            if ($layanan) {
                $hasil[] = $layanan;
            }
        }

        return $hasil;
    }
}

if (!function_exists('nama_layanan_booking')) {
    function nama_layanan_booking(array $booking, array $semuaLayanan): string
    {
        $nama = array_map(
            static fn (array $layanan): string => esc($layanan['name']),
            layanan_booking($booking, $semuaLayanan)
        );

        return $nama ? implode(', ', $nama) : '-';
    }
}

if (!function_exists('harga_booking')) {
    function harga_booking(array $booking, array $semuaLayanan): string
    {
        if (!empty($booking['priceLabel'])) {
            return $booking['priceLabel'];
        }

        if (isset($booking['price'])) {
            return rupiah($booking['price']);
        }

        return total_layanan(layanan_booking($booking, $semuaLayanan));
    }
}

if (!function_exists('resolve_foto_url')) {
    function resolve_foto_url(string $foto): string
    {
        $foto = trim($foto);
        if ($foto === '') {
            return '';
        }

        if (str_starts_with($foto, 'data:image/') || str_starts_with($foto, 'http://') || str_starts_with($foto, 'https://')) {
            return $foto;
        }

        return base_url('assets/Foto/' . rawurlencode($foto));
    }
}

if (!function_exists('kartu_foto')) {
    function kartu_foto(string $berkas): string
    {
        return '<div class="photo-card"><img src="' . esc(resolve_foto_url($berkas), 'attr') . '" alt="Hasil cukur ALS Brother" loading="lazy"></div>';
    }
}

if (!function_exists('cari_model')) {
    function cari_model(array $daftar, $id): ?array
    {
        foreach ($daftar as $model) {
            if ((string) ($model['id'] ?? '') === (string) $id) {
                return $model;
            }
        }

        return null;
    }
}

if (!function_exists('model_terurut')) {
    /**
     * @return list<array<string, mixed>>
     */
    function model_terurut(array $daftar, bool $hanyaAktif = true): array
    {
        $hasil = [];
        foreach ($daftar as $item) {
            if ($hanyaAktif && empty($item['aktif'])) {
                continue;
            }
            $hasil[] = $item;
        }

        usort($hasil, static function (array $a, array $b): int {
            $cmp = (int) ($a['urutan'] ?? 999) <=> (int) ($b['urutan'] ?? 999);
            if ($cmp !== 0) {
                return $cmp;
            }

            return strcmp((string) ($a['id'] ?? ''), (string) ($b['id'] ?? ''));
        });

        return $hasil;
    }
}

if (!function_exists('bisa_batalkan')) {
    function bisa_batalkan(array $booking, array $pengguna, array $pencukur): bool
    {
        $peran  = $pengguna['role'];
        $status = $booking['status'];

        if ($peran === 'customer') {
            return (int) $booking['customerId'] === (int) $pengguna['id']
                && $status === 'Diterima'
                && strtotime($booking['date'] . ' ' . $booking['time']) - time() >= 20 * 60;
        }

        if ($peran === 'barber') {
            $milik = cari_pencukur($pencukur, $booking['barberId']);
            $sendiri = $milik && (int) ($milik['userId'] ?? 0) === (int) $pengguna['id'];

            return $sendiri && in_array($status, ['Diterima', 'Hadir'], true);
        }

        if ($peran === 'admin') {
            return in_array($status, ['Diterima', 'Hadir'], true);
        }

        return false;
    }
}
