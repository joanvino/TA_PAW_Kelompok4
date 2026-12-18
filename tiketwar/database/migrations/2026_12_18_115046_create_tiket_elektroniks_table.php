<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tiket_elektroniks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pesanan_id')
                ->constrained('pesanans')
                ->cascadeOnDelete();

            $table->unsignedInteger('nomor_tiket');

            $table->string('kode_tiket', 32)->unique();

            $table->timestamp('checked_in_at')->nullable();

            $table->timestamps();

            $table->unique(['pesanan_id', 'nomor_tiket']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tiket_elektroniks');
    }
};