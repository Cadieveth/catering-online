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
        Schema::create('catering_menus', function (Blueprint $table) {
        $table->id();
        $table->string('menu_code')->unique();
        $table->string('menu_name');
        $table->string('menu_img')->nullable(); // Menyimpan nama file gambar
        $table->integer('menu_qty');
        $table->text('menu_desc')->nullable();
        $table->decimal('menu_price', 12, 2); // 12 digit, 2 desimal
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catering_menus');
    }
};
