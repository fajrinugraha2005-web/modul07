@extends('layouts.app')

{{-- Memanggil isi konten dari layouts --}}
@section('title', 'Tambah Kontak Baru')

{{-- Memanggil yield content --}}
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Tambah Kontak Baru</h2>

            <form action="{{ route('kontaks.store') }}" method="POST">
                {{-- Memanggil aksi route yang sudah dibuat di controller ‘store’ --}}
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="nama" 
                        name="nama" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea 
                        class="form-control" 
                        id="alamat" 
                        name="alamat" 
                        rows="3" 
                        required
                    ></textarea>
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label">No HP</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="no_hp" 
                        name="no_hp" 
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('kontaks.index') }}" class="btn btn-secondary">Batal</a>
                {{-- href bisa langsung panggil route yang dibuat --}}
            </form>
        </div>
    </div>
</div>
@endsection
