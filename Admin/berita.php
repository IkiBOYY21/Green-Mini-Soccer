<?php
session_start();
require_once '../config/database.php';

// Cek apakah yang akses benar-benar Admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = '';
$upload_dir = '../Assets/images/berita/'; // Folder tempat simpan gambar

// ==========================================
// 1. PROSES TAMBAH BERITA
// ==========================================
if (isset($_POST['tambah_berita'])) {
    $judul = htmlspecialchars($_POST['judul']);
    $kategori = $_POST['kategori'];
    $konten = $_POST['konten'];
    $tanggal = date('Y-m-d'); // Tanggal otomatis hari ini
    
    // Proses Upload Gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    
    // Rename file agar unik dan tidak menimpa file bernama sama
    $gambar_baru = time() . '_' . basename($gambar); 
    $target_file = $upload_dir . $gambar_baru;
    
    if (move_uploaded_file($tmp_name, $target_file)) {
        $stmt = $conn->prepare("INSERT INTO berita (judul, kategori, konten, gambar, tanggal) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$judul, $kategori, $konten, $gambar_baru, $tanggal])) {
            $pesan = "<div class='alert alert-success shadow-sm'>Berita berhasil ditambahkan!</div>";
        } else {
            $pesan = "<div class='alert alert-danger shadow-sm'>Gagal menyimpan berita ke database.</div>";
        }
    } else {
        $pesan = "<div class='alert alert-danger shadow-sm'>Gagal mengupload gambar. Pastikan folder Assets/images/berita/ sudah ada.</div>";
    }
}

// ==========================================
// 2. PROSES HAPUS BERITA
// ==========================================
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    
    // Cari nama file gambarnya dulu untuk dihapus dari folder
    $stmt = $conn->prepare("SELECT gambar FROM berita WHERE id = ?");
    $stmt->execute([$id_hapus]);
    $data_hapus = $stmt->fetch();
    
    if ($data_hapus) {
        if (file_exists($upload_dir . $data_hapus['gambar'])) {
            unlink($upload_dir . $data_hapus['gambar']); // Hapus file fisik
        }
        
        $stmt = $conn->prepare("DELETE FROM berita WHERE id = ?");
        $stmt->execute([$id_hapus]);
        $pesan = "<div class='alert alert-success shadow-sm'>Berita berhasil dihapus!</div>";
    }
}

// ==========================================
// 3. PROSES EDIT BERITA
// ==========================================
if (isset($_POST['edit_berita'])) {
    $id = $_POST['id'];
    $judul = htmlspecialchars($_POST['judul']);
    $kategori = $_POST['kategori'];
    $konten = $_POST['konten'];
    $gambar_lama = $_POST['gambar_lama'];
    
    // Cek apakah admin mengupload gambar baru
    if ($_FILES['gambar']['name'] != '') {
        $gambar = $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $gambar_baru = time() . '_' . basename($gambar);
        $target_file = $upload_dir . $gambar_baru;
        
        if (move_uploaded_file($tmp_name, $target_file)) {
            // Hapus gambar lama
            if (file_exists($upload_dir . $gambar_lama)) {
                unlink($upload_dir . $gambar_lama);
            }
            
            $stmt = $conn->prepare("UPDATE berita SET judul=?, kategori=?, konten=?, gambar=? WHERE id=?");
            $stmt->execute([$judul, $kategori, $konten, $gambar_baru, $id]);
        }
    } else {
        // Jika gambar tidak diganti
        $stmt = $conn->prepare("UPDATE berita SET judul=?, kategori=?, konten=? WHERE id=?");
        $stmt->execute([$judul, $kategori, $konten, $id]);
    }
    
    $pesan = "<div class='alert alert-success shadow-sm'>Berita berhasil diperbarui!</div>";
}

// AMBIL DATA SEMUA BERITA DARI DATABASE
$stmt = $conn->query("SELECT * FROM berita ORDER BY id DESC");
$berita_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Memanggil Header Admin
include '../includes/header_admin.php';
?>

<div class="container-fluid px-4 py-4">
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-birutua mb-0">Kelola Berita</h3>
            <p class="text-muted mb-0">Atur konten berita, promo, dan event untuk pengunjung web.</p>
        </div>
        <button class="btn btn-hijau px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i> Tambah Berita
        </button>
    </div>

    <?= $pesan ?>

    <!-- Tabel Berita -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-secondary">No</th>
                            <th class="py-3 text-secondary">Gambar</th>
                            <th class="py-3 text-secondary">Judul Berita</th>
                            <th class="py-3 text-secondary">Kategori</th>
                            <th class="py-3 text-secondary">Tanggal</th>
                            <th class="px-4 py-3 text-secondary text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($berita_list) > 0): ?>
                            <?php $no = 1; foreach ($berita_list as $b): ?>
                                <tr>
                                    <td class="px-4 fw-bold text-muted"><?= $no++ ?></td>
                                    <td>
                                        <img src="<?= $upload_dir . $b['gambar'] ?>" alt="Gambar" class="rounded-3 object-fit-cover shadow-sm" style="width: 80px; height: 60px;">
                                    </td>
                                    <td class="fw-semibold text-birutua"><?= htmlspecialchars($b['judul']) ?></td>
                                    <td>
                                        <?php 
                                            // Warna badge sesuai kategori
                                            $bg_color = '';
                                            if($b['kategori'] == 'Promo') $bg_color = 'bg-success';
                                            elseif($b['kategori'] == 'Update') $bg_color = 'bg-primary';
                                            else $bg_color = 'bg-warning text-dark';
                                        ?>
                                        <span class="badge <?= $bg_color ?> rounded-pill px-3"><?= $b['kategori'] ?></span>
                                    </td>
                                    <td class="text-muted"><?= date('d M Y', strtotime($b['tanggal'])) ?></td>
                                    <td class="px-4 text-end">
                                        <!-- Tombol Edit -->
                                        <button class="btn btn-sm btn-outline-primary shadow-sm me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $b['id'] ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <!-- Tombol Hapus -->
                                        <a href="?hapus=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada berita yang ditambahkan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ==============================================================
     KUMPULAN MODAL EDIT (SUDAH DIPINDAHKAN KE LUAR TABEL)
     ============================================================== -->
<?php if (count($berita_list) > 0): ?>
    <?php foreach ($berita_list as $b): ?>
        <div class="modal fade" id="modalEdit<?= $b['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold text-birutua">Edit Berita</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="modal-body p-4">
                            <input type="hidden" name="id" value="<?= $b['id'] ?>">
                            <input type="hidden" name="gambar_lama" value="<?= $b['gambar'] ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Berita</label>
                                <input type="text" name="judul" class="form-control" required value="<?= htmlspecialchars($b['judul']) ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="kategori" class="form-select" required>
                                    <option value="Promo" <?= $b['kategori'] == 'Promo' ? 'selected' : '' ?>>Promo</option>
                                    <option value="Update" <?= $b['kategori'] == 'Update' ? 'selected' : '' ?>>Update Jadwal/Sistem</option>
                                    <option value="Event" <?= $b['kategori'] == 'Event' ? 'selected' : '' ?>>Event / Turnamen</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Konten Berita</label>
                                <textarea name="konten" class="form-control" rows="5" required><?= htmlspecialchars($b['konten']) ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Ganti Gambar (Opsional)</label>
                                <br>
                                <img src="<?= $upload_dir . $b['gambar'] ?>" alt="Gambar Lama" class="rounded-3 mb-2 shadow-sm" style="height: 100px;">
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="edit_berita" class="btn btn-hijau rounded-pill px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- ==============================
     MODAL TAMBAH BERITA BARU
     ============================== -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-birutua">Tambah Berita Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Berita</label>
                        <input type="text" name="judul" class="form-control" required placeholder="Contoh: Diskon Kemerdekaan">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <option value="Promo">Promo</option>
                            <option value="Update">Update Jadwal/Sistem</option>
                            <option value="Event">Event / Turnamen</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Konten Berita</label>
                        <textarea name="konten" class="form-control" rows="5" required placeholder="Tuliskan isi berita atau detail promo di sini..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Upload Gambar (Wajib)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah_berita" class="btn btn-hijau rounded-pill px-4">Terbitkan Berita</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
// Memanggil Footer
include '../includes/footer.php'; 
?>