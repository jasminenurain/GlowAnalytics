<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Penggunaan - GlowAnalytics</title>

<style>
*{box-sizing:border-box}
body{font-family:Arial,sans-serif;background:#fff5f7;margin:0;padding:30px 20px;color:#563640}
.container{max-width:1150px;margin:auto}
.header{background:linear-gradient(135deg,#e8a0b0,#f5c6d0);padding:30px;border-radius:15px;text-align:center;margin-bottom:25px}
.header h1{margin:0 0 10px}
.card{background:white;padding:25px;border-radius:15px;box-shadow:0 4px 15px #0000000c;overflow-x:auto}
.top-bar{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:20px}
table{width:100%;border-collapse:collapse;min-width:850px}
th{background:#f3c4ce;padding:14px}
td{padding:13px;text-align:center;border-bottom:1px solid #f1e1e5}
tr:hover{background:#fff8fa}
.btn{display:inline-block;padding:9px 14px;border:0;border-radius:7px;color:white;text-decoration:none;cursor:pointer;font-size:13px}
.add{background:#be7890}
.edit{background:#d89a55}
.delete{background:#bd5367}
.back{background:#e8a0b0;color:#563640;padding:12px 20px;border-radius:9px;text-decoration:none;font-weight:bold}
.actions{display:flex;justify-content:center;gap:6px}
.alert{padding:12px;background:#e1f5e7;color:#27643b;border-radius:8px;margin-bottom:18px}
.empty{padding:25px;color:#999}
.footer{text-align:center;margin-top:30px;color:#987b84;font-size:14px}
@media(max-width:600px){body{padding:15px 10px}.card{padding:15px}}
</style>
</head>

<body>
<div class="container">

<div class="header">
<h1>🌸 GlowAnalytics</h1>
<p>Kelola Data Penggunaan Produk Skincare</p>
</div>

<div class="card">

@if(session('success'))
<div class="alert">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="alert">
@foreach($errors->all() as $error)
<div>{{ $error }}</div>
@endforeach
</div>
@endif

<div class="top-bar">
<h2>📋 Data Penggunaan</h2>

<a href="{{ route('usage-records.create') }}" class="btn add">
+ Tambah Penggunaan
</a>
</div>

<div style="overflow-x:auto">
<table>
<thead>
<tr>
<th>No</th>
<th>Nama Responden</th>
<th>Nama Produk</th>
<th>Frekuensi Penggunaan</th>
<th>Pengeluaran Bulanan</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
@forelse($usageRecords as $index => $usage)
<tr>
<td>{{ $index + 1 }}</td>
<td>{{ $usage->respondent_name }}</td>
<td>{{ $usage->product_name }}</td>
<td>{{ $usage->usage_frequency }}</td>
<td>Rp {{ number_format($usage->monthly_expense,0,',','.') }}</td>

<td>
<div class="actions">

<a href="{{ route('usage-records.edit',$usage->id) }}"
class="btn edit">Edit</a>

<form action="{{ route('usage-records.destroy',$usage->id) }}"
method="POST"
onsubmit="return confirm('Yakin ingin menghapus data penggunaan ini?')">
@csrf
@method('DELETE')
<button type="submit" class="btn delete">Hapus</button>
</form>

</div>
</td>
</tr>

@empty
<tr>
<td colspan="6" class="empty">
Belum ada data penggunaan produk.
</td>
</tr>
@endforelse
</tbody>
</table>
</div>

<div style="margin-top:25px">
<a href="{{ url('/dashboard') }}" class="back">
← Kembali ke Dashboard
</a>
</div>

</div>

<div class="footer">
GlowAnalytics © 2026 - Skincare Data Dashboard 🌷
</div>

</div>
</body>
</html>