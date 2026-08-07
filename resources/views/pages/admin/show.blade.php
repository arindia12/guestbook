@extends('layouts.app')

@section('title', 'Detail - Admin page')

@section('content')
    <div class="d-sm-flex align-items-center justify-button-mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail - Admin Page</h1>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Detail Admin</h5>
                </div>

                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" value="{{ $user->name }}" class="form-control" readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" value="{{ $user->email }}" class="form-control" readonly>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('admin.admin.index') }}" class="btn btn-secondary">
                        <span class="fa fa-times-circle"></span>
                        Back
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection