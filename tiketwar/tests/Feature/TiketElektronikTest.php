<?php

use App\Models\User;
use App\Models\Pesanan;
use App\Models\TiketElektronik;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'admin.email' => 'admin@tiketwar.test',
        'admin.password' => 'PasswordTesting123!',
    ]);

    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('role', 'admin')->firstOrFail();
});

it('membuat tiket sesuai jumlah pembelian setelah pembayaran', function () {

    $pesanan = Pesanan::where(
        'status',
        Pesanan::MENUNGGU_BAYAR
    )->where('jumlah', 2)->firstOrFail();

    expect($pesanan->tiketElektroniks()->count())->toBe(0);

    $this->actingAs($this->admin)
        ->patch(route('pesanan.bayar', $pesanan))
        ->assertRedirect(route('pesanan.index'));

    $pesanan->refresh();

    expect($pesanan->status)->toBe(Pesanan::LUNAS);

    expect($pesanan->tiketElektroniks()->count())
        ->toBe(2);

    expect(
        $pesanan->tiketElektroniks()
            ->pluck('kode_tiket')
            ->unique()
            ->count()
    )->toBe(2);
});

it('menolak check-in tiket yang sudah digunakan', function () {

    $tiket = TiketElektronik::firstOrFail();

    $this->actingAs($this->admin)
        ->post(route('tiket.prosesCheckin'), [
            'kode_tiket' => $tiket->kode_tiket,
        ])
        ->assertSessionHas('hasil_checkin');

    expect($tiket->fresh()->checked_in_at)->not->toBeNull();

    $this->actingAs($this->admin)
        ->post(route('tiket.prosesCheckin'), [
            'kode_tiket' => $tiket->kode_tiket,
        ])
        ->assertSessionHas(
            'error',
            'Tiket sudah pernah digunakan.'
        );
});

it('menolak kode tiket yang tidak ditemukan', function () {

    $this->actingAs($this->admin)
        ->post(route('tiket.prosesCheckin'), [
            'kode_tiket' => 'TKT-PALSU123',
        ])
        ->assertSessionHas(
            'error',
            'Kode tiket tidak ditemukan.'
        );
});

it('mengharuskan login untuk membuka check-in', function () {

    $this->get(route('tiket.checkin'))
        ->assertRedirect(route('login'));
});

it('menolak akses pengguna selain admin', function () {

    $user = User::factory()->create();

    $user->role = 'user';

    $this->actingAs($user)
        ->get(route('tiket.checkin'))
        ->assertForbidden();

    $this->actingAs($user)
        ->post(route('tiket.prosesCheckin'), [
            'kode_tiket' => 'TKT-TEST',
        ])
        ->assertForbidden();
});