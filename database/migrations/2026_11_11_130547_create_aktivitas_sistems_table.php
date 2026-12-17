php artisan migrate
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aktivitas_sistems', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Identitas pelaku tetap tersimpan
            // meskipun akun dihapus.
            $table->string('nama_pengguna')->nullable();

            $table->string('aktivitas', 100);
            $table->string('modul', 100);
            $table->text('deskripsi');

            // Data objek yang mengalami perubahan.
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();

            // Informasi perangkat dan koneksi.
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Data sebelum dan sesudah perubahan.
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();

            $table->timestamps();

            $table->index(['modul', 'created_at']);
            $table->index(['aktivitas', 'created_at']);
            $table->index('subject_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktivitas_sistems');
    }
};
