<?php

namespace App\Observers;

use App\Models\Pengaduan;
use App\Models\User;
use App\Services\AktivitasLogger;
use Illuminate\Database\Eloquent\Model;

class AktivitasObserver
{
    /**
     * Kolom sensitif yang tidak boleh masuk ke riwayat aktivitas.
     * Nama kolom menggunakan format normalisasi tanpa simbol.
     */
    private const KOLOM_SENSITIF = [
        'password',
        'passwordconfirmation',
        'currentpassword',
        'newpassword',
        'remembertoken',
        'token',
        'accesstoken',
        'refreshtoken',
        'apitoken',
        'secret',
        'clientsecret',
        'authorization',
        'cookie',
        'otp',
        'verificationcode',
        'verificationtoken',
        'googleid',
        'facebookid',
    ];

    /**
     * Menentukan nama modul berdasarkan model.
     */
    private function modul(Model $model): string
    {
        if ($model instanceof User) {
            return 'Pengguna';
        }

        if ($model instanceof Pengaduan) {
            return 'Pengaduan';
        }

        return 'Sistem';
    }

    /**
     * Membersihkan atribut sebelum disimpan.
     */
    private function bersihkanAtribut(array $data): array
    {
        $hasil = [];

        foreach ($data as $key => $value) {

            $namaKolom = strtolower(
                preg_replace('/[^a-zA-Z0-9]/', '', (string) $key)
            );

            if (in_array(
                $namaKolom,
                self::KOLOM_SENSITIF,
                true
            )) {
                continue;
            }

            if (is_array($value)) {
                $value = $this->bersihkanAtribut($value);
            }

            $hasil[$key] = $value;
        }

        return $hasil;
    }

    /**
     * Mengambil atribut model yang aman dicatat.
     */
    private function snapshot(Model $model): array
    {
        return $this->bersihkanAtribut(
            $model->attributesToArray()
        );
    }

    /**
     * Mengubah label status menjadi lebih mudah dibaca.
     */
    private function labelStatus(?string $status): string
    {
        return match ($status) {
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            default => $status ?? '-',
        };
    }

    /**
     * Mencatat pembuatan data.
     */
    public function created(Model $model): void
    {
        $modul = $this->modul($model);

        AktivitasLogger::catat(
            'create',
            $modul,
            "Menambahkan data baru pada modul {$modul}.",
            $model,
            null,
            $this->snapshot($model)
        );
    }

    /**
     * Mencatat perubahan data.
     */
    public function updated(Model $model): void
    {
        $modul = $this->modul($model);

        $changes = $model->getChanges();

        // Perubahan khusus pada pengaduan.
        if ($model instanceof Pengaduan) {

            $statusBerubah = array_key_exists(
                'status',
                $changes
            );

            $catatanBerubah = array_key_exists(
                'catatan_petugas',
                $changes
            );

            // Status dan catatan berubah bersamaan.
            // Cukup dicatat dalam satu aktivitas.
            if ($statusBerubah) {

                $statusLama = $model->getOriginal('status');
                $statusBaru = $model->status;

                $dataLama = [
                    'status' => $statusLama,
                ];

                $dataBaru = [
                    'status' => $statusBaru,
                ];

                if ($catatanBerubah) {

                    $dataLama['catatan_petugas'] =
                        $model->getOriginal('catatan_petugas');

                    $dataBaru['catatan_petugas'] =
                        $model->catatan_petugas;
                }

                $dataLama = $this->bersihkanAtribut($dataLama);
                $dataBaru = $this->bersihkanAtribut($dataBaru);

                $judul = $model->judul ?? 'Pengaduan';

                AktivitasLogger::catat(
                    'ubah_status',
                    'Pengaduan',
                    "Status pengaduan \"{$judul}\" berubah dari "
                        . $this->labelStatus($statusLama)
                        . ' menjadi '
                        . $this->labelStatus($statusBaru)
                        . '.',
                    $model,
                    $dataLama,
                    $dataBaru
                );

                return;
            }

            // Catatan petugas berubah tanpa perubahan status.
            if ($catatanBerubah) {

                $dataLama = $this->bersihkanAtribut([
                    'catatan_petugas' =>
                        $model->getOriginal('catatan_petugas'),
                ]);

                $dataBaru = $this->bersihkanAtribut([
                    'catatan_petugas' =>
                        $model->catatan_petugas,
                ]);

                AktivitasLogger::catat(
                    'update_catatan',
                    'Pengaduan',
                    "Catatan tindak lanjut pengaduan \""
                        . ($model->judul ?? 'Pengaduan')
                        . "\" diperbarui.",
                    $model,
                    $dataLama,
                    $dataBaru
                );

                return;
            }
        }

        // Ambil kolom yang benar-benar berubah.
        // Kolom sensitif akan dibersihkan setelah pengambilan data.
        $fields = array_values(array_diff(
            array_keys($changes),
            ['updated_at']
        ));

        $dataLama = [];
        $dataBaru = [];

        foreach ($fields as $field) {

            $dataLama[$field] = $model->getOriginal($field);

            $dataBaru[$field] = $model->getAttribute($field);
        }

        // Terapkan penyaringan atribut sensitif.
        $dataLama = $this->bersihkanAtribut($dataLama);
        $dataBaru = $this->bersihkanAtribut($dataBaru);

        // Jangan mencatat apabila tidak ada data aman yang berubah.
        if (empty($dataBaru)) {
            return;
        }

        $detail = ' Kolom yang berubah: '
            . implode(', ', array_keys($dataBaru))
            . '.';

        AktivitasLogger::catat(
            'update',
            $modul,
            "Memperbarui data pada modul {$modul}.{$detail}",
            $model,
            $dataLama,
            $dataBaru
        );
    }

    /**
     * Mencatat penghapusan data.
     */
    public function deleted(Model $model): void
    {
        $modul = $this->modul($model);

        $dataLama = $this->snapshot($model);

        $namaData = match (true) {

            $model instanceof User =>
                $model->name ?? 'Pengguna',

            $model instanceof Pengaduan =>
                $model->judul ?? 'Pengaduan',

            default => 'Data',
        };

        AktivitasLogger::catat(
            'delete',
            $modul,
            "Menghapus data \"{$namaData}\" dari modul {$modul}.",
            $model,
            $dataLama,
            null
        );
    }
}
