@extends('layouts.app')
@section('content')
<h3>Detail Mahasiswa</h3>
<table class="table table-bordered bg-white w-50">
    <tr><th>NIM</th><td>{{ $mahasiswa->nim }}</td></tr>
    <tr><th>Nama</th><td>{{ $mahasiswa->nama }}</td></tr>
    <tr><th>Jenis Kelamin</th><td>{{ $mahasiswa->jenis_kelamin }}</td></tr>
    <tr><th>TTL</th><td>{{ $mahasiswa->tempat_lahir }}, {{ $mahasiswa->tanggal_lahir }}</td></tr>
    <tr><th>Prodi</th><td>{{ $mahasiswa->prodi }}</td></tr>
    <tr><th>Email</th><td>{{ $mahasiswa->email }}</td></tr>
    <tr><th>No. HP</th><td>{{ $mahasiswa->no_hp }}</td></tr>
    <tr><th>Alamat</th><td>{{ $mahasiswa->alamat }}</td></tr>
</table>
<a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
@endsection