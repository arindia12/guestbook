@extends('layouts.app')

@section('title', 'Detail - Employees page')

@section('content')
    <div class="d-sm-flex align-items-center justify-button-mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail - Employees Page</h1>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Detail Employees</h5>
                </div>

                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="form-label">NIP</label>
                        <input type="nip" value="{{ $employee->nip }}" class="form-control" readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" value="{{ $employee->nama }}" class="form-control" readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Jabatan</label>
                        <input type="jabatan" value="{{ $employee->jabatan }}" class="form-control" readonly>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('admin.employee.index') }}" class="btn btn-secondary">
                        <span class="fa fa-times-circle"></span>
                        Back
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection