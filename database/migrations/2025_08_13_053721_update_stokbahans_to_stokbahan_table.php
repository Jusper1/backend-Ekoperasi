<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom 'keterangan' jika belum ada
        Schema::table('stokbahans', function (Blueprint $table) {
            if (!Schema::hasColumn('stokbahans', 'keterangan')) {
                $table->string('keterangan')->nullable()->after('unit');
            }
        });

        // 2. Hapus kolom 'supplier' jika masih ada
        Schema::table('stokbahans', function (Blueprint $table) {
            if (Schema::hasColumn('stokbahans', 'supplier')) {
                $table->dropColumn('supplier');
            }
        });

        // 3. Tambahkan kolom 'loss_price' jika belum ada
        Schema::table('stokbahans', function (Blueprint $table) {
            if (!Schema::hasColumn('stokbahans', 'loss_price')) {
                $table->decimal('loss_price', 10, 0)->default(0)->after('purchase_price');
            }
        });

        // 4. Pastikan product_id sudah terisi untuk data lama (jika ada data kosong)
        DB::table('stokbahans')->whereNull('product_id')->update(['product_id' => 1]);

        // 5. Ubah kolom product_id jadi NOT NULL jika masih nullable
        Schema::table('stokbahans', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id')->nullable(false)->change();
        });

        // 6. Tambah foreign key jika belum ada
        Schema::table('stokbahans', function (Blueprint $table) {
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });

        // 7. Hapus kolom 'name' jika masih ada
        Schema::table('stokbahans', function (Blueprint $table) {
            if (Schema::hasColumn('stokbahans', 'name')) {
                $table->dropColumn('name');
            }
        });
    }

    public function down(): void
    {
        // 1. Kembalikan kolom 'name' jika belum ada
        Schema::table('stokbahans', function (Blueprint $table) {
            if (!Schema::hasColumn('stokbahans', 'name')) {
                $table->string('name')->after('id');
            }
        });

        // 2. Tambahkan kolom 'supplier' kembali jika dihapus
        Schema::table('stokbahans', function (Blueprint $table) {
            if (!Schema::hasColumn('stokbahans', 'supplier')) {
                $table->string('supplier')->after('unit');
            }
        });

        // 3. Hapus kolom 'keterangan' dan 'loss_price', drop foreign key
        Schema::table('stokbahans', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            if (Schema::hasColumn('stokbahans', 'keterangan')) {
                $table->dropColumn('keterangan');
            }
            if (Schema::hasColumn('stokbahans', 'loss_price')) {
                $table->dropColumn('loss_price');
            }
            // jangan drop product_id karena sudah ada sebelum migrasi ini
        });
    }
};

