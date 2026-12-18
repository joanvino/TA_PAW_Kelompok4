<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        $ulasan->delete();

        return redirect()
            ->route('admin.ulasan.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}
