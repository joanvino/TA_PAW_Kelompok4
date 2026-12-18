<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas_admins', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id')->index();
            $table->string('nama_admin');
            $table->string('aksi');
            $table->string('objek');
            $table->unsignedBigInteger('objek_id')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            DB::unprepared("
                CREATE TRIGGER log_admin_no_update
                BEFORE UPDATE ON log_aktivitas_admins
                BEGIN
                    SELECT RAISE(ABORT, 'Log tidak boleh diubah');
                END
            ");

            DB::unprepared("
                CREATE TRIGGER log_admin_no_delete
                BEFORE DELETE ON log_aktivitas_admins
                BEGIN
                    SELECT RAISE(ABORT, 'Log tidak boleh dihapus');
                END
            ");
        }

        if (in_array($driver, ['mysql', 'mariadb'])) {
            DB::unprepared("
                CREATE TRIGGER log_admin_no_update
                BEFORE UPDATE ON log_aktivitas_admins
                FOR EACH ROW
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Log tidak boleh diubah'
            ");

            DB::unprepared("
                CREATE TRIGGER log_admin_no_delete
                BEFORE DELETE ON log_aktivitas_admins
                FOR EACH ROW
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Log tidak boleh dihapus'
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas_admins');
    }
};
