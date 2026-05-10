<?php
session_start();
// Hanya hapus sesi admin, biarkan sesi user (jika kebetulan login dua-duanya)
unset($_SESSION['admin_logged_in']);
header("Location: ../admin_login.php");
exit();
?>