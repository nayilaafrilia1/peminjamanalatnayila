<!DOCTYPE html>
<html>
<head>

    <title>Cetak Laporan Pengembalian</title>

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

    <h2>Laporan Pengembalian</h2>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Tanggal Pengembalian</th>
                <th>Keterlambatan</th>
                <th>Denda</th>
                <th>Kondisi</th>
            </tr>
        </thead>

        <tbody>

            @foreach($pengembalians as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->peminjaman->user->name }}</td>

                <td>{{ $item->tanggal_pengembalian }}</td>

                <td>{{ $item->keterlambatan }} Hari</td>

                <td>Rp {{ number_format($item->denda,0,',','.') }}</td>

                <td>{{ $item->kondisi_kembali }}</td>

            </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>