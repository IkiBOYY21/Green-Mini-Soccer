<?php
require_once '../config/database.php';
$pesan = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    // Hash password demi keamanan
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $no_hp = htmlspecialchars($_POST['no_hp']);
    
    // Cek apakah email sudah ada
    $stmt_cek = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
    $stmt_cek->execute([$email]);
    
    if ($stmt_cek->rowCount() > 0) {
        $pesan = "<div class='alert alert-danger'>Email sudah terdaftar! Silakan login.</div>";
    } else {
        // Default role diset ke 'penyewa'
        $stmt = $conn->prepare("INSERT INTO users (nama, email, password, no_hp, role) VALUES (?, ?, ?, ?, 'penyewa')");
        if ($stmt->execute([$nama, $email, $password, $no_hp])) {
            $pesan = "<div class='alert alert-success'>Pendaftaran berhasil! <a href='login.php' class='alert-link'>Silakan Login</a></div>";
        } else {
            $pesan = "<div class='alert alert-danger'>Terjadi kesalahan sistem.</div>";
        }
    }
}
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-birutua text-white text-center py-3 rounded-top-4">
                    <h4 class="mb-0 fw-bold">Daftar Akun Baru</h4>
                </div>
                <div class="card-body p-4 p-md-5">
                    <?= $pesan ?>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-birutua">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control form-control-lg" required placeholder="John Doe">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-birutua">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" required placeholder="email@contoh.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-birutua">No WhatsApp</label>
                            <input type="number" name="no_hp" class="form-control form-control-lg" required placeholder="08123456789">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-birutua">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" required minlength="6" placeholder="Minimal 6 karakter">
                        </div>
                        <button type="submit" class="btn btn-hijau btn-lg w-100 fw-bold">Daftar Sekarang</button>
                    </form>
                    <div class="text-center mt-4">
                        <p class="text-muted">Sudah punya akun? <a href="login.php" class="text-hijau text-decoration-none fw-bold">Masuk di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>