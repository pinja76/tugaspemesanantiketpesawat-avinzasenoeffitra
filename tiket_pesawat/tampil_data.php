<?php
include 'koneksi.php';

$query = "SELECT * FROM tiket_pesawat ORDER BY created_at DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Penumpang</th>
                <th>Asal</th>
                <th>Tujuan</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Kelas</th>
                <th>Harga/Tiket</th>
                <th>Total Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nama_penumpang']) ?></td>
                        <td><?= htmlspecialchars($row['asal']) ?></td>
                        <td><?= htmlspecialchars($row['tujuan']) ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal_keberangkatan'])) ?></td>
                        <td><?= $row['jumlah_tiket'] ?></td>
                        <td><?= $row['kelas_penerbangan'] ?></td>
                        <td>Rp <?= number_format($row['harga_per_tiket'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" style="text-align: center;">Belum ada data pemesanan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>