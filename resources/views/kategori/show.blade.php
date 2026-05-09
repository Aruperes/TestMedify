@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Detail Kategori: {{ $kategori->nama }}</span>
            <a href="{{ url('/kategori/export-pdf/'.$kategori->id) }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-pdf"></i> Export PDF
            </a>
        </div>
        <div class="card-body">
            <h5>Informasi</h5>
            <p><strong>Kode:</strong> {{ $kategori->kode }}</p>
            <p><strong>Nama:</strong> {{ $kategori->nama }}</p>

            <h5 class="mt-4">List Item</h5>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Kode Item</th>
                        <th>Nama Item</th>
                        <th>Supplier</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori->masterItems as $item)
                    <tr>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->supplier }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center">Tidak ada item di kategori ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4 d-flex gap-2">
                <a href="{{ url('/kategori') }}" class="btn btn-secondary">
                    Kembali
                </a>

                <a href="{{ url('/kategori/export-pdf/' . $kategori->id) }}" class="btn btn-danger">
                    <i class="bi bi-download"></i> Download PDF
                </a>
            </div>
        </div>
    </div>
</div>
@endsection