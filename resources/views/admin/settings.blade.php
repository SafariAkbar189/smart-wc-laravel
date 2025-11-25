@extends('admin.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="alert alert-warning border-warning">
            <strong>⚠️ PERHATIAN:</strong> Mengubah Key di bawah ini akan mempengaruhi sistem pembayaran. Pastikan Key yang dimasukkan valid dari Dashboard Midtrans.
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white">
                🔑 Konfigurasi Midtrans API
            </div>
            <div class="card-body">
                <form action="/admin/settings" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="fw-bold">Server Key</label>
                        <small class="d-block text-muted mb-2">Digunakan untuk komunikasi Backend ke Midtrans.</small>
                        <input type="text" name="server_key" value="{{ $serverKey }}" class="form-control font-monospace" required>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold">Client Key</label>
                        <small class="d-block text-muted mb-2">Digunakan untuk memunculkan Popup di Browser User.</small>
                        <input type="text" name="client_key" value="{{ $clientKey }}" class="form-control font-monospace" required>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success px-4">💾 Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection