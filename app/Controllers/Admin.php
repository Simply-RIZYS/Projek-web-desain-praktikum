<?php

namespace App\Controllers;

use App\Libraries\PengelolaanAdmin;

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

        $hasil = $this->pengelolaan()->simpanLayanan([
            'id'         => $this->request->getPost('id'),
            'name'       => $this->request->getPost('name'),
            'desc'       => $this->request->getPost('desc'),
            'category'   => $this->request->getPost('category'),
            'price'      => $this->request->getPost('price'),
            'priceLabel' => $this->request->getPost('priceLabel'),
            'active'     => $this->request->getPost('active') !== null,
        ]);

        if ($hasil['galat'] !== null) {
            $this->session->setFlashdata('galat', $hasil['galat']);

            return redirect()->to(site_url('dashboard') . '?tab=layanan');
        }

        $this->session->setFlashdata('pesan', $hasil['pesan']);

        return redirect()->to(site_url('dashboard') . '?tab=layanan');
    }

    public function layananHapus($id)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $hasil = $this->pengelolaan()->hapusLayanan($id);

        if ($hasil['galat'] !== null) {
            $this->session->setFlashdata('galat', $hasil['galat']);
        } else {
            $this->session->setFlashdata('pesan', $hasil['pesan']);
        }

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

        $hasil = $this->pengelolaan()->simpanPencukur([
            'id'      => $this->request->getPost('id'),
            'name'    => $this->request->getPost('name'),
            'desc'    => $this->request->getPost('desc'),
            'online'  => $this->request->getPost('online') !== null,
            'buka'    => $this->request->getPost('buka'),
            'mulai'   => $this->request->getPost('mulai'),
            'selesai' => $this->request->getPost('selesai'),
        ]);

        if ($hasil['galat'] !== null) {
            $this->session->setFlashdata('galat', $hasil['galat']);

            return redirect()->to(site_url('dashboard') . '?tab=pencukur');
        }

        $this->session->setFlashdata('pesan', $hasil['pesan']);

        return redirect()->to(site_url('dashboard') . '?tab=pencukur');
    }

    public function modelSimpan()
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $hasil = $this->pengelolaan()->simpanModel([
            'id'             => $this->request->getPost('id'),
            'nama'           => $this->request->getPost('nama'),
            'kategori'       => $this->request->getPost('kategori'),
            'deskripsi'      => $this->request->getPost('deskripsi'),
            'urutan'         => $this->request->getPost('urutan'),
            'aktif'          => $this->request->getPost('aktif') !== null,
            'foto'           => $this->request->getPost('foto'),
            'fotoUploadData' => $this->request->getPost('foto_upload_data'),
        ]);

        if ($hasil['galat'] !== null) {
            $this->session->setFlashdata('galat', $hasil['galat']);
        } else {
            $this->session->setFlashdata('pesan', $hasil['pesan']);
        }

        return redirect()->to(site_url('dashboard') . '?tab=gallery');
    }

    public function modelHapus($id)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $hasil = $this->pengelolaan()->hapusModel((string) $id);

        if ($hasil['galat'] !== null) {
            $this->session->setFlashdata('galat', $hasil['galat']);
        } else {
            $this->session->setFlashdata('pesan', $hasil['pesan']);
        }

        return redirect()->to(site_url('dashboard') . '?tab=gallery');
    }

    public function modelAktif($id)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $hasil = $this->pengelolaan()->toggleAktifModel((string) $id);

        if ($hasil['galat'] !== null) {
            $this->session->setFlashdata('galat', $hasil['galat']);
        } else {
            $this->session->setFlashdata('pesan', $hasil['pesan']);
        }

        return redirect()->to(site_url('dashboard') . '?tab=gallery');
    }

    public function modelUrutan($id)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $arah  = trim((string) $this->request->getPost('arah'));
        $hasil = $this->pengelolaan()->ubahUrutanModel((string) $id, $arah === 'naik' ? 'naik' : 'turun');

        if ($hasil['galat'] !== null) {
            $this->session->setFlashdata('galat', $hasil['galat']);
        } else {
            $this->session->setFlashdata('pesan', $hasil['pesan']);
        }

        return redirect()->to(site_url('dashboard') . '?tab=gallery');
    }

    public function pencukurHapus($id)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $hasil = $this->pengelolaan()->hapusPencukur($id, (int) $this->pengguna['id']);

        if ($hasil['galat'] !== null) {
            $this->session->setFlashdata('galat', $hasil['galat']);
        } else {
            $this->session->setFlashdata('pesan', $hasil['pesan']);
        }

        return redirect()->to(site_url('dashboard') . '?tab=pencukur');
    }

    public function pencukurOnline($id)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $hasil = $this->pengelolaan()->ubahOnline($id);

        if ($hasil['galat'] !== null) {
            $this->session->setFlashdata('galat', $hasil['galat']);
        } else {
            $this->session->setFlashdata('pesan', $hasil['pesan']);
        }

        return redirect()->to(site_url('dashboard') . '?tab=pencukur');
    }

    private function pengelolaan(): PengelolaanAdmin
    {
        return new PengelolaanAdmin($this->store);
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
}
