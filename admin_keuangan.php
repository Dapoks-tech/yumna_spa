<?php
session_start();
include 'koneksi.php';

// 1. Cek apakah dia sudah login atau belum
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("Location: login.php");
    exit();
}

// 2. KUNCI GEMBOK: Cek apakah jabatannya adalah 'bos'
if($_SESSION['role'] != "bos"){
    echo "<script>
            alert('Akses Ditolak! Anda tidak memiliki izin untuk melihat laporan keuangan.'); 
            window.location.href='data_pasien.php';
          </script>";
    exit();
}

// ==========================================
// PENGATURAN HARGA (BISA ANDA UBAH DI SINI)
// ==========================================
$harga_terapi = 40000;    // Pemasukan kotor per pasien
$komisi_terapis = 15000;  // Gaji/komisi terapis per pasien
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan - Yumna Baby Spa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 900px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2, h3 { color: #333; text-align: center; }
        .kartu-info { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .kartu { background: #007bff; color: white; padding: 20px; border-radius: 8px; width: 48%; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .kartu h1 { margin: 10px 0 0 0; font-size: 32px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 15px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: #28a745; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .btn-kembali { display: inline-block; background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; margin-bottom: 20px;}
    </style>
</head>
<body>

<div class="container">
    <a href="data_pasien.php" class="btn-kembali">← Kembali ke Data Pasien</a>
    
    <h2>Dashboard Keuangan & Gaji Terapis</h2>
    <hr><br>

    <?php
    // Menghitung Total Semua Pasien
    $query_total = mysqli_query($koneksi, "SELECT COUNT(id_pasien) as total_pasien FROM pasien");
    $data_total = mysqli_fetch_assoc($query_total);
    $jumlah_semua_pasien = $data_total['total_pasien'];
    
    // Menghitung Total Pendapatan Kotor
    $total_pemasukan = $jumlah_semua_pasien * $harga_terapi;
    ?>

    <div class="kartu-info">
        <div class="kartu">
            <p>Total Pasien Dilayani</p>
            <h1><?php echo $jumlah_semua_pasien; ?> Orang</h1>
        </div>
        <div class="kartu" style="background: #17a2b8;">
            <p>Total Pemasukan Kotor</p>
            <h1>Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?></h1>
        </div>
    </div>

    <br>
    <h3>Rincian Kinerja & Gaji Terapis</h3>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Terapis</th>
                <th>Jumlah Pasien Ditangani</th>
                <th>Tarif Gaji / Pasien</th>
                <th>Total Gaji (Hak Terapis)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // MENGAMBIL DATA TERAPIS DAN DIHITUNG JUMLAH PASIENNYA (Dikelompokkan / GROUP BY)
            $query_terapis = mysqli_query($koneksi, "
                SELECT terapis, COUNT(id_pasien) as jumlah_pasien 
                FROM pasien 
                WHERE terapis != '' 
                GROUP BY terapis 
                ORDER BY jumlah_pasien DESC
            ");
            
            $no = 1;
            $total_seluruh_gaji = 0;

            while($data = mysqli_fetch_array($query_terapis)) {
                $jumlah_ditangani = $data['jumlah_pasien'];
                $total_gaji_terapis = $jumlah_ditangani * $komisi_terapis;
                $total_seluruh_gaji += $total_gaji_terapis; // Menambahkan ke total keseluruhan

                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td><b>" . $data['terapis'] . "</b></td>";
                echo "<td>" . $jumlah_ditangani . " Pasien</td>";
                echo "<td>Rp " . number_format($komisi_terapis, 0, ',', '.') . "</td>";
                echo "<td style='color: green; font-weight: bold;'>Rp " . number_format($total_gaji_terapis, 0, ',', '.') . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
        <tfoot style="background-color: #ffeeba; font-weight: bold;">
            <tr>
                <td colspan="4" align="right">Total Uang Untuk Gaji Terapis:</td>
                <td style="color: red;">Rp <?php echo number_format($total_seluruh_gaji, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td colspan="4" align="right">SISA KEUNTUNGAN BERSIH KLINIK:</td>
                <td style="color: blue; font-size: 18px;">Rp <?php echo number_format(($total_pemasukan - $total_seluruh_gaji), 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>

</div>

</body>
</html>