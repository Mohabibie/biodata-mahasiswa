@extends('layouts.app')
@section('content')
<h3>Tambah Mahasiswa</h3>
<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf
    @include('mahasiswa._form')
</form>
@endsection