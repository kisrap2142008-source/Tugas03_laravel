@extends('adminlte::page')

@section('title', 'Halaman Produk')

@section('content_header')
    <h1>Halaman Produk</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Produk</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th style="width: 150px">Nama Produk</th>
                <td>{{ $namaProduk }}</td>
            </tr>
            <tr>
                <th>Harga</th>
                <td>Rp {{ number_format($harga, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>
</div>
@stop
