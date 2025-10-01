<?php
include "koneksi.php";

// Cek parameter bulan dan tahun
if (!isset($_GET['bulan']) || !isset($_GET['tahun'])) {
    echo "<script>alert('Parameter bulan dan tahun tidak ditemukan!'); window.close();</script>";
    exit();
}

$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];
$bulantahun = $bulan.$tahun;

// Array nama bulan
$nama_bulan = array(
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Daftar Gaji Pegawai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2, .header p {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 5px;
            font-size: 12px;
        }
        th {
            background-color: #f5f5f5;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    
            

    </style>
</head>
<body>
    <div class="header">
        <h2>DAFTAR GAJI PEGAWAI</h2>
        <p>Bulan: <?php echo $nama_bulan[$bulan] . ' ' . $tahun; ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>NIP</th>
                <th>Nama Pegawai</th>
                <th>Jabatan</th>
                <th>Gol</th>
                <th>Status</th>
                <th>Gapok</th>
                <th>Tj. Jabatan</th>
                <th>Tj. S/I</th>
                <th>Tj. Anak</th>
                <th>Uang Makan</th>
                <th>Lembur</th>
                <th>Askes</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
           $sql = mysqli_query($konek, "SELECT 
           pegawai.nip,
           pegawai.nama_pegawai,
           jabatan.nama_jabatan,
           golongan.nama_golongan,
           pegawai.stat,
           pegawai.jumlah_anak,
           jabatan.gapok,
           jabatan.tunjangan_jabatan,
           IF(pegawai.stat = 'Menikah', tunjangan_suami_istri, 0) AS tjs,
           IF(pegawai.stat = 'Menikah' AND pegawai.jumlah_anak > 0, tunjangan_anak, 0) AS tjanak,
           uang_makan AS uangmakan,
           (master_gaji.lembur * golongan.uang_lembur) AS uanglembur,
           askes,
           (gapok + tunjangan_jabatan + 
           IF(pegawai.stat = 'Menikah', tunjangan_suami_istri, 0) + 
           IF(pegawai.stat = 'Menikah' AND pegawai.jumlah_anak > 0, tunjangan_anak, 0) + 
           uang_makan + (master_gaji.lembur * golongan.uang_lembur) + askes) AS pendapatan,
           potongan,
           ((gapok + tunjangan_jabatan + 
           IF(pegawai.stat = 'Menikah', tunjangan_suami_istri, 0) + 
           IF(pegawai.stat = 'Menikah' AND pegawai.jumlah_anak > 0, tunjangan_anak, 0) + 
           uang_makan + (master_gaji.lembur * golongan.uang_lembur) + askes) - potongan) AS totalgaji
       FROM pegawai
       INNER JOIN master_gaji ON master_gaji.nip = pegawai.nip
       INNER JOIN golongan ON golongan.kode_golongan = pegawai.kode_golongan
       INNER JOIN jabatan ON jabatan.kode_jabatan = pegawai.kode_jabatan
       WHERE master_gaji.bulan = '$bulantahun'
       ORDER BY pegawai.nip ASC");

            $no = 1;
            $total_seluruh = 0;
            while ($d = mysqli_fetch_array($sql)) {
                $total_seluruh += $d['totalgaji'];
                echo "<tr>
                    <td align='center'>$no</td>
                    <td>$d[nip]</td>
                    <td>$d[nama_pegawai]</td>
                    <td>$d[nama_jabatan]</td>
                    <td>$d[nama_golongan]</td>
                    <td>$d[stat]</td>
                    <td align='right'>".number_format($d['gapok'],0,',','.')."</td>
                    <td align='right'>".number_format($d['tunjangan_jabatan'],0,',','.')."</td>
                    <td align='right'>".number_format($d['tjs'],0,',','.')."</td>
                    <td align='right'>".number_format($d['tjanak'],0,',','.')."</td>
                    <td align='right'>".number_format($d['uangmakan'],0,',','.')."</td>
                    <td align='right'>".number_format($d['uanglembur'],0,',','.')."</td>
                    <td align='right'>".number_format($d['askes'],0,',','.')."</td>
                    <td align='right'>".number_format($d['totalgaji'],0,',','.')."</td>
                </tr>";
                $no++;
            }
            ?>
            <tr>
                <td colspan="13" align="right"><strong>Total Seluruh Gaji:</strong></td>
                <td align="right"><strong><?php echo number_format($total_seluruh,0,',','.'); ?></strong></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada tanggal: <?php echo date('d-m-Y'); ?></p>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()">Cetak</button>
        <button onclick="window.close()">Tutup</button>
    </div>
</body>
</html>