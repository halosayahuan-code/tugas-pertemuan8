
<?php
// Memeriksa username dan password
if ($_POST['username'] == "admin" &&
    $_POST['password'] == "12345") {

    // Mengambil jumlah login dari cookie
    if (isset($_COOKIE['jumlah_login'])) {
        $jumlah = $_COOKIE['jumlah_login'];
    } else {
        $jumlah = 0;
    }

    // Menambah jumlah login
    $jumlah++;

    // Menyimpan jumlah login ke cookie selama 1 hari
    setcookie("jumlah_login", $jumlah, time() + 86400, "/");

    // Menyimpan username ke cookie
    setcookie("username", "admin", time() + 86400, "/");

    // Pindah ke halaman dashboard
    header("Location: dashboard.php");
    exit;

} else {
    echo "Username atau password salah!";
    echo "<br><a href='index.php'>Kembali</a>";
}
?>
