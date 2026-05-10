<?php
session_start();
session_destroy();
// Hapus cookie auto-login
setcookie('auto_login_id', '', time() - 3600, "/");
header("Location: index.php");
exit();
?>