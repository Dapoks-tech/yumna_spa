<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("Location: login.php");
    exit();
}

// Menangkap data teks biasa
$kode = $_POST['kode_pasien'];
$nama = $_POST['nama'];
$ttl = $_POST['tempat_tanggal_lahir'];
$umur = $_POST['umur'];
$alamat = $_POST['alamat'];
$ortu = $_POST['nama_orang_tua'];
$hp = $_POST['no_hp'];
$terapi = $_POST['terapi'];
$alergi = $_POST['alergi_minyak'];
$terapis = $_POST['terapis'];
$pembayaran = $_POST['pembayaran_cash'];

// PROSES UPLOAD GAMBAR
$nama_file_baru = ""; 

// Cek apakah ada file yang diupload (tidak kosong)
if($_FILES['bukti_bayar']['name'] != "") {
    $nama_file_asli = $_FILES['bukti_bayar']['name'];
    $tmp_file = $_FILES['bukti_bayar']['tmp_name'];
    
    // Ganti nama file dengan tambahan angka waktu agar tidak ada nama file yang kembar
    $nama_file_baru = time() . '_' . $nama_file_asli; 
    
    // Pindahkan file dari tempat sementara ke folder "uploads"
    move_uploaded_file($tmp_file, "uploads/" . $nama_file_baru);
}

// Perintah untuk memasukkan ke database (termasuk variabel $nama_file_baru)
$query = "INSERT INTO pasien (kode_pasien, nama, tempat_tanggal_lahir, umur, alamat, nama_orang_tua, no_hp, terapi, alergi_minyak, terapis, pembayaran_cash, bukti_bayar) 
          VALUES ('$kode', '$nama', '$ttl', '$umur', '$alamat', '$ortu', '$hp', '$terapi', '$alergi', '$terapis', '$pembayaran', '$nama_file_baru')";

$simpan = mysqli_query($koneksi, $query);

if($simpan) {
    echo "<script>
            alert('Data pasien dan foto berhasil disimpan!');
            window.location.href='pasien.php';
          </script>";
} else {
    echo "Gagal menyimpan data! Error database: " . mysqli_error($koneksi);
    echo "<br><br><a href='pasien.php'>Kembali ke Form</a>";
}
?>