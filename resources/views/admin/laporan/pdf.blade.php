<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Dessert - DessertKu</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #4a332b;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #6f3d2e;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #6f3d2e;
            margin-bottom: 5px;
        }

        .header h2 {
            margin: 8px 0;
            font-size: 18px;
            color: #6f3d2e;
        }

        .header p {
            margin: 4px 0;
            color: #777;
        }

        .info {
            margin-bottom: 15px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #6f3d2e;
            color: white;
            padding: 10px 7px;
            text-align: center;
            border: 1px solid #6f3d2e;
        }

        td {
            padding: 9px 7px;
            border: 1px solid #c9b5a9;
            vertical-align: top;
        }

        tbody tr:nth-child(even) {
            background-color: #fff3eb;
        }

        .center {
            text-align: center;
        }

        .price {
            text-align: right;
            white-space: nowrap;
        }

        .footer {
            margin-top: 35px;
            text-align: right;
            line-height: 1.6;
        }

        .signature {
            margin-top: 55px;
            font-weight: bold;
        }

        .note {
            margin-top: 25px;
            text-align: center;
            color: #888;
            font-size: 9px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>

   
    <div class="header">

        <div class="logo">
            DESSERTKU
        </div>

        <h2>LAPORAN DATA DESSERT</h2>

        <p>Sistem Informasi Katalog Dessert</p>

    </div>

    <div class="info">

        <strong>Nama Sistem:</strong> DessertKu<br>

        <strong>Tanggal Cetak:</strong>
        {{ date('d-m-Y') }}<br>

        <strong>Total Data Dessert:</strong>
        {{ $desserts->count() }} Menu

    </div>


    <table>

        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Dessert</th>
                <th width="35%">Komposisi</th>
                <th width="20%">Harga</th>
                <th width="20%">Kategori</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($desserts as $dessert)

                <tr>

                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $dessert->nama_dessert }}
                    </td>

                    <td>
                        {{ $dessert->komposisi }}
                    </td>

                    <td class="price">
                        Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                    </td>

                    <td class="center">
                        {{ $dessert->kategori }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="center">
                        Belum ada data dessert.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">

        <p>
            Dicetak pada {{ date('d-m-Y') }}
        </p>

        <p>
            Administrator DessertKu
        </p>

        <div class="signature">
            ( Admin DessertKu )
        </div>

    </div>

    <div class="note">
        Dokumen ini dibuat secara otomatis melalui Sistem Informasi DessertKu.
    </div>

</body>
</html>
