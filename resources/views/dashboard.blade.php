<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Inventory ATK</title>
    <style>
        /* --- RESET & BASE STYLES --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            background-color: #f4f6f9;
            color: #333;
            min-height: 100vh;
        }

        /* --- SIDEBAR NAVIGASI --- */
        .sidebar {
            width: 260px;
            background-color: #2c3e50;
            color: #fff;
            padding: 20px 0;
            position: fixed;
            height: 100%;
        }

        .sidebar h2 {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #34495e;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: #bdc3c7;
            padding: 15px 25px;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 15px;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #34495e;
            color: #fff;
            border-left: 4px solid #3498db;
        }

        /* --- MAIN CONTENT AREA --- */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }

        /* --- HEADER DASHBOARD --- */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            margin-bottom: 25px;
        }

        .dashboard-header h2 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .dashboard-header p {
            color: #7f8c8d;
            font-size: 14px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 18px;
            border-radius: 6px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            font-size: 14px;
        }

        .btn-primary {
            background-color: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        /* --- NOTIFIKASI / ALERT BOX --- */
        .alert-box {
            background-color: #fff3cd;
            color: #856404;
            border-left: 5px solid #ffc107;
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* --- GRID KARTU STATISTIK --- */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .card h3 {
            font-size: 14px;
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .card .value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .card .desc {
            font-size: 12px;
            opacity: 0.8;
        }

        /* Warna khusus Kartu */
        .bg-total { background-color: #3498db; }
        .bg-masuk { background-color: #2ecc71; }
        .bg-keluar { background-color: #e74c3c; }
        .bg-menipis { background-color: #f39c12; }

        /* --- TATA LETAK BAWAH (TABEL & INFO) --- */
        .dashboard-footer-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .content-block {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .content-block h3 {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 15px;
            border-bottom: 2px solid #f4f6f9;
            padding-bottom: 10px;
        }

        /* --- TABEL DATA --- */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #edf2f7;
        }

        th {
            background-color: #f8f9fa;
            color: #7f8c8d;
            font-weight: 600;
        }

        /* Badge Status */
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-tersedia {
            background-color: #e2fbe8;
            color: #2e7d32;
        }

        .badge-menipis {
            background-color: #fff3cd;
            color: #b7791f;
        }

        /* --- LIST INFORMASI --- */
        .info-list {
            list-style: none;
        }

        .info-list li {
            padding: 10px 0;
            border-bottom: 1px dashed #edf2f7;
            font-size: 14px;
            color: #555;
        }

        .info-list li:last-child {
            border-bottom: none;
        }

        /* Responsive untuk layar kecil / HP */
        @media (max-width: 992px) {
            .dashboard-footer-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Inventory ATK</h2>
        <a href="#" class="active">Dashboard</a>
        <a href="#">Data Barang</a>
        <a href="#">Barang Masuk</a>
        <a href="#">Barang Keluar</a>
        <a href="#">Kategori</a>
        <a href="#">Laporan</a>
    </div>

    <div class="main-content">
        
        <div class="dashboard-header">
            <div>
                <h2>Dashboard</h2>
                <p>Selamat Datang di Sistem Inventory ATK</p>
            </div>
            <div class="action-buttons">
                <button class="btn btn-primary">+ Tambah Barang</button>
                <button class="btn btn-danger">Logout</button>
            </div>
        </div>

        <div class="alert-box">
            <strong>⚠️ Notifikasi Sistem:</strong> Stok Kertas A4 hampir habis! Pulpen warna merah tersisa 3 pcs.
        </div>

        <div class="card-grid">
            <div class="card bg-total">
                <h3>Total Barang</h3>
                <div class="value">120</div>
                <div class="desc">Data seluruh barang</div>
            </div>
            <div class="card bg-masuk">
                <h3>Barang Masuk</h3>
                <div class="value">35</div>
                <div class="desc">Bulan ini</div>
            </div>
            <div class="card bg-keluar">
                <h3>Barang Keluar</h3>
                <div class="value">20</div>
                <div class="desc">Bulan ini</div>
            </div>
            <div class="card bg-menipis">
                <h3>Stok Menipis</h3>
                <div class="value">7</div>
                <div class="desc">Perlu restock</div>
            </div>
        </div>

        <div class="dashboard-footer-layout">
            
            <div class="content-block">
                <h3>Data Barang Terbaru</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><strong>Pulpen</strong> <small style="color:#7f8c8d;">(BRG001)</small></td>
                                <td>ATK</td>
                                <td>50</td>
                                <td>17 Mei 2026</td>
                                <td><span class="badge badge-tersedia">Tersedia</span></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><strong>Buku Tulis</strong> <small style="color:#7f8c8d;">(BRG002)</small></td>
                                <td>ATK</td>
                                <td>30</td>
                                <td>17 Mei 2026</td>
                                <td><span class="badge badge-tersedia">Tersedia</span></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><strong>Kertas A4</strong> <small style="color:#7f8c8d;">(BRG003)</small></td>
                                <td>Kertas</td>
                                <td>5</td>
                                <td>17 Mei 2026</td>
                                <td><span class="badge badge-menipis">Menipis</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="content-block">
                <h3>Informasi Penting</h3>
                <ul class="info-list">
                    <li>📌 Pastikan stok barang selalu diperbarui</li>
                    <li>📌 Lakukan pengecekan barang setiap minggu</li>
                    <li>📌 Catat setiap barang masuk dan keluar dengan teliti</li>
                </ul>
            </div>

        </div>

    </div>

</body>
</html>