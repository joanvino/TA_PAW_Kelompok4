<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitasAdmin;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogAktivitasAdminController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->role === 'admin', 403);
        
        $filter = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'aksi' => ['nullable', 'string', 'max:50'],
        ]);

        $search = $filter['search'] ?? '';
        $aksi = $filter['aksi'] ?? '';

        $daftarLog = LogAktivitasAdmin::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama_admin', 'like', '%' . $search . '%')
                        ->orWhere('objek', 'like', '%' . $search . '%')
                        ->orWhere('keterangan', 'like', '%' . $search . '%');
                });
            })
            ->when($aksi !== '', fn ($query) => $query->where('aksi', $aksi))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $daftarAksi = LogAktivitasAdmin::select('aksi')
            ->distinct()
            ->orderBy('aksi')
            ->pluck('aksi');

        return view('log-aktivitas-admin', compact(
            'daftarLog',
            'daftarAksi',
            'search',
            'aksi'
        ));
    }
}
