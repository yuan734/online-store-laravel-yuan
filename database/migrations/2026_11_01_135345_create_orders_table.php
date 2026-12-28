
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            // ID pesanan
            $table->id();

            // Total harga pesanan
            $table->integer('total');

            // ID pengguna yang melakukan pembelian
            $table->unsignedBigInteger('user_id');

            // Hubungan ke tabel users
            $table->foreign('user_id')
                ->references('id')
                ->on('users');

            // Tanggal pembuatan dan pembaruan
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
