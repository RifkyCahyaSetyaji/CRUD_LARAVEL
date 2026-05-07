@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-box-seam me-1"></i> Detail Produk</h5>
                    <span class="badge bg-secondary">ID: {{ $product->id }}</span>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3 text-muted">Nama Produk</dt>
                        <dd class="col-sm-9 fw-semibold">{{ $product->name }}</dd>

                        <dt class="col-sm-3 text-muted">Harga</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-success fs-6">
                                Rp {{ number_format($product->price, 2, ',', '.') }}
                            </span>
                        </dd>

                        <dt class="col-sm-3 text-muted">Deskripsi</dt>
                        <dd class="col-sm-9">{{ $product->description ?? '-' }}</dd>

                        <dt class="col-sm-3 text-muted">Dibuat</dt>
                        <dd class="col-sm-9">{{ $product->created_at->format('d M Y, H:i') }}</dd>

                        <dt class="col-sm-3 text-muted">Diperbarui</dt>
                        <dd class="col-sm-9">{{ $product->updated_at->format('d M Y, H:i') }}</dd>
                    </dl>
                </div>
                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i> Hapus
                        </button>
                    </form>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary ms-auto">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
