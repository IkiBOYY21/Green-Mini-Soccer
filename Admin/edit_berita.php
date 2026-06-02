<?php
session_start();
require_once '../Config/database.php';
$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    $stmt = $conn->prepare("UPDATE berita SET judul=?, konten=? WHERE id_berita=?");
    $stmt->execute([$judul, $konten, $id]);
    header("Location: kelola_berita.php");
}

$data = $conn->prepare("SELECT * FROM berita WHERE id_berita=?");
$data->execute([$id]);
$b = $data->fetch();
include '../Includes/header_admin.php';
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4">Edit Berita</h2>
    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3"><label>Judul</label><input type="text" name="judul" value="<?= $b['judul'] ?>" class="form-control"></div>
        <div class="mb-3"><label>Konten</label><textarea name="konten" class="form-control" rows="5"><?= $b['konten'] ?></textarea></div>
        <button type="submit" class="btn btn-warning">Update Berita</button>
    </form>
</div>
<?php include '../Includes/footer.php'; ?>