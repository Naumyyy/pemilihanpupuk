<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Menghapus kriteria "Dosis" dan mengubah label kriteria "Harga" menjadi "Harga per Kg (Cost)"
     */
    public function up(): void
    {
        // Hapus kriteria "Dosis" dan semua data terkaitnya
        // Pertama hapus nilai_pupuks yang terkait dengan Dosis
        $dosisKriteria = DB::table('kriterias')->where('nama_kriteria', 'like', '%Dosis%')->first();
        if ($dosisKriteria) {
            DB::table('nilai_pupuks')->where('kriteria_id', $dosisKriteria->id)->delete();
            DB::table('kriterias')->where('id', $dosisKriteria->id)->delete();
        }

        // Update kriteria "Harga" menjadi "Harga per Kg (Cost)"
        DB::table('kriterias')
            ->where('nama_kriteria', 'like', '%Harga%')
            ->where('nama_kriteria', 'not like', '%per Kg%')
            ->update(['nama_kriteria' => 'Harga per Kg (Cost)']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert nama kriteria kembali ke "Harga"
        DB::table('kriterias')
            ->where('nama_kriteria', 'Harga per Kg (Cost)')
            ->update(['nama_kriteria' => 'Harga']);
        
        // Catatan: Kriteria "Dosis" yang sudah dihapus tidak bisa di-reverse
        // Karena data sudah terhapus dari database
    }
};
