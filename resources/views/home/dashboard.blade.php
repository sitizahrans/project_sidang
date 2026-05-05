@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
      <!-- [ Main Content ] start -->
      <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-md-6 col-xl-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total User</h6>
              <h4 class="mb-3">{{$totalUsers}} <span class="badge bg-light-primary border border-primary"><i
                    class="ti ti-users"></i></span></h4>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total Customer</h6>
              <h4 class="mb-3">{{$totalCustomers}} <span class="badge bg-light-success border border-success"><i
                    class="ti ti-users"></i></span></h4>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total Teknisi</h6>
              <h4 class="mb-3">{{$totalTeknisi}} <span class="badge bg-light-warning border border-warning"><i
                    class="ti ti-tools"></i></span></h4>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total Work Order</h6>
              <h4 class="mb-3">{{$totalWorkOrders}} <span class="badge bg-light-danger border border-danger"><i
                    class="ti ti-list"></i></span></h4>
            </div>
          </div>
        </div>
        </div>

        <!-- History Table -->
        <div class="row mt-4">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h5>History Work Order Terbaru</h5>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Admin</th>
                        <th>Nama Teknisi</th>
                        <th>Nama Customer</th>
                        <th>Status</th>
                        <th>Kendala</th>
                        <th>Tindakan</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($historyWorkOrders as $wo)
                      <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $wo->tanggal }}</td>
                        <td>{{ $wo->nama_user }}</td>
                        <td>{{ $wo->nama_teknisi }}</td>
                        <td>{{ $wo->nama_customer }}</td>
                        <td>{{ ucfirst($wo->status) }}</td>
                        <td>{{ $wo->kendala }}</td>
                        <td>{{ $wo->tindakan }}</td>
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
