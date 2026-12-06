
<?php
// Menghapus cookie username
setcookie("username", "", time() - 3600, "/");

// Mengarahkan kembali ke halaman login
header("Location: index.php");
exit;
?>
