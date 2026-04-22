<?php
session_start();
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $query = "DELETE FROM tiket_pesawat WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = "Data berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}

header("Location: index.php");
exit();
?>