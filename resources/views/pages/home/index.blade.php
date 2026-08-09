@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

    <div class="card">
        <div class="card-body">
            Selamat datang di halaman admin, {{ Auth::user()->name }}!
        </div>
    </div>
@endsection