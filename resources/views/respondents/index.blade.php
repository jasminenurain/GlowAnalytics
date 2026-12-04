<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Responden - GlowAnalytics</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff8fb;
            margin: 0;
            padding: 30px;
            color: #4b2635;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        h1 {
            color: #71344e;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #f6b8cf;
            color: #71344e;
            padding: 14px;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        tr:hover td {
            background: #fff8fb;
        }

        .btn-edit {
            display: inline-block;
            padding: 9px 18px;
            background-color: #f6b8cf;
            color: #71344e;
            text-decoration: none;
            border-radius: 9px;
            border: none;
            font-size: 14px;
            cursor: pointer;
            margin-right: 5px;
        }

        .btn-edit:hover {
            background-color: #e8a0b5;
        }

        .btn-delete {
            display: inline-block;
            padding: 9px 18px;
            background-color: #d96887;
            color: white;
            border-radius: 9px;
            border: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-delete:hover {
            background-color: #c94f73;
        }

        .btn-add {
            display: inline-block;
            padding: 10px 20px;
            background-color: #d96887;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .btn-add:hover {
            background-color: #c94f73;
        }

        .btn-back {
            display: inline-block;
            padding: 9px 18px;
            background: #f6b8cf;
            color: #71344e;
            text-decoration: none;
            border-radius: 9px;
            margin-top: 20px;
        }

        .success {
            background: #e5f7eb;
            color: #246b3c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .empty {
            padding: 20px;
            color: #888;
        }

        footer {
            text-align: center;
            margin-top: 25px;
            color: #9b7181;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Data Responden</h1>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="success" style="background:#ffe5e5;color:#a22;">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <a href="{{ route('respondents.create') }}" class="btn-add">
        + Tambah Responden
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Jenis Kelamin</th>
                <th>Jenis Kulit</th>
                <th>Pekerjaan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($respondents as $respondent)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $respondent->name }}</td>
                    <td>{{ $respondent->age }}</td>
                    <td>{{ $respondent->gender }}</td>
                    <td>{{ $respondent->skin_type }}</td>
                    <td>{{ $respondent->occupation ?? '-' }}</td>

                    <td>
                        <a href="{{ route('respondents.edit', $respondent->id) }}"
                           class="btn-edit">
                            Edit
                        </a>

                        <form action="{{ route('respondents.destroy', $respondent->id) }}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus responden ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">
                        Belum ada data responden.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="/dashboard" class="btn-back">
        Kembali ke Dashboard
    </a>

    <footer>
        GlowAnalytics © 2026 - Skincare Data Dashboard 🌷
    </footer>

</div>

</body>
</html>