@extends('layouts.app')

@section('title', 'Detail - Guest page')

@section('content')
    <div class="d-sm-flex align-items-center justify-button-mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail - Guest Page</h1>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Detail Tamu</h5>
                </div>

                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" value="{{ $guest->nama }}" class="form-control" readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Telp</label>
                        <input type="text" value="{{ $guest->telp }}" class="form-control" readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" value="{{ $guest->email }}" class="form-control" readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" readonly>{{ $guest->alamat }}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Asal Instansi</label>
                        <input type="text" value="{{ $guest->asal_instansi }}" class="form-control" readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Ditemui (Karyawan)</label>
                        <input type="text" value="{{ $guest->employee->nama ?? '-' }}" class="form-control" readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Keperluan</label>
                        <textarea class="form-control" readonly rows="4">{{ $guest->keperluan }}</textarea>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('admin.guest.index') }}" class="btn btn-secondary">
                        <span class="fa fa-times-circle"></span>
                        Back
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection