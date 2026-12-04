<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - GlowAnalytics</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff1f5;
            color: #704052;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 20px #eacbd8;
        }

        h2 {
            color: #bd527b;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #edc4d3;
            border-radius: 9px;
            box-sizing: border-box;
        }

        button, .back {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            background: #c94f7c;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            background: #f3d6e2;
            color: #85435e;
        }

        .error {
            color: #c0395b;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>🌸 Tambah Produk Baru</h2>
    <p>Masukkan informasi produk skincare.</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/products" method="POST">
        @csrf

        <label>Nama Produk</label>
        <input type="text" name="product_name"
            value="{{ old('product_name') }}" required>

        <label>Brand</label>
        <input type="text" name="brand"
            value="{{ old('brand') }}" required>

        <label>Kategori</label>
        <select name="category_id" required>
            <option value="">-- Pilih Kategori --</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->category_name }}
                </option>
            @endforeach
        </select>

        <label>Harga Produk (Rp)</label>
        <input type="number" name="price"
            value="{{ old('price') }}" min="0" required>

        <label>Deskripsi</label>
        <textarea name="description">{{ old('description') }}</textarea>

        <button type="submit">Simpan Produk</button>
        <a href="/products" class="back">Kembali</a>
    </form>

</div>

</body>
</html>