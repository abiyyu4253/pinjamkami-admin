<?php
// auth_check.php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Kalau belum login, arahkan ke login.php
if (empty($_SESSION['auth']['id'])) {
  // Jika login.php ada di root proyek:
  
  // Jika login.php di subfolder, sesuaikan, mis.:
  // header('Location: /siupk/login.php'); exit;
  // atau: header('Location: ../login.php'); exit;
}
