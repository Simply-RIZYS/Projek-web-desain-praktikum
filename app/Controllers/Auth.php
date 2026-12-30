<?php

namespace App\Controllers;

use App\Libraries\PengelolaanNotifikasi;

class Auth extends BaseController
{
    public function loginForm()
    {
        if ($this->pengguna !== null) {
            return redirect()->to(site_url('dashboard'));
        }

        $this->simpanRedirectBookingDariQuery();

        return $this->tampilkan(
            'login',
            ['halaman' => 'login', 'email' => ''],
            'Login — ALS Brother'
        );
    }

    public function login()
    {
        if ($this->pengguna !== null) {
            return redirect()->to(site_url('dashboard'));
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $pass  = (string) $this->request->getPost('password');

        $daftar = $this->store->baca('pengguna');
        $user   = null;

        foreach ($daftar as $baris) {
            if (strtolower((string) ($baris['email'] ?? '')) === $email) {
                $user = $baris;
                break;
            }
        }

        $valid = false;

        if ($user !== null && $pass !== '') {
            $tersimpan = (string) ($user['pass'] ?? '');

            if ($tersimpan !== '' && password_verify($pass, $tersimpan)) {
                $valid = true;
            } elseif ($tersimpan !== '' && hash_equals($tersimpan, $pass)) {
                $valid = true;

                foreach ($daftar as $i => $baris) {
                    if ((int) $baris['id'] === (int) $user['id']) {
                        $daftar[$i]['pass'] = password_hash($pass, PASSWORD_DEFAULT);
                        break;
                    }
                }

                $this->store->tulis('pengguna', $daftar);
            }
        }

        if (!$valid) {
            return $this->tampilkan(
                'login',
                [
                    'halaman' => 'login',
                    'email'   => $email,
                    'galat'   => 'Email atau password yang Anda masukkan salah.',
                ],
                'Login — ALS Brother'
            );
        }

        $this->session->set('als_pengguna_id', (int) $user['id']);
        $pesan = 'Login berhasil! Selamat datang, ' . $user['name'] . '.';
        $this->session->setFlashdata('pesan', $pesan);
        $this->session->setFlashdata('auth_alert', $pesan);

        $tujuanBooking = (string) ($this->session->get('als_redirect_booking') ?? '');
        if ($tujuanBooking !== '' && ($user['role'] ?? '') === 'customer') {
            $this->session->remove('als_redirect_booking');

            return redirect()->to($tujuanBooking);
        }
        $this->session->remove('als_redirect_booking');

        return redirect()->to(site_url('dashboard'));
    }

    public function registerForm()
    {
        if ($this->pengguna !== null) {
            return redirect()->to(site_url('dashboard'));
        }

        $this->simpanRedirectBookingDariQuery();

        return $this->tampilkan(
            'register',
            ['halaman' => 'register', 'lama' => []],
            'Daftar Akun — ALS Brother'
        );
    }

    public function register()
    {
        if ($this->pengguna !== null) {
            return redirect()->to(site_url('dashboard'));
        }

        $lama = [
            'name'  => trim((string) $this->request->getPost('name')),
            'phone' => trim((string) $this->request->getPost('phone')),
            'email' => trim((string) $this->request->getPost('email')),
        ];
        $pass = (string) $this->request->getPost('password');

        $galat = $this->validasiPendaftaran($lama, $pass);

        if ($galat !== null) {
            return $this->tampilkan(
                'register',
                ['halaman' => 'register', 'lama' => $lama, 'galat' => $galat],
                'Daftar Akun — ALS Brother'
            );
        }

        $daftar     = $this->store->baca('pengguna');
        $pengaturan = $this->store->baca('pengaturan');

        $penghitung = (int) ($pengaturan['penghitungId'] ?? 104);
        $id         = ++$penghitung;

        $daftar[] = [
            'id'    => $id,
            'name'  => $lama['name'],
            'phone' => $lama['phone'],
            'email' => $lama['email'],
            'pass'  => password_hash($pass, PASSWORD_DEFAULT),
            'role'  => 'customer',
        ];

        $pengaturan['penghitungId'] = $penghitung;

        $this->store->tulis('pengguna', $daftar);
        $this->store->tulis('pengaturan', $pengaturan);

        (new PengelolaanNotifikasi($this->store))->tambah($id, 'Akun berhasil dibuat. Selamat datang di ALS Brother!');

        $this->session->set('als_pengguna_id', $id);
        $pesan = 'Pendaftaran berhasil! Halo ' . $lama['name'] . '.';
        $this->session->setFlashdata('pesan', $pesan);
        $this->session->setFlashdata('auth_alert', $pesan);

        $tujuanBooking = (string) ($this->session->get('als_redirect_booking') ?? '');
        if ($tujuanBooking !== '') {
            $this->session->remove('als_redirect_booking');

            return redirect()->to($tujuanBooking);
        }

        return redirect()->to(site_url('dashboard'));
    }

    private function simpanRedirectBookingDariQuery(): void
    {
        $model = trim((string) ($this->request->getGet('model') ?? ''));
        if ($model !== '') {
            $this->session->set('als_redirect_booking', site_url('booking') . '?model=' . rawurlencode($model));
        }
    }

    public function logout()
    {
        $nama = $this->pengguna['name'] ?? 'pengguna';

        $this->session->remove('als_pengguna_id');
        $this->session->setFlashdata('pesan', 'Anda telah keluar dari akun ' . $nama . '.');

        return redirect()->to(site_url('home'));
    }

    /**
     * @param array{name: string, phone: string, email: string} $lama
     */
    private function validasiPendaftaran(array $lama, string $pass): ?string
    {
        if ($lama['name'] === '' || $lama['phone'] === '' || $lama['email'] === '' || $pass === '') {
            return 'Harap isi semua kolom formulir pendaftaran.';
        }

        if (!ctype_digit($lama['phone'])) {
            return 'Nomor HP hanya boleh berisi angka (0-9).';
        }

        $panjang = strlen($lama['phone']);
        if ($panjang < 10 || $panjang > 15) {
            return 'Nomor HP harus valid (antara 10 sampai 15 digit angka).';
        }

        if (filter_var($lama['email'], FILTER_VALIDATE_EMAIL) === false) {
            return 'Format email tidak valid (harus menyertakan @ dan domain, contoh: nama@email.com).';
        }

        if (mb_strlen($pass) < 6) {
            return 'Password minimal harus terdiri dari 6 karakter.';
        }

        foreach ($this->store->baca('pengguna') as $baris) {
            if (strtolower((string) ($baris['email'] ?? '')) === strtolower($lama['email'])) {
                return 'Email sudah terdaftar. Silakan gunakan email lain atau login.';
            }
        }

        return null;
    }
}
