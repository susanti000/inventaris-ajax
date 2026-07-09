<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Sewa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDashboardAjaxTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_fetch_sewa_history_via_ajax(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);
        $barang = Barang::create([
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Tenda Dome',
            'stok' => 3,
            'harga' => 150000,
        ]);

        Sewa::create([
            'user_id' => $user->id,
            'barang_id' => $barang->id,
            'jumlah_sewa' => 1,
            'status' => 'disewa',
        ]);

        $this->actingAs($user);

        $response = $this->getJson('/user/riwayat-sewa');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.barang.nama_barang', 'Tenda Dome');
    }
}
