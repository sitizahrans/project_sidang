@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h4 class="m-0">Edit Customer</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Customer Information</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('customer.update', $customer->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label class="form-label">Nama Customer</label>
                                <input type="text" class="form-control @error('nama_customer') is-invalid @enderror" name="nama_customer" value="{{ $customer->nama_customer }}" required>
                                @error('nama_customer')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Kendala</label>
                                <textarea class="form-control @error('kendala') is-invalid @enderror" name="kendala" rows="4" required>{{ $customer->kendala }}</textarea>
                                @error('kendala')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="Selesai" {{ $customer->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="CP RNA" {{ $customer->status == 'CP RNA' ? 'selected' : '' }}>CP RNA</option>
                                    <option value="Salah Nomor" {{ $customer->status == 'Salah Nomor' ? 'selected' : '' }}>Salah Nomor</option>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" name="alamat" rows="4" required>{{ $customer->alamat }}</textarea>
                                @error('alamat')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">No Telp</label>
                                <input type="text" class="form-control @error('no_telp') is-invalid @enderror" name="no_telp" value="{{ $customer->no_telp }}" required>
                                @error('no_telp')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Update Customer</button>
                                <a href="{{ route('customer.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
