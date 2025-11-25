<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WC Otomatis - Gemini Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ $clientKey }}"></script>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <h2 class="mb-4">🚽 Pintu WC Otomatis</h2>
            <p class="text-muted">Silakan pilih paket untuk membuka pintu</p>

            <div class="card shadow-sm">
                <div class="card-body">
                    @foreach($products as $product)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                            <div class="text-start">
                                <h5 class="mb-0">{{ $product->name }}</h5>
                                <small class="text-primary">Rp {{ number_format($product->price) }}</small>
                            </div>
                            <button class="btn btn-success btn-pay" 
                                    data-price="{{ $product->price }}">
                                Buka Pintu
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 text-muted" style="font-size: 0.8rem;">
                Powered by Laravel & ESP32
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        
        // Saat tombol "Buka Pintu" diklik
        $('.btn-pay').click(function() {
            var harga = $(this).data('price'); // Ambil harga dari tombol

            // 1. Minta Snap Token ke Backend Laravel kita
            $.ajax({
                url: "/pay",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}", // Wajib di Laravel
                    price: harga
                },
                success: function(response) {
                    if(response.snap_token) {
                        // 2. Jika token dapat, munculkan Popup Midtrans
                        window.snap.pay(response.snap_token, {
                            onSuccess: function(result){
                                alert("Pembayaran Berhasil! Pintu akan terbuka.");
                                console.log(result);
                                // Di sini nanti kita bisa reload halaman atau update status
                            },
                            onPending: function(result){
                                alert("Menunggu pembayaran...");
                            },
                            onError: function(result){
                                alert("Pembayaran gagal!");
                            }
                        });
                    } else {
                        alert("Gagal mendapatkan token pembayaran. Cek Server Key.");
                    }
                },
                error: function() {
                    alert("Terjadi kesalahan sistem.");
                }
            });
        });

    });
</script>

</body>
</html>