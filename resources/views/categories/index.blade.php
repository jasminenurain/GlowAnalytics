<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori - GlowAnalytics</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #fff0f5;
            padding: 40px;
            color: #5c4050;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            color: #c65383;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .header p {
            color: #997286;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(198, 83, 131, 0.10);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .top-bar h2 {
            color: #a94370;
            font-size: 21px;
        }

        .btn {
            display: inline-block;
            padding: 10px 17px;
            border: none;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-add {
            background: #e982aa;
            color: white;
        }

        .btn-add:hover {
            background: #d96595;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f9dce8;
            color: #984466;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid #f5e3eb;
        }

        tr:hover td {
            background: #fff8fb;
        }

        .btn-edit {
            background: #f6b8cf;
            color: #71344e;
        }

        .btn-delete {
            background: #d96887;
            color: white;
        }

        .delete-form {
            display: inline;
        }

        .alert {
            background: #fce1ec;
            color: #a94370;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 18px;
        }

        .empty {
            text-align: center;
            color: #a88998;
            padding: 25px;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #b18a9e;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px;
            }

            .top-bar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>🌸 GlowAnalytics</h1>
        <p>Kelola kategori produk skincare dengan mudah.</p>
    </div>

    <div class="card">

        <div class="top-bar">
            <h2>Data Kategori</h2>

            <a href="/categories/create" class="btn btn-add">
                + Tambah Kategori
            </a>
        </div>

        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $category->category_name }}
                            </td>

                            <td>
                                {{ $category->description }}
                            </td>

                            <td>
                                <a href="/categories/{{ $category->id }}/edit"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form
                                    action="/categories/{{ $category->id }}"
                                    method="POST"
                                    class="delete-form"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                Belum ada data kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

<!-- Tombol Kembali ke Dashboard -->
<div style="margin-top: 25px; margin-bottom: 20px;">
    <a href="{{ url('/dashboard') }}"
       style="display: inline-block;
              background-color: #e8a0b0;
              color: #442d34;
              padding: 10px 22px;
              border-radius: 10px;
              text-decoration: none;
              font-weight: 600;">
        Kembali ke Dashboard
    </a>
</div>

</div>

<div class="footer">
    </div>

    <div class="footer">
        GlowAnalytics © 2026 — Skincare Data Dashboard 🌷
    </div>

</div>

</body>
</html>