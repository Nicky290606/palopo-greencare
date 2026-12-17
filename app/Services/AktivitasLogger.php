<?php

namespace App\Services;

use App\Models\AktivitasSistem;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AktivitasLogger
{
    /**
     * Daftar atribut sensitif yang tidak boleh
     * disimpan dalam detail aktivitas.
     */
    private static array $kolomSensitif = [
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
     * Membersihkan data sebelum disimpan ke log.
     */
    private static function bersihkanData(?array $data): ?array
    {
        if ($data === null) {
            return null;
        }

        $hasil = [];

        foreach ($data as $key => $value) {

            // Normalisasi nama kolom
            $namaKolom = strtolower(
                preg_replace('/[^a-zA-Z0-9]/', '', (string) $key)
            );

            // Jangan simpan atribut sensitif
            if (in_array($namaKolom, self::$kolomSensitif, true)) {
                continue;
            }

            // Bersihkan array bertingkat
            if (is_array($value)) {
                $value = self::bersihkanData($value);
            }

            $hasil[$key] = $value;
        }

        return $hasil;
    }

    /**
     * Mencatat aktivitas pengguna ke database.
     */
    public static function catat(
        string $aktivitas,
        string $modul,
        string $deskripsi,
        ?Model $subject = null,
        ?array $dataLama = null,
        ?array $dataBaru = null,
        ?User $pengguna = null
    ): AktivitasSistem {

        // Gunakan pengguna dari parameter jika tersedia.
        // Jika tidak, gunakan pengguna yang sedang login.
        $user = $pengguna ?? Auth::user();

        return AktivitasSistem::create([

            // Identitas pengguna
            'user_id' => $user?->id,
            'nama_pengguna' => $user?->name ?? 'Sistem',

            // Informasi aktivitas
            'aktivitas' => $aktivitas,
            'modul' => $modul,
            'deskripsi' => $deskripsi,

            // Identitas data yang mengalami perubahan
            'subject_type' => $subject
                ? $subject->getMorphClass()
                : null,

            'subject_id' => $subject?->getKey(),

            // Informasi perangkat dan jaringan
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),

            // Data sebelum dan sesudah perubahan
            'data_lama' => self::bersihkanData($dataLama),
            'data_baru' => self::bersihkanData($dataBaru),
        ]);
    }
}