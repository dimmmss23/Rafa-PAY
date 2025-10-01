<?php
include "koneksi.php";

if (!isset($_GET['bulan']) || !isset($_GET['tahun'])) {
    echo "<script>alert('Parameter bulan dan tahun tidak ditemukan!'); window.close();</script>";
    exit();
}

$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];
$bulantahun = $bulan.$tahun;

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
    <title>Cetak Slip Gaji</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .slip-gaji {
            width: 100%;
            max-width: 800px;
            margin: 0 auto 30px;
            padding: 20px;
            border: 1px solid #000;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .detail-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .detail-table td {
            padding: 3px 0;
        }
        .gaji-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .gaji-table th, .gaji-table td {
            border: 1px solid #000;
            padding: 5px;
        }
        .footer {
            text-align: right;
            margin-top: 30px;
        }
        .col-kiri {
            float: left;
            width: 45%;
        }
        .col-kanan {
            float: right;
            width: 45%;
        }
        .clearfix {
            clear: both;
        }
        @media print {
            .no-print {
                display: none;
            }
            .slip-gaji {
                page-break-after: always;
            }
        }
        .logo{
            width: 100px;
            height: 100px;
        }
    </style>
</head>
<body>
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

while ($d = mysqli_fetch_array($sql)) {
    ?>
    <div class="slip-gaji">
        <div class="header">
        <img src="assets/img/uin.png" alt="Logo Perusahaan" class="logo">
            <h2 style="margin: 0;">SLIP GAJI PEGAWAI UIN Raden Fatah</h2>
            <p style="margin: 5px 0;">Periode: <?php echo $nama_bulan[$bulan] . ' ' . $tahun; ?></p>
        </div>

        <table class="detail-table">
            <tr>
                <td width="120">NIP</td>
                <td width="10">:</td>
                <td><?php echo $d['nip']; ?></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><?php echo $d['nama_pegawai']; ?></td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td><?php echo $d['nama_jabatan']; ?></td>
            </tr>
            <tr>
                <td>Golongan</td>
                <td>:</td>
                <td><?php echo $d['nama_golongan']; ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>:</td>
                <td><?php echo $d['stat']; ?></td>
            </tr>
        </table>

        <div class="col-kiri">
            <h4>Penghasilan</h4>
            <table class="gaji-table">
                <tr>
                    <td>Gaji Pokok</td>
                    <td align="right"><?php echo number_format($d['gapok'],0,',','.'); ?></td>
                </tr>
                <tr>
                    <td>Tunjangan Jabatan</td>
                    <td align="right"><?php echo number_format($d['tunjangan_jabatan'],0,',','.'); ?></td>
                </tr>
                <tr>
                    <td>Tunjangan Suami/Istri</td>
                    <td align="right"><?php echo number_format($d['tjs'],0,',','.'); ?></td>
                </tr>
                <tr>
                    <td>Tunjangan Anak</td>
                    <td align="right"><?php echo number_format($d['tjanak'],0,',','.'); ?></td>
                </tr>
                <tr>
                    <td>Uang Makan</td>
                    <td align="right"><?php echo number_format($d['uangmakan'],0,',','.'); ?></td>
                </tr>
                <tr>
                    <td>Uang Lembur</td>
                    <td align="right"><?php echo number_format($d['uanglembur'],0,',','.'); ?></td>
                </tr>
                <tr>
                    <td>Askes</td>
                    <td align="right"><?php echo number_format($d['askes'],0,',','.'); ?></td>
                </tr>
            </table>
        </div>

        <div class="col-kanan">
            <h4>Potongan</h4>
            <table class="gaji-table">
                <tr>
                    <td>Potongan</td>
                    <td align="right"><?php echo number_format($d['potongan'],0,',','.'); ?></td>
                </tr>
                <tr>
                    <td colspan="2">&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="2">&nbsp;</td>
                </tr>
                <tr>
                    <th>Total Gaji</th>
                    <th align="right"><?php echo number_format($d['totalgaji'],0,',','.'); ?></th>
                </tr>
            </table>
        </div>

        <div class="clearfix"></div>

        <div class="footer">
            <p>Diterima pada tanggal: ________________</p>
            <br><br><br>
            <p>( <?php echo $d['nama_pegawai']; ?> )</p>
        </div>
    </div>
    <?php
}
?>

<div class="no-print" style="text-align: center; margin-top: 20px;">
    <button onclick="window.print()">Cetak</button>
    <button onclick="window.close()">Tutup</button>
</div>

</body>
</html>