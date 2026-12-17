
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Nomor WhatsApp pengguna
            $table->string('phone')
                ->nullable()
                ->unique();

            // Waktu verifikasi nomor WhatsApp
            $table->timestamp('phone_verified_at')
                ->nullable();

            // Identitas akun Google
            $table->string('google_id')
                ->nullable()
                ->unique();

            // Identitas akun Facebook
            $table->string('facebook_id')
                ->nullable()
                ->unique();

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropUnique(['phone']);
            $table->dropUnique(['google_id']);
            $table->dropUnique(['facebook_id']);

            $table->dropColumn([
                'phone',
                'phone_verified_at',
                'google_id',
                'facebook_id',
            ]);

        });
    }
};
