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
        // 1. Tambahkan kolom role ke tabel users
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('password');
        });

        // 2. Buat tabel destinations (Destinasi Wisata)
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('city');
            $table->string('category'); // Nature, Adventure, Culture, Culinary
            $table->double('rating', 2, 1)->default(0.0);
            $table->integer('price')->default(0);
            $table->text('image')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 3. Buat tabel queues (Antrean Transaksi Tiket) dengan kolom status
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('user_name'); // Nama pemesan untuk visualisasi antrean
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
        Schema::dropIfExists('destinations');
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
