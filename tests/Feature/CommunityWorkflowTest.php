<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Komunitas;
use App\Models\Toko;
use App\Models\Barang;
use App\Models\Cart;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CommunityWorkflowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test pendaftaran komunitas satu pintu (Register)
     */
    public function test_public_can_register_new_community_via_one_door_form(): void
    {
        Storage::fake('public');

        $skFile = UploadedFile::fake()->create('sk_organisasi.pdf', 500);

        $response = $this->post('/register-komunitas', [
            'nama_komunitas' => 'Komunitas Tester Baru',
            'ketua' => 'Budi Sudarsono',
            'email' => 'budis@tester.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'sk_organisasi' => $skFile,
            'deskripsi' => 'Komunitas untuk melakukan testing alur pendaftaran.'
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        // Pastikan entitas komunitas dibuat di database
        $this->assertDatabaseHas('komunitas', [
            'nama_komunitas' => 'Komunitas Tester Baru',
            'ketua' => 'Budi Sudarsono',
        ]);

        $komunitas = Komunitas::where('nama_komunitas', 'Komunitas Tester Baru')->first();
        $this->assertNotNull($komunitas->sk_organisasi);
        Storage::disk('public')->assertExists($komunitas->sk_organisasi);

        // Pastikan user dengan role komunitas dibuat dengan status pending
        $this->assertDatabaseHas('users', [
            'name' => 'Budi Sudarsono',
            'email' => 'budis@tester.com',
            'role' => 'komunitas',
            'status' => 'pending',
            'komunitas_id' => $komunitas->id
        ]);
    }

    /**
     * Test login ditolak jika komunitas masih pending atau rejected
     */
    public function test_login_rejected_for_pending_or_rejected_communities(): void
    {
        // 1. Pending
        $komunitasPending = Komunitas::create([
            'nama_komunitas' => 'Pending Comm',
            'ketua' => 'Ketua Pending',
            'sk_organisasi' => 'sk.pdf',
            'deskripsi' => 'Pending Comm Description'
        ]);

        $userPending = User::create([
            'name' => 'Ketua Pending',
            'email' => 'pending@comm.com',
            'password' => Hash::make('password123'),
            'role' => 'komunitas',
            'status' => 'pending',
            'komunitas_id' => $komunitasPending->id
        ]);

        $response = $this->post('/login', [
            'email' => 'pending@comm.com',
            'password' => 'password123'
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertFalse(auth()->check());

        // 2. Rejected
        $userPending->update(['status' => 'rejected']);

        $response = $this->post('/login', [
            'email' => 'pending@comm.com',
            'password' => 'password123'
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertFalse(auth()->check());
    }

    /**
     * Test login diterima jika komunitas sudah disetujui
     */
    public function test_login_approved_for_approved_communities(): void
    {
        $komunitasApproved = Komunitas::create([
            'nama_komunitas' => 'Approved Comm',
            'ketua' => 'Ketua Approved',
            'sk_organisasi' => 'sk.pdf',
            'deskripsi' => 'Approved Comm Description'
        ]);

        User::create([
            'name' => 'Ketua Approved',
            'email' => 'approved@comm.com',
            'password' => Hash::make('password123'),
            'role' => 'komunitas',
            'status' => 'approved',
            'komunitas_id' => $komunitasApproved->id
        ]);

        $response = $this->post('/login', [
            'email' => 'approved@comm.com',
            'password' => 'password123'
        ]);

        $response->assertRedirect(route('dashboard.index'));
        $this->assertTrue(auth()->check());
        $this->assertEquals('approved@comm.com', auth()->user()->email);
    }

    /**
     * Test persetujuan admin (Approve & Reject)
     */
    public function test_admin_can_approve_and_reject_pending_communities(): void
    {
        $admin = User::create([
            'name' => 'Admin Pusat',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved'
        ]);

        $komunitas = Komunitas::create([
            'nama_komunitas' => 'Comm A',
            'ketua' => 'Ketua A',
            'sk_organisasi' => 'sk.pdf',
            'deskripsi' => 'Comm A Description'
        ]);

        $user = User::create([
            'name' => 'Ketua A',
            'email' => 'commA@mail.com',
            'password' => Hash::make('password123'),
            'role' => 'komunitas',
            'status' => 'pending',
            'komunitas_id' => $komunitas->id
        ]);

        // Login sebagai Admin
        $this->actingAs($admin);

        // Uji Approval
        $response = $this->post("/dashboard/komunitas/{$user->id}/approve");
        $response->assertRedirect(route('dashboard.komunitas.index'));
        $response->assertSessionHas('success');

        $this->assertEquals('approved', $user->fresh()->status);

        // Uji Rejection (Ubah ke pending dulu)
        $user->update(['status' => 'pending']);
        $response = $this->post("/dashboard/komunitas/{$user->id}/reject");
        $response->assertRedirect(route('dashboard.komunitas.index'));
        $response->assertSessionHas('success');

        $this->assertEquals('rejected', $user->fresh()->status);
    }

    /**
     * Test isolasi data komunitas (Anti Leaking Data)
     */
    public function test_community_data_isolation(): void
    {
        // Komunitas 1
        $kom1 = Komunitas::create(['nama_komunitas' => 'K1', 'ketua' => 'Ketua1', 'sk_organisasi' => 'sk1.pdf', 'deskripsi' => 'Desc 1']);
        $user1 = User::create([
            'name' => 'K1 User',
            'email' => 'k1@mail.com',
            'password' => Hash::make('password'),
            'role' => 'komunitas',
            'status' => 'approved',
            'komunitas_id' => $kom1->id
        ]);

        // Toko & Barang Komunitas 1
        $seller1 = User::create([
            'name' => 'Seller 1', 'email' => 'sel1@mail.com', 'password' => Hash::make('pw'), 'role' => 'seller', 'status' => 'approved', 'komunitas_id' => $kom1->id
        ]);
        $toko1 = Toko::create(['nama_toko' => 'Toko 1', 'user_id' => $seller1->id, 'alamat' => 'Loc 1', 'status_verifikasi' => true, 'komunitas_id' => $kom1->id]);
        $barang1 = Barang::create(['nama_barang' => 'Barang K1', 'harga' => 1000, 'toko_id' => $toko1->id, 'stok' => 10]);

        // Komunitas 2
        $kom2 = Komunitas::create(['nama_komunitas' => 'K2', 'ketua' => 'Ketua2', 'sk_organisasi' => 'sk2.pdf', 'deskripsi' => 'Desc 2']);
        $user2 = User::create([
            'name' => 'K2 User',
            'email' => 'k2@mail.com',
            'password' => Hash::make('password'),
            'role' => 'komunitas',
            'status' => 'approved',
            'komunitas_id' => $kom2->id
        ]);

        // Toko & Barang Komunitas 2
        $seller2 = User::create([
            'name' => 'Seller 2', 'email' => 'sel2@mail.com', 'password' => Hash::make('pw'), 'role' => 'seller', 'status' => 'approved', 'komunitas_id' => $kom2->id
        ]);
        $toko2 = Toko::create(['nama_toko' => 'Toko 2', 'user_id' => $seller2->id, 'alamat' => 'Loc 2', 'status_verifikasi' => true, 'komunitas_id' => $kom2->id]);
        $barang2 = Barang::create(['nama_barang' => 'Barang K2', 'harga' => 2000, 'toko_id' => $toko2->id, 'stok' => 20]);

        // Akses product-monitoring Komunitas 1
        $this->actingAs($user1);
        $response = $this->get('/komunitas/product-monitoring');
        $response->assertStatus(200);

        // Harus melihat seller & produk miliknya sendiri
        $response->assertSee('Barang K1');
        // Tidak boleh melihat produk milik komunitas lain
        $response->assertDontSee('Barang K2');

        // Akses product-monitoring Komunitas 2
        $this->actingAs($user2);
        $response = $this->get('/komunitas/product-monitoring');
        $response->assertStatus(200);
        $response->assertSee('Barang K2');
        $response->assertDontSee('Barang K1');
    }

    /**
     * Test pengecekan matematika stok barang (Stock limit check)
     */
    public function test_purchase_blocks_if_quantity_exceeds_stock(): void
    {
        $buyer = User::create([
            'name' => 'Buyer Toko',
            'email' => 'buyer@toko.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'status' => 'approved'
        ]);

        $komunitas = Komunitas::create(['nama_komunitas' => 'K1', 'ketua' => 'Ketua1', 'sk_organisasi' => 'sk1.pdf', 'deskripsi' => 'Desc 1']);
        $toko = Toko::create(['nama_toko' => 'Toko A', 'user_id' => 1, 'alamat' => 'Loc 1', 'status_verifikasi' => true, 'komunitas_id' => $komunitas->id]);
        
        // Barang dengan stok 5
        $barang = Barang::create([
            'nama_barang' => 'Barang Terbatas',
            'harga' => 1000,
            'toko_id' => $toko->id,
            'stok' => 5
        ]);

        $this->actingAs($buyer);

        // Tambah ke keranjang: 6 item (melebihi stok 5)
        $response = $this->post('/buyer/cart', [
            'barang_id' => $barang->id,
            'jumlah' => 6
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('carts', [
            'user_id' => $buyer->id,
            'barang_id' => $barang->id
        ]);

        // Tambah ke keranjang: 5 item (pas dengan stok)
        $response = $this->post('/buyer/cart', [
            'barang_id' => $barang->id,
            'jumlah' => 5
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('carts', [
            'user_id' => $buyer->id,
            'barang_id' => $barang->id,
            'jumlah' => 5
        ]);

        // Update jumlah keranjang menjadi 6 (melebihi stok)
        $cartItem = Cart::where('user_id', $buyer->id)->first();
        $response = $this->put("/buyer/cart/{$cartItem->id}", [
            'jumlah' => 6
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(5, $cartItem->fresh()->jumlah);

        // Checkout: stok dikurangi secara benar
        $response = $this->post('/buyer/checkout');
        $response->assertRedirect(route('buyer.transactions.index'));
        $response->assertSessionHas('success');

        // Stok barang harus menjadi 0 sekarang
        $this->assertEquals(0, $barang->fresh()->stok);
    }
}
