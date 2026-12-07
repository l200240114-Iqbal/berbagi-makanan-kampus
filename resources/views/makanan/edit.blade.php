@extends('layouts.app')

@section('isi')
    <h2>Edit Makanan</h2>
    <form action="{{ route('makanan.update', $makanan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('makanan._form')
    </form>
@endsection