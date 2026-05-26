<!DOCTYPE html>
<html>
<head>

    <title>Cetak Laporan Peminjaman</title>

    <style>

        body{
            font-family: Arial;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        table, th, td{
            border:1px solid black;
            padding:8px;
        }

        h2{
            text-align:center;
        }

    </style>

</head>
<body onload="window.print()">

    <h2>Laporan Peminjaman</h2>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            @foreach($peminjamans as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->user->name }}</td>

                <td>{{ $item->alat->nama_alat }}</td>

                <td>{{ $item->tanggal_pinjam }}</td>

                <td>{{ $item->tanggal_kembali }}</td>

                <td>{{ $item->jumlah }}</td>

                <td>{{ $item->status }}</td>

            </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>