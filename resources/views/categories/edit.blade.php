<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori - GlowAnalytics</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff0f5;
            padding: 40px;
        }

        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px #e8b8ca;
        }

        h2 {
            color: #d45b8a;
        }

        label {
            display: block;
            margin-top: 15px;
            color: #9b4568;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #e8a9c2;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            background: #df79a3;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Kategori</h2>

        <form action="/categories/{{ $category->id }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Kategori</label>
            <input
                type="text"
                name="category_name"
                value="{{ old('category_name', $category->category_name) }}"
                required
            >

            <label>Deskripsi</label>
            <textarea name="description" rows="4">{{ old('description', $category->description) }}</textarea>

            <button type="submit">Simpan Perubahan</button>
            <a href="/categories" class="back">Kembali</a>
        </form>
    </div>
</body>
</html>