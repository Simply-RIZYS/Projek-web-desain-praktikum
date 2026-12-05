<?php

namespace App\Controllers;

/**
 * Pengelolaan katalog layanan dan data pencukur oleh pemilik (admin).
 */
class Admin extends BaseController
{
    public function layananForm($id = null)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $layanan = null;

        if ($id !== null) {
            $layanan = cari_layanan($this->store->baca('layanan'), $id);

            if ($layanan === null) {
                $this->session->setFlashdata('galat', 'Layanan tidak ditemukan.');

                return redirect()->to(site_url('dashboard') . '?tab=layanan');
            }
        }

        return $this->renderLayananForm($layanan, null);
    }

    public function layananSimpan()
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $id         = trim((string) $this->request->getPost('id'));
        $name       = trim((string) $this->request->getPost('name'));
        $desc       = trim((string) $this->request->getPost('desc'));
        $category   = trim((string) $this->request->getPost('category'));
        $price      = (int) ($this->request->getPost('price') ?? 0);
        $priceLabel = trim((string) $this->request->getPost('priceLabel'));
        $active     = $this->request->getPost('active') !== null;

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
            return $this->renderLayananForm($lama, 'Nama layanan wajib diisi.');
        }

        $daftar = $this->store->baca('layanan');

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
                return $this->renderLayananForm($lama, 'Layanan yang akan diedit tidak ditemukan.');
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

        $this->store->tulis('layanan', $daftar);
        $this->session->setFlashdata('pesan', $pesan);

        return redirect()->to(site_url('dashboard') . '?tab=layanan');
    }

    public function layananHapus($id)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $daftar = $this->store->baca('layanan');
        $index  = $this->indexBerdasarkanId($daftar, $id);

        if ($index === null) {
            $this->session->setFlashdata('galat', 'Layanan tidak ditemukan.');

            return redirect()->to(site_url('dashboard') . '?tab=layanan');
        }

        foreach ($this->store->baca('pemesanan') as $booking) {
            if (in_array((string) $id, id_layanan_booking($booking), true)) {
                $this->session->setFlashdata('galat', 'Layanan sudah dipakai pada booking sehingga tidak dapat dihapus.');

                return redirect()->to(site_url('dashboard') . '?tab=layanan');
            }
        }

        $nama = $daftar[$index]['name'];
        array_splice($daftar, $index, 1);
        $this->store->tulis('layanan', $daftar);

        $this->session->setFlashdata('pesan', $nama . ' berhasil dihapus.');

        return redirect()->to(site_url('dashboard') . '?tab=layanan');
    }

    public function pencukurForm($id = null)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $barber = null;

        if ($id !== null) {
            $barber = cari_pencukur($this->store->baca('pencukur'), $id);

            if ($barber === null) {
                $this->session->setFlashdata('galat', 'Pencukur tidak ditemukan.');

                return redirect()->to(site_url('dashboard') . '?tab=pencukur');
            }
        }

        return $this->renderPencukurForm($barber, null);
    }

    public function pencukurSimpan()
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $id     = trim((string) $this->request->getPost('id'));
        $name   = trim((string) $this->request->getPost('name'));
        $desc   = trim((string) $this->request->getPost('desc'));
        $online = $this->request->getPost('online') !== null;
        $buka   = $this->request->getPost('buka');
        $mulai  = $this->request->getPost('mulai');
        $tutup  = $this->request->getPost('selesai');

        $buka  = is_array($buka) ? $buka : [];
        $mulai = is_array($mulai) ? $mulai : [];
        $tutup = is_array($tutup) ? $tutup : [];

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
            return $this->renderPencukurForm($lama, 'Nama pencukur wajib diisi.');
        }

        if ($galat !== null) {
            return $this->renderPencukurForm($lama, $galat);
        }

        $daftar = $this->store->baca('pencukur');

        if ($id !== '') {
            $index = $this->indexBerdasarkanId($daftar, $id);

            if ($index === null) {
                return $this->renderPencukurForm($lama, 'Pencukur yang akan diedit tidak ditemukan.');
            }

            $userId = $daftar[$index]['userId'] ?? null;
            $daftar[$index] = array_merge($daftar[$index], [
                'name'     => $name,
                'desc'     => $desc,
                'online'   => $online,
                'schedule' => $schedule,
            ]);

            if ($userId !== null) {
                $pengguna = $this->store->baca('pengguna');

                foreach ($pengguna as $i => $user) {
                    if ((int) $user['id'] === (int) $userId) {
                        $pengguna[$i]['name'] = $name;
                        break;
                    }
                }

                $this->store->tulis('pengguna', $pengguna);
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

        $this->store->tulis('pencukur', $daftar);
        $this->session->setFlashdata('pesan', $pesan);

        return redirect()->to(site_url('dashboard') . '?tab=pencukur');
    }

    public function pencukurHapus($id)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $daftar = $this->store->baca('pencukur');
        $index  = $this->indexBerdasarkanId($daftar, $id);

        if ($index === null) {
            $this->session->setFlashdata('galat', 'Pencukur tidak ditemukan.');

            return redirect()->to(site_url('dashboard') . '?tab=pencukur');
        }

        $barber = $daftar[$index];

        if ((int) ($barber['userId'] ?? 0) === (int) $this->pengguna['id']) {
            $this->session->setFlashdata('galat', 'Tidak dapat menghapus data pencukur yang sedang Anda gunakan.');

            return redirect()->to(site_url('dashboard') . '?tab=pencukur');
        }

        foreach ($this->store->baca('pemesanan') as $booking) {
            if ((int) ($booking['barberId'] ?? 0) === (int) $barber['id']) {
                $this->session->setFlashdata('galat', 'Pencukur masih memiliki riwayat booking.');

                return redirect()->to(site_url('dashboard') . '?tab=pencukur');
            }
        }

        if (!empty($barber['userId'])) {
            $pengguna = $this->store->baca('pengguna');
            $iUser    = $this->indexBerdasarkanId($pengguna, $barber['userId']);

            if ($iUser !== null) {
                array_splice($pengguna, $iUser, 1);
                $this->store->tulis('pengguna', $pengguna);
            }
        }

        $nama = $barber['name'];
        array_splice($daftar, $index, 1);
        $this->store->tulis('pencukur', $daftar);

        $this->session->setFlashdata('pesan', $nama . ' berhasil dihapus.');

        return redirect()->to(site_url('dashboard') . '?tab=pencukur');
    }

    public function pencukurOnline($id)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $daftar = $this->store->baca('pencukur');
        $index  = $this->indexBerdasarkanId($daftar, $id);

        if ($index === null) {
            $this->session->setFlashdata('galat', 'Pencukur tidak ditemukan.');

            return redirect()->to(site_url('dashboard') . '?tab=pencukur');
        }

        $daftar[$index]['online'] = empty($daftar[$index]['online']);
        $this->store->tulis('pencukur', $daftar);

        $this->session->setFlashdata(
            'pesan',
            $daftar[$index]['name'] . ' sekarang ' . ($daftar[$index]['online'] ? 'Online' : 'Offline') . '.'
        );

        return redirect()->to(site_url('dashboard') . '?tab=pencukur');
    }

    private function renderLayananForm(?array $layanan, ?string $galat): string
    {
        return $this->tampilkan('admin/layanan_form', [
            'halaman'  => 'dashboard',
            'layanan'  => $layanan,
            'kategori' => $this->store->baca('kategori-layanan'),
            'galat'    => $galat,
        ], ($layanan !== null && !empty($layanan['id']) ? 'Edit' : 'Tambah') . ' Layanan — ALS Brother');
    }

    private function renderPencukurForm(?array $barber, ?string $galat): string
    {
        $jadwal = $barber['schedule'] ?? array_fill_keys(hari_indo(), [10, 22]);

        return $this->tampilkan('admin/pencukur_form', [
            'halaman' => 'dashboard',
            'barber'  => $barber,
            'jadwal'  => $jadwal,
            'galat'   => $galat,
        ], ($barber !== null && !empty($barber['id']) ? 'Edit' : 'Tambah') . ' Pencukur — ALS Brother');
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
