<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();   // 主キーidを自動採番で作成//
            $table->string('name', 200);   // 文字列（最大200文字）//
            $table->integer('price');   // 整数（価格）//
            $table->integer('stock')->default(0);   // 整数（デフォルト値0）//
            $table->string('category', 50);   // 文字列（最大50文字）//
            $table->timestamps();   // タイムスタンプ（created_atとupdated_atカラムを作成）//
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
