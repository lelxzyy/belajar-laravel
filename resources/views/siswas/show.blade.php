@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Detail Siswa</h2>

    <div class="card">
        <div class="card-body">
            @if($siswa->foto)
                <p><strong>Foto:</strong><br>
                    <img src="{{ asset($siswa->foto) }}" alt="Foto" width="150" class="img-thumbnail">
                </p>
            @endif

            <p><strong>ID:</strong> {{ $siswa->id }}</p>
            <p><strong>Nama:</strong> {{ $siswa->nama }}</p>
            <p><strong>NIS:</strong> {{ $siswa->nis }}</p>
            <p><strong>Gender:</strong> {{ $siswa->gender }}</p>
            <p><strong>Alamat:</strong> {{ $siswa->alamat }}</p>
            <p><strong>Kontak:</strong> {{ $siswa->kontak }}</p>
            <p><strong>Email:</strong> {{ $siswa->email }}</p>
            <p><strong>Status PKL:</strong> {{ $siswa->status_lapor_pkl ? 'Sudah Lapor' : 'Belum Lapor' }}</p>
            <p><strong>Dibuat:</strong> {{ $siswa->created_at }}</p>
            <p><strong>Diupdate:</strong> {{ $siswa->updated_at }}</p>
        </div>
    </div>

    <a href="{{ route('siswas.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    <a href="{{ route('siswas.edit', $siswa->id) }}" class="btn btn-warning mt-3">Edit</a>
</div>
@endsection
