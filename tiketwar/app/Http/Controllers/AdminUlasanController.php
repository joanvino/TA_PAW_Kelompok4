<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Services\LogAktivitasAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminUlasanController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $ulasans = Ulasan::with('pesanan.konser')
            ->latest()
            ->paginate(10);

        return view('ulasan.index', compact('ulasans'));
    }

    public function destroy(Ulasan $ulasan): RedirectResponse
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        DB::transaction(function () use ($ulasan) {
            $idUlasan = $ulasan->id;

            if ($ulasan->delete()) {
                LogAktivitasAdminService::catat(
                    auth()->user(),
                    'HAPUS',
                    'Ulasan',
                    $idUlasan,
                    'Menghapus ulasan #' . $idUlasan
                );
            }
        });

        return redirect()
            ->route('admin.ulasan.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}
