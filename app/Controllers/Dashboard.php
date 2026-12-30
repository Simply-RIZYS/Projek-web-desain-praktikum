<?php

namespace App\Controllers;

use App\Libraries\PengelolaanAdmin;

class Dashboard extends BaseController
{
    public function index()
    {
        $redirect = $this->perluMasuk();
        if ($redirect !== null) {
            return $redirect;
        }

        $peran = $this->pengguna['role'];
        $tabs  = $this->daftarTab($peran);
        $tab   = (string) ($this->request->getGet('tab') ?? 'ringkasan');

        if (!isset($tabs[$tab])) {
            $tab = 'ringkasan';
        }

        $pemesanan = $this->store->baca('pemesanan');
        $pencukur  = $this->store->baca('pencukur');
        $pengguna  = $this->store->baca('pengguna');
        $layanan    = $this->store->baca('layanan');
        $kategori   = $this->store->baca('kategori-layanan');
        $modelSemua = model_terurut($this->store->baca('model-cukuran'), false);
        $fotoFolder = $peran === 'admin' ? (new PengelolaanAdmin($this->store))->daftarFotoFolder() : [];

        $pencukurSaya = null;
        $daftarSaya   = [];

        if ($peran === 'customer') {
            foreach ($pemesanan as $booking) {
                if ((int) $booking['customerId'] === (int) $this->pengguna['id']) {
                    $daftarSaya[] = $booking;
                }
            }
        } elseif ($peran === 'barber') {
            $pencukurSaya = $this->pencukurMilik($pencukur);

            if ($pencukurSaya !== null) {
                foreach ($pemesanan as $booking) {
                    if ((int) $booking['barberId'] === (int) $pencukurSaya['id']) {
                        $daftarSaya[] = $booking;
                    }
                }
            }
        } else {
            $daftarSaya = $pemesanan;
        }

        $selesai    = array_values(array_filter(
            $pemesanan,
            static fn (array $b): bool => ($b['status'] ?? '') === 'Selesai'
        ));
        $pendapatan = 0;

        foreach ($selesai as $booking) {
            $pendapatan += (int) ($booking['price'] ?? 0);
        }

        return $this->tampilkan('dashboard', [
            'halaman'        => 'dashboard',
            'tab'            => $tab,
            'tabs'           => $tabs,
            'peran'          => $peran,
            'daftarSaya'     => $daftarSaya,
            'daftarSemua'    => $pemesanan,
            'penggunaSemua'  => $pengguna,
            'pencukurSemua'  => $pencukur,
            'layananSemua'   => $layanan,
            'modelSemua'     => $modelSemua,
            'fotoFolder'     => $fotoFolder,
            'kategori'       => $kategori,
            'pencukurSaya'   => $pencukurSaya,
            'jumlahSelesai'  => count($selesai),
            'pendapatan'     => $pendapatan,
        ], 'Dashboard — ALS Brother');
    }

    public function profil()
    {
        $redirect = $this->perluMasuk();
        if ($redirect !== null) {
            return $redirect;
        }

        $name  = trim((string) $this->request->getPost('name'));
        $phone = trim((string) $this->request->getPost('phone'));

        $daftar = $this->store->baca('pengguna');

        foreach ($daftar as $i => $baris) {
            if ((int) $baris['id'] !== (int) $this->pengguna['id']) {
                continue;
            }

            if ($name !== '') {
                $daftar[$i]['name'] = $name;
            }
            $daftar[$i]['phone'] = $phone;
            break;
        }

        $this->store->tulis('pengguna', $daftar);

        if ($name !== '') {
            $pencukur = $this->store->baca('pencukur');
            $berubah  = false;

            foreach ($pencukur as $i => $barber) {
                if ((int) ($barber['userId'] ?? 0) === (int) $this->pengguna['id']) {
                    $pencukur[$i]['name'] = $name;
                    $berubah = true;
                    break;
                }
            }

            if ($berubah) {
                $this->store->tulis('pencukur', $pencukur);
            }
        }

        $this->session->setFlashdata('pesan', 'Profil berhasil diperbarui.');

        return redirect()->to(site_url('dashboard') . '?tab=profil');
    }

    public function online()
    {
        $redirect = $this->perluPeran(['barber']);
        if ($redirect !== null) {
            return $redirect;
        }

        $pencukur = $this->store->baca('pencukur');
        $me       = $this->pencukurMilik($pencukur);

        if ($me === null) {
            $this->session->setFlashdata('galat', 'Data pencukur untuk akun ini tidak ditemukan.');

            return redirect()->to(site_url('dashboard'));
        }

        foreach ($pencukur as $i => $barber) {
            if ((int) $barber['id'] === (int) $me['id']) {
                $pencukur[$i]['online'] = empty($barber['online']);
                $status                 = $pencukur[$i]['online'] ? 'Online' : 'Offline';
                $this->store->tulis('pencukur', $pencukur);
                $this->session->setFlashdata('pesan', 'Status Anda sekarang ' . $status . '.');

                return redirect()->to(site_url('dashboard'));
            }
        }

        return redirect()->to(site_url('dashboard'));
    }

    /**
     * @return array<string, string>
     */
    private function daftarTab(string $peran): array
    {
        if ($peran === 'admin') {
            return [
                'ringkasan'     => '🏠 Ringkasan',
                'semua-booking' => '📋 Kelola Booking',
                'pencukur'      => '💈 Kelola Pencukur',
                'layanan'       => '🧾 Layanan & Tarif',
                'gallery'       => '🖼️ Kelola Gallery',
                'laporan'       => '📊 Laporan Pemesanan',
                'profil'        => '👤 Profil Saya',
            ];
        }

        return [
            'ringkasan'    => '🏠 Ringkasan',
            'booking-saya' => '📅 Booking Saya',
            'riwayat'      => '🕘 Riwayat',
            'profil'       => '👤 Profil Saya',
        ];
    }

    private function pencukurMilik(array $pencukur): ?array
    {
        foreach ($pencukur as $barber) {
            if ((int) ($barber['userId'] ?? 0) === (int) $this->pengguna['id']) {
                return $barber;
            }
        }

        return null;
    }
}
