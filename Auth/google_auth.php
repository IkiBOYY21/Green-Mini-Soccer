<?php
require_once '../config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['credential'])) {
    $jwt = $_POST['credential'];
    
    // Verifikasi token JWT menggunakan Endpoint resmi Google
    $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . $jwt;
    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if (isset($data['email'])) {
        $email = $data['email'];
        $nama = $data['name'];
        // Mengambil foto profil Google
        $foto = isset($data['picture']) ? $data['picture'] : null;

        // Cek apakah email sudah terdaftar
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['foto']    = $foto; // Simpan link foto ke session
        } else {
            $role = 'penyewa';
            $password = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT); 
            $no_hp = '-';

            $stmt_insert = $conn->prepare("INSERT INTO users (nama, email, password, no_hp, role) VALUES (?, ?, ?, ?, ?)");
            $stmt_insert->execute([$nama, $email, $password, $no_hp, $role]);

            $_SESSION['id_user'] = $conn->lastInsertId();
            $_SESSION['nama']    = $nama;
            $_SESSION['role']    = $role;
            $_SESSION['foto']    = $foto; // Simpan link foto ke session
        }

        if ($_SESSION['role'] == 'admin') {
            header("Location: ../admin/index.php");
        } else {
            header("Location: ../index.php");
        }
        exit;
    } else {
        echo "Token Google tidak valid atau kadaluarsa.";
    }
} else {
    echo "Akses ditolak.";
}
?>