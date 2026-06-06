<?php
// $conn sudah dari index.php, tidak perlu include koneksi
?>

<h3>Data Berita</h3>

<?php if ($_SESSION['level'] == 'admin'): ?>
<a href="../../form_upload.php" class="btn btn-success"
   style="display:inline-block; margin-bottom:15px;">+ Tambah Berita</a>
<?php endif; ?>

<?php $result = $conn->query("SELECT * FROM news ORDER BY id DESC"); ?>

<table>
    <tr><th>No</th><th>Judul</th><th>Author</th><th>Gambar</th><th>Tanggal</th><th>Aksi</th></tr>
    <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['title'] ?></td>
        <td><?= $row['author'] ?></td>
        <td><img src="../../upload/<?= $row['image'] ?>" width="80" style="border-radius:4px;"></td>
        <td><?= $row['date'] ?></td>
        <td>
            <a href="../../detail.php?id=<?= $row['id'] ?>" class="btn btn-primary">Detail</a>
            <?php if ($_SESSION['level'] == 'admin'): ?>
            <a href="../../edit.php?id=<?= $row['id'] ?>" class="btn btn-warning">Edit</a>
            <a href="../../hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger"
               onclick="return confirm('Yakin hapus?')">Hapus</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>