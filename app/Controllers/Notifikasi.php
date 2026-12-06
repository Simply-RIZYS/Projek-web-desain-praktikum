<?php

namespace App\Controllers;

use App\Libraries\PengelolaanNotifikasi;

/**
 * Halaman notifikasi untuk pengguna yang sedang login.
 */
class Notifikasi extends BaseController
{
    public function index()
    {
        $redirect = $this->perluMasuk();
        if ($redirect !== null) {
            return $redirect;
        }

        $notifikasi = new PengelolaanNotifikasi($this->store);
        $userId     = (int) $this->pengguna['id'];

        return $this->tampilkan('notifikasi', [
            'halaman'     => 'notifikasi',
            'daftar'      => $notifikasi->milik($userId),
            'belumDibaca' => $notifikasi->jumlahBelumDibaca($userId),
        ], 'Notifikasi — ALS Brother');
    }

    public function baca()
    {
        $redirect = $this->perluMasuk();
        if ($redirect !== null) {
            return $redirect;
        }

        $notifikasi = new PengelolaanNotifikasi($this->store);
        $jumlah     = $notifikasi->tandaiSemuaDibaca((int) $this->pengguna['id']);

        if ($jumlah > 0) {
            $this->session->setFlashdata('pesan', 'Semua notifikasi telah dibaca.');
        }

        return redirect()->to(site_url('notifikasi'));
    }
}
