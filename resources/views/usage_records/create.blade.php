<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Penggunaan - GlowAnalytics</title>
<style>
body{font-family:Arial;background:#fff5f7;margin:0;padding:30px;color:#563640}
.container{max-width:650px;margin:auto;background:white;padding:30px;border-radius:15px}
h1{text-align:center;color:#ad657a}
label{display:block;margin-top:18px;font-weight:bold}
input,select{width:100%;padding:12px;margin-top:8px;border:1px solid #e5b9c5;border-radius:8px;box-sizing:border-box}
button,.back{display:inline-block;margin-top:22px;padding:12px 20px;border:0;border-radius:8px;background:#df91a5;color:white;text-decoration:none;cursor:pointer;font-weight:bold}
.back{background:#777}
.error{color:red;font-size:13px}
</style>
</head>
<body>
<div class="container">
<h1>🌸 Tambah Data Penggunaan</h1>

@if($errors->any())
<div class="error">
<ul>
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form action="{{ route('usage-records.store') }}" method="POST">
@csrf

<label>Nama Responden</label>
<select name="respondent_id" required>
<option value="">-- Pilih Responden --</option>
@foreach($respondents as $respondent)
<option value="{{ $respondent->id }}" {{ old('respondent_id') == $respondent->id ? 'selected' : '' }}>
{{ $respondent->name }}
</option>
@endforeach
</select>

<label>Nama Produk</label>
<select name="product_id" required>
<option value="">-- Pilih Produk --</option>
@foreach($products as $product)
<option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
{{ $product->display_name }}
</option>
@endforeach
</select>

<label>Frekuensi Penggunaan</label>
<select name="usage_frequency" required>
<option value="">-- Pilih Frekuensi --</option>
@foreach(['1 kali sehari','2 kali sehari','3 kali sehari','1 kali seminggu','2-3 kali seminggu','Setiap hari','Tidak rutin'] as $frequency)
<option value="{{ $frequency }}" {{ old('usage_frequency') == $frequency ? 'selected' : '' }}>
{{ $frequency }}
</option>
@endforeach
</select>

<label>Pengeluaran Bulanan (Rp)</label>
<input
    type="number"
    name="monthly_expense"
    min="0"
    step="0.01"
    value="{{ old('monthly_expense') }}"
    placeholder="Contoh: 150000"
    required
>

<label>Tanggal Penggunaan</label>
<input
    type="date"
    name="usage_date"
    value="{{ old('usage_date') }}"
    required
>
<button type="submit">Simpan Data</button>
<a href="{{ route('usage-records.index') }}" class="back">Kembali</a>
</form>
</div>
</body>
</html>