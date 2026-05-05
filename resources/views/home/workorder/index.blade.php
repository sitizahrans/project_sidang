@extends('layouts.master')
@section('content')
<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h4 class="m-0">Work Order Management</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>All Work Order</h5>
                        <a href="{{route('work-order.create')}}" class="btn btn-primary btn-sm float-end ms-2"><i class="ti ti-plus me-1"></i>Add Work Order</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Admin</th>
                                        <th>Nama Teknisi</th>
                                        <th>Nama Customer</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Kendala</th>
                                        <th>Tindakan</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($workOrders as $wo)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $wo->nama_user }}</td>
                                        <td>{{ $wo->nama_teknisi }}</td>
                                        <td>{{ $wo->nama_customer }}</td>
                                        <td>{{ $wo->tanggal }}</td>
                                        <td>
                                        @if($wo->status == 'beres')
                                            <span class="badge bg-success">Beres</span>
                                        @elseif($wo->status == 'proses')
                                            <span class="badge bg-warning text-dark">Proses</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($wo->status) }}</span>
                                        @endif
                                        </td>
                                        <td>{{ $wo->kendala }}</td>
                                        <td>{{ $wo->tindakan }}</td>
                                        <td>
                                            <a href="{{route('work-order.edit', $wo->id)}}" class="btn btn-sm btn-warning"><i class="ti ti-pencil"></i></a>
                                            <a href="{{route('work-order.destroy', $wo->id)}}" class="btn btn-sm btn-danger" onclick="return confirm('Yakin Ingin Menghapus Work Order??')"><i class="ti ti-trash"></i></a>
                                            <a href="{{ route('work-order.cetak', $wo->id) }}" class="btn btn-sm btn-success"><i class="ti ti-printer"></i></a>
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
<script>
function printRow(btn) {
    var row = btn.closest('tr');
    var printWindow = window.open('', '', 'height=600,width=800');
    var labels = [
        'No',
        'Nama Admin',
        'Nama Teknisi',
        'Nama Customer',
        'Tanggal',
        'Status',
        'Kendala',
        'Tindakan'
    ];
    var values = [];
    row.querySelectorAll('td').forEach(function(td, idx) {
        if (idx < row.cells.length - 1) values.push(td.innerText);
    });
    var html = '<div style="font-family:sans-serif;max-width:500px;margin:auto">';
    html += '<h2 style="text-align:center">Laporan Work Order</h2>';
    html += '<hr>';
    html += '<table style="width:100%;font-size:16px">';
    for (var i = 0; i < labels.length; i++) {
        html += '<tr><td style="font-weight:bold;width:180px">' + labels[i] + '</td><td>:</td><td>' + values[i] + '</td></tr>';
    }
    html += '</table>';
    html += '</div>';
    printWindow.document.write('<html><head><title>Cetak Work Order</title></head><body>' + html + '</body></html>');
    printWindow.document.close();
    printWindow.print();
}
</script>
@endsection
