<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // 1. Halaman Login
    public function loginPage() {
        return view('admin.login');
    }

    // 2. Proses Login
    public function loginProcess(Request $request) {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect('/admin/dashboard');
        }
        return back()->with('error', 'Email atau Password salah!');
    }

    // 3. Logout
    public function logout() {
        Auth::logout();
        return redirect('/admin/login');
    }

    // 4. Dashboard (Riwayat Transaksi)
    public function dashboard() {
        // Ambil data transaksi urut dari yang terbaru
        $transactions = DB::table('transactions')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.dashboard', compact('transactions'));
    }

    // 5. Halaman Produk
    public function products() {
        $products = DB::table('products')->get();
        return view('admin.products', compact('products'));
    }

    // 6. Tambah Produk
    public function storeProduct(Request $request) {
        DB::table('products')->insert([
            'name' => $request->name,
            'price' => $request->price
        ]);
        return back()->with('success', 'Produk berhasil ditambahkan');
    }

    // 7. Hapus Produk
    public function destroyProduct($id) {
        DB::table('products')->where('id', $id)->delete();
        return back()->with('success', 'Produk dihapus');
    }

    // 8. Halaman Pengaturan (Key)
    public function settings() {
        $serverKey = DB::table('settings')->where('key_name', 'server_key')->value('value');
        $clientKey = DB::table('settings')->where('key_name', 'client_key')->value('value');
        
        return view('admin.settings', compact('serverKey', 'clientKey'));
    }

    // 9. Update Key
    public function updateSettings(Request $request) {
        DB::table('settings')->where('key_name', 'server_key')->update(['value' => $request->server_key]);
        DB::table('settings')->where('key_name', 'client_key')->update(['value' => $request->client_key]);
        
        return back()->with('success', 'Kunci Midtrans berhasil diperbarui!');
    }
}