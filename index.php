<?php 
// Memanggil header
include 'includes/header.php'; 
?>

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/locales-all.global.min.js'></script>

<style>
    .fc { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .fc-col-header-cell-cushion, .fc-daygrid-day-number { color: #0d1b2a; text-decoration: none !important; font-weight: 600; }
    .fc-col-header-cell-cushion:hover { color: #198754; }
    .fc .fc-toolbar-title { font-weight: 800; color: #0d1b2a; font-size: 1.5rem; }
    .fc .fc-button-primary { background-color: #198754; border: none; border-radius: 8px; padding: 0.4rem 1rem; font-weight: 600; text-transform: capitalize; box-shadow: 0 2px 4px rgba(25, 135, 84, 0.2); }
    .fc .fc-button-primary:hover { background-color: #146c43; }
    .fc .fc-button-primary:not(:disabled).fc-button-active { background-color: #0d1b2a !important; box-shadow: none; }
    .fc .fc-day-today { background-color: rgba(25, 135, 84, 0.04) !important; }
    .fc-theme-standard td, .fc-theme-standard th { border-color: #f0f0f0; }
    .fc-timegrid-event { border-radius: 6px; border: none; box-shadow: 0 2px 5px rgba(0,0,0,0.1); cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease; display: flex !important; align-items: center; justify-content: center; text-align: center; }
    .fc-timegrid-event:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.15); opacity: 0.95; }
    .fc-event-title { font-weight: 700; font-size: 0.9rem; padding: 4px; text-align: center; width: 100%; }

    .calendar-wrapper { position: relative; max-height: 380px; overflow: hidden; transition: max-height 0.7s cubic-bezier(0.25, 1, 0.5, 1); padding-bottom: 60px; }
    .calendar-wrapper.expanded { max-height: 850px; }
    .calendar-overlay { position: absolute; bottom: 0; left: 0; width: 100%; height: 140px; background: linear-gradient(to bottom, rgba(255,255,255,0), rgba(255,255,255,1) 80%); z-index: 10; display: flex; align-items: flex-end; justify-content: center; padding-bottom: 15px; transition: all 0.4s ease; pointer-events: none; }
    .calendar-overlay button { pointer-events: auto; }
    .calendar-wrapper.expanded .calendar-overlay { background: transparent; height: 60px; }
</style>

<div class="hero-section">
    <div class="container">
        <h1 class="display-3 fw-bold mb-4 animate-hero">Main Sepak Bola<br><span class="text-hijau">Lebih Mudah & Cepat</span></h1>
        <p class="lead mb-5 mx-auto animate-hero delay-1" style="max-width: 600px;">Fasilitas lapangan sintetik premium dengan pencahayaan LED. Cek ketersediaan jadwal secara real-time dan booking sekarang juga!</p>
        <div class="animate-hero delay-2">
            <?php if(!isset($_SESSION['id_user'])): ?>
                <a href="auth/register.php" class="btn btn-hijau btn-lg px-5 py-3 rounded-pill shadow">Mulai Booking Lapangan</a>
            <?php else: ?>
                <a href="penyewa/index.php" class="btn btn-hijau btn-lg px-5 py-3 rounded-pill shadow">Lihat Jadwal Hari Ini</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container py-5 my-3" id="sectionJadwal" data-aos="fade-up">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-birutua">Cek Jadwal Lapangan</h2>
        <div class="bg-hijau mx-auto mt-2 mb-3" style="height: 4px; width: 60px; border-radius: 2px;"></div>
        <p class="text-muted">Jadwal di bawah ini diupdate secara <em>real-time</em>. Segera amankan slot kosong Anda!</p>
    </div>
    
    <div class="card shadow-lg border-0 rounded-4 p-4 p-md-5">
        <div class="calendar-wrapper" id="calendarWrapper">
            <div id="calendar"></div>
            <div class="calendar-overlay">
                <button type="button" class="btn btn-hijau px-5 py-2 fw-bold rounded-pill shadow" id="btnToggleCalendar">
                    Lihat Semua Jadwal ⬇
                </button>
            </div>
        </div>
        
        <div class="mt-4 text-center d-flex justify-content-center gap-3 flex-wrap">
            <span class="badge" style="background-color: #0d1b2a; padding: 10px 18px; font-size: 0.9rem; border-radius: 20px;">⚽ Dipesan (Lunas)</span>
            <span class="badge" style="background-color: #ffc107; color: black; padding: 10px 18px; font-size: 0.9rem; border-radius: 20px;">🔒 Menunggu Pembayaran</span>
        </div>
    </div>
</div>

<div class="container py-5 my-4 overflow-hidden">
    <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="fw-bold text-birutua">Kenapa Memilih Kami?</h2>
        <div class="bg-hijau mx-auto mt-2" style="height: 4px; width: 60px; border-radius: 2px;"></div>
    </div>
    
    <div class="row g-4 text-center">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 shadow-sm border-0 py-4">
                <div class="card-body">
                    <h1 class="display-4 mb-3">🏟️</h1>
                    <h5 class="card-title fw-bold text-birutua">Rumput Sintetis FIFA</h5>
                    <p class="card-text text-muted">Kualitas rumput terbaik yang aman dan nyaman untuk bermanuver.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="250">
            <div class="card h-100 shadow-sm border-0 py-4">
                <div class="card-body">
                    <h1 class="display-4 mb-3">⏱️</h1>
                    <h5 class="card-title fw-bold text-birutua">Booking 24 Jam</h5>
                    <p class="card-text text-muted">Sistem otomatis memungkinkan kamu memesan lapangan kapan saja dari mana saja.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
            <div class="card h-100 shadow-sm border-0 py-4">
                <div class="card-body">
                    <h1 class="display-4 mb-3">🚿</h1>
                    <h5 class="card-title fw-bold text-birutua">Fasilitas Lengkap</h5>
                    <p class="card-text text-muted">Ruang ganti bersih, shower air hangat, mushola, dan area parkir luas.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="news-section mt-3" id="sectionBerita">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h1 class="fw-bold text-white mb-2" style="font-size: 3rem; text-transform: uppercase; letter-spacing: 2px;">WHAT'S NEW</h1>
            <p class="text-white fw-medium" style="font-size: 1.1rem; opacity: 0.9;">Berita terbaru dan update dari Green Mini Soccer</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <a href="berita_detail.php?id=1" class="text-decoration-none">
                    <div class="card news-card h-100">
                        <div class="news-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1518605368461-1e1e38ce7139?q=80&w=600&auto=format&fit=crop" alt="Promo">
                            <span class="news-badge badge-promo">PROMO</span>
                        </div>
                        <div class="card-body p-4">
                            <div class="news-date">15 Februari 2026</div>
                            <h4 class="news-title">Grand Opening Promo!</h4>
                            <p class="news-text mb-0">Dapatkan diskon 30% untuk booking pertama Anda! Gunakan kode GRAND30 saat melakukan pemesanan.</p>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="250">
                <a href="berita_detail.php?id=2" class="text-decoration-none">
                    <div class="card news-card h-100">
                        <div class="news-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1579952363873-27f3bade9f55?q=80&w=600&auto=format&fit=crop" alt="Update">
                            <span class="news-badge badge-update">UPDATE</span>
                        </div>
                        <div class="card-body p-4">
                            <div class="news-date">12 Februari 2026</div>
                            <h4 class="news-title">Jadwal Baru Tersedia</h4>
                            <p class="news-text mb-0">Kami kini buka hingga pukul 23:00! Lebih banyak waktu untuk bermain sepak bola bersama tim favorit Anda.</p>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <a href="berita_detail.php?id=3" class="text-decoration-none">
                    <div class="card news-card h-100">
                        <div class="news-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1511886929837-354d827aae26?q=80&w=600&auto=format&fit=crop" alt="Event">
                            <span class="news-badge badge-event">EVENT</span>
                        </div>
                        <div class="card-body p-4">
                            <div class="news-date">10 Februari 2026</div>
                            <h4 class="news-title">Turnamen Futsal Bulanan</h4>
                            <p class="news-text mb-0">Daftarkan tim Anda untuk turnamen mini soccer bulanan kami! Hadiah jutaan rupiah menanti sang juara.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="500">
            <button class="btn btn-load-more shadow">LOAD MORE</button>
        </div>
    </div>
</div>

<div class="contact-section" id="sectionContact">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h1 class="fw-bold text-white mb-2" style="font-size: 3rem; text-transform: uppercase; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">OUR CONTACT</h1>
            <p class="text-white fw-medium" style="font-size: 1.1rem; opacity: 0.9;">Hubungi kami untuk informasi lebih lanjut.<br>Tim kami siap membantu Anda!</p>
        </div>

        <div class="glass-container p-4 p-lg-5" data-aos="zoom-in" data-aos-delay="150">
            <div class="row g-4 align-items-stretch">
                
                <div class="col-lg-5 d-flex flex-column justify-content-between">
                    
                    <div class="info-box-wrapper">
                        <div class="info-title">Alamat</div>
                        <div class="info-box">
                            <span>📍</span>
                            <span>Ngijo, Kecamatan Gunungpati<br>Kota Semarang, Jawa Tengah 50228</span>
                        </div>
                    </div>

                    <div class="info-box-wrapper">
                        <div class="info-title">Social Media</div>
                        <a href="https://www.instagram.com/greenminisoccer?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="info-box text-decoration-none text-white d-flex align-items-center gap-3">
                            <img src="Assets/images/ig-logo.jpg" alt="Instagram" style="width: 25px; height: 25px; border-radius: 6px; object-fit: cover;">
                            <span>@greenminisoccer</span>
                        </a>
                    </div>

                    <div class="info-box-wrapper">
                        <div class="info-title">Telepon</div>
                        <a href="https://wa.me/6281227950651" target="_blank" class="info-box text-decoration-none text-white d-flex align-items-center gap-3">
                            <img src="Assets/images/wa-logo.png" alt="WhatsApp" style="width: 25px; height: 25px; object-fit: contain;">
                            <span>+62 812-2795-0651</span>
                        </a>
                    </div>

                    <div class="info-box-wrapper mb-0">
                        <div class="info-title">Jam Operasional</div>
                        <div class="info-box">
                            <span><strong>Senin - Minggu:</strong> 06:00 - 23:00</span>
                        </div>
                    </div>

                </div>

                <div class="col-lg-7">
                    <div class="map-wrapper">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3552.139996841808!2d110.37814747499806!3d-7.076677692926133!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7089007517809b%3A0x421fce06070c6ddb!2sGreen%20Mini%20Soccer!5e1!3m2!1sen!2sid!4v1780395594713!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek', 
        locale: 'id', 
        firstDay: 1,  
        headerToolbar: { left: 'prev,next today', center: 'title', right: '' },
        slotMinTime: '06:00:00', slotMaxTime: '24:00:00', 
        allDaySlot: false, height: 680, expandRows: true, displayEventTime: false, 
        slotLabelFormat: { hour: '2-digit', minute: '2-digit', omitZeroMinute: false, meridiem: false, hour12: false },
        events: 'api_jadwal_publik.php', 
        eventClick: function(info) {
            alert('Jadwal ini telah dibooking oleh: ' + info.event.title + '\nSilakan cari jam lain yang masih kosong!');
        }
    });
    calendar.render();

    const btnToggle = document.getElementById('btnToggleCalendar');
    const wrapper = document.getElementById('calendarWrapper');
    const sectionJadwal = document.getElementById('sectionJadwal');
    btnToggle.addEventListener('click', function() {
        if (wrapper.classList.contains('expanded')) {
            wrapper.classList.remove('expanded');
            this.innerHTML = 'Lihat Semua Jadwal ⬇';
            sectionJadwal.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            wrapper.classList.add('expanded');
            this.innerHTML = 'Sembunyikan Jadwal ⬆';
        }
    });
});
</script>

<?php 
// Memanggil footer
include 'includes/footer.php'; 
?>