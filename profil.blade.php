<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Profil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 40px 50px;
            width: 360px;
        }
        h1 {
            text-align: center;
            color: #2d3748;
            margin-bottom: 30px;
            font-size: 24px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 10px 8px;
            color: #4a5568;
            font-size: 16px;
        }
        td:first-child {
            font-weight: bold;
            width: 90px;
            color: #2d3748;
        }
        tr {
            border-bottom: 1px solid #e2e8f0;
        }
        tr:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Profil Saya</h1>
        <table>
            <tr>
                <td>Nama</td>
                <td>: {{ $biodata['nama'] }}</td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>: {{ $biodata['kelas'] }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
