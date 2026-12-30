<?php

namespace App\Controllers;

use App\Libraries\AturanBooking;
use App\Libraries\PengelolaanNotifikasi;

class Booking extends BaseController
{
    private AturanBooking $aturanBooking;

    public function __construct()
    {
        $this->aturanBooking = new AturanBooking();
    }

    public function index()
    {
        $redirect = $this->perluPelanggan();
        if ($redirect !== null) {
            return $redirect;
        }

        $data     = $this->dataBooking();
        $online   = array_values(array_filter(
            $data['pencukur'],
            static fn (array $b): bool => !empty($b['online'])
        ));
        $barberId      = (int) ($this->request->getGet('barber') ?? 0);
        $tanggal       = trim((string) ($this->request->getGet('tanggal') ?? ''));
        $terpilih      = $this->request->getGet('layanan');
        $terpilih      = is_array($terpilih) ? array_values(array_unique(array_map('strval', $terpilih))) : [];
        $modelId       = trim((string) ($this->request->getGet('model') ?? ''));
        $modelTerpilih = $modelId !== '' ? cari_model($data['models'], $modelId) : null;
        if ($modelTerpilih === null) {
            $modelId = '';
        }

        if ($barberId <= 0 && $online !== []) {
            $barberId = (int) $online[0]['id'];
        }
        if ($tanggal === '') {
            $tanggal = date('Y-m-d');
        }

        $langkah   = 1;
        $slots     = [];
        $pesanSlot = '';
        $barber    = null;

        if ($online !== [] && $barberId > 0) {
            $barber = $this->cariBerdasarkanId($online, $barberId);

            if ($barber === null) {
                $pesanSlot = 'Pilih pencukur yang sedang online.';
            } elseif (!$this->aturanBooking->tanggalValid($tanggal)) {
                $pesanSlot = 'Pilih tanggal hari ini atau setelahnya.';
            } else {
                $hasil     = $this->aturanBooking->hitungSlot($barber, $tanggal, $data['pemesanan']);
                $slots     = $hasil['slots'];
                $pesanSlot = $hasil['pesan'];
                $langkah   = 2;
            }
        }

        return $this->tampilkan('booking', array_merge($data, [
            'halaman'        => 'booking',
            'langkah'        => $langkah,
            'barberId'       => $barberId,
            'tanggal'        => $tanggal,
            'barber'         => $barber,
            'pencukurOnline' => $online,
            'slots'          => $slots,
            'pesanSlot'      => $pesanSlot,
            'terpilih'       => $terpilih,
            'jamTerpilih'    => '',
            'modelId'        => $modelId,
            'modelTerpilih'  => $modelTerpilih,
            'modeModel'      => 'gallery',
            'modelLain'      => '',
            'catatanBarber'  => '',
            'galat'          => null,
        ]), 'Booking Online — ALS Brother');
    }

    public function simpan()
    {
        $redirect = $this->perluPelanggan();
        if ($redirect !== null) {
            return $redirect;
        }

        $data          = $this->dataBooking();
        $barberId      = (int) ($this->request->getPost('barber') ?? 0);
        $tanggal       = trim((string) ($this->request->getPost('tanggal') ?? ''));
        $jam           = trim((string) ($this->request->getPost('jam') ?? ''));
        $ids           = $this->request->getPost('layanan');
        $ids           = is_array($ids) ? array_values(array_unique(array_map('strval', $ids))) : [];
        $modeModel     = trim((string) ($this->request->getPost('mode_model') ?? 'gallery'));
        $modeModel     = $modeModel === 'lain' ? 'lain' : 'gallery';
        $modelId       = trim((string) ($this->request->getPost('model_id') ?? ''));
        $modelLain     = trim((string) ($this->request->getPost('model_lain') ?? ''));
        $catatanBarber = trim((string) ($this->request->getPost('catatan_barber') ?? ''));
        $modelTerpilih = null;

        if ($modeModel === 'lain') {
            $modelId = '';
        } else {
            $modelLain     = '';
            $modelTerpilih = $modelId !== '' ? cari_model($data['models'], $modelId) : null;
            if ($modelTerpilih === null) {
                $modelId = '';
            }
        }

        $galat  = null;
        $barber = $this->cariBerdasarkanId($data['pencukur'], $barberId);
        $slots  = [];
        $pesanSlot = '';

        if ($barber === null || empty($barber['online'])) {
            $galat = 'Pencukur sedang offline, silakan pilih pencukur lain.';
        } elseif (!$this->aturanBooking->tanggalValid($tanggal)) {
            $galat = 'Tanggal booking tidak valid.';
        } else {
            $hasil     = $this->aturanBooking->hitungSlot($barber, $tanggal, $data['pemesanan']);
            $slots     = $hasil['slots'];
            $pesanSlot = $hasil['pesan'];

            if ($pesanSlot !== '') {
                $galat = $pesanSlot;
            } elseif ($jam === '') {
                $galat = 'Pilih jam booking.';
            } else {
                $ditemukan = false;
                $tersedia  = false;

                foreach ($slots as $slot) {
                    if ($slot['jam'] === $jam) {
                        $ditemukan = true;
                        $tersedia  = !$slot['penuh'] && !$slot['lewat'];
                        break;
                    }
                }

                if (!$ditemukan) {
                    $galat = 'Jam yang dipilih tidak sesuai jadwal pencukur.';
                } elseif (!$tersedia) {
                    $galat = 'Slot waktu ini sudah terisi atau sudah lewat, silakan pilih jam lain.';
                } else {
                    $galat = $this->aturanBooking->validasiLayanan($ids, $data['layanan']);
                }
            }
        }

        if ($galat !== null) {
            return $this->tampilkan('booking', array_merge($data, [
                'halaman'        => 'booking',
                'langkah'        => 2,
                'barberId'       => $barberId,
                'tanggal'        => $tanggal,
                'barber'         => $barber,
                'pencukurOnline' => array_values(array_filter(
                    $data['pencukur'],
                    static fn (array $b): bool => !empty($b['online'])
                )),
                'slots'          => $slots,
                'pesanSlot'      => $pesanSlot,
                'terpilih'       => $ids,
                'jamTerpilih'    => $jam,
                'modelId'        => $modelId,
                'modelTerpilih'  => $modelTerpilih,
                'modeModel'      => $modeModel,
                'modelLain'      => $modelLain,
                'catatanBarber'  => $catatanBarber,
                'galat'          => $galat,
            ]), 'Booking Online — ALS Brother');
        }

        $layananTerpilih = $this->aturanBooking->layananTerpilih($ids, $data['layanan']);
        $pengaturan      = $this->store->baca('pengaturan');
        $penghitung      = (int) ($pengaturan['penghitungId'] ?? 104);
        $id              = ++$penghitung;
        $code            = 'ALS-' . (1000 + count($data['pemesanan']) + 1);

        $harga = 0;
        foreach ($layananTerpilih as $layanan) {
            $harga += (int) ($layanan['price'] ?? 0);
        }

        $booking = [
            'id'            => $id,
            'code'          => $code,
            'customerId'    => (int) $this->pengguna['id'],
            'barberId'      => (int) $barber['id'],
            'serviceId'     => $layananTerpilih[0]['id'],
            'serviceIds'    => array_map(static fn (array $s): string => (string) $s['id'], $layananTerpilih),
            'modelId'       => $modelId !== '' ? $modelId : null,
            'modelLain'     => $modelLain,
            'catatanBarber' => $catatanBarber,
            'date'          => $tanggal,
            'time'          => $jam,
            'status'        => 'Diterima',
            'price'         => $harga,
            'priceLabel'    => total_layanan($layananTerpilih),
            'history'       => [[
                'time'   => date('Y-m-d\TH:i:s'),
                'status' => 'Diterima',
                'by'     => 'Sistem',
                'reason' => 'Pemesanan terkonfirmasi otomatis',
            ]],
        ];

        $data['pemesanan'][]          = $booking;
        $pengaturan['penghitungId']   = $penghitung;

        $this->store->tulis('pemesanan', $data['pemesanan']);
        $this->store->tulis('pengaturan', $pengaturan);

        $notifikasi = new PengelolaanNotifikasi($this->store);
        $notifikasi->tambah(
            (int) $this->pengguna['id'],
            'Booking ' . $code . ' berhasil: ' . $barber['name'] . ', ' . tanggal_indo($tanggal) . ' jam ' . $jam . '.'
        );
        $notifikasi->tambahUntukPeran(
            'admin',
            'Booking baru: ' . $code . ' dari ' . $this->pengguna['name'] . ' untuk ' . $barber['name'] . '.'
        );

        $penerimaBarber = cari_pengguna($this->store->baca('pengguna'), (int) ($barber['userId'] ?? 0));

        if ($penerimaBarber !== null && ($penerimaBarber['role'] ?? '') !== 'admin') {
            $notifikasi->tambah(
                (int) $penerimaBarber['id'],
                'Booking baru untuk Anda: ' . $code . ', ' . tanggal_indo($tanggal) . ' jam ' . $jam . '.'
            );
        }

        $this->session->setFlashdata('pesan', 'Booking sukses! Kode: ' . $code);
        $this->session->setFlashdata('clear_selected_model', '1');

        return redirect()->to(site_url('dashboard') . '?tab=booking-saya');
    }

    public function detail($id)
    {
        $redirect = $this->perluMasuk();
        if ($redirect !== null) {
            return $redirect;
        }

        $data    = $this->dataBooking();
        $booking = $this->cariBerdasarkanId($data['pemesanan'], $id);

        if ($booking === null) {
            $this->session->setFlashdata('galat', 'Pemesanan tidak ditemukan.');

            return redirect()->to(site_url('dashboard'));
        }

        if (!$this->bolehLihat($booking, $data['pencukur'])) {
            $this->session->setFlashdata('galat', 'Anda tidak berhak melihat pemesanan ini.');

            return redirect()->to(site_url('dashboard'));
        }

        $modelSemua   = $this->store->baca('model-cukuran');
        $modelDipilih = !empty($booking['modelId']) ? cari_model($modelSemua, $booking['modelId']) : null;

        return $this->tampilkan('booking_detail', [
            'halaman'         => 'dashboard',
            'booking'         => $booking,
            'pelanggan'       => cari_pengguna($this->store->baca('pengguna'), $booking['customerId']),
            'barber'          => cari_pencukur($data['pencukur'], $booking['barberId']),
            'layananBooking'  => layanan_booking($booking, $data['layanan']),
            'layananSemua'    => $data['layanan'],
            'pencukurSemua'   => $data['pencukur'],
            'modelDipilih'    => $modelDipilih,
            'bisaBatal'       => bisa_batalkan($booking, $this->pengguna, $data['pencukur']),
        ], 'Detail Pemesanan ' . $booking['code']);
    }

    public function batal($id)
    {
        $redirect = $this->perluMasuk();
        if ($redirect !== null) {
            return $redirect;
        }

        $pemesanan = $this->store->baca('pemesanan');
        $pencukur  = $this->store->baca('pencukur');
        $index     = $this->indexBerdasarkanId($pemesanan, $id);

        if ($index === null) {
            $this->session->setFlashdata('galat', 'Pemesanan tidak ditemukan.');

            return redirect()->to(site_url('dashboard'));
        }

        $booking = $pemesanan[$index];

        if (!bisa_batalkan($booking, $this->pengguna, $pencukur)) {
            $this->session->setFlashdata('galat', 'Booking ini tidak dapat dibatalkan.');

            return redirect()->to(site_url('dashboard'));
        }

        $booking['status']    = 'Dibatalkan';
        $booking['history'][] = [
            'time'   => date('Y-m-d\TH:i:s'),
            'status' => 'Dibatalkan',
            'by'     => $this->pengguna['name'],
            'reason' => 'Dibatalkan',
        ];

        $pemesanan[$index] = $booking;
        $this->store->tulis('pemesanan', $pemesanan);

        $this->kirimNotifikasiStatus($booking, $pencukur, 'Dibatalkan');

        $this->session->setFlashdata('pesan', 'Pemesanan ' . $booking['code'] . ' berhasil dibatalkan.');

        return redirect()->to(site_url('dashboard'));
    }

    public function status($id)
    {
        $redirect = $this->perluPeran(['barber']);
        if ($redirect !== null) {
            return $redirect;
        }

        $pemesanan = $this->store->baca('pemesanan');
        $pencukur  = $this->store->baca('pencukur');
        $index     = $this->indexBerdasarkanId($pemesanan, $id);

        if ($index === null) {
            $this->session->setFlashdata('galat', 'Pemesanan tidak ditemukan.');

            return redirect()->to(site_url('dashboard'));
        }

        $booking = $pemesanan[$index];
        $me      = $this->pencukurMilik($pencukur);

        if ($me === null || (int) $booking['barberId'] !== (int) $me['id']) {
            $this->session->setFlashdata('galat', 'Anda hanya dapat mengubah pemesanan milik Anda.');

            return redirect()->to(site_url('dashboard'));
        }

        $target    = trim((string) $this->request->getPost('status'));
        $transisi  = [
            'Diterima'        => 'Hadir',
            'Hadir'           => 'Sedang Dilayani',
            'Sedang Dilayani' => 'Selesai',
        ];
        $berikutnya = $transisi[$booking['status']] ?? null;

        if ($berikutnya === null || $berikutnya !== $target) {
            $this->session->setFlashdata('galat', 'Perubahan status tidak valid.');

            return redirect()->to(site_url('dashboard'));
        }

        $booking['status']    = $target;
        $booking['history'][] = [
            'time'   => date('Y-m-d\TH:i:s'),
            'status' => $target,
            'by'     => $this->pengguna['name'],
            'reason' => 'Pembaruan pencukur',
        ];

        $pemesanan[$index] = $booking;
        $this->store->tulis('pemesanan', $pemesanan);

        $this->kirimNotifikasiStatus($booking, $pencukur, $target);

        $this->session->setFlashdata('pesan', 'Status ' . $booking['code'] . ' -> ' . label_status($target));

        return redirect()->to(site_url('dashboard'));
    }

    public function koreksiForm($id)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $data    = $this->dataBooking();
        $booking = $this->cariBerdasarkanId($data['pemesanan'], $id);

        if ($booking === null) {
            $this->session->setFlashdata('galat', 'Pemesanan tidak ditemukan.');

            return redirect()->to(site_url('dashboard'));
        }

        return $this->tampilkan('booking_koreksi', [
            'halaman'  => 'dashboard',
            'booking'  => $booking,
            'pelanggan' => cari_pengguna($this->store->baca('pengguna'), $booking['customerId']),
            'barber'   => cari_pencukur($data['pencukur'], $booking['barberId']),
            'status'   => array_values(array_filter(
                ['Diterima', 'Hadir', 'Sedang Dilayani', 'Selesai', 'Dibatalkan'],
                static fn (string $s): bool => $s !== $booking['status']
            )),
            'galat'    => null,
        ], 'Koreksi Status ' . $booking['code']);
    }

    public function koreksi($id)
    {
        $redirect = $this->perluPeran(['admin']);
        if ($redirect !== null) {
            return $redirect;
        }

        $pemesanan = $this->store->baca('pemesanan');
        $index     = $this->indexBerdasarkanId($pemesanan, $id);

        if ($index === null) {
            $this->session->setFlashdata('galat', 'Pemesanan tidak ditemukan.');

            return redirect()->to(site_url('dashboard'));
        }

        $booking = $pemesanan[$index];
        $target  = trim((string) $this->request->getPost('status'));
        $alasan  = trim((string) $this->request->getPost('alasan'));
        $sah     = ['Diterima', 'Hadir', 'Sedang Dilayani', 'Selesai', 'Dibatalkan'];

        if (!in_array($target, $sah, true) || $target === $booking['status']) {
            $this->session->setFlashdata('galat', 'Status yang dipilih tidak valid.');

            return redirect()->to(site_url('booking/koreksi/' . $booking['id']));
        }

        if ($alasan === '') {
            $this->session->setFlashdata('galat', 'Harap isi alasan koreksi status.');

            return redirect()->to(site_url('booking/koreksi/' . $booking['id']));
        }

        $booking['status']    = $target;
        $booking['history'][] = [
            'time'   => date('Y-m-d\TH:i:s'),
            'status' => $target,
            'by'     => $this->pengguna['name'],
            'reason' => $alasan,
        ];

        $pemesanan[$index] = $booking;
        $this->store->tulis('pemesanan', $pemesanan);

        $this->kirimNotifikasiStatus($booking, $this->store->baca('pencukur'), $target, $alasan);

        $this->session->setFlashdata('pesan', 'Status ' . $booking['code'] . ' berhasil dikoreksi.');

        return redirect()->to(site_url('dashboard') . '?tab=semua-booking');
    }

    /**
     * @return \CodeIgniter\HTTP\RedirectResponse|null
     */
    private function perluPelanggan()
    {
        if ($this->pengguna === null) {
            $model = trim((string) ($this->request->getGet('model') ?? ''));
            $tujuan = site_url('booking') . ($model !== '' ? '?model=' . rawurlencode($model) : '');
            $this->session->set('als_redirect_booking', $tujuan);
            $this->session->setFlashdata('galat', 'Silakan login terlebih dahulu untuk booking.');

            return redirect()->to(site_url('login'));
        }

        if ($this->pengguna['role'] !== 'customer') {
            $this->session->setFlashdata('galat', 'Hanya akun pelanggan yang dapat memesan slot.');

            return redirect()->to(site_url('dashboard'));
        }

        return null;
    }

    /**
     * @return array{pencukur: array, layanan: array, kategori: array, pemesanan: array, models: array}
     */
    private function dataBooking(): array
    {
        return [
            'pencukur'  => $this->store->baca('pencukur'),
            'layanan'   => $this->store->baca('layanan'),
            'kategori'  => $this->store->baca('kategori-layanan'),
            'pemesanan' => $this->store->baca('pemesanan'),
            'models'    => model_terurut($this->store->baca('model-cukuran'), true),
        ];
    }

    private function bolehLihat(array $booking, array $pencukur): bool
    {
        if ($this->pengguna['role'] === 'admin') {
            return true;
        }

        if ($this->pengguna['role'] === 'customer') {
            return (int) $booking['customerId'] === (int) $this->pengguna['id'];
        }

        $me = $this->pencukurMilik($pencukur);

        return $me !== null && (int) $booking['barberId'] === (int) $me['id'];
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

    private function indexBerdasarkanId(array $daftar, $id): ?int
    {
        foreach ($daftar as $index => $baris) {
            if (isset($baris['id']) && (string) $baris['id'] === (string) $id) {
                return $index;
            }
        }

        return null;
    }

    private function kirimNotifikasiStatus(array $booking, array $pencukur, string $status, string $alasan = ''): void
    {
        $notifikasi = new PengelolaanNotifikasi($this->store);
        $label      = label_status($status);
        $teks       = 'Booking ' . $booking['code'] . ': status berubah menjadi ' . $label;

        if ($alasan !== '') {
            $teks .= '. Alasan: ' . $alasan;
        }

        $notifikasi->tambah((int) $booking['customerId'], $teks);

        $pelanggan = cari_pengguna($this->store->baca('pengguna'), (int) $booking['customerId']);
        $nama      = $pelanggan['name'] ?? '-';

        $notifikasi->tambahUntukPeran(
            'admin',
            'Booking ' . $booking['code'] . ' (' . $nama . ') -> ' . $label . ' oleh ' . $this->pengguna['name']
        );

        $barber   = cari_pencukur($pencukur, (int) $booking['barberId']);
        $userId   = (int) ($barber['userId'] ?? 0);
        $penerima = $userId > 0 ? cari_pengguna($this->store->baca('pengguna'), $userId) : null;

        if ($penerima !== null && ($penerima['role'] ?? '') !== 'admin') {
            $notifikasi->tambah($userId, 'Booking ' . $booking['code'] . ' untuk Anda -> ' . $label);
        }
    }
}
