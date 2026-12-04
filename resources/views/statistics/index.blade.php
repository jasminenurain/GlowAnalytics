<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laporan Statistik - GlowAnalytics</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    padding:25px;
    font-family:Arial,sans-serif;
    background:#fff5f7;
    color:#563640;
}
.container{max-width:1200px;margin:auto}
.header{
    background:linear-gradient(135deg,#e8a0b0,#f4c4d0);
    padding:25px;
    border-radius:15px;
    margin-bottom:25px;
    color:#fff;
}
.header h1{margin:0 0 8px}
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(210px,1fr));
    gap:18px;
    margin-bottom:25px;
}
.card{
    background:white;
    padding:22px;
    border-radius:14px;
    box-shadow:0 4px 15px #0000000c;
}
.card h3{font-size:15px;color:#987b84;font-weight:normal}
.number{font-size:30px;font-weight:bold;color:#ad657a}
.chart-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:20px;
}
.chart-box{
    background:white;
    padding:25px;
    border-radius:15px;
    margin-bottom:22px;
}
.chart-box h2{font-size:19px}
table{width:100%;border-collapse:collapse}
th{background:#f3c4ce;padding:13px}
td{padding:13px;text-align:center;border-bottom:1px solid #f1e1e5}
.btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 20px;
    background:#e8a0b0;
    color:#563640;
    border-radius:9px;
    text-decoration:none;
    font-weight:bold;
}
.footer{text-align:center;margin-top:30px;color:#987b84}
@media(max-width:600px){
    body{padding:12px}
    .chart-box{padding:15px}
}
</style>
</head>

<body>
<div class="container">

<div class="header">
    <h1>📊 Laporan Statistik GlowAnalytics</h1>
    <p>Ringkasan dan analisis penggunaan produk skincare</p>
</div>

<div class="cards">

    <div class="card">
        <h3>👥 Total Responden</h3>
        <div class="number">{{ number_format($totalRespondents) }}</div>
    </div>

    <div class="card">
        <h3>🧴 Total Produk</h3>
        <div class="number">{{ number_format($totalProducts) }}</div>
    </div>

    <div class="card">
        <h3>📈 Total Penggunaan</h3>
        <div class="number">{{ number_format($totalUsage) }}</div>
    </div>

    <div class="card">
        <h3>💰 Total Pengeluaran</h3>
        <div class="number" style="font-size:23px">
            Rp {{ number_format($totalExpense,0,',','.') }}
        </div>
    </div>

</div>

<div class="chart-grid">

    <div class="chart-box">
        <h2>📊 Penggunaan Berdasarkan Produk</h2>
        <canvas id="productChart"></canvas>
    </div>

    <div class="chart-box">
        <h2>📈 Statistik Penggunaan Bulanan</h2>
        <canvas id="monthlyChart"></canvas>
    </div>

    <div class="chart-box">
        <h2>🥧 Frekuensi Penggunaan</h2>
        <canvas id="frequencyChart"></canvas>
    </div>

</div>

<div class="chart-box">
    <h2>🏆 Produk Paling Banyak Digunakan</h2>

    @if($mostUsedProduct)
        <h3>{{ $mostUsedProduct->product_name }}</h3>
        <p>Total penggunaan tercatat:
            <strong>{{ $mostUsedProduct->total_usage }}</strong>
        </p>
    @else
        <p>Belum ada data penggunaan produk.</p>
    @endif
</div>

<div class="chart-box">
    <h2>📋 Detail Statistik Produk</h2>

    <div style="overflow-x:auto">
    <table>
        <thead>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Total Penggunaan</th>
            <th>Total Pengeluaran</th>
        </tr>
        </thead>

        <tbody>
        @forelse($productStats as $index => $item)
        <tr>
            <td>{{ $index+1 }}</td>
            <td>{{ $item->product_name }}</td>
            <td>{{ $item->total_usage }}</td>
            <td>Rp {{ number_format($item->total_expense,0,',','.') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Belum ada data statistik.</td>
        </tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>

<a href="{{ url('/dashboard') }}" class="btn">
    ← Kembali ke Dashboard
</a>

<div class="footer">
    GlowAnalytics © 2026 - Skincare Data Dashboard 🌷
</div>

</div>

<script>
const productLabels = @json($chartLabels);
const productValues = @json($chartValues);
const monthlyLabels = @json($monthlyLabels);
const monthlyValues = @json($monthlyValues);
const frequencyLabels = @json($frequencyStats->pluck('usage_frequency'));
const frequencyValues = @json($frequencyStats->pluck('total'));

new Chart(document.getElementById('productChart'), {
    type:'bar',
    data:{
        labels:productLabels,
        datasets:[{
            label:'Jumlah Penggunaan',
            data:productValues,
            backgroundColor:'#e8a0b0',
            borderColor:'#ad657a',
            borderWidth:1
        }]
    },
    options:{responsive:true,plugins:{legend:{display:true}}}
});

new Chart(document.getElementById('monthlyChart'), {
    type:'line',
    data:{
        labels:monthlyLabels,
        datasets:[{
            label:'Jumlah Penggunaan',
            data:monthlyValues,
            borderColor:'#ad657a',
            backgroundColor:'rgba(232,160,176,0.2)',
            fill:true,
            tension:0.35
        }]
    },
    options:{responsive:true}
});

new Chart(document.getElementById('frequencyChart'), {
    type:'doughnut',
    data:{
        labels:frequencyLabels,
        datasets:[{
            data:frequencyValues,
            backgroundColor:[
                '#e8a0b0','#d18aa0','#f4c4d0',
                '#b8758e','#edb4c2','#c78da2','#f7d8df'
            ]
        }]
    },
    options:{responsive:true}
});
</script>

</body>
</html>