document.addEventListener("DOMContentLoaded", function() {
    // 1. Menutup alert secara otomatis setelah 4 detik
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => {
                if(alert.parentNode) {
                    try {
                        let bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    } catch(e) {
                        alert.remove(); // Fallback jika bootstrap belum termuat sempurna
                    }
                }
            }, 500); 
        });
    }, 4000);

    // 2. Animasi Scroll (Fade In Up)
    // Targetkan elemen spesifik DAN semua elemen yang sudah diberi class animate-on-scroll
    const elementsToAnimate = document.querySelectorAll('.card, .hero-section h1, .hero-section p, .btn, .animate-on-scroll');
    
    // Pastikan semua elemen target memiliki class dasar animasi
    elementsToAnimate.forEach((el) => {
        if (!el.classList.contains('animate-on-scroll')) {
            el.classList.add('animate-on-scroll');
        }
    });

    const scrollElements = document.querySelectorAll('.animate-on-scroll');

    const elementInView = (el, dividend = 1) => {
        const elementTop = el.getBoundingClientRect().top;
        return (elementTop <= (window.innerHeight || document.documentElement.clientHeight) / dividend);
    };

    const displayScrollElement = (element) => {
        element.classList.add('is-visible');
    };

    const handleScrollAnimation = () => {
        scrollElements.forEach((el) => {
            if (elementInView(el, 1.15)) {
                displayScrollElement(el);
            }
        });
    };

    // Jalankan animasi untuk elemen yang sudah terlihat saat halaman pertama kali dimuat
    setTimeout(() => {
        handleScrollAnimation();
    }, 100); // Beri jeda 100ms agar DOM selesai me-render

    // Jalankan setiap kali layar di-scroll
    window.addEventListener('scroll', () => {
        handleScrollAnimation();
    });
});