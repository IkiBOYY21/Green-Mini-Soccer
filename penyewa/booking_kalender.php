<?php
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'penyewa') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';
$id_user = $_SESSION['id_user'];

// Tarik data profil penyewa untuk di-autofill ke form
$stmt_user = $conn->prepare("SELECT nama, email, no_hp FROM users WHERE id_user = ?");
$stmt_user->execute([$id_user]);
$user_data = $stmt_user->fetch();

// Tarik daftar lapangan yang tersedia
$stmt_lapangan = $conn->query("SELECT * FROM lapangan WHERE status = 'tersedia'");
$lapangan_list = $stmt_lapangan->fetchAll();

$pesan = '';

// PROSES SUBMIT BOOKING & PEMBAYARAN
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['jadwal_terpilih'])) {
    $id_lapangan = $_POST['id_lapangan'];
    $jadwal_terpilih = explode(',', $_POST['jadwal_terpilih']); // Array id_jadwal yang dipilih
    $metode = $_POST['metode_pembayaran'];
    $jenis = $_POST['jenis_pembayaran']; // dp atau lunas
    $catatan = htmlspecialchars($_POST['catatan']);
    
    // Proses Upload Bukti Bayar
    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] == 0) {
        $ekstensi = strtolower(pathinfo($_FILES['bukti_pembayaran']['name'], PATHINFO_EXTENSION));
        if (in_array($ekstensi, ['png', 'jpg', 'jpeg']) && $_FILES['bukti_pembayaran']['size'] < 2048000) {
            
            $base_kode = "BK-" . time(); // Kode dasar unik
            $nama_file_baru = $base_kode . '.' . $ekstensi;
            move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], '../assets/images/bukti_bayar/' . $nama_file_baru);

            try {
                $conn->beginTransaction();
                $counter = 1;

                // Looping untuk setiap jam/jadwal yang dipilih
                foreach ($jadwal_terpilih as $id_jadwal) {
                    // Tarik harga lapangan
                    $stmt_harga = $conn->prepare("SELECT harga_per_jam FROM lapangan WHERE id_lapangan = ?");
                    $stmt_harga->execute([$id_lapangan]);
                    $harga = $stmt_harga->fetchColumn();

                    $kode_booking_unik = $base_kode . "-" . $counter; // BK-17156789-1, BK-17156789-2, dst.
                    $durasi = 1; 
                    $jumlah_bayar = ($jenis == 'dp') ? ($harga / 2) : $harga;

                    // 1. Insert ke tabel booking dengan status menunggu_verifikasi karena langsung bayar
                    $stmt_book = $conn->prepare("INSERT INTO booking (kode_booking, id_user, id_lapangan, id_jadwal, durasi_jam, total_harga, total_bayar, status_booking, catatan) 
                                                 VALUES (?, ?, ?, ?, ?, ?, ?, 'menunggu_verifikasi', ?)");
                    $stmt_book->execute([$kode_booking_unik, $id_user, $id_lapangan, $id_jadwal, $durasi, $harga, $harga, $catatan]);
                    $id_booking_baru = $conn->lastInsertId();

                    // 2. Ubah status tabel jadwal
                    $conn->prepare("UPDATE jadwal SET status = 'dibooking' WHERE id_jadwal = ?")->execute([$id_jadwal]);

                    // 3. Insert ke tabel pembayaran
                    $stmt_pay = $conn->prepare("INSERT INTO pembayaran (id_booking, metode_pembayaran, jenis_pembayaran, jumlah_bayar, bukti_pembayaran, status_pembayaran) 
                                                VALUES (?, ?, ?, ?, ?, 'menunggu_verifikasi')");
                    $stmt_pay->execute([$id_booking_baru, $metode, $jenis, $jumlah_bayar, $nama_file_baru]);
                    
                    $counter++;
                }

                $conn->commit();
                echo "<script>alert('Booking berhasil & pembayaran sedang diverifikasi Admin!'); window.location='riwayat_booking.php';</script>";
                exit;

            } catch (Exception $e) {
                $conn->rollBack();
                $pesan = "<div class='alert alert-danger'>Terjadi kesalahan sistem: " . $e->getMessage() . "</div>";
            }
        } else {
            $pesan = "<div class='alert alert-danger'>Format/Ukuran bukti pembayaran tidak sesuai.</div>";
        }
    } else {
        $pesan = "<div class='alert alert-danger'>Harap unggah bukti pembayaran.</div>";
    }
}

include '../includes/header.php';
?>

<div class="container py-5">
    <h2 class="fw-bold text-birutua mb-4">Pesan Jadwal Lapangan</h2>
    <?= $pesan ?>
    
    <form action="" method="POST" enctype="multipart/form-data" id="formBooking">
        <div class="row g-4">
            
            <div class="col-lg-7">
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-birutua text-white py-3 rounded-top-4">
                        <h5 class="mb-0 fw-bold">1. Pilih Waktu Bermain</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Pilih Lapangan</label>
                                <select name="id_lapangan" id="id_lapangan" class="form-select form-select-lg" required>
                                    <option value="" selected disabled>-- Pilih Lapangan --</option>
                                    <?php foreach($lapangan_list as $lap): ?>
                                        <option value="<?= $lap['id_lapangan'] ?>"><?= htmlspecialchars($lap['nama_lapangan']) ?> (Rp <?= number_format($lap['harga_per_jam'], 0, ',', '.') ?>/jam)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Pilih Tanggal</label>
                                <input type="date" id="tanggal_main" class="form-control form-control-lg" min="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>

                        <label class="form-label fw-bold">Pilih Jam (Bisa pilih lebih dari 1)</label>
                        <div id="container-jam" class="d-flex flex-wrap gap-2 p-3 bg-light rounded border border-dashed text-center justify-content-center">
                            <p class="text-muted mb-0 w-100">Silakan pilih lapangan dan tanggal terlebih dahulu untuk melihat ketersediaan jam.</p>
                        </div>
                        
                        <input type="hidden" name="jadwal_terpilih" id="jadwal_terpilih" required>
                        <input type="hidden" id="harga_lapangan_hidden" value="0">
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-hijau text-white py-3 rounded-top-4">
                        <h5 class="mb-0 fw-bold">2. Detail & Pembayaran</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted">Nama Penyewa</label>
                            <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($user_data['nama']) ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted">Email</label>
                            <input type="email" class="form-control bg-light" value="<?= htmlspecialchars($user_data['email']) ?>" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted">No WhatsApp</label>
                            <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($user_data['no_hp']) ?>" readonly>
                        </div>

                        <hr>
                        
                        <div class="alert alert-info rounded-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Durasi Dipilih:</span>
                                <strong id="teks_durasi">0 Jam</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Total Tagihan:</span>
                                <strong class="fs-5" id="teks_total">Rp 0</strong>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select" required>
                                <option value="transfer_bank">Transfer Bank (BCA: 12345678)</option>
                                <option value="qris">QRIS / E-Wallet (08123456789)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Sistem Pembayaran</label>
                            <select name="jenis_pembayaran" class="form-select" required>
                                <option value="lunas">Bayar Lunas (100%)</option>
                                <option value="dp">Bayar DP (50%)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Cth: Atas nama tim Galacticos"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Upload Bukti Transfer</label>
                            <input type="file" name="bukti_pembayaran" class="form-control" accept="image/png, image/jpeg, image/jpg" required>
                            <small class="text-danger">*Wajib diisi untuk menyelesaikan booking.</small>
                        </div>
                        
                        <button type="submit" id="btnSubmit" class="btn btn-birutua btn-lg w-100 fw-bold" disabled style="background-color: var(--biru-tua); color: white;">
                            Booking & Selesaikan Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const lapanganSelect = document.getElementById('id_lapangan');
    const tanggalInput = document.getElementById('tanggal_main');
    const containerJam = document.getElementById('container-jam');
    const inputJadwalTerpilih = document.getElementById('jadwal_terpilih');
    const teksDurasi = document.getElementById('teks_durasi');
    const teksTotal = document.getElementById('teks_total');
    const btnSubmit = document.getElementById('btnSubmit');
    
    let arrayJadwal = []; // Menyimpan id_jadwal yang diklik
    let hargaPerJam = 0;

    // Fungsi memanggil API jika Lapangan & Tanggal sudah diisi
    function fetchJadwal() {
        const lapId = lapanganSelect.value;
        const tgl = tanggalInput.value;
        
        if (lapId && tgl) {
            containerJam.innerHTML = '<p class="text-muted w-100">Sedang memuat jadwal...</p>';
            
            fetch(`api_jadwal.php?tanggal=${tgl}&id_lapangan=${lapId}`)
                .then(response => response.json())
                .then(res => {
                    if(res.status === 'success') {
                        hargaPerJam = parseInt(res.harga_per_jam);
                        containerJam.innerHTML = '';
                        arrayJadwal = []; // Reset pilihan jam sebelumnya
                        updateTotal();
                        
                        if(res.data.length === 0) {
                            containerJam.innerHTML = '<p class="text-danger w-100">Tidak ada jadwal/lapangan tutup pada tanggal ini.</p>';
                            return;
                        }

                        // Buat tombol untuk setiap jam
                        res.data.forEach(item => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            const jamMulai = item.jam_mulai.substring(0,5);
                            const jamSelesai = item.jam_selesai.substring(0,5);
                            btn.innerText = `${jamMulai} - ${jamSelesai}`;
                            
                            if (item.status === 'tersedia') {
                                btn.className = 'btn btn-outline-success m-1 btn-jam';
                                btn.dataset.id = item.id_jadwal;
                                
                                // Efek klik untuk memilih jam (toggle)
                                btn.addEventListener('click', function() {
                                    const jId = this.dataset.id;
                                    if (this.classList.contains('active')) {
                                        this.classList.remove('active');
                                        this.classList.replace('btn-success', 'btn-outline-success');
                                        arrayJadwal = arrayJadwal.filter(id => id !== jId);
                                    } else {
                                        this.classList.add('active');
                                        this.classList.replace('btn-outline-success', 'btn-success');
                                        arrayJadwal.push(jId);
                                    }
                                    updateTotal();
                                });
                            } else {
                                btn.className = 'btn btn-secondary m-1 disabled';
                                btn.innerText += ' (Penuh)';
                            }
                            containerJam.appendChild(btn);
                        });
                    }
                });
        }
    }

    // Fungsi kalkulasi harga sesuai jumlah jam yang dipilih
    function updateTotal() {
        inputJadwalTerpilih.value = arrayJadwal.join(',');
        const durasi = arrayJadwal.length;
        const totalHarga = durasi * hargaPerJam;
        
        teksDurasi.innerText = `${durasi} Jam`;
        teksTotal.innerText = `Rp ${totalHarga.toLocaleString('id-ID')}`;
        
        // Nonaktifkan tombol submit jika belum memilih jam
        btnSubmit.disabled = durasi === 0;
    }

    lapanganSelect.addEventListener('change', fetchJadwal);
    tanggalInput.addEventListener('change', fetchJadwal);
});
</script>

<?php include '../includes/footer.php'; ?>