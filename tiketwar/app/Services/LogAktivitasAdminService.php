<?php

namespace App\Services;

use App\Models\LogAktivitasAdmin;
use App\Models\User;

class LogAktivitasAdminService
{
    public static function catat(
        User $admin,
        string $aksi,
        string $objek,
        ?int $objekId = null,
        ?string $keterangan = null
    ): LogAktivitasAdmin {
        return LogAktivitasAdmin::create([
            'admin_id' => $admin->id,
            'nama_admin' => $admin->name,
            'aksi' => $aksi,
            'objek' => $objek,
            'objek_id' => $objekId,
            'keterangan' => $keterangan,
        ]);
    }
}
