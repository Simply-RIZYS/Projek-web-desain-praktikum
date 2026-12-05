<?php

namespace App\Controllers;

/**
 * Halaman publik yang bisa diakses tanpa login.
 */

class Pages extends BaseController
{
    public function home(): string
    {
        $data = [
            'halaman'  => 'home',
            'pencukur' => $this->store->baca('pencukur'),
            'layanan'  => $this->store->baca('layanan'),
            'foto'     => $this->store->baca('foto'),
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
        $data = [
            'halaman' => 'gallery',
            'foto'    => $this->store->baca('foto'),
        ];

        return $this->tampilkan('gallery', $data, 'Gallery — ALS Brother');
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
