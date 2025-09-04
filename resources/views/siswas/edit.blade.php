@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Siswa</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('siswas.update', $siswa->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">NIS</label>
            <input type="text" name="nis" value="{{ old('nis', $siswa->nis) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="Laki-laki" {{ $siswa->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ $siswa->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control">{{ old('alamat', $siswa->alamat) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Kontak</label>
            <input type="text" name="kontak" value="{{ old('kontak', $siswa->kontak) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $siswa->email) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Foto</label><br>
            @if($siswa->foto)
                <img src="{{ asset($siswa->foto) }}" alt="Foto" width="120" class="img-thumbnail mb-2">
            @endif
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Status PKL</label>
            <select name="status_lapor_pkl" class="form-select">
                <option value="0" {{ $siswa->status_lapor_pkl == 0 ? 'selected' : '' }}>Belum Lapor</option>
                <option value="1" {{ $siswa->status_lapor_pkl == 1 ? 'selected' : '' }}>Sudah Lapor</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('siswas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
