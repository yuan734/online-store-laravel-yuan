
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
        Schema::create('items', function (Blueprint $table) {

            // ID item
            $table->id();

            // Jumlah produk yang dibeli
            $table->integer('quantity');

            // Harga produk saat dibeli
            $table->integer('price');

            // ID pesanan
            $table->unsignedBigInteger('order_id');

            // Hubungan ke tabel orders
            $table->foreign('order_id')
                ->references('id')
                ->on('orders');

            // ID produk
            $table->unsignedBigInteger('product_id');

            // Hubungan ke tabel products
            $table->foreign('product_id')
                ->references('id')
                ->on('products');

            // Tanggal pembuatan dan pembaruan
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
