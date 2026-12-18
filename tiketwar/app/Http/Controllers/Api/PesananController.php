<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PesananResource;
use App\Models\Konser;
use App\Models\Pesanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index()
    {
        return PesananResource::collection(Pesanan::latest()->get());
    }

    public function store(Request $request, Konser $konser): JsonResponse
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
        $baru = true;

        try {
            $pesanan = DB::transaction(function () use ($konser, $data, $key, &$baru) {

                $terkunci = Konser::lockForUpdate()->findOrFail($konser->id);

                if ($key && $ada = $this->cariToken($key, $terkunci, $data['email'])) {
                    $baru = false;
                    return $ada;
                }

                if (! $key && $kembar = $this->cekKembar($terkunci, $data)) {
                    $baru = false;
                    return $kembar;
                }

                if ($data['jumlah'] > $terkunci->sisa) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Sisa tiket hanya ' . $terkunci->sisa . '.',
                    ]);
                }

                $pesanan = Pesanan::create([
                    'konser_id' => $terkunci->id,
                    'nama_pemesan' => $data['nama_pemesan'],
                    'email' => $data['email'],
                    'jumlah' => $data['jumlah'],
                    'harga_satuan' => $terkunci->harga,
                    'total' => $terkunci->harga * $data['jumlah'],
                    'status' => Pesanan::MENUNGGU_BAYAR,
                    'idempotency_key' => $key ?? 'srv-' . Str::uuid(),
                ]);

                $terkunci->decrement('sisa', $data['jumlah']);

                return $pesanan;
            });
        } catch (QueryException $e) {
            if ($key && ($e->errorInfo[1] ?? null) === 1062) {
                $ada = $this->cariToken($key, $konser, $data['email']);
                if ($ada) {
                    return (new PesananResource($ada))->response()->setStatusCode(200);
                }
                throw ValidationException::withMessages([
                    'idempotency_key' => 'Token pemesanan tidak valid.',
                ]);
            }
            throw $e;
        }

        return (new PesananResource($pesanan))
            ->response()
            ->setStatusCode($baru ? 201 : 200);
    }

    private function cariToken(string $key, Konser $konser, string $email): ?Pesanan
    {
        return Pesanan::where('idempotency_key', $key)
            ->where('konser_id', $konser->id)
            ->where('email', $email)
            ->first();
    }

    private function cekKembar(Konser $konser, array $data): ?Pesanan
    {
        return Pesanan::where('konser_id', $konser->id)
            ->where('email', $data['email'])
            ->where('nama_pemesan', $data['nama_pemesan'])
            ->where('jumlah', $data['jumlah'])
            ->where('status', Pesanan::MENUNGGU_BAYAR)
            ->where('created_at', '>=', now()->subSeconds(10))
            ->first();
    }
}