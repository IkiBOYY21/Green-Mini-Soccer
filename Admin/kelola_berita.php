<?php
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../Auth/login.php");
    exit;
}
require_once '../Config/database.php';
include '../Includes/header_admin.php';

// Logika Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->prepare("DELETE FROM berita WHERE id_berita = ?")->execute([$id]);
    $_SESSION['pesan'] = "<div class='alert alert-success'>Berita berhasil dihapus!</div>";
    header("Location: kelola_berita.php");
    exit;
}

$berita = $conn->query("SELECT * FROM berita ORDER BY tanggal_dibuat DESC")->fetchAll();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold text-birutua">Manajemen Berita</h2>
        <a href="tambah_berita.php" class="btn btn-hijau shadow-sm">+ Tambah Berita</a>
    </div>
    <div class="card shadow-sm p-4">
        <table class="table table-hover">
            <thead><tr><th>No</th><th>Judul</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $no=1; foreach($berita as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td><?= $row['tanggal_dibuat'] ?></td>
                    <td>
                        <a href="edit_berita.php?id=<?= $row['id_berita'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="?hapus=<?= $row['id_berita'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../Includes/footer.php'; ?>