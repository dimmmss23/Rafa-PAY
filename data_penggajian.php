<?php include "header.php"; ?>

<div class="container">
    <?php
    $view = isset($_GET['view']) ? $_GET['view'] : null;

    switch($view) {
        default:
    ?>
    <div class="row">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Gaji Pegawai</h3>
            </div>
            <div class="panel-body">
                <form class="form-inline" method="get" action="">
                    <div class="form-group">
                        <label for="bulan">Bulan</label>
                        <select name="bulan" class="form-control">
                            <option value="">- Pilih -</option>
                            <option value="01" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '01') ? 'selected' : ''; ?>>Januari</option>
                            <option value="02" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '02') ? 'selected' : ''; ?>>Februari</option>
                            <option value="03" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '03') ? 'selected' : ''; ?>>Maret</option>
                            <option value="04" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '04') ? 'selected' : ''; ?>>April</option>
                            <option value="05" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '05') ? 'selected' : ''; ?>>Mei</option>
                            <option value="06" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '06') ? 'selected' : ''; ?>>Juni</option>
                            <option value="07" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '07') ? 'selected' : ''; ?>>Juli</option>
                            <option value="08" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '08') ? 'selected' : ''; ?>>Agustus</option>
                            <option value="09" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '09') ? 'selected' : ''; ?>>September</option>
                            <option value="10" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '10') ? 'selected' : ''; ?>>Oktober</option>
                            <option value="11" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '11') ? 'selected' : ''; ?>>November</option>
                            <option value="12" <?php echo (isset($_GET['bulan']) && $_GET['bulan'] == '12') ? 'selected' : ''; ?>>Desember</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-left: 10px;">
                        <label for="tahun">Tahun</label>
                        <select name="tahun" class="form-control">
                            <option value="">- Pilih -</option>
                            <?php
                            $y = date('Y');
                            for ($i = 2018; $i <= $y + 2; $i++) {
                                $selected = (isset($_GET['tahun']) && $_GET['tahun'] == $i) ? 'selected' : '';
                                echo "<option value='$i' $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" style="margin-left: 10px;">Tampilkan Data</button>
<?php 
if (isset($_GET['bulan']) && $_GET['bulan'] != '' && isset($_GET['tahun']) && $_GET['tahun'] != '') {
    ?>
    <div class="dropdown" style="display: inline-block; margin-left: 10px;">
        <button class="btn btn-success dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
            <i class="glyphicon glyphicon-print"></i> Cetak
            <span class="caret"></span>
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
            <li><a href="cetak_gaji.php?bulan=<?php echo $_GET['bulan']; ?>&tahun=<?php echo $_GET['tahun']; ?>" target="_blank">Cetak Daftar Gaji</a></li>
            <li><a href="cetak_slip.php?bulan=<?php echo $_GET['bulan']; ?>&tahun=<?php echo $_GET['tahun']; ?>" target="_blank">Cetak Slip Gaji</a></li>
        </ul>
    </div>
    <?php
}
?>
</form>

                <br>
                <?php
                // Menentukan bulan dan tahun
                if (isset($_GET['bulan']) && $_GET['bulan'] != '' && isset($_GET['tahun']) && $_GET['tahun'] != '') {
                    $bulan = $_GET['bulan'];
                    $tahun = $_GET['tahun'];
                } else {
                    $bulan = date('m');
                    $tahun = date('Y');
                }
                $bulantahun = $bulan . $tahun;
                ?>

                <div class="alert alert-info">
                    <strong>Bulan: <?php echo $bulan; ?>, Tahun: <?php echo $tahun; ?></strong>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>NIP</th>
                                <th>Nama Pegawai</th>
                                <th>Jabatan</th>
                                <th>Gol/Ru</th>
                                <th>Status</th>
                                <th>Jumlah Anak</th>
                                <th>Gapok</th>
                                <th>Tj. Jabatan</th>
                                <th>Tj. S/I</th>
                                <th>Tj. Anak</th>
                                <th>Uang Makan</th>
                                <th>Uang Lembur</th>
                                <th>Askes</th>
                                <th>Pendapatan</th>
                                <th>Potongan</th>
                                <th>Total Gaji</th>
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
                            while ($d = mysqli_fetch_array($sql)) {
                                echo "<tr>
                                        <td width='40px' align='center'>$no</td>
                                        <td>$d[nip]</td>
                                        <td>$d[nama_pegawai]</td>
                                        <td>$d[nama_jabatan]</td>
                                        <td>$d[nama_golongan]</td>
                                        <td>$d[stat]</td>
                                        <td>$d[jumlah_anak]</td>
                                        <td>$d[gapok]</td>
                                        <td>$d[tunjangan_jabatan]</td>
                                        <td>$d[tjs]</td>
                                        <td>$d[tjanak]</td>
                                        <td>$d[uangmakan]</td>
                                        <td>$d[uanglembur]</td>
                                        <td>$d[askes]</td>
                                        <td>$d[pendapatan]</td>
                                        <td>$d[potongan]</td>
                                        <td>$d[totalgaji]</td>
                                    </tr>";
                                $no++;
                            }
                        ?>
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php
        break;
    }
    ?>
</div>
<?php include 'footer.php'; ?>