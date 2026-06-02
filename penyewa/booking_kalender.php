<?php
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'penyewa') {
    header("Location: ../auth/login.php");
    exit;
}
require_once '../config/database.php';
$id_user = $_SESSION['id_user'];

// Tarik data profil penyewa untuk di-autofill ke form
$stmt_user = $conn->prepare("SELECT nama, no_hp FROM users WHERE id_user = ?");
$stmt_user->execute([$id_user]);
$user_data = $stmt_user->fetch();

// PROSES SUBMIT BOOKING
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['jadwal_terpilih'])) {
    $tanggal_main = $_POST['tanggal_main'];
    $jadwal_terpilih = explode(',', $_POST['jadwal_terpilih']);
    $metode = $_POST['metode_pembayaran'];
    
    // Ambil data inputan user
    $nama_pembooking = htmlspecialchars($_POST['nama_pembooking']);
    $no_hp_pembooking = htmlspecialchars($_POST['no_hp_pembooking']);
    $catatan_opsional = htmlspecialchars($_POST['catatan'] ?? '');
    
    // Gabungkan Nama dan No HP ke dalam kolom catatan agar admin bisa melihatnya
    $catatan_final = "Pembooking: $nama_pembooking | WA: $no_hp_pembooking";
    if (!empty($catatan_opsional)) {
        $catatan_final .= " | Catatan: $catatan_opsional";
    }
    
    try {
        $conn->beginTransaction();
        $base_kode = "BK-" . time();
        $counter = 1;

        foreach ($jadwal_terpilih as $j_id) {
            // 1. Dapatkan id_jadwal yang valid (Buat baru jika belum ada di database)
            if (strpos($j_id, 'NEW_') === 0) {
                $jam_mulai = str_replace('NEW_', '', $j_id);
                $jam = (int) substr($jam_mulai, 0, 2);
                $jam_selesai = sprintf("%02d:00:00", $jam + 1);
                
                $stmt_jadwal = $conn->prepare("INSERT INTO jadwal (id_lapangan, tanggal, jam_mulai, jam_selesai, status) VALUES (1, ?, ?, ?, 'dibooking')");
                $stmt_jadwal->execute([$tanggal_main, $jam_mulai, $jam_selesai]);
                $real_id_jadwal = $conn->lastInsertId();
            } else {
                $real_id_jadwal = $j_id;
                $conn->prepare("UPDATE jadwal SET status = 'dibooking' WHERE id_jadwal = ?")->execute([$real_id_jadwal]);
                
                // Ambil jam_mulai untuk kalkulasi harga
                $stmt_get_jam = $conn->prepare("SELECT jam_mulai FROM jadwal WHERE id_jadwal = ?");
                $stmt_get_jam->execute([$real_id_jadwal]);
                $jam_mulai = $stmt_get_jam->fetchColumn();
                $jam = (int) substr($jam_mulai, 0, 2);
            }

            // 2. Tentukan Harga per jam (06-16 = 250k, 16-24 = 350k)
            $harga_per_jam = ($jam >= 6 && $jam < 16) ? 250000 : 350000;
            $kode_booking_unik = $base_kode . "-" . $counter; 

            // 3. Insert ke tabel booking dengan catatan gabungan
            $stmt_book = $conn->prepare("INSERT INTO booking (kode_booking, id_user, id_lapangan, id_jadwal, durasi_jam, total_harga, total_bayar, status_booking, catatan) 
                                         VALUES (?, ?, 1, ?, 1, ?, ?, 'menunggu_pembayaran', ?)");
            $stmt_book->execute([$kode_booking_unik, $id_user, $real_id_jadwal, $harga_per_jam, $harga_per_jam, $catatan_final]);
            
            $counter++;
        }

        $conn->commit();
        // Arahkan ke halaman pembayaran dengan kode base
        header("Location: pembayaran.php?kode=$base_kode&metode=$metode");
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        $pesan = "<div class='alert alert-danger'>Terjadi kesalahan: " . $e->getMessage() . "</div>";
    }
}
include '../includes/header.php';
?>

<div class="container py-5">
    <h2 class="fw-bold text-birutua mb-4 animate-on-scroll">Pilih Jadwal Bermain</h2>
    <?php if(isset($pesan)) echo $pesan; ?>
    
    <form action="" method="POST" id="formBooking">
        <div class="row g-4">
            <div class="col-lg-7 animate-on-scroll">
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Tanggal</label>
                            <input type="date" name="tanggal_main" id="tanggal_main" class="form-control form-control-lg" min="<?= date('Y-m-d') ?>" required>
                        </div>
                        <label class="form-label fw-bold">Pilih Jam (06.00 - 16.00 : 250k | 16.00 - 24.00 : 350k)</label>
                        <div id="container-jam" class="d-flex flex-wrap gap-2 p-3 bg-light rounded border border-dashed justify-content-center">
                            <p class="text-muted w-100 text-center">Pilih tanggal terlebih dahulu.</p>
                        </div>
                        <input type="hidden" name="jadwal_terpilih" id="jadwal_terpilih" required>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 animate-on-scroll">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-hijau text-white py-3 rounded-top-4">
                        <h5 class="mb-0 fw-bold">Detail Data & Booking</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Pembooking <span class="text-danger">*</span></label>
                            <input type="text" name="nama_pembooking" id="nama_pembooking" class="form-control" value="<?= htmlspecialchars($user_data['nama']) ?>" required placeholder="Masukkan Nama Lengkap">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">No. Telepon / WA <span class="text-danger">*</span></label>
                            <input type="text" name="no_hp_pembooking" id="no_hp_pembooking" class="form-control" value="<?= htmlspecialchars($user_data['no_hp']) ?>" required placeholder="Contoh: 08123456789">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Cth: Atas nama tim Galacticos"></textarea>
                        </div>

                        <hr>

                        <div class="alert alert-info rounded-3">
                            <div class="d-flex justify-content-between mb-2"><span>Durasi:</span><strong id="teks_durasi">0 Jam</strong></div>
                            <div class="d-flex justify-content-between"><span>Total Tagihan:</span><strong class="fs-4 text-success" id="teks_total">Rp 0</strong></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="metode_pembayaran" class="form-select form-select-lg" required disabled>
                                <option value="" selected disabled>-- Lengkapi data di atas --</option>
                                <option value="qris">Scan QRIS (Otomatis & Cepat)</option>
                                <option value="bca">Transfer Bank BCA</option>
                            </select>
                        </div>
                        <button type="submit" id="btnSubmit" class="btn btn-birutua btn-lg w-100 fw-bold text-white shadow-sm" disabled style="background-color: var(--biru-tua); transition: 0.3s;">
                            Lanjutkan Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tanggalInput = document.getElementById('tanggal_main');
    const containerJam = document.getElementById('container-jam');
    const inputJadwal = document.getElementById('jadwal_terpilih');
    
    const namaInput = document.getElementById('nama_pembooking');
    const noHpInput = document.getElementById('no_hp_pembooking');
    const metodeSelect = document.getElementById('metode_pembayaran');
    
    const teksDurasi = document.getElementById('teks_durasi');
    const teksTotal = document.getElementById('teks_total');
    const btnSubmit = document.getElementById('btnSubmit');
    
    let arrayPilihan = []; 
    let totalHarga = 0;

    // Fungsi Validasi Input (Hanya membuka kunci pembayaran jika semua syarat terpenuhi)
    function validasiForm() {
        const namaTerisi = namaInput.value.trim() !== '';
        const noHpTerisi = noHpInput.value.trim() !== '';
        const jadwalTerpilih = arrayPilihan.length > 0;

        if (namaTerisi && noHpTerisi && jadwalTerpilih) {
            metodeSelect.disabled = false;
            // Hapus opsi "Lengkapi Data" jika sudah terbuka
            if(metodeSelect.options[0].value === "") {
                metodeSelect.remove(0); 
            }
            btnSubmit.disabled = false;
        } else {
            metodeSelect.disabled = true;
            btnSubmit.disabled = true;
        }
    }

    // Pantau setiap ketikan di form Nama dan No HP
    namaInput.addEventListener('input', validasiForm);
    noHpInput.addEventListener('input', validasiForm);

    tanggalInput.addEventListener('change', function() {
        if(this.value) {
            containerJam.innerHTML = '<p class="text-muted w-100 text-center">Memuat jadwal...</p>';
            fetch(`api_jadwal.php?tanggal=${this.value}`)
                .then(res => res.json())
                .then(res => {
                    containerJam.innerHTML = ''; arrayPilihan = []; totalHarga = 0; hitungTotal();
                    
                    res.data.forEach(item => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.innerHTML = `<strong>${item.jam_mulai} - ${item.jam_selesai}</strong><br><small>Rp ${item.harga.toLocaleString('id-ID')}</small>`;
                        
                        if (item.status === 'tersedia') {
                            btn.className = item.harga === 250000 ? 'btn btn-outline-success m-1' : 'btn btn-outline-dark m-1';
                            
                            btn.addEventListener('click', function() {
                                if (this.classList.contains('active')) {
                                    // SAAT DIBATALKAN:
                                    this.classList.remove('active', 'text-white');
                                    // Hapus inline background color agar kembali menjadi putih (outline)
                                    this.style.backgroundColor = ''; 
                                    
                                    arrayPilihan = arrayPilihan.filter(i => i !== item.id_jadwal);
                                    totalHarga -= item.harga;
                                } else {
                                    // SAAT DIPILIH:
                                    this.classList.add('active', 'text-white');
                                    if(item.harga === 250000) {
                                        this.style.backgroundColor = '#198754'; // Hijau
                                    } else {
                                        this.style.backgroundColor = '#212529'; // Hitam
                                    }
                                    
                                    arrayPilihan.push(item.id_jadwal);
                                    totalHarga += item.harga;
                                }
                                hitungTotal();
                                validasiForm(); // Panggil validasi setiap kali jam di-klik
                            });
                        } else {
                            btn.className = 'btn btn-secondary m-1 disabled opacity-50';
                            btn.innerHTML += '<br><small>(Dipesan)</small>';
                        }
                        containerJam.appendChild(btn);
                    });
                });
        }
    });

    function hitungTotal() {
        inputJadwal.value = arrayPilihan.join(',');
        teksDurasi.innerText = `${arrayPilihan.length} Jam`;
        teksTotal.innerText = `Rp ${totalHarga.toLocaleString('id-ID')}`;
    }
    
    // Jalankan validasi sekali saat halaman dimuat (jika auto-fill sudah terisi)
    validasiForm();
});
</script>

<?php include '../includes/footer.php'; ?>