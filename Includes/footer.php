</main>
<footer class="navbar-custom text-white text-center py-4 mt-auto">
    <div class="container">
        <div class="row">
            <div class="col-md-6 text-md-start mb-3 mb-md-0">
                <h5 class="text-hijau fw-bold">Green Mini Soccer</h5>
                <p class="mb-0 text-white-50">Sistem Booking Lapangan Cepat & Terpercaya.</p>
            </div>
            <div class="col-md-6 text-md-end align-self-center">
                <p class="mb-0">&copy; <?= date('Y') ?> Green Mini Soccer. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Inisialisasi efek animasi scroll
    AOS.init({
        duration: 800,     // Durasi animasi (dalam ms)
        once: true,        // Animasi hanya berjalan satu kali saat pertama kali discroll
        offset: 100,       // Jarak dari bawah layar sebelum animasi dimulai
        easing: 'ease-in-out'
    });
</script>

<script src="<?= $base_url ?>/Assets/js/script.js"></script>
</body>
</html>