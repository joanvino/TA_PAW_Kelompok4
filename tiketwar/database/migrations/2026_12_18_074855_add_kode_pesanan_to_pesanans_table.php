<?php

use App\Models\Pesanan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->string('kode_pesanan', 32)
                ->nullable()
                ->unique()
                ->after('id');
        });

        DB::table('pesanans')
            ->whereNull('kode_pesanan')
            ->orderBy('id')
            ->each(function ($pesanan) {
                do {
                    $kode = strtoupper(Str::random(16));
                } while (
                    DB::table('pesanans')
                        ->where('kode_pesanan', $kode)
                        ->exists()
                );

                DB::table('pesanans')
                    ->where('id', $pesanan->id)
                    ->update(['kode_pesanan' => $kode]);
            });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropUnique(['kode_pesanan']);
            $table->dropColumn('kode_pesanan');
        });
    }
};
