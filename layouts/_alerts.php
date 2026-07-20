<?php if (isset($_SESSION["success"])): ?>
    <div class="alert alert-success" style="margin-bottom:20px;">
        <i class="fa-solid fa-circle-check"></i> <?= $_SESSION["success"] ?>
    </div>
<?php unset($_SESSION["success"]);endif; ?>
<?php if (isset($_SESSION["error"])): ?>
    <div class="alert alert-danger" style="margin-bottom:20px;">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= $_SESSION["error"] ?>
    </div>
<?php unset($_SESSION["error"]);endif; ?>
