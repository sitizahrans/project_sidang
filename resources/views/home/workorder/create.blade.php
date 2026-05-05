@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h4 class="m-0">Create New Work Order</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Work Order Information</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('work-order.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                        <label for="nama_user" class="form-label">Nama Admin</label>
                                        <select class="form-control" name="nama_user" id="nama_user">
                                            <option value="">-- Pilih Admin --</option>
                                            @foreach ($user as $s)
                                                <option value="{{ $s->nama_user }}" {{ old('nama_user') == $s->nama_user ? 'selected' : '' }}>
                                                    {{ $s->nama_user }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('nama_user')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                            <div class="mb-3">
                                        <label for="nama_teknisi" class="form-label">Nama Teknisi</label>
                                        <select class="form-control" name="nama_teknisi" id="nama_teknisi">
                                            <option value="">-- Pilih Teknisi --</option>
                                            @foreach ($teknisi as $t)
                                                <option value="{{ $t->nama_teknisi }}" {{ old('nama_teknisi') == $t->nama_teknisi ? 'selected' : '' }}>
                                                    {{ $t->nama_teknisi }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('nama_teknisi')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                            <div class="mb-3">
                                        <label for="nama_customer" class="form-label">Nama Customer</label>
                                        <select class="form-control" name="nama_customer" id="nama_customer">
                                            <option value="">-- Pilih Customer --</option>
                                            @foreach ($customer as $c)
                                                <option value="{{ $c->nama_customer }}" {{ old('nama_customer') == $c->nama_customer ? 'selected' : '' }}>
                                                    {{ $c->nama_customer }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('nama_customer')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                            <div class="mb-3">
                                        <label for="tanggal" class="form-label">Tanggal</label>
                                        <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                                        @error('tanggal')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                            <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select name="status" id="status" class="form-control" required>
                                            <option value="beres">Beres</option>
                                            <option value="proses">Proses</option>
                                            <option value="di tunda">Di Tunda</option>
                                        </select>
                                        @error('status')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                <label class="form-label">Kendala</label>
                                <input type="text" class="form-control @error('kendala') is-invalid @enderror" name="kendala" value="{{ old('kendala') }}" required>
                                @error('kendala')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Tindakan</label>
                                <input type="text" class="form-control @error('tindakan') is-invalid @enderror" name="tindakan" value="{{ old('tindakan') }}" required>
                                @error('tindakan')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Create Admin</button>
                                <a href="{{ route('work-order.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
