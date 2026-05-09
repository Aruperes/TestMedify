@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Daftar Kategori Items</div>
        <div class="card-body">
            <form action="{{ url('/kategori') }}" method="GET" class="mb-4">
                <div class="row">
                    <div class="col-md-4">
                        <label>Kode Kategori</label>
                        <input type="text" name="kode" class="form-control" value="{{ request('kode') }}">
                    </div>
                    <div class="col-md-4">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama" class="form-control" value="{{ request('nama') }}">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ url('/kategori') }}" class="btn btn-secondary ms-2">Reset</a>
                    </div>
                </div>
            </form>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                    <tr>
                        <td>{{ $cat->kode }}</td>
                        <td>{{ $cat->nama }}</td>
                        <td>
                            <a href="{{ url('/kategori/'.$cat->id) }}" class="btn btn-sm btn-info text-white">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection