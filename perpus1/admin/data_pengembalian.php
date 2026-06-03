<h4>✅ Data Pengembalian</h4>
<table class="table table-bordered mt-3">
    <tr class="fw-bold">
        <td>No</td>
        <td>NIS</td>
        <td>Nama Anggota</td>
        <td>Judul Buku</td>
        <td>Tanggal Pinjam</td>
        <td>Tanggal Pengembalian</td>
        <td>Kelola</td>
    </tr>
<?php
include '../koneksi.php';
$no = 1;
$query = "SELECT * FROM transaksi
JOIN buku ON buku.id_buku=transaksi.id_buku
JOIN anggota ON anggota.id_anggota=transaksi.id_anggota
WHERE transaksi.status_transaksi='pengembalian'
ORDER BY transaksi.id_transaksi DESC";
$data = mysqli_query($koneksi, $query);
foreach ($data as $peminjaman) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $peminjaman['nis']; ?></td>
    <td><?= $peminjaman['nama_anggota']; ?></td>
    <td><?= $peminjaman['judul_buku']; ?></td>
    <td><?= $peminjaman['tgl_pinjam']; ?></td>
    <td><?= $peminjaman['tgl_kembali']; ?></td>
    <td>
<?php
$pesan = "Konfirmasi penghapusan data transaksi.";
$id_transaksi = $peminjaman['id_transaksi'];
$id_buku = $peminjaman['id_buku'];
?>
<a onclick="hapus('<?= $pesan ?>', <?= $id_transaksi ?>, <?= $id_buku ?>)" 
class="btn btn-danger">
🗑️ Hapus
</a>
    </td>
</tr>
<?php } ?>
</table>
<script>
function hapus(pesan, id_transaksi, id_buku){
    if(confirm(pesan)){
        window.location.href =
        "?halaman=proses_hapus&id=" + id_transaksi +
        "&buku=" + id_buku;
    }
}
</script>