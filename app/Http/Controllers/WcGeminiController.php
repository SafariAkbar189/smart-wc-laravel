<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class WcGeminiController extends Controller
{
    // 1. Fungsi Konfigurasi Midtrans (Dipanggil otomatis nanti)
    private function setupMidtrans() {
        // Ambil Server Key dari Database
        $serverKey = DB::table('settings')->where('key_name', 'server_key')->value('value');
        
        // Set konfigurasi Midtrans
        Config::$serverKey = $serverKey;
        Config::$isProduction = false; // Mode Sandbox (Test)
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    // 2. Tampilkan Halaman Depan (Ini yang memperbaiki error Anda)
    public function index() {
        // Ambil Client Key dari Database
        $clientKey = DB::table('settings')->where('key_name', 'client_key')->value('value');
        
        // Ambil Daftar Produk
        $products = DB::table('products')->get(); 
        
        // Kirim data ke view 'welcome'
        return view('welcome', compact('clientKey', 'products'));
    }

    // 3. Proses saat tombol BAYAR diklik
    public function createTransaction(Request $request) {
        $this->setupMidtrans();
        
        $orderId = 'WC-' . time(); // Bikin ID unik, misal WC-1719283
        
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $request->price,
            ],
        ];

        try {
            // Minta Token ke Midtrans
            $snapToken = Snap::getSnapToken($params);
            
            // Simpan data transaksi ke database kita
            DB::table('transactions')->insert([
                'order_id' => $orderId,
                'amount' => $request->price,
                'status' => 'pending',
                'created_at' => now()
            ]);

            return response()->json(['snap_token' => $snapToken]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
    
    // 4. API Khusus untuk ESP32 (Nanti dipakai alat)
    public function checkDoorStatus() {
        $paidUser = DB::table('transactions')
                    ->where('status', 'paid') 
                    ->where('door_open', false)
                    ->first();
        
        if ($paidUser) {
            DB::table('transactions')->where('id', $paidUser->id)->update(['door_open' => true]);
            return response()->json(['command' => 'OPEN']); 
        }
        
        return response()->json(['command' => 'CLOSE']); 
    } 
    // 5. Fungsi Webhook (Dipanggil oleh Midtrans Server)
    public function midtransCallback(Request $request) {
        $serverKey = DB::table('settings')->where('key_name', 'server_key')->value('value');
        
        // Buat hash untuk verifikasi keamanan (Signature Key)
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);
        
        // Cek apakah data benar-benar dari Midtrans
        if ($hashed == $request->signature_key) {
            if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                // Update status jadi PAID
                DB::table('transactions')
                    ->where('order_id', $request->order_id)
                    ->update(['status' => 'paid']);
            }
        }
        return response()->json(['status' => 'ok']);
    }
}
