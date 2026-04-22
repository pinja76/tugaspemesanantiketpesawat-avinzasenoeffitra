<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validasi input
    $nama_penumpang = mysqli_real_escape_string($koneksi, $_POST['nama_penumpang']);
    $asal = mysqli_real_escape_string($koneksi, $_POST['asal']);
    $tujuan = mysqli_real_escape_string($koneksi, $_POST['tujuan']);
    $tanggal_keberangkatan = mysqli_real_escape_string($koneksi, $_POST['tanggal_keberangkatan']);
    $jumlah_tiket = (int)$_POST['jumlah_tiket'];
    $kelas_penerbangan = mysqli_real_escape_string($koneksi, $_POST['kelas_penerbangan']);
    
    // Validasi dasar
    if (empty($nama_penumpang) || empty($asal) || empty($tujuan) || empty($tanggal_keberangkatan) || $jumlah_tiket < 1) {
        $_SESSION['error'] = "Semua field harus diisi dengan benar!";
        header("Location: index.php");
        exit();
    }
    
    // Hitung harga berdasarkan kelas
    $harga_per_tiket = 0;
    switch($kelas_penerbangan) {
        case 'Ekonomi':
            $harga_per_tiket = 1000000;
            break;
        case 'Bisnis':
            $harga_per_tiket = 2000000;
            break;
        case 'First Class':
            $harga_per_tiket = 3000000;
            break;
        default:
            $harga_per_tiket = 0;
    }
    
    $total_harga = $harga_per_tiket * $jumlah_tiket;
    
    // Query insert data
    $query = "INSERT INTO tiket_pesawat (nama_penumpang, asal, tujuan, tanggal_keberangkatan, jumlah_tiket, kelas_penerbangan, harga_per_tiket, total_harga) 
              VALUES ('$nama_penumpang', '$asal', '$tujuan', '$tanggal_keberangkatan', $jumlah_tiket, '$kelas_penerbangan', $harga_per_tiket, $total_harga)";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = "Pemesanan tiket berhasil! Total harga: Rp " . number_format($total_harga, 0, ',', '.');
    } else {
        $_SESSION['error'] = "Gagal memesan tiket: " . mysqli_error($koneksi);
    }
    
    header("Location: index.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>