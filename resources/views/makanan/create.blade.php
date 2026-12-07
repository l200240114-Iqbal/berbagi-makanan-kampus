@extends('layouts.app')

@section('isi')
    <h2>Tambah Makanan</h2>
    <form action="{{ route('makanan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('makanan._form')
    </form>
@endsection