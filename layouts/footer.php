<?php
/**
 * FOOTER TEMPLATE
 * File ini menutup tag container layout, merender teks hak cipta,
 * serta memanggil script JavaScript eksternal.
 */
?>
    </main> <!-- Menutup tag <main class="content-body"> di topbar.php -->

    <!-- Hak Cipta Footer -->
    <footer class="footer">
        <div>
            &copy; <?= date(
                "Y",
            ) ?> Latihan Basis Data. Dibuat untuk Siswa Semester 2.
        </div>
    </footer>

</div> <!-- Menutup tag <div class="main-content"> di topbar.php -->
</div> <!-- Menutup tag <div class="wrapper"> di header.php -->

<!-- Pemanggilan File JavaScript Interaktivitas -->
<script src="../assets/js/main.js"></script>
</body>
</html>
