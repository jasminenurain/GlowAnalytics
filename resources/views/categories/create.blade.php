<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori | GlowAnalytics</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff1f6;
            margin: 0;
            padding: 40px;
            color: #70465a;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(190, 100, 140, 0.12);
        }

        h1 {
            color: #bd6b91;
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #edc4d5;
            border-radius: 10px;
            font-size: 15px;
        }

        textarea {
            min-height: 110px;
        }

        button, .back {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            background: #d98cac;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }

        .back {
            background: #f2dce6;
            color: #8e5570;
            margin-left: 8px;
        }

        .error {
            color: #c03965;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Tambah Kategori</h1>
        <p>Tambahkan kategori produk skincare baru.</p>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/categories" method="POST">
            @csrf

            <label>Nama Kategori</label>
            <input
                type="text"
                name="category_name"
                value="{{ old('category_name') }}"
                placeholder="Contoh: Skincare"
                required
            >

            <label>Deskripsi</label>
            <textarea
                name="description"
                placeholder="Masukkan deskripsi kategori..."
            >{{ old('description') }}</textarea>

            <button type="submit">Simpan Kategori</button>
            <a href="/categories" class="back">Kembali</a>
        </form>
    </div>
</body>
</html>