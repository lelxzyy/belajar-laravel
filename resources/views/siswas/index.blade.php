@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Daftar Siswa</h2>

    <a href="{{ route('siswas.create') }}" class="btn btn-primary mb-3">+ Tambah Siswa</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>NIS</th>
                <th>Gender</th>
                <th>Email</th>
                <th>Status PKL</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $siswa)
                <tr>
                    <td>{{ $siswa->id }}</td>
                    <td>
                        @if($siswa->foto)
                            <img src="{{ asset($siswa->foto) }}" alt="Foto" width="50" class="img-thumbnail">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $siswa->nama }}</td>
                    <td>{{ $siswa->nis }}</td>
                    <td>{{ $siswa->gender }}</td>
                    <td>{{ $siswa->email }}</td>
                    <td>{{ $siswa->status_lapor_pkl ? 'Sudah Lapor' : 'Belum Lapor' }}</td>
                    <td>
                        <a href="{{ route('siswas.show', $siswa->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('siswas.edit', $siswa->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('siswas.destroy', $siswa->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data siswa</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
