<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan relasi kategori ke tabel pengaduans.
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->foreignId('kategori_id')
                ->nullable()
                ->after('kategori')
                ->constrained('waste_categories')
                ->restrictOnDelete();
        });

        // Hubungkan kategori lama dengan kategori master.
        DB::table('pengaduans')
            ->join(
                'waste_categories',
                'pengaduans.kategori',
                '=',
                'waste_categories.name'
            )
            ->update([
                'pengaduans.kategori_id' => DB::raw(
                    'waste_categories.id'
                ),
            ]);
    }

    public function down(): void
    {
        // Hapus relasi kategori jika migration di-rollback.
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');
        });
    }
};
