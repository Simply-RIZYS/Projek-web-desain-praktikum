<?php

namespace App\Libraries;

use RuntimeException;

/**
 * Penyimpanan data berbasis file JSON.
 *
 * Class ini hanya mengurus baca/tulis berkas di folder assets/data.
 * Aturan bisnis tidak ditaruh di sini.
 */
class PenyimpananData
{
    protected string $folder;

    public function __construct(?string $folder = null)
    {
        $this->folder = rtrim($folder ?? (FCPATH . 'assets/data'), '/\\') . DIRECTORY_SEPARATOR;
    }

    public function baca(string $nama)
    {
        $file = $this->berkas($nama);
        if (!is_file($file)) {
            return [];
        }

        $isi  = file_get_contents($file);
        $data = json_decode($isi === false ? '' : $isi, true);

        return is_array($data) ? $data : [];
    }

    public function tulis(string $nama, $data): void
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            throw new RuntimeException('Gagal mengubah data menjadi JSON.');
        }

        if (file_put_contents($this->berkas($nama), $json . "\n", LOCK_EX) === false) {
            throw new RuntimeException('Gagal menulis file data: ' . $nama);
        }
    }

    public function denganKunci(string $nama, callable $ubah)
    {
        $file = $this->berkas($nama);
        $fh   = fopen($file, 'c+');
        if ($fh === false) {
            throw new RuntimeException('Gagal membuka file data: ' . $nama);
        }

        flock($fh, LOCK_EX);
        $isi  = stream_get_contents($fh);
        $data = json_decode($isi === false ? '' : $isi, true);
        if (!is_array($data)) {
            $data = [];
        }

        $ubah($data);

        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        rewind($fh);
        ftruncate($fh, 0);
        fwrite($fh, $json . "\n");
        fflush($fh);
        flock($fh, LOCK_UN);
        fclose($fh);

        return $data;
    }

    protected function berkas(string $nama): string
    {
        return $this->folder . $nama . '.json';
    }
}
