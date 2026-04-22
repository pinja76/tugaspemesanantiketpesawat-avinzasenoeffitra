<?php
session_start();
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data yang akan diedit
$query = "SELECT * FROM tiket_pesawat WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    $_SESSION['error'] = "Data tidak ditemukan!";
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_penumpang = mysqli_real_escape_string($koneksi, $_POST['nama_penumpang']);
    $asal = mysqli_real_escape_string($koneksi, $_POST['asal']);
    $tujuan = mysqli_real_escape_string($koneksi, $_POST['tujuan']);
    $tanggal_keberangkatan = mysqli_real_escape_string($koneksi, $_POST['tanggal_keberangkatan']);
    $jumlah_tiket = (int)$_POST['jumlah_tiket'];
    $kelas_penerbangan = mysqli_real_escape_string($koneksi, $_POST['kelas_penerbangan']);
    
    // Hitung ulang harga
    $harga_per_tiket = 0;
    switch($kelas_penerbangan) {
        case 'Ekonomi': $harga_per_tiket = 1000000; break;
        case 'Bisnis': $harga_per_tiket = 2000000; break;
        case 'First Class': $harga_per_tiket = 3000000; break;
    }
    
    $total_harga = $harga_per_tiket * $jumlah_tiket;
    
    $query_update = "UPDATE tiket_pesawat SET 
                     nama_penumpang = '$nama_penumpang',
                     asal = '$asal',
                     tujuan = '$tujuan',
                     tanggal_keberangkatan = '$tanggal_keberangkatan',
                     jumlah_tiket = $jumlah_tiket,
                     kelas_penerbangan = '$kelas_penerbangan',
                     harga_per_tiket = $harga_per_tiket,
                     total_harga = $total_harga
                     WHERE id = $id";
    
    if (mysqli_query($koneksi, $query_update)) {
        $_SESSION['success'] = "Data berhasil diupdate!";
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemesanan Tiket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>✏️ Edit Pemesanan Tiket</h1>
        
        <?php if(isset($error)): ?>
            <div class="alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nama Penumpang</label>
                <input type="text" name="nama_penumpang" value="<?= htmlspecialchars($data['nama_penumpang']) ?>" required>
            </div>

            <div class="form-group">
                <label>Asal Kota</label>
                <input type="text" name="asal" value="<?= htmlspecialchars($data['asal']) ?>" required>
            </div>

            <div class="form-group">
                <label>Tujuan Kota</label>
                <input type="text" name="tujuan" value="<?= htmlspecialchars($data['tujuan']) ?>" required>
            </div>

            <div class="form-group">
                <label>Tanggal Keberangkatan</label>
                <input type="date" name="tanggal_keberangkatan" value="<?= $data['tanggal_keberangkatan'] ?>" required>
            </div>

            <div class="form-group">
                <label>Jumlah Tiket</label>
                <input type="number" name="jumlah_tiket" min="1" value="<?= $data['jumlah_tiket'] ?>" required>
            </div>

            <div class="form-group">
                <label>Kelas Penerbangan</label>
                <select name="kelas_penerbangan" required>
                    <option value="Ekonomi" <?= $data['kelas_penerbangan'] == 'Ekonomi' ? 'selected' : '' ?>>Ekonomi (Rp 1.000.000)</option>
                    <option value="Bisnis" <?= $data['kelas_penerbangan'] == 'Bisnis' ? 'selected' : '' ?>>Bisnis (Rp 2.000.000)</option>
                    <option value="First Class" <?= $data['kelas_penerbangan'] == 'First Class' ? 'selected' : '' ?>>First Class (Rp 3.000.000)</option>
                </select>
            </div>

            <button type="submit" class="btn-submit">Update Data</button>
            <a href="index.php" class="btn-back">Kembali</a>
        </form>
    </div>
</body>
</html>