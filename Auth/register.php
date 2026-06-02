<?php
require_once '../config/database.php';
$pesan = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['credential'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $no_hp = htmlspecialchars($_POST['no_hp']);
    
    $stmt_cek = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
    $stmt_cek->execute([$email]);
    
    if ($stmt_cek->rowCount() > 0) {
        $pesan = "<div class='alert alert-danger'>Email sudah terdaftar! Silakan login.</div>";
    } else {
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

<div class="register-bg">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card glass-card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-transparent border-0 text-center pt-4 pb-2 rounded-top-4">
                        <h3 class="mb-0 fw-bold text-birutua">Daftar Akun Baru</h3>
                    </div>
                    <div class="card-body p-4 p-md-5 pt-3 text-center">
                        <?= $pesan ?>
                        
                        <div id="g_id_onload"
                             data-client_id="274216909648-rl1siq03nat9tbg6ul3s3msgplulrvpv.apps.googleusercontent.com"
                             data-context="signup"
                             data-ux_mode="redirect"
                             data-login_uri="http://localhost/mini-soccer-app/auth/google_auth.php"
                             data-auto_prompt="false">
                        </div>
                        
                        <div class="d-flex justify-content-center mb-4" style="position: relative; z-index: 999; pointer-events: auto;">
                            <div class="g_id_signin"
                                 data-type="standard"
                                 data-shape="rectangular"
                                 data-theme="outline"
                                 data-text="signup_with"
                                 data-size="large"
                                 data-logo_alignment="left">
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-4">
                            <hr class="flex-grow-1"><span class="mx-3 text-muted">ATAU</span><hr class="flex-grow-1">
                        </div>

                        <form action="" method="POST" class="text-start">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-birutua">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control form-control-modern" required placeholder="John Doe">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-birutua">Email</label>
                                <input type="email" name="email" class="form-control form-control-modern" required placeholder="email@contoh.com">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-birutua">No WhatsApp</label>
                                <input type="number" name="no_hp" class="form-control form-control-modern" required placeholder="08123456789">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-birutua">Password</label>
                                <input type="password" name="password" class="form-control form-control-modern" required minlength="6" placeholder="Minimal 6 karakter">
                            </div>
                            <button type="submit" class="btn btn-hijau btn-lg w-100 fw-bold mt-2">Daftar Sekarang</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted mb-0">Sudah punya akun? <a href="login.php" class="text-hijau text-decoration-none fw-bold">Masuk di sini</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>