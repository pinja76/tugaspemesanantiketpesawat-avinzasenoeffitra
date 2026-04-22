<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Tiket Pesawat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>✈️ Pemesanan Tiket Pesawat</h1>
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form action="proses_tambah.php" method="POST">
            <div class="form-group">
                <label for="nama_penumpang">Nama Penumpang</label>
                <input type="text" id="nama_penumpang" name="nama_penumpang" required placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label for="asal">Asal Kota</label>
                <input type="text" id="asal" name="asal" required placeholder="Contoh: Jakarta">
            </div>

            <div class="form-group">
                <label for="tujuan">Tujuan Kota</label>
                <input type="text" id="tujuan" name="tujuan" required placeholder="Contoh: Bali">
            </div>

            <div class="form-group">
                <label for="tanggal_keberangkatan">Tanggal Keberangkatan</label>
                <input type="date" id="tanggal_keberangkatan" name="tanggal_keberangkatan" required>
            </div>

            <div class="form-group">
                <label for="jumlah_tiket">Jumlah Tiket</label>
                <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" required value="1">
            </div>

            <div class="form-group">
                <label for="kelas_penerbangan">Kelas Penerbangan</label>
                <select id="kelas_penerbangan" name="kelas_penerbangan" required>
                    <option value="Ekonomi">Ekonomi (Rp 1.000.000)</option>
                    <option value="Bisnis">Bisnis (Rp 2.000.000)</option>
                    <option value="First Class">First Class (Rp 3.000.000)</option>
                </select>
            </div>

            <button type="submit" class="btn-submit">Pesan Tiket</button>
        </form>

        <h2>📋 Data Pemesanan Tiket</h2>
        <?php include 'tampil_data.php'; ?>
    </div>
</body>
</html>