<?php 
// Memanggil header (Sesuaikan path jika posisinya di dalam folder penyewa/)
include '../includes/header.php'; 

// CATATAN: Ini adalah contoh variabel, pastikan disesuaikan dengan data dari database-mu
$id_booking = 12345; 
$total_tagihan = 700000; 
?>

<!-- Tambahkan library Animate.css untuk efek muncul yang mulus -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="container py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-4 p-4 p-md-5 text-center">
                
                <h5 class="text-muted fw-semibold mb-2">Total Tagihan</h5>
                <h1 class="text-hijau fw-bold mb-4" style="font-size: 2.8rem;">
                    Rp <?= number_format($total_tagihan, 0, ',', '.') ?>
                </h1>
                
                <hr class="mb-4">
                
                <h5 class="fw-bold text-birutua mb-3">Scan QRIS Berikut</h5>
                
                <!-- GAMBAR QRIS STATIS -->
                <div class="qris-wrapper mb-3 p-3 border rounded-4 shadow-sm d-inline-block" style="background-color: #f8f9fa;">
                    <img src="../Assets/images/qris-mahendra.jpeg" alt="QRIS Mahendra" class="img-fluid rounded-3" style="max-width: 250px;">
                </div>
                
                <p class="text-muted small mb-4 px-3">
                    Buka aplikasi M-Banking atau E-Wallet kamu (Gopay, OVO, Dana), lalu scan kode QR di atas.
                </p>
                
                <!-- FORM PEMBAYARAN & UPLOAD -->
                <!-- Pastikan action mengarah ke file proses upload milikmu -->
                <form action="proses_upload_bukti.php" method="POST" enctype="multipart/form-data">
                    
                    <!-- Input tersembunyi untuk membawa ID Booking ke proses selanjutnya -->
                    <input type="hidden" name="id_booking" value="<?= $id_booking ?>">
                    
                    <!-- TOMBOL AWAL (SAYA SUDAH BAYAR) -->
                    <div id="btnSudahBayarContainer">
                        <button type="button" class="btn btn-hijau btn-lg w-100 rounded-pill shadow fw-bold" onclick="tampilkanUpload()">
                            Saya Sudah Bayar
                        </button>
                    </div>
                    
                    <!-- AREA UPLOAD (AWALNYA DISEMBUNYIKAN) -->
                    <div id="uploadFormContainer" style="display: none;" class="mt-4 text-start animate__animated animate__fadeInUp">
                        <div class="p-3 border rounded-3 bg-light mb-3">
                            <label for="bukti_bayar" class="form-label fw-bold text-birutua mb-2">📸 Upload Bukti Pembayaran</label>
                            <input class="form-control" type="file" id="bukti_bayar" name="bukti_bayar" accept="image/png, image/jpeg, image/jpg" required>
                            <div class="form-text text-muted mt-2" style="font-size: 0.8rem;">
                                Pastikan foto struk / screenshot bukti transfer terlihat jelas agar admin dapat memverifikasinya. Maks ukuran file: 2MB.
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow fw-bold d-flex justify-content-center align-items-center gap-2">
                            <span>Kirim Bukti Pembayaran</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-send-fill" viewBox="0 0 16 16">
                                <path d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 3.178 4.995.002.002.26.41a.5.5 0 0 0 .886-.083l6-15Zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471-.47 1.178Z"/>
                            </svg>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT UNTUK MEMUNCULKAN FORM UPLOAD -->
<script>
function tampilkanUpload() {
    // Sembunyikan tombol "Saya Sudah Bayar"
    document.getElementById('btnSudahBayarContainer').style.display = 'none';
    
    // Tampilkan area upload file
    document.getElementById('uploadFormContainer').style.display = 'block';
}
</script>

<?php 
// Memanggil footer
include '../includes/footer.php'; 
?>