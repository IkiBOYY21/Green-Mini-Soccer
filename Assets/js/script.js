document.addEventListener("DOMContentLoaded", function() {
    // Menutup alert secara otomatis setelah 4 detik
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            // Gunakan fitur bawaan bootstrap untuk menutup alert
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 4000);
});