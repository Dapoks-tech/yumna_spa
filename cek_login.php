<?php
session_start();

if(isset($_POST['username']) && isset($_POST['password'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // -----------------------------------------------------
    // AKUN 1: RESEPSIONIS (Hanya untuk input pasien)
    // -----------------------------------------------------
    if($user == "resepsionis" && $pass == "1234") {
        $_SESSION['status'] = "login";
        $_SESSION['username'] = "Resepsionis";
        $_SESSION['role'] = "resepsionis"; // Ini "KTP" jabatannya
        header("Location: pasien.php");
        exit();
    } 
    // -----------------------------------------------------
    // AKUN 2: KEUANGAN (Bisa akses laporan keuangan)
    // -----------------------------------------------------
    else if($user == "keuangan" && $pass == "080208") {
        $_SESSION['status'] = "login";
        $_SESSION['username'] = "Bagian Keuangan";
        $_SESSION['role'] = "bos"; // Ini "KTP" jabatannya
        header("Location: pasien.php");
        exit();
    } 
    // Jika username atau password salah
    else {
        echo "<script>alert('Login Gagal! Username atau password salah.'); window.location='login.php';</script>";
    }
} else {
    header("Location: login.php");
}
?>