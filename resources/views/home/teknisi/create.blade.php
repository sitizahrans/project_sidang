@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h4 class="m-0">Create New TeKnisi</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>TeKnisi Information</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('teknisi.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label class="form-label">Nama Teknisi</label>
                                <input type="text" class="form-control @error('nama_teknisi') is-invalid @enderror" name="nama_teknisi" value="{{ old('nama_teknisi') }}" required>
                                @error('nama_teknisi')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">No Telp</label>
                                <input type="text" class="form-control @error('no_telp') is-invalid @enderror" name="no_telp" value="{{ old('no_telp') }}" required>
                                @error('no_telp')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Create Admin</button>
                                <a href="{{ route('user.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
