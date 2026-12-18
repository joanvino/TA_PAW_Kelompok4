<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pesanan_id')
                ->unique()
                ->constrained('pesanans')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('rating');
            $table->string('komentar', 1000);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
