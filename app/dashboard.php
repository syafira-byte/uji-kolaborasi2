<?php
include '../conf/config.php';

// Total transaksi
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM rekapan_penjualan"))['total'];

// Total pendapatan
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) AS total FROM rekapan_penjualan"))['total'];

// Jenis barang terjual
$jenis_barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(DISTINCT nama_barang) AS total FROM rekapan_penjualan"))['total'];

// Ambil data tabel
$data_penjualan = mysqli_query($koneksi, "SELECT * FROM rekapan_penjualan ORDER BY tanggal_penjualan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjualan Seragam Sekolah</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #1e40af;
            color: white;
            padding: 15px 30px;
            font-size: 22px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .container {
            padding: 20px 40px;
        }

        .card-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            flex: 1;
            min-width: 250px;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card h3 {
            margin: 0;
            color: #1e3a8a;
            font-weight: 600;
        }

        .card p {
            font-size: 24px;
            font-weight: bold;
            color: #111827;
        }

        .section {
            margin-top: 40px;
        }

        .title {
            display: flex;
            align-items: center;
            font-size: 22px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 15px;
        }

        .title::before {
            content: "📋";
            margin-right: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            background: white;
        }

        table th {
            background-color: #1e40af;
            color: white;
            padding: 12px;
        }

        table td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
        }

        table tr:nth-child(even) td {
            background-color: #f9fafb;
        }

        .desc {
            background: #e0e7ff;
            border-left: 5px solid #1e40af;
            padding: 15px;
            border-radius: 8px;
            color: #1e3a8a;
            margin-top: 25px;
            font-size: 15px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <header>
        📊 Dashboard Penjualan Seragam Sekolah
    </header>

    <div class="container">
        <div class="card-container">
            <div class="card">
                <h3>Total Transaksi</h3>
                <p><?= $total_transaksi; ?></p>
            </div>
            <div class="card">
                <h3>Total Pendapatan</h3>
                <p>Rp<?= number_format($total_pendapatan, 0, ',', '.'); ?></p>
            </div>
            <div class="card">
                <h3>Jenis Barang Terjual</h3>
                <p><?= $jenis_barang; ?></p>
            </div>
        </div>

        <div class="section">
            <div class="title">Data Rekapan Penjualan Seragam</div>

            <table>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Pelanggan</th>
                    <th>Kelas</th>
                    <th>Nama Barang</th>
                    <th>Ukuran</th>
                    <th>Harga</th>
                </tr>
                <?php
                $no = 1;
                while ($d = mysqli_fetch_assoc($data_penjualan)) {
                    echo "<tr>
                            <td>{$no}</td>
                            <td>{$d['tanggal_penjualan']}</td>
                            <td>{$d['nama_pelanggan']}</td>
                            <td>{$d['kelas']}</td>
                            <td>{$d['nama_barang']}</td>
                            <td>{$d['ukuran']}</td>
                            <td>Rp" . number_format($d['total_harga'], 0, ',', '.') . "</td>
                          </tr>";
                    $no++;
                }
                ?>
            </table>

            <!-- Penjelasan di bawah tabel -->
            <div class="desc">
                Bagian <b>Data Rekapan Penjualan Seragam</b> berisi daftar seluruh transaksi pembelian seragam yang sudah dilakukan oleh siswa.  
                Setiap baris menunjukkan informasi lengkap seperti nama pelanggan, kelas, jenis seragam, ukuran, dan harga total.  
                Data ini berfungsi sebagai catatan utama dalam pengelolaan keuangan dan stok seragam sekolah, serta membantu pihak sekolah dalam memantau pendapatan dari hasil penjualan seragam.
            </div>
        </div>
    </div>
</body>
</html>
