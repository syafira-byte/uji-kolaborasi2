<?php
include '../conf/config.php';

// Tambah data
if (isset($_POST['simpan'])) {
    $nama_barang = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Simpan ke database
    $query = mysqli_query($koneksi, "INSERT INTO stok_barang (nama_barang, harga, stok) VALUES ('$nama_barang', '$harga', '$stok')");

    if ($query) {
        echo "<script>alert('Data berhasil disimpan!');window.location='stok_barang.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Stok Barang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background-color: #f4f6fb;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .navbar {
            width: 100%;
            background-color: #1e40c5;
            color: white;
            text-align: center;
            padding: 18px;
            font-size: 22px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 30px;
            margin-top: 40px;
            width: 90%;
        }

        .form-box {
            background-color: white;
            padding: 25px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            color: #1e40c5;
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #bbb;
            border-radius: 8px;
            font-size: 16px;
        }

        button {
            background-color: #1e40c5;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #1226a0;
        }

        table {
            flex: 1;
            border-collapse: collapse;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
            min-width: 950px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #1e40c5;
            color: white;
        }

        a.hapus {
            color: red;
            text-decoration: none;
        }

        a.hapus:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="navbar">📦 Data Stok Barang</div>

    <div class="container">
        <!-- Form tambah -->
        <div class="form-box">
            <h2>Tambah Data Stok</h2>
            <form method="post">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" placeholder="Masukkan nama barang" required>

                <label>Harga</label>
                <input type="number" name="harga" placeholder="Masukkan harga" required>

                <label>Stok</label>
                <input type="number" name="stok" placeholder="Masukkan jumlah stok" required>

                <button type="submit" name="simpan">Simpan</button>
            </form>
        </div>

        <!-- Tabel data -->
        <div style="flex:1;">
            <h2>📋 Daftar Stok Barang</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM stok_barang ORDER BY id_barang DESC");
                while ($d = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($d['nama_barang']); ?></td>
                    <td>Rp<?= number_format($d['harga']); ?></td>
                    <td><?= $d['stok']; ?></td>
                    <td>
                        <a href="hapus_stok.php?id=<?= $d['id_barang']; ?>" class="hapus" onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>
