@extends('layouts.app')

@section('title', 'Detail Post')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-text me-1"></i> Detail Post</h5>
                    <span class="badge bg-secondary">ID: {{ $post->id }}</span>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3 text-muted">Judul</dt>
                        <dd class="col-sm-9 fw-semibold">{{ $post->title }}</dd>

                        <dt class="col-sm-3 text-muted">Konten</dt>
                        <dd class="col-sm-9">{{ $post->content }}</dd>

                        <dt class="col-sm-3 text-muted">Dibuat</dt>
                        <dd class="col-sm-9">{{ $post->created_at->format('d M Y, H:i') }}</dd>

                        <dt class="col-sm-3 text-muted">Diperbarui</dt>
                        <dd class="col-sm-9">{{ $post->updated_at->format('d M Y, H:i') }}</dd>
                    </dl>
                </div>
                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus post ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i> Hapus
                        </button>
                    </form>
                    <a href="{{ route('posts.index') }}" class="btn btn-secondary ms-auto">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
