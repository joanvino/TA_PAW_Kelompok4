<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Pesanan extends Model
{
    public const MENUNGGU_BAYAR = 'menunggu_bayar';
    public const LUNAS = 'lunas';
    public const BATAL = 'batal';
    public const MAKS_TIKET = 10;

    protected $fillable = [
        'konser_id',
        'nama_pemesan',
        'email',
        'jumlah',
        'harga_satuan',
        'total',
        'status',
        'idempotency_key',
    ];

    protected static function booted(): void
    {
        static::creating(function (Pesanan $pesanan) {
            if (blank($pesanan->kode_pesanan)) {
                do {
                    $kode = strtoupper(Str::random(16));
                } while (static::where('kode_pesanan', $kode)->exists());

                $pesanan->kode_pesanan = $kode;
            }
        });
    }

    public function konser(): BelongsTo
    {
        return $this->belongsTo(Konser::class);
    }

    public function ulasan(): HasOne
    {
        return $this->hasOne(Ulasan::class);
    }

    public function tiketElektroniks(): HasMany
    {
        return $this->hasMany(TiketElektronik::class);
    }

    public function terbitkanTiket(): void
    {
        if ($this->status !== self::LUNAS) {
            return;
        }

        for ($i = 1; $i <= $this->jumlah; $i++) {

            $sudahAda = $this->tiketElektroniks()
                ->where('nomor_tiket', $i)
                ->exists();

            if ($sudahAda) {
                continue;
            }

            do {
                $kode = 'TKT-' . strtoupper(Str::random(12));
            } while (
                TiketElektronik::where('kode_tiket', $kode)->exists()
            );

            $this->tiketElektroniks()->create([
                'nomor_tiket' => $i,
                'kode_tiket' => $kode,
            ]);
        }
    }
}
