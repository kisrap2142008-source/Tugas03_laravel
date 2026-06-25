@extends('adminlte::page')

@section('title', 'Halaman Profil')

@section('content_header')
    <h1>Halaman Profil</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Profil</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th style="width: 150px">Nama</th>
                <td>{{ $nama }}</td>
            </tr>
            <tr>
                <th>Kelas</th>
                <td>{{ $kelas }}</td>
            </tr>
        </table>
    </div>
</div>
@stop
