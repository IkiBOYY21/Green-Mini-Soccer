<?php
require_once 'config/database.php';
header('Content-Type: application/json');

$stmt = $conn->query("
    SELECT j.tanggal, j.jam_mulai, j.jam_selesai, b.catatan, b.status_booking, u.nama as nama_user
    FROM jadwal j
    JOIN booking b ON j.id_jadwal = b.id_jadwal
    JOIN users u ON b.id_user = u.id_user
    WHERE j.status = 'dibooking'
");

$events = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Cari nama pembooking dari catatan
    $nama_tampil = $row['nama_user']; 
    if (!empty($row['catatan']) && strpos($row['catatan'], 'Pembooking:') !== false) {
        $parts = explode('|', $row['catatan']);
        $nama_part = str_replace('Pembooking:', '', $parts[0]);
        $nama_tampil = trim($nama_part);
    }

    // Tentukan warna (Kuning = Belum Bayar/Verifikasi | Biru Tua = Lunas)
    if($row['status_booking'] == 'menunggu_pembayaran' || $row['status_booking'] == 'menunggu_verifikasi') {
        $color = '#ffc107'; 
        $textColor = '#000000'; // Teks hitam untuk background kuning
    } else {
        $color = '#0d1b2a'; 
        $textColor = '#ffffff'; // Teks putih untuk background gelap
    }

    $events[] = [
        'title' => $nama_tampil, // HANYA MENAMPILKAN NAMA
        'start' => $row['tanggal'] . 'T' . $row['jam_mulai'],
        'end'   => $row['tanggal'] . 'T' . $row['jam_selesai'],
        'color' => $color,
        'textColor' => $textColor
    ];
}

echo json_encode($events);
?>