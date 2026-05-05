@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h4 class="m-0">Customer Management</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>All Customers</h5>
                        <a href="{{ route('customer.create') }}" class="btn btn-primary btn-sm float-end"><i class="ti ti-plus me-1"></i>Add Customer</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Customer</th>
                                        <th>Kendala</th>
                                        <th>Status</th>
                                        <th>Alamat</th>
                                        <th>No. Telp</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($customer as $c)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $c->nama_customer }}</td>
                                        <td>{{ $c->kendala }}</td>
                                        <td>
                                        @if($c->status == 'Selesai')
                                            <span class="badge bg-success">SELESAI</span>
                                        @elseif($c->status == 'CP RNA')
                                            <span class="badge bg-warning text-dark">CP RNA</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($c->status) }}</span>
                                        @endif
                                    </td>
                                        <td>{{ $c->alamat }}</td>
                                        <td>{{ $c->no_telp }}</td>
                                        <td>
                                            <a href="{{route('customer.edit',$c->id)}}" class="btn btn-sm btn-warning"><i class="ti ti-pencil"></i></a>
                                            <a href="{{route('customer.destroy',$c->id)}}" class="btn btn-sm btn-danger"><i class="ti ti-trash" onclick="return confirm('Yakin Ingin Menghapus Customer??')"></i></a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
