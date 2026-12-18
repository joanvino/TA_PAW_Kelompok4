<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Konser;
use App\Models\Pesanan;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UlasanController extends Controller
{
    // Menampilkan daftar ulasan berdasarkan konser
    public function index(Konser $konser)
    {
        $ulasans = $konser->ulasans()
            ->with('pesanan:id,nama_pemesan')
            ->latest()
            ->get();

        return response()->json([
            'rata_rata' => $ulasans->isEmpty()
                ? null
                : round($ulasans->avg('rating'), 2),
            'total_ulasan' => $ulasans->count(),
            'data' => $ulasans->map(function ($ulasan) {
                return [
                    'id' => $ulasan->id,
                    'rating' => $ulasan->rating,
                    'komentar' => $ulasan->komentar,
                    'nama_pemesan' => $ulasan->pesanan->nama_pemesan,
                    'dibuat' => $ulasan->created_at?->toDateTimeString(),
                ];
            }),
        ]);
    }

    // Mengirim ulasan menggunakan kode pesanan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pesanan' => ['required', 'string', 'max:32'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['required', 'string', 'max:1000'],
        ]);

        return DB::transaction(function () use ($validated) {
            $pesanan = Pesanan::where(
                'kode_pesanan',
                $validated['kode_pesanan']
            )->lockForUpdate()->first();

            if (!$pesanan) {
                return response()->json([
                    'message' => 'Pesanan tidak ditemukan.',
                ], 404);
            }

            if ($pesanan->status !== Pesanan::LUNAS) {
                return response()->json([
                    'message' => 'Hanya pesanan lunas yang dapat memberikan ulasan.',
                ], 403);
            }

            if ($pesanan->ulasan()->exists()) {
                return response()->json([
                    'message' => 'Pesanan ini sudah memiliki ulasan.',
                ], 409);
            }

            $ulasan = $pesanan->ulasan()->create([
                'rating' => $validated['rating'],
                'komentar' => $validated['komentar'],
            ]);

            return response()->json([
                'message' => 'Ulasan berhasil dikirim.',
                'data' => $ulasan,
            ], 201);
        });
    }

    // Admin menghapus ulasan
    public function destroy(Ulasan $ulasan)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Akses ditolak. Hanya admin yang dapat menghapus ulasan.',
            ], 403);
        }

        $ulasan->delete();

        return response()->json([
            'message' => 'Ulasan berhasil dihapus.',
        ]);
    }
}
