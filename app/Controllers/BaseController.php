<?php

namespace App\Controllers;

use App\Libraries\DataStore;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Fondasi seluruh controller ALS Brother.
 *
 * Semua logika yang sebelumnya berjalan di JavaScript sekarang diproses di
 * server: sesi login, pembacaan/penulisan data JSON, dan render halaman.
 */
abstract class BaseController extends Controller
{
    /** Helper yang selalu tersedia di controller. */
    protected $helpers = ['url', 'als'];

    protected DataStore $store;

    /** @var \CodeIgniter\Session\Session */
    protected $session;

    /** @var array<string, mixed>|null Pengguna yang sedang login. */
    protected ?array $pengguna = null;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->store   = new DataStore();
        $this->session = session();

        $id = $this->session->get('als_pengguna_id');
        if ($id) {
            $this->pengguna = cari_pengguna($this->store->baca('pengguna'), $id);

            // Akun dihapus / data diganti: bersihkan sesi lama.
            if ($this->pengguna === null) {
                $this->session->remove('als_pengguna_id');
            }
        }
    }

    protected function pengguna(): ?array
    {
        return $this->pengguna;
    }

    /**
     * Pastikan pengunjung sudah login.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|null
     */
    protected function perluMasuk()
    {
        if ($this->pengguna !== null) {
            return null;
        }

        $this->session->setFlashdata('galat', 'Silakan login terlebih dahulu.');

        return redirect()->to(site_url('login'));
    }

    /**
     * Pastikan pengguna memiliki salah satu peran yang diizinkan.
     *
     * @param list<string> $peran
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|null
     */
    protected function perluPeran(array $peran)
    {
        if ($this->pengguna === null) {
            return $this->perluMasuk();
        }

        if (!in_array($this->pengguna['role'], $peran, true)) {
            $this->session->setFlashdata('galat', 'Anda tidak memiliki akses ke halaman ini.');

            return redirect()->to(site_url('dashboard'));
        }

        return null;
    }

    /**
     * Render halaman di dalam layout utama.
     *
     * @param array<string, mixed> $data
     */
    protected function tampilkan(string $halaman, array $data = [], string $judul = 'ALS Brother'): string
    {
        $data['pengguna'] = $this->pengguna;
        $data['judul']    = $judul;
        $data['halaman']  = $data['halaman'] ?? '';
        $data['konten']   = view('pages/' . $halaman, $data);

        return view('layouts/utama', $data);
    }

    /**
     * Ambil satu baris data JSON berdasarkan kolom id.
     *
     * @param array<int, array<string, mixed>> $daftar
     *
     * @return array<string, mixed>|null
     */
    protected function cariBerdasarkanId(array $daftar, $id): ?array
    {
        foreach ($daftar as $baris) {
            if (isset($baris['id']) && (string) $baris['id'] === (string) $id) {
                return $baris;
            }
        }

        return null;
    }
}
