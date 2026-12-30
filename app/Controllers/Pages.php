<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function home(): string
    {
        $data = [
            'halaman'  => 'home',
            'pencukur' => $this->store->baca('pencukur'),
            'layanan'  => $this->store->baca('layanan'),
            'foto'     => $this->store->baca('foto'),
            'models'   => model_terurut($this->store->baca('model-cukuran'), true),
            'hariIni'  => hari_indo()[(int) date('w')],
        ];

        return $this->tampilkan('home', $data, 'ALS Brother — Barbershop & Online Booking Kadugede');
    }

    public function about(): string
    {
        return $this->tampilkan(
            'about',
            ['halaman' => 'about', 'pencukur' => $this->store->baca('pencukur')],
            'Tentang Kami — ALS Brother'
        );
    }

    public function services(): string
    {
        $data = [
            'halaman'  => 'services',
            'kategori' => $this->store->baca('kategori-layanan'),
            'layanan'  => $this->store->baca('layanan'),
        ];

        return $this->tampilkan('services', $data, 'Layanan & Harga — ALS Brother');
    }

    public function gallery(): string
    {
        $models        = model_terurut($this->store->baca('model-cukuran'), true);
        $kategoriInput = trim((string) ($this->request->getGet('kategori') ?? ''));
        $modelAwalId   = trim((string) ($this->request->getGet('model') ?? ''));
        $modelAwal     = $modelAwalId !== '' ? cari_model($models, $modelAwalId) : null;

        $kategoriAktif = 'Laki-laki';
        if (in_array($kategoriInput, ['Laki-laki', 'Perempuan'], true)) {
            $kategoriAktif = $kategoriInput;
        } elseif ($modelAwal !== null && in_array($modelAwal['kategori'] ?? '', ['Laki-laki', 'Perempuan'], true)) {
            $kategoriAktif = (string) $modelAwal['kategori'];
        }

        $data = [
            'halaman'       => 'gallery',
            'foto'          => $this->store->baca('foto'),
            'models'        => $models,
            'kategoriAktif' => $kategoriAktif,
            'modelAwalId'   => $modelAwal !== null ? (string) $modelAwal['id'] : '',
        ];

        return $this->tampilkan('gallery', $data, 'Gallery Model Cukuran — ALS Brother');
    }

    public function schedule(): string
    {
        $data = [
            'halaman'  => 'schedule',
            'pencukur' => $this->store->baca('pencukur'),
        ];

        return $this->tampilkan('schedule', $data, 'Jadwal Operasional — ALS Brother');
    }
}
