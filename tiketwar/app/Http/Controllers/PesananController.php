<?php

namespace App\Http\Controllers;

use App\Models\Konser;
use App\Models\Pesanan;
use App\Services\LogAktivitasAdminService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function create(Konser $konser): View
    {
        return view('pesanan-create', compact('konser'));
    }

    public function store(Request $request, Konser $konser): RedirectResponse
    {
        $max = Pesanan::MAKS_TIKET;

        $data = $request->validate([
            'nama_pemesan' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1', "max:$max"],
            'idempotency_key' => ['nullable', 'string', 'max:64'],
        ], [
            'jumlah.max' => "Maksimal pembelian {$max} tiket per pesanan.",
        ]);

        $key = $data['idempotency_key'] ?? null;

        try {
            DB::transaction(function () use ($konser, $data, $key) {
                $terkunci = Konser::lockForUpdate()->findOrFail($konser->id);

                if ($key && $this->cekToken($key, $terkunci, $data['email'])) {
                    return;
                }

                if (! $key && $this->cekKembar($terkunci, $data)) {
                    return;
                }

                if ($data['jumlah'] > $terkunci->sisa) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Sisa tiket hanya ' . $terkunci->sisa . '.',
                    ]);
                }

                Pesanan::create([
                    'konser_id' => $terkunci->id,
                    'nama_pemesan' => $data['nama_pemesan'],
                    'email' => $data['email'],
                    'jumlah' => $data['jumlah'],
                    'harga_satuan' => $terkunci->harga,
                    'total' => $terkunci->harga * $data['jumlah'],
                    'status' => Pesanan::MENUNGGU_BAYAR,
                    'idempotency_key' => $key,
                ]);

                $terkunci->decrement('sisa', $data['jumlah']);
            });
        } catch (QueryException $e) {
            if ($key && ($e->errorInfo[1] ?? null) === 1062) {
                if ($this->cekToken($key, $konser, $data['email'])) {
                    return $this->sukses();
                }

                throw ValidationException::withMessages([
                    'idempotency_key' => 'Token pemesanan tidak valid. Muat ulang halaman lalu coba lagi.',
                ]);
            }

            throw $e;
        }

        return $this->sukses();
    }

    private function sukses(): RedirectResponse
    {
        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat. Status: menunggu bayar.');
    }

    private function cekToken(string $key, Konser $konser, string $email): bool
    {
        return Pesanan::where('idempotency_key', $key)
            ->where('konser_id', $konser->id)
            ->where('email', $email)
            ->exists();
    }

    private function cekKembar(Konser $konser, array $data): bool
    {
        return Pesanan::where('konser_id', $konser->id)
            ->where('email', $data['email'])
            ->where('nama_pemesan', $data['nama_pemesan'])
            ->where('jumlah', $data['jumlah'])
            ->where('status', Pesanan::MENUNGGU_BAYAR)
            ->where('created_at', '>=', now()->subSeconds(10))
            ->exists();
    }

    public function bayar(Pesanan $pesanan): RedirectResponse
    {
        $berhasil = DB::transaction(function () use ($pesanan) {
            $terkunci = Pesanan::lockForUpdate()->findOrFail($pesanan->id);

            if ($terkunci->status !== Pesanan::MENUNGGU_BAYAR) {
                return false;
            }

            $terkunci->update(['status' => Pesanan::LUNAS]);

            $terkunci->terbitkanTiket();

            LogAktivitasAdminService::catat(
                auth()->user(),
                'BAYAR',
                'Pesanan',
                $terkunci->id,
                'Menandai pesanan #' . $terkunci->id . ' sebagai lunas dan menerbitkan tiket elektronik'
            );

            return true;
        });

        if (! $berhasil) {
            return redirect()->route('pesanan.index')
                ->with('error', 'Hanya pesanan menunggu bayar yang bisa dibayar.');
        }

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan ditandai lunas.');
    }

    public function batal(Pesanan $pesanan): RedirectResponse
    {
        $berhasil = DB::transaction(function () use ($pesanan) {
            $terkunci = Pesanan::lockForUpdate()->findOrFail($pesanan->id);

            if ($terkunci->status !== Pesanan::MENUNGGU_BAYAR) {
                return false;
            }

            Konser::lockForUpdate()->findOrFail($terkunci->konser_id)
                ->increment('sisa', $terkunci->jumlah);

            $terkunci->update(['status' => Pesanan::BATAL]);

            LogAktivitasAdminService::catat(
                auth()->user(),
                'BATAL',
                'Pesanan',
                $terkunci->id,
                'Membatalkan pesanan #' . $terkunci->id
            );

            return true;
        });

        if (! $berhasil) {
            return redirect()->route('pesanan.index')
                ->with('error', 'Hanya pesanan menunggu bayar yang bisa dibatalkan.');
        }

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    public function index(): View
    {
        $daftarPesanan = Pesanan::with('konser')->latest()->get();

        return view('pesanan', compact('daftarPesanan'));
    }
}
