@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h4 class="m-0">Edit Work Order</h4>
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
                        <form action="{{ route('work-order.update', $workOrders->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" name="tanggal" value="{{ $workOrders->tanggal }}" required>
                                @error('tanggal')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                    <option value="beres" {{ $workOrders->status == 'beres' ? 'selected' : '' }}>Beres</option>
                                    <option value="proses" {{ $workOrders->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="di tunda" {{ $workOrders->status == 'di tunda' ? 'selected' : '' }}>Di Tunda</option>
                                </select>
                                @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Kendala</label>
                                <textarea class="form-control @error('kendala') is-invalid @enderror" name="kendala" rows="4" required>{{ $workOrders->kendala }}</textarea>
                                @error('kendala')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Tindakan</label>
                                <textarea class="form-control @error('tindakan') is-invalid @enderror" name="tindakan" rows="4">{{ $workOrders->tindakan }}</textarea>
                                @error('tindakan')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Update Work Order</button>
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
