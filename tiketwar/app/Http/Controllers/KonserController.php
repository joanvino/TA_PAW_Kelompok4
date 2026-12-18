<?php

namespace App\Http\Controllers;

use App\Models\Konser;
use App\Models\Promotor;
use App\Services\LogAktivitasAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KonserController extends Controller
{
    public function index(Request $request): View
    {
        $daftarKonser = Konser::with('promotor')
            ->when($request->query('kota'), fn ($query, $kota) => $query->where('kota', $kota))
            ->orderBy('tanggal')->get();

        $daftarKota = Konser::select('kota')->distinct()->orderBy('kota')->pluck('kota');

        return view('konser', compact('daftarKonser', 'daftarKota'));
    }

    public function show($id): View
    {
        $konser = Konser::with('promotor')->findOrFail($id);

        return view('konser-detail', compact('konser'));
    }

    public function create(): View
    {
        $daftarPromotor = Promotor::orderBy('nama')->get();

        return view('konser-create', compact('daftarPromotor'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'promotor_id' => ['required', 'exists:promotors,id'],
            'nama' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'sisa' => ['required', 'integer', 'min:0'],
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $konser = Konser::create($data);

            LogAktivitasAdminService::catat(
                $request->user(),
                'TAMBAH',
                'Konser',
                $konser->id,
                'Menambahkan konser: ' . $konser->nama
            );
        });

        return redirect()->route('konser.index')
            ->with('success', 'Konser berhasil ditambahkan.');
    }

    public function edit($id): View
    {
        $konser = Konser::findOrFail($id);
        $daftarPromotor = Promotor::orderBy('nama')->get();

        return view('konser-edit', compact('konser', 'daftarPromotor'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $konser = Konser::findOrFail($id);

        $data = $request->validate([
            'promotor_id' => ['required', 'exists:promotors,id'],
            'nama' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
            'sisa' => ['required', 'integer', 'min:0'],
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($konser, $data, $request) {
            if ($konser->update($data) && $konser->wasChanged()) {
                LogAktivitasAdminService::catat(
                    $request->user(),
                    'UBAH',
                    'Konser',
                    $konser->id,
                    'Mengubah konser: ' . $konser->nama
                );
            }
        });

        return redirect()->route('konser.index')
            ->with('success', 'Konser berhasil diubah.');
    }

    public function destroy($id): RedirectResponse
    {
        $konser = Konser::findOrFail($id);

        DB::transaction(function () use ($konser) {
            $idKonser = $konser->id;
            $namaKonser = $konser->nama;

            if ($konser->delete()) {
                LogAktivitasAdminService::catat(
                    auth()->user(),
                    'HAPUS',
                    'Konser',
                    $idKonser,
                    'Menghapus konser: ' . $namaKonser
                );
            }
        });

        return redirect()->route('konser.index')
            ->with('success', 'Konser berhasil dihapus.');
    }
}
