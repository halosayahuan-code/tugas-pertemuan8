
<?php
// Memeriksa apakah pengguna sudah login
if (!isset($_COOKIE['username'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Selamat Datang, <?php echo $_COOKIE['username']; ?>!</h2>

    <p>
        Anda telah login sebanyak:
        <b><?php echo $_COOKIE['jumlah_login']; ?></b> kali.
    </p>

    <a href="logout.php">Logout</a>
</body>
</html>
