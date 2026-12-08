<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom "is_favorite" (true = gambar ditandai favorit).
     * Gambar yang sudah ada otomatis bernilai false.
     */
    public function up(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->boolean('is_favorite')->default(false)->after('features');
        });
    }

    /**
     * Menghapus kolom "is_favorite" jika migration dibatalkan.
     */
    public function down(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->dropColumn('is_favorite');
        });
    }
};
