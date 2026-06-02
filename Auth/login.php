<?php
require_once '../config/database.php';
if (session_status() == PHP_SESSION_NONE) { session_start(); }

if (isset($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit;
}

$pesan = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['credential'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];
        header("Location: " . ($user['role'] == 'admin' ? "../admin/index.php" : "../penyewa/index.php"));
        exit;
    } else {
        $pesan = "<div class='alert alert-danger'>Email atau Password salah!</div>";
    }
}
include '../includes/header.php';
?>

<div class="login-bg">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card glass-card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-transparent border-0 text-center pt-4 pb-2 rounded-top-4">
                        <h3 class="mb-0 fw-bold text-birutua">Masuk ke Akun</h3>
                    </div>
                    <div class="card-body p-4 p-md-5 pt-3 text-center">
                        <?= $pesan ?>
                        
                        <div id="g_id_onload"
                             data-client_id="274216909648-rl1siq03nat9tbg6ul3s3msgplulrvpv.apps.googleusercontent.com"
                             data-context="signin"
                             data-ux_mode="redirect"
                             data-login_uri="http://localhost/mini-soccer-app/auth/google_auth.php"
                             data-auto_prompt="false">
                        </div>
                        
                        <div class="d-flex justify-content-center mb-4" style="position: relative; z-index: 999; pointer-events: auto;">
                            <div class="g_id_signin"
                                 data-type="standard"
                                 data-shape="rectangular"
                                 data-theme="outline"
                                 data-text="signin_with"
                                 data-size="large"
                                 data-logo_alignment="left">
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-4">
                            <hr class="flex-grow-1"><span class="mx-3 text-muted">ATAU</span><hr class="flex-grow-1">
                        </div>

                        <form action="" method="POST" class="text-start">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-birutua">Email</label>
                                <input type="email" name="email" class="form-control form-control-modern" required placeholder="Masukkan email">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-birutua">Password</label>
                                <input type="password" name="password" class="form-control form-control-modern" required placeholder="Masukkan password">
                            </div>
                            <button type="submit" class="btn btn-hijau btn-lg w-100 fw-bold mt-2">Masuk</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted mb-0">Belum punya akun? <a href="register.php" class="text-hijau text-decoration-none fw-bold">Daftar sekarang</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>