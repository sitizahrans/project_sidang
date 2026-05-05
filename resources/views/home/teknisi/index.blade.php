@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h4 class="m-0">Teknisi Management</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>All Teknisi</h5>
                        <a href="{{route('teknisi.create')}}" class="btn btn-primary btn-sm float-end"><i class="ti ti-plus me-1"></i>Add Teknisi</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Teknisi</th>
                                        <th>No. Telp</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($teknisi as $t)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $t->nama_teknisi }}</td>
                                        <td>{{ $t->no_telp }}</td>
                                        <td>
                                            <a href="{{route('teknisi.edit', $t->id)}}" class="btn btn-sm btn-warning"><i class="ti ti-pencil"></i></a>
                                            <a href="{{route('teknisi.destroy', $t->id)}}" class="btn btn-sm btn-danger"><i class="ti ti-trash" onclick="return confirm('Yakin Ingin Menghapus Teknisi??')"></i></a>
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
