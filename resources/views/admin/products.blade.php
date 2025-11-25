@extends('admin.layout')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                ➕ Tambah Tiket Baru
            </div>
            <div class="card-body">
                <form action="/admin/products" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Nama Tiket</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Toilet VVIP" required>
                    </div>
                    <div class="mb-3">
                        <label>Harga (Rupiah)</label>
                        <input type="number" name="price" class="form-control" placeholder="2000" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Produk</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                🏷️ Daftar Tiket Aktif
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama Tiket</th>
                            <th>Harga</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $p)
                        <tr>
                            <td class="align-middle">{{ $p->name }}</td>
                            <td class="align-middle fw-bold text-primary">Rp {{ number_format($p->price) }}</td>
                            <td class="text-end">
                                <a href="/admin/products/delete/{{ $p->id }}" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus tiket {{ $p->name }}?')">
                                   🗑️ Hapus
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection