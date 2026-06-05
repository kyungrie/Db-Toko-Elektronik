/**
 * MAIN INTERACTIVITY SCRIPT
 * File JavaScript utama untuk mengatur interaksi UI seperti Toggle Sidebar,
 * Dropdown Profil, dan Auto-hide Alert.
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ==========================================
    // 1. TOGGLE SIDEBAR
    // ==========================================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            
            // Cek jika ukuran layar adalah mobile
            if (window.innerWidth <= 768) {
                // Di mobile, kita toggle class 'open'
                sidebar.classList.toggle('open');
                sidebar.classList.remove('collapsed');
            } else {
                // Di desktop, kita toggle class 'collapsed'
                sidebar.classList.toggle('collapsed');
                sidebar.classList.remove('open');
            }
        });
    }

    // Klik di luar sidebar di mobile akan menutup sidebar
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('open')) {
            if (!sidebar.contains(e.target) && e.target !== sidebarToggle && !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        }
    });

    // ==========================================
    // 2. PROFILE DROPDOWN MENU
    // ==========================================
    const profileTrigger = document.getElementById('profileTrigger');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileTrigger && profileDropdown) {
        profileTrigger.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        // Klik di mana saja di luar dropdown untuk menutupnya
        document.addEventListener('click', function(e) {
            if (!profileDropdown.contains(e.target) && !profileTrigger.contains(e.target)) {
                profileDropdown.classList.remove('show');
            }
        });
    }

    // ==========================================
    // 3. AUTO HIDE ALERT (MICRO-ANIMATION)
    // ==========================================
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        // Tampilkan selama 4 detik, lalu sembunyikan perlahan
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            
            // Hapus elemen dari DOM setelah animasi transisi selesai
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 4000);
    });
});

// ==========================================
// 4. PENGATURAN TEMA (TEMA SWITCHER)
// ==========================================
window.setTheme = function(themeName) {
    // Daftar semua kelas tema yang tersedia
    const themeClasses = ['theme-blue', 'theme-green', 'theme-purple'];
    
    // Bersihkan kelas tema sebelumnya pada elemen <html>
    themeClasses.forEach(function(cls) {
        document.documentElement.classList.remove(cls);
    });
    
    // Terapkan kelas tema yang dipilih
    document.documentElement.classList.add('theme-' + themeName);
    
    // Simpan preferensi tema ke localStorage agar tetap aktif saat reload halaman
    localStorage.setItem('theme', themeName);
};
