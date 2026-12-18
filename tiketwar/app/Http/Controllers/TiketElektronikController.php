<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\TiketElektronik;
use App\Services\LogAktivitasAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TiketElektronikController extends Controller
{
    public function show(Pesanan $pesanan): View
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        abort_unless(
            $pesanan->status === Pesanan::LUNAS,
            404
        );

        $pesanan->load([
            'konser',
            'tiketElektroniks' => fn ($query) =>
                $query->orderBy('nomor_tiket'),
        ]);

        return view(
            'tiket-elektronik.show',
            compact('pesanan')
        );
    }

    public function checkin(): View
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        return view('tiket-elektronik.checkin');
    }

    public function prosesCheckin(
        Request $request
    ): RedirectResponse {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $data = $request->validate([
            'kode_tiket' => [
                'required',
                'string',
                'max:32',
            ],
        ]);

        $kode = strtoupper(trim($data['kode_tiket']));

        $hasil = DB::transaction(function () use ($kode) {

            $tiket = TiketElektronik::where('kode_tiket', $kode)
                ->lockForUpdate()
                ->first();

            if (! $tiket) {
                return [
                    'error' => 'Kode tiket tidak ditemukan.',
                ];
            }

            $pesanan = $tiket->pesanan;

            if ($pesanan->status !== Pesanan::LUNAS) {
                return [
                    'error' => 'Pesanan belum lunas atau tidak valid.',
                ];
            }

            if ($tiket->checked_in_at !== null) {
                return [
                    'error' => 'Tiket sudah pernah digunakan.',
                ];
            }

            $tiket->update([
                'checked_in_at' => now(),
            ]);

            LogAktivitasAdminService::catat(
                auth()->user(),
                'CHECK_IN',
                'Tiket Elektronik',
                $tiket->id,
                'Melakukan check-in tiket #' . $tiket->id .
                ' untuk pesanan #' . $pesanan->id
            );

            return [
                'success' => 'Check-in berhasil.',
                'nama' => $pesanan->nama_pemesan,
                'konser' => $pesanan->konser->nama,
                'kode' => $tiket->kode_tiket,
                'waktu' => $tiket->checked_in_at
                    ->format('d-m-Y H:i:s'),
            ];
        });

        if (isset($hasil['error'])) {
            return redirect()
                ->route('tiket.checkin')
                ->with('error', $hasil['error']);
        }

        return redirect()
            ->route('tiket.checkin')
            ->with('hasil_checkin', $hasil);
    }
}
