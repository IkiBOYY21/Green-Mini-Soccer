<?php
session_start();
require_once '../Config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    
    // Upload Gambar sederhana
    $gambar = time() . '_' . $_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], '../Assets/images/berita/' . $gambar);
    
    $stmt = $conn->prepare("INSERT INTO berita (judul, konten, gambar) VALUES (?, ?, ?)");
    $stmt->execute([$judul, $konten, $gambar]);
    header("Location: kelola_berita.php");
}
include '../Includes/header_admin.php';
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4">Tambah Berita</h2>
    <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        <div class="mb-3"><label>Judul</label><input type="text" name="judul" class="form-control" required></div>
        <div class="mb-3"><label>Gambar</label><input type="file" name="gambar" class="form-control"></div>
        <div class="mb-3"><label>Konten</label><textarea name="konten" class="form-control" rows="5" required></textarea></div>
        <button type="submit" class="btn btn-hijau">Simpan Berita</button>
    </form>
</div>
<?php include '../Includes/footer.php'; ?>