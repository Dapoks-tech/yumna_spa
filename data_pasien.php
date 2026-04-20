<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pasien - Yumna Baby Spa</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 1100px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 13px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .btn { background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 10px; font-weight: bold;}
        .btn-kembali { background: red; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; float: right; font-weight: bold;}
        img { border-radius: 4px; border: 1px solid #ddd; padding: 2px; background: #fff; }
    </style>
</head>
<body>

<div class="container">
    <h2 align="center">Daftar Pasien Yumna Baby Spa</h2>
    
    <a href="pasien.php" class="btn">+ Tambah Pasien Baru</a>
    <a href="admin_keuangan.php" class="btn" style="background: #17a2b8;">💰 Laporan Keuangan</a>
    <a href="logout.php" class="btn-kembali">Logout</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Pasien</th>
                <th>Umur</th>
                <th>Orang Tua</th>
                <th>Terapi</th>
                <th>Alergi</th>
                <th>Terapis</th>
                <th>Bukti / TTD</th>
                <th>Waktu Daftar</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Mengambil data dari database
            $query = mysqli_query($koneksi, "SELECT * FROM pasien ORDER BY id_pasien DESC");
            $no = 1;
            
            while($data = mysqli_fetch_array($query)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $data['kode_pasien'] . "</td>";
                echo "<td>" . $data['nama'] . "</td>";
                echo "<td>" . $data['umur'] . "</td>";
                echo "<td>" . $data['nama_orang_tua'] . "</td>";
                echo "<td>" . $data['terapi'] . "</td>";
                echo "<td>" . $data['alergi_minyak'] . "</td>";
                echo "<td>" . $data['terapis'] . "</td>";
                
                // Logika untuk menampilkan gambar
                if(!empty($data['bukti_bayar'])) {
                    echo "<td><a href='uploads/" . $data['bukti_bayar'] . "' target='_blank'>
                          <img src='uploads/" . $data['bukti_bayar'] . "' width='70' height='70' style='object-fit: cover;'>
                          </a></td>";
                } else {
                    echo "<td align='center'>-</td>";
                }

                echo "<td>" . $data['tgl_daftar'] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>