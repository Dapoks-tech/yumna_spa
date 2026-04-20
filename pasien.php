<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Data Pasien - Yumna Baby Spa</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input[type="text"], textarea, select, input[type="file"] { width: 100%; padding: 8px; margin: 10px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .radio-group { margin: 10px 0; padding: 5px 0; }
        button { background: #28a745; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; margin-top: 15px; font-weight: bold; border-radius: 4px;}
        .btn-logout { display: inline-block; margin-top: 15px; color: red; text-decoration: none; font-weight: bold; }
        .btn-data { display:block; text-align:center; background:#007bff; color:white; padding:10px; text-decoration:none; border-radius:4px; margin-top: 15px; font-weight: bold;}
    </style>
</head>
<body>

<div class="container">
    <h2 align="center">Form Tambah Pasien</h2>
    <p align="center">Selamat datang, <b><?php echo $_SESSION['username']; ?></b></p>
    <hr>
    
    <form action="simpan_pasien.php" method="post" enctype="multipart/form-data">
        
        <label>Jenis Pasien (Kode):</label>
        <input type="text" name="kode_pasien" required>

        <label>Nama Pasien:</label>
        <input type="text" name="nama" required>

        <label>Tempat, Tanggal Lahir:</label>
        <input type="text" name="tempat_tanggal_lahir" required>

        <label>Umur:</label>
        <input type="text" name="umur" required>

        <label>Alamat:</label>
        <textarea name="alamat" rows="2"></textarea>

        <label>Nama Orang Tua:</label>
        <input type="text" name="nama_orang_tua" required>

        <label>No HP:</label>
        <input type="text" name="no_hp">

        <label>Terapi:</label>
        <textarea name="terapi" rows="2" required></textarea>

        <label>Alergi minyak:</label>
        <div class="radio-group">
            <input type="radio" name="alergi_minyak" value="IYA" required> IYA
            &nbsp; &nbsp;
            <input type="radio" name="alergi_minyak" value="TIDAK" required> TIDAK
        </div>

        <label>Terapis:</label>
        <select name="terapis" required>
            <option value="">-- Pilih Terapis --</option>
            <option value="Kristyowati">Kristyowati</option>
            <option value="Wanda septiana">Wanda septiana</option>
            <option value="Eryca Herawati">Eryca Herawati</option>
            <option value="Nina Arifah">Nina Arifah</option>
            <option value="Lutfi">Lutfi</option>
        </select>

        <label>Pembayaran Cash:</label>
        <input type="text" name="pembayaran_cash" required>

        <label>Upload Bukti QRIS / Tanda Tangan (Opsional):</label>
        <input type="file" name="bukti_bayar" accept="image/*">

        <button type="submit">SIMPAN DATA PASIEN</button>
    </form>
    
    <a href="data_pasien.php" class="btn-data">LIHAT DATA PASIEN</a>
    <a href="logout.php" class="btn-logout">Keluar (Logout)</a>
</div>

</body>
</html>