<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - GlowAnalytics</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff1f5;
            margin: 0;
            padding: 40px 20px;
            color: #663344;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(180, 90, 120, 0.12);
        }

        h2 {
            color: #a63d65;
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #edc2d1;
            border-radius: 9px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
        }

        button, .back {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
        }

        button {
            background: #c85b83;
            color: white;
        }

        .back {
            background: #f5d5e0;
            color: #783b52;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>🌸 Edit Produk</h2>

        <form action="/products/{{ $product->id }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Produk</label>
            <input type="text" name="product_name"
                value="{{ old('product_name', $product->product_name) }}"
                required>

            <label>Kategori</label>
            <select name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>

            <label>Brand</label>
            <input type="text" name="brand"
                value="{{ old('brand', $product->brand) }}"
                required>

            <label>Harga</label>
            <input type="number" name="price"
                value="{{ old('price', $product->price) }}"
                min="0" required>

            <label>Deskripsi</label>
            <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>

            <button type="submit">Simpan Perubahan</button>
            <a href="/products" class="back">Kembali</a>
        </form>
    </div>
</body>
</html>