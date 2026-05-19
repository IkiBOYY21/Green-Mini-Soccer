<?php
require_once '../config/database.php';
// Mulai session secara manual sebelum header jika dibutuhkan
if (session_status() == PHP_SESSION_NONE) { session_start(); }

if (isset($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit;
}

$pesan = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Cek password hash (untuk user baru) ATAU password text biasa (untuk data dummy bawaan database)
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];
            
            // Redirect sesuai role
            if ($user['role'] == 'admin') {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../penyewa/index.php");
            }
            exit;
        } else {
            $pesan = "<div class='alert alert-danger'>Password yang Anda masukkan salah!</div>";
        }
    } else {
        $pesan = "<div class='alert alert-danger'>Email tidak ditemukan!</div>";
    }
}
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-birutua text-white text-center py-3 rounded-top-4">
                    <h4 class="mb-0 fw-bold">Masuk ke Akun</h4>
                </div>
                <div class="card-body p-4 p-md-5">
                    <?= $pesan ?>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-birutua">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" required placeholder="Masukkan email">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-birutua">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" required placeholder="Masukkan password">
                        </div>
                        <button type="submit" class="btn btn-hijau btn-lg w-100 fw-bold">Masuk</button>
                    </form>
                    <div class="text-center mt-4">
                        <p class="text-muted">Belum punya akun? <a href="register.php" class="text-hijau text-decoration-none fw-bold">Daftar sekarang</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>