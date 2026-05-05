@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h4 class="m-0">Admin Management</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>All Admins</h5>
                        <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm float-end"><i class="ti ti-plus me-1"></i>Add Admin</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Username</th>
                                        <th>Nama Admin</th>
                                        <th>Password</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user as $s)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $s->username }}</td>
                                        <td>{{ $s->nama_user }}</td>
                                        <td>{{ $s->password }}</td>
                                        <td>
                                            <a href="{{route('user.edit', $s->id)}}" class="btn btn-sm btn-warning"><i class="ti ti-pencil"></i></a>
                                            <a href="{{route('user.destroy',$s->id)}}" class="btn btn-sm btn-danger"><i class="ti ti-trash" onclick="return confirm('Yakin Ingin Menghapus User??')"></i></a>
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
