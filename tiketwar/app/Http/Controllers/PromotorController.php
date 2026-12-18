<?php

namespace App\Http\Controllers;

use App\Models\Konser;
use App\Models\Promotor;
use App\Services\LogAktivitasAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PromotorController extends Controller
{
    public function index(): View
    {
        $daftarPromotor = Promotor::withCount('konsers')
            ->orderBy('nama')
            ->get();

        return view('promotor', compact('daftarPromotor'));
    }

    public function create(): View
    {
        return view('promotor-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kontak' => ['required', 'string', 'max:100']
        ]);

        DB::transaction(function () use ($data, $request) {
            $promotor = Promotor::create($data);

            LogAktivitasAdminService::catat(
                $request->user(),
                'TAMBAH',
                'Promotor',
                $promotor->id,
                'Menambahkan promotor: ' . $promotor->nama
            );
        });

        return redirect()->route('promotor.index')
            ->with('success', 'Promotor berhasil ditambahkan.');
    }

    public function edit($id): View
    {
        $promotor = Promotor::findOrFail($id);

        return view('promotor-edit', compact('promotor'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $promotor = Promotor::findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kontak' => ['required', 'string', 'max:100']
        ]);

        DB::transaction(function () use ($promotor, $data, $request) {
            if ($promotor->update($data) && $promotor->wasChanged()) {
                LogAktivitasAdminService::catat(
                    $request->user(),
                    'UBAH',
                    'Promotor',
                    $promotor->id,
                    'Mengubah promotor: ' . $promotor->nama
                );
            }
        });

        return redirect()->route('promotor.index')
            ->with('success', 'Promotor berhasil diubah.');
    }

    public function destroy($id): RedirectResponse
    {
        $promotor = Promotor::findOrFail($id);

        if ($promotor->konsers()->exists()) {
            return redirect()->route('promotor.index')
                ->with('error', 'Promotor masih punya konser, tidak bisa dihapus.');
        }

        DB::transaction(function () use ($promotor) {
            $idPromotor = $promotor->id;
            $namaPromotor = $promotor->nama;

            if ($promotor->delete()) {
                LogAktivitasAdminService::catat(
                    auth()->user(),
                    'HAPUS',
                    'Promotor',
                    $idPromotor,
                    'Menghapus promotor: ' . $namaPromotor
                );
            }
        });

        return redirect()->route('promotor.index')
            ->with('success', 'Promotor berhasil dihapus.');
    }
}
