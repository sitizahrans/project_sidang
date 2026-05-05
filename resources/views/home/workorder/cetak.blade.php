<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Struk Detail Pesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }

        .container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
        }

        h2, h3 {
            text-align: center;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table td {
            padding: 5px;
        }

        .btn-print {
            display: block;
            width: 100%;
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-print:hover {
            background-color: #218838;
        }

        @media print {
            .btn-print {
                display: none;
            }

            body {
                background: white;
            }
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container" id="struk">
        <h2>Work Order</h2>
        <h3>Cetak Laporan Work Order</h3>
        <hr>

        <table>
            <tr>
                <td><strong>Tanggal</strong></td>
                <td>:</td>
                <td>{{ $wo->tanggal }}</td>
            </tr>
            <tr>
                <td><strong>Customer</strong></td>
                <td>:</td>
                <td>{{ $wo->nama_customer ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Admin</strong></td>
                <td>:</td>
                <td>{{ $wo->nama_user ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Teknisi</strong></td>
                <td>:</td>
                <td>{{ $wo->nama_teknisi ?? '-' }}</td>
            </tr>
        </table>

        <hr>

        <table border="0">
            <tr>
                <td><strong>No</strong></td>
                <td><strong>Status</strong></td>
                <td><strong>Kendala</strong></td>
                <td><strong>Tindakan</strong></td>
            </tr>
            <tr>
                <td>{{ $no }}</td>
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
            </tr>
        </table>

        <hr>

        <button class="btn-print" onclick="window.print()">Cetak Laporan</button>
        <a href="{{ route('work-order.index') }}" class="btn-print" style="background-color:#007bff;margin-top:10px;">Kembali ke Work Order</a>
    </div>

</body>
</html>
