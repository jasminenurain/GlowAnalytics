<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - GlowAnalytics</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff5f8;
            color: #633b4b;
        }

        header {
            background: #f8dce7;
            padding: 25px 40px;
        }

        header h1 {
            margin: 0;
            color: #a83e68;
        }

        header p {
            margin-bottom: 0;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 20px #eacbd7;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 9px;
            background: #c94f7c;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f5d5e1;
            color: #71364e;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #f2dce5;
        }

        tr:hover {
            background: #fff7fa;
        }

        .price {
            color: #bd4773;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 25px;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #a16d82;
        }
        /* Tombol Edit */
.btn-edit {
    display: inline-block;
    padding: 9px 18px;
    background: #f6b8cf;
    color: #71344e;
    text-decoration: none;
    border: none;
    border-radius: 9px;
    font-size: 14px;
    font-family: Arial, sans-serif;
    font-weight: 500;
    cursor: pointer;
    margin-right: 5px;
}

.btn-edit:hover {
    background: #e99bb9;
}

/* Tombol Hapus */
.btn-delete {
    display: inline-block;
    padding: 9px 18px;
    background: #d96887;
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 14px;
    font-family: Arial, sans-serif;
    font-weight: 500;
    cursor: pointer;
}

.btn-delete:hover {
    background: #c65373;
}

    </style>
</head>

<body>

<header>
    <h1>🌸 GlowAnalytics</h1>
    <p>Kelola data produk skincare dengan mudah.</p>
</header>

<div class="container">

    <div class="top">
        <h2>Data Produk</h2>

        <a href="/products/create" class="btn">
            + Tambah Produk
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Brand</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->brand }}</td>
                    <td>{{ $product->category->category_name ?? '-' }}</td>
                    <td class="price">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>
                    <td>
    <a href="/products/{{ $product->id }}/edit"
       class="btn-edit">
        Edit
    </a>

    <form action="/products/{{ $product->id }}"
          method="POST"
          style="display:inline;">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn-delete"
                onclick="return confirm('Yakin ingin menghapus produk ini?')">
            Hapus
        </button>
    </form>
</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        Belum ada data produk.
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

<footer>
    GlowAnalytics © 2026 — Skincare Data Dashboard 🌷
</footer>

</body>
</html>