<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['id_anggota'])) {
    echo "<div class='alert alert-danger'>Silakan login terlebih dahulu untuk melihat riwayat.</div>";
    exit();
}
include '../koneksi.php';
$id_anggota = mysqli_real_escape_string($koneksi, $_SESSION['id_anggota']);
// 🛠 PENYEMPURNAAN QUERY: Kita panggil data transaksi terlebih dahulu berdasarkan id_anggota
$query = "SELECT * FROM transaksi WHERE id_anggota = '$id_anggota' ORDER BY id_transaksi DESC";
$data = mysqli_query($koneksi, $query);
$no = 1;
?>
<h4>✅ Riwayat Transaksi Buku</h4>
<table class="table table-bordered table-striped align-middle mt-3">
    <thead>
        <tr class="fw-bold bg-light text-center">
            <th style="width: 5%;">No</th>
            <th>ID / Kode Buku</th>
            <th>Judul Buku</th>
            <th style="width: 20%;">Tanggal Pinjam</th>
            <th style="width: 20%;">Tanggal Kembali</th>
            <th style="width: 15%;">Status</th>
        </tr>
    </thead>
    <tbody>
<?php
if (mysqli_num_rows($data) > 0) {
    foreach($data as $row){
        $id_buku_transaksi = $row['id_buku'];
        
        // 🛠 AMAN: Kita cari judul buku secara terpisah berdasarkan id_buku yang tersimpan di transaksi
        $query_buku = mysqli_query($koneksi, "SELECT judul_buku FROM buku WHERE id_buku = '$id_buku_transaksi'");
        $data_buku = mysqli_fetch_assoc($query_buku);
        $judul_buku = $data_buku['judul_buku'] ?? "Judul tidak ditemukan (ID: $id_buku_transaksi)";
        
        $tgl_pinjam_format = (!empty($row['tgl_pinjam']) && $row['tgl_pinjam'] != '0000-00-00 00:00:00') ? date('d-m-Y H:i', strtotime($row['tgl_pinjam'])) . ' WIB' : '-';
        $tgl_kembali_format = (!empty($row['tgl_kembali']) && $row['tgl_kembali'] != '0000-00-00 00:00:00') ? date('d-m-Y H:i', strtotime($row['tgl_kembali'])) . ' WIB' : '-';
        
        // Menentukan warna badge berdasarkan status transaksi
        $badge_color = ($row['status_transaksi'] == 'peminjaman') ? 'bg-warning text-dark' : 'bg-success text-white';
?>
    <tr>
        <td class="text-center"><?= $no++; ?></td>
        <td class="text-center"><code><?= htmlspecialchars($row['id_buku']); ?></code></td>
        <td><?= htmlspecialchars($judul_buku); ?></td>
        <td class="text-center"><?= $tgl_pinjam_format; ?></td>
        <td class="text-center"><?= $tgl_kembali_format; ?></td>
        <td class="text-center">
            <span class="badge <?= $badge_color; ?>"><?= htmlspecialchars($row['status_transaksi']); ?></span>
        </td>
    </tr>
<?php 
    } 
} else {
    echo "<tr><td colspan='6' class='text-center text-muted p-4'>📚 Belum ada data transaksi untuk akun ini.</td></tr>";
}
?>
    </tbody>
</table>