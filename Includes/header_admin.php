<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Green Mini Soccer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Tambahkan ini jika ingin font-nya sama dengan navbar penyewa */
        .navbar-brand { font-weight: bold; color: #198754 !important; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm border-bottom">
        <div class="container">
            <a class="navbar-brand" href="../admin/index.php">Green Mini Soccer - Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link px-3" href="../admin/index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="../admin/kelola_berita.php">Kelola Berita</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link btn btn-outline-danger px-3 rounded-pill" href="../Auth/logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>