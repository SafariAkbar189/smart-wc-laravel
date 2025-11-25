@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>📊 Riwayat Pembayaran</h3>
    <button class="btn btn-sm btn-outline-secondary" onclick="window.location.reload()">Refresh Data</button>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Waktu</th>
                        <th>Order ID</th>
                        <th>Jumlah (Rp)</th>
                        <th>Status Bayar</th>
                        <th>Pintu WC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $key => $t)
                    <tr>
                        <td>{{ $transactions->firstItem() + $key }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->created_at)->format('d M Y H:i') }}</td>
                        <td><small class="font-monospace">{{ $t->order_id }}</small></td>
                        <td class="fw-bold">{{ number_format($t->amount) }}</td>
                        <td>
                            @if($t->status == 'paid')
                                <span class="badge bg-success">LUNAS</span>
                            @elseif($t->status == 'pending')
                                <span class="badge bg-warning text-dark">PENDING</span>
                            @else
                                <span class="badge bg-danger">{{ strtoupper($t->status) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($t->door_open)
                                <span class="text-success">✅ Terbuka</span>
                            @else
                                <span class="text-muted">🔒 Terkunci</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Belum ada data transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $transactions->links() }}
    </div>
</div>
@endsection