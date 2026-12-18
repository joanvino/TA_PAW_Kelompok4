<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LogicException;

class LogAktivitasAdmin extends Model
{
    protected $table = 'log_aktivitas_admins';

    public const UPDATED_AT = null;

    protected $fillable = [
        'admin_id',
        'nama_admin',
        'aksi',
        'objek',
        'objek_id',
        'keterangan',
    ];

    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException('Log aktivitas tidak boleh diubah.');
        });

        static::deleting(function () {
            throw new LogicException('Log aktivitas tidak boleh dihapus.');
        });
    }
}
