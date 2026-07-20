<?php
/**
 * HALAMAN PROFIL & RESET PASSWORD
 * Menampilkan data profil user yang sedang login dan menyediakan form
 * untuk mereset password secara aman ke database.
 */

// 1. Definisikan Judul Halaman sebelum include header
$page_title = "Profil & Reset Password";

// 2. Hubungkan ke database & include layout header
require_once 'koneksi.php';
require_once 'layouts/header.php';
require_once 'layouts/sidebar.php';
require_once 'layouts/topbar.php';

// 3. Proses Ganti Password (jika form dikirim)
$message_error = '';
$message_success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_password'])) {
    if (!verify_csrf()) $message_error = "Invalid request";

    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_baru = $_POST['konfirmasi_baru'];
    $user_id = $_SESSION['user_id'];

    // Cek jika field kosong
    if (empty($password_lama) || empty($password_baru) || empty($konfirmasi_baru)) {
        $message_error = "Semua kolom form harus diisi!";
    } 
    // Cek apakah password baru dan konfirmasi cocok
    elseif ($password_baru !== $konfirmasi_baru) {
        $message_error = "Konfirmasi password baru tidak cocok!";
    } 
    // Cek panjang minimal password baru demi keamanan dasar
    elseif (strlen($password_baru) < 6) {
        $message_error = "Password baru harus minimal 6 karakter!";
    } 
    else {
        // Ambil password lama di database untuk dicocokkan terlebih dahulu
        $query = "SELECT password FROM users WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if ($user = mysqli_fetch_assoc($result)) {
                // Verifikasi password lama
                if (password_verify($password_lama, $user['password'])) {
                    
                    // Hash password baru sebelum disimpan ke database
                    $password_baru_hash = password_hash($password_baru, PASSWORD_DEFAULT);
                    
                    // Update password di database
                    $update_query = "UPDATE users SET password = ? WHERE id = ?";
                    $update_stmt = mysqli_prepare($koneksi, $update_query);
                    
                    if ($update_stmt) {
                        mysqli_stmt_bind_param($update_stmt, "si", $password_baru_hash, $user_id);
                        mysqli_stmt_execute($update_stmt);
                        
                        $message_success = "Password Anda berhasil diperbarui!";
                        mysqli_stmt_close($update_stmt);
                    } else {
                        $message_error = "Gagal memperbarui database. Silakan coba lagi.";
                    }
                    
                } else {
                    $message_error = "Password lama yang Anda masukkan salah!";
                }
            }
            mysqli_stmt_close($stmt);
        } else {
            $message_error = "Terjadi kesalahan sistem, silakan coba lagi.";
        }
    }
}
?>

<div class="profile-container">
    
    <div class="card">
        <h3 class="card-title"><i class="fa-solid fa-id-card"></i>Detail Informasi Pengguna</h3>
        
        <div class="profile-avatar-section">
            <div class="avatar profile-avatar">
                <?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
            </div>
            <h4 class="profile-name"><?= htmlspecialchars($_SESSION['nama']); ?></h4>
            <span class="profile-role-badge"><?= htmlspecialchars($_SESSION['role']); ?></span>
        </div>

        <table class="profile-table">
            <tr>
                <td>Username:</td>
                <td>@<?= htmlspecialchars($_SESSION['username']); ?></td>
            </tr>
            <tr>
                <td>Email Terdaftar:</td>
                <td><?= htmlspecialchars($_SESSION['email']); ?></td>
            </tr>
            <tr>
                <td>Status Akun:</td>
                <td class="status-active"><i class="fa-solid fa-circle-check"></i>Aktif</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h3 class="card-title"><i class="fa-solid fa-key"></i>Reset Password Akun</h3>
        
        <?php if ($message_error) : ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span><?= htmlspecialchars($message_error); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($message_success) : ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span><?= htmlspecialchars($message_success); ?></span>
            </div>
        <?php endif; ?>

        <!-- Form Reset Password -->
        <form action="" method="POST">
            
            <div class="form-group">
                <label for="password_lama" class="form-label">Password Lama</label>
                <input type="password" name="password_lama" id="password_lama" class="form-control" placeholder="Masukkan password lama..." required>
            </div>

            <div class="form-group">
                <label for="password_baru" class="form-label">Password Baru (Min 6 Karakter)</label>
                <input type="password" name="password_baru" id="password_baru" class="form-control" placeholder="Masukkan password baru..." required>
            </div>

            <div class="form-group">
                <label for="konfirmasi_baru" class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi_baru" id="konfirmasi_baru" class="form-control" placeholder="Ulangi password baru..." required>
            </div>

            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <button type="submit" name="reset_password" class="btn btn-primary profile-submit">
                <i class="fa-solid fa-lock-open"></i> Perbarui Password
            </button>
        </form>
    </div>

</div>

<?php require_once 'layouts/footer.php'; ?>
