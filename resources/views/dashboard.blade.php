<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowAnalytics | Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #fff7fa;
            color: #493541;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            background: #f5b7ce;
            position: fixed;
            padding: 28px 18px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #8c3159;
            margin-bottom: 40px;
            text-align: center;
        }

        .menu-title {
            font-size: 11px;
            color: #94516d;
            margin: 22px 12px 12px;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #71344e;
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 10px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: white;
            color: #d64f88;
            font-weight: bold;
        }

        .main {
            margin-left: 245px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h2 {
            color: #743a56;
            font-size: 24px;
        }

        .profile {
            background: white;
            padding: 12px 18px;
            border-radius: 12px;
            color: #a44270;
            box-shadow: 0 3px 12px #e9bfd0;
        }

        .welcome {
            background: linear-gradient(120deg, #ed9fbe, #f8c9dc);
            color: white;
            padding: 27px;
            border-radius: 18px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(190, 105, 140, .10);
        }

        .card small {
            color: #9b7b8b;
        }

        .card h2 {
            margin: 12px 0;
            font-size: 28px;
            color: #bd5681;
        }

        .card .icon {
            font-size: 25px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 20px;
            color: #79435c;
        }

        .chart-box {
            height: 290px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 10px;
            text-align: left;
            border-bottom: 1px solid #f6e6ed;
            font-size: 13px;
        }

        th {
            color: #a34f75;
            background: #fff1f6;
        }

        .status {
            background: #fce1ec;
            color: #c34f7d;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .product {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #f6e6ed;
            font-size: 13px;
        }

        .product strong {
            color: #bd5681;
        }

        footer {
            text-align: center;
            color: #ad8b9c;
            padding: 20px;
            font-size: 12px;
        }

        @media(max-width: 950px) {
            .sidebar {
                width: 190px;
            }
            .main {
                margin-left: 190px;
            }
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main {
                margin-left: 0;
                padding: 15px;
            }
            .stats {
                grid-template-columns: 1fr 1fr;
            }
            .topbar {
                gap: 10px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">🌸 GlowAnalytics</div>

        <div class="menu-title">MENU UTAMA</div>

        <div class="menu">
            <a href="/dashboard" class="active">📊 Dashboard</a>
            <a href="/categories">📁 Data Kategori</a>
            <a href="/products">🛍️ Data Produk</a>
            <a href="/respondents">👥 Data Responden</a>
            <a href="/usage-records">📈 Data Penggunaan</a>
            <a href="{{ route('statistics.index') }}">
    📄 Laporan Statistik
</a>
        </div>

        <div class="menu-title">AKUN</div>

        <div class="menu">
            <div class="menu">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" style="
            background: none;
            border: none;
            color: #563640;
            padding: 10px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            text-align: left;
        ">
            🚪 Logout
        </button>
    </form>
</div>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h2>Dashboard</h2>
                <p style="color:#a58b98;font-size:13px">
                    Ringkasan analisis penggunaan produk
                </p>
            </div>

            <div class="profile">
                👩 Jasmine Nur'ain
            </div>
        </div>

        <div class="welcome">
            <h2>Welcome to GlowAnalytics! 🌷</h2>
            <p>
                Selamat datang di dashboard analisis produk.
                Pantau data responden dan statistik penggunaan produk
                dengan mudah.
            </p>
        </div>

        <div class="stats">

            <div class="card">
                <div class="icon">👥</div>
                <small>Total Responden</small>
                <h2>250</h2>
                <small>+12% dari bulan lalu</small>
            </div>

            <div class="card">
                <div class="icon">🛍️</div>
                <small>Total Produk</small>
                <h2>48</h2>
                <small>Produk terdaftar</small>
            </div>

            <div class="card">
                <div class="icon">📊</div>
                <small>Total Penggunaan</small>
                <h2>1.280</h2>
                <small>Catatan penggunaan</small>
            </div>

            <div class="card">
                <div class="icon">💰</div>
                <small>Rata-rata Pengeluaran</small>
                <h2>Rp185K</h2>
                <small>Per bulan</small>
            </div>

        </div>

        <div class="content-grid">

            <div class="card">
                <h3 class="section-title">
                    📈 Statistik Penggunaan Produk
                </h3>

                <div class="chart-box">
                    <canvas id="usageChart"></canvas>
                </div>
            </div>

            <div class="card">
                <h3 class="section-title">
                    🌸 Produk Terpopuler
                </h3>

                <div class="product">
                    <span>Skincare Serum</span>
                    <strong>85%</strong>
                </div>

                <div class="product">
                    <span>Facial Wash</span>
                    <strong>75%</strong>
                </div>

                <div class="product">
                    <span>Moisturizer</span>
                    <strong>68%</strong>
                </div>

                <div class="product">
                    <span>Sunscreen</span>
                    <strong>55%</strong>
                </div>

                <div class="product">
                    <span>Face Mask</span>
                    <strong>42%</strong>
                </div>
            </div>

        </div>

        <div class="card">
            <h3 class="section-title">
                👥 Data Responden Terbaru
            </h3>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Usia</th>
                        <th>Gender</th>
                        <th>Pekerjaan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Andini Putri</td>
                        <td>22</td>
                        <td>Perempuan</td>
                        <td>Mahasiswa</td>
                        <td><span class="status">Aktif</span></td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Siti Rahma</td>
                        <td>25</td>
                        <td>Perempuan</td>
                        <td>Karyawan</td>
                        <td><span class="status">Aktif</span></td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Nadia Aulia</td>
                        <td>21</td>
                        <td>Perempuan</td>
                        <td>Mahasiswa</td>
                        <td><span class="status">Aktif</span></td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>Rina Maharani</td>
                        <td>27</td>
                        <td>Perempuan</td>
                        <td>Wiraswasta</td>
                        <td><span class="status">Aktif</span></td>
                    </tr>

                    <tr>
                        <td>5</td>
                        <td>Dewi Lestari</td>
                        <td>24</td>
                        <td>Perempuan</td>
                        <td>Karyawan</td>
                        <td><span class="status">Aktif</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <footer>
            © 2026 GlowAnalytics | Beauty Product Analytics Dashboard 🌷
        </footer>

    </main>

    <script>
        const ctx = document.getElementById('usageChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: [
                    'Januari',
                    'Februari',
                    'Maret',
                    'April',
                    'Mei',
                    'Juni'
                ],
                datasets: [{
                    label: 'Penggunaan Produk',
                    data: [120, 190, 150, 280, 230, 350],
                    borderColor: '#df75a3',
                    backgroundColor: 'rgba(223,117,163,0.15)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#d64f88'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</body>
</html>