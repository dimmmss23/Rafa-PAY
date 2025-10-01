<?php include "header.php"; ?>
<div class="container">
<?php
$view = isset($_GET['view']) ? $_GET['view'] : null;
switch ($view) {
    default:
?>
<div class="row">
    <div class="panel panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title">Data Kehadiran Pegawai</h3>
        </div>
        <div class="panel-body">
            <form class="form-inline" method="get" action="">
                <div class="form-group">
                    <label>Bulan</label>
                    <select name="bulan" class="form-control">
                        <option value="">- Pilih -</option>
                        <?php
                        $bulanArray = [
                            "01" => "Januari", "02" => "Februari", "03" => "Maret",
                            "04" => "April", "05" => "Mei", "06" => "Juni",
                            "07" => "Juli", "08" => "Agustus", "09" => "September",
                            "10" => "Oktober", "11" => "November", "12" => "Desember"
                        ];
                        foreach ($bulanArray as $key => $value) {
                            $selected = (isset($_GET['bulan']) && $_GET['bulan'] == $key) ? "selected" : "";
                            echo "<option value='$key' $selected>$value</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tahun</label>
                    <select name="tahun" class="form-control">
                        <option value="">- Pilih -</option>
                        <?php
                        $currentYear = date('Y');
                        for ($i = 2018; $i <= $currentYear + 2; $i++) {
                            $selected = (isset($_GET['tahun']) && $_GET['tahun'] == $i) ? "selected" : "";
                            echo "<option value='$i' $selected>$i</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Tampilkan Data</button>
                <a href="data_kehadiran.php?view=tambah" class="btn btn-primary">Input Kehadiran Pegawai</a>
            </form>
            <br>
            <?php
            // Validasi input bulan dan tahun
            $bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
            $tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
            $bulantahun = $bulan . $tahun;

            echo "<div class='alert alert-info'><strong>Bulan: $bulan, Tahun: $tahun</strong></div>";

            // Query data kehadiran
            $sql = mysqli_query($konek, "SELECT master_gaji.*, pegawai.nama_pegawai, pegawai.kode_jabatan,
                jabatan.nama_jabatan 
                FROM master_gaji
                INNER JOIN pegawai ON master_gaji.nip = pegawai.nip
                INNER JOIN jabatan ON pegawai.kode_jabatan = jabatan.kode_jabatan
                WHERE master_gaji.bulan = '$bulantahun' 
                ORDER BY pegawai.nip ASC");

            echo "<table class='table table-bordered table-striped'>
                <tr>
                    <th>No.</th>
                    <th>NIP</th>
                    <th>Nama Pegawai</th>
                    <th>Jabatan</th>
                    <th>Masuk</th>
                    <th>Izin</th>
                    <th>Alpha</th>
                    <th>Lembur</th>
                    <th>Potongan</th>
                </tr>";

            $no = 1;
            if (mysqli_num_rows($sql) > 0) {
                while ($d = mysqli_fetch_array($sql)) {
                    echo "<tr>
                        <td>$no</td>
                        <td>{$d['nip']}</td>
                        <td>{$d['nama_pegawai']}</td>
                        <td>{$d['nama_jabatan']}</td>
                        <td>{$d['masuk']}</td>
                        <td>{$d['izin']}</td>
                        <td>{$d['alpha']}</td>
                        <td>{$d['lembur']}</td>
                        <td>{$d['potongan']}</td>
                    </tr>";
                    $no++;
                }
                echo "<tr>
                    <td colspan='9' class='text-center'>
                        <a class='btn btn-warning' href='data_kehadiran.php?view=edit&bulan=$bulan&tahun=$tahun'>Edit Data Kehadiran</a>
                    </td>
                </tr>";
            } else {
                echo "<tr>
                    <td colspan='9' class='text-center'>Belum ada data pada bulan dan tahun yang Anda pilih!</td>
                </tr>";
            }

            echo "</table>";
            ?>
        </div>
    </div>
</div>
<?php
break;

case "tambah":
    // Inisialisasi array bulan
    $bulanArray = [
        "01" => "Januari", "02" => "Februari", "03" => "Maret",
        "04" => "April", "05" => "Mei", "06" => "Juni",
        "07" => "Juli", "08" => "Agustus", "09" => "September",
        "10" => "Oktober", "11" => "November", "12" => "Desember"
    ];
?>
<div class="row">
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title">Input Data Kehadiran</h3>
    </div>
    <div class="panel-body">
        <?php
        if (isset($_POST['submit'])) {
            $bulan = $_POST['bulan'];
            $tahun = $_POST['tahun'];
            $bulantahun = $bulan.$tahun;

            // Loop untuk setiap pegawai yang belum terinput
            foreach($_POST['nip'] as $key => $nip) {
                $masuk = $_POST['masuk'][$key];
                $izin = $_POST['izin'][$key];
                $alpha = $_POST['alpha'][$key];
                $lembur = $_POST['lembur'][$key];
                $potongan = $_POST['potongan'][$key];

                // Cek apakah data sudah ada untuk pegawai ini
                $cek = mysqli_query($konek, "SELECT * FROM master_gaji WHERE bulan='$bulantahun' AND nip='$nip'");
                if(mysqli_num_rows($cek) == 0) {
                    // Insert data jika belum ada
                    $sql = "INSERT INTO master_gaji (nip, bulan, masuk, izin, alpha, lembur, potongan) 
                            VALUES ('$nip', '$bulantahun', '$masuk', '$izin', '$alpha', '$lembur', '$potongan')";
                    mysqli_query($konek, $sql);
                }
            }
            echo "<div class='alert alert-success'>Data berhasil disimpan!</div>";
            echo "<meta http-equiv='refresh' content='1;url=data_kehadiran.php'>";
        
        } else if(isset($_POST['check_period'])) {
            $bulan = $_POST['bulan'];
            $tahun = $_POST['tahun'];
            $bulantahun = $bulan.$tahun;
            ?>
            <form method="post" action="">
                <input type="hidden" name="bulan" value="<?php echo $bulan; ?>">
                <input type="hidden" name="tahun" value="<?php echo $tahun; ?>">
                
                <div class="alert alert-info">
                    Input Data Kehadiran Bulan: <strong><?php echo $bulanArray[$bulan] . " " . $tahun; ?></strong>
                </div>
    
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIP</th>
                                <th>Nama Pegawai</th>
                                <th>Masuk</th>
                                <th>Izin</th>
                                <th>Alpha</th>
                                <th>Lembur</th>
                                <th>Potongan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        $ada_yang_belum = false;
                        $query = mysqli_query($konek, "SELECT * FROM pegawai ORDER BY nip ASC");
                        while($data = mysqli_fetch_array($query)) {
                            // Cek apakah pegawai sudah memiliki data untuk periode ini
                            $cek = mysqli_query($konek, "SELECT * FROM master_gaji 
                                                        WHERE bulan='$bulantahun' 
                                                        AND nip='{$data['nip']}'");
                            $sudah_ada = mysqli_num_rows($cek) > 0;
                            if(!$sudah_ada) {
                                $ada_yang_belum = true;
                            }
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <?php echo $data['nip']; ?>
                                    <?php if(!$sudah_ada): ?>
                                        <input type="hidden" name="nip[]" value="<?php echo $data['nip']; ?>">
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $data['nama_pegawai']; ?></td>
                                <td>
                                    <?php if(!$sudah_ada): ?>
                                        <input type="number" name="masuk[]" class="form-control" required>
                                    <?php else: ?>
                                        <input type="number" disabled class="form-control" 
                                                value="<?php $hasil = mysqli_fetch_array($cek); echo $hasil['masuk']; ?>">
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if(!$sudah_ada): ?>
                                        <input type="number" name="izin[]" class="form-control" required>
                                    <?php else: ?>
                                        <input type="number" disabled class="form-control" 
                                                value="<?php echo $hasil['izin']; ?>">
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if(!$sudah_ada): ?>
                                        <input type="number" name="alpha[]" class="form-control" required>
                                    <?php else: ?>
                                        <input type="number" disabled class="form-control" 
                                                value="<?php echo $hasil['alpha']; ?>">
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if(!$sudah_ada): ?>
                                        <input type="number" name="lembur[]" class="form-control" required>
                                    <?php else: ?>
                                        <input type="number" disabled class="form-control" 
                                                value="<?php echo $hasil['lembur']; ?>">
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if(!$sudah_ada): ?>
                                        <input type="number" name="potongan[]" class="form-control" required>
                                    <?php else: ?>
                                        <input type="number" disabled class="form-control" 
                                                value="<?php echo $hasil['potongan']; ?>">
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if($sudah_ada): ?>
                                        <span class="label label-success">Sudah terinput</span>
                                    <?php else: ?>
                                        <span class="label label-warning">Belum terinput</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
                <?php if($ada_yang_belum): ?>
                <div class="form-group">
                    <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
                    <a href="data_kehadiran.php" class="btn btn-danger">Batal</a>
                </div>
                <?php else: ?>
                <div class="alert alert-success">
                    Semua data pegawai untuk periode ini sudah terinput.
                    <br><br>
                    <a href="data_kehadiran.php" class="btn btn-primary">Kembali</a>
                </div>
                <?php endif; ?>
            </form>
            <?php
        } else {
            // Tampilkan form pemilihan periode
            ?>
            <form method="post" action="">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Bulan</label>
                            <select name="bulan" class="form-control" required>
                                <option value="">- Pilih Bulan -</option>
                                <?php
                                foreach($bulanArray as $key => $value) {
                                    echo "<option value='$key'>$value</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tahun</label>
                            <select name="tahun" class="form-control" required>
                                <option value="">- Pilih Tahun -</option>
                                <?php
                                $currentYear = date('Y');
                                for($i = 2018; $i <= $currentYear + 2; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <button type="submit" name="check_period" class="btn btn-primary">Lanjutkan</button>
                    <a href="data_kehadiran.php" class="btn btn-danger">Batal</a>
                </div>
            </form>
            <?php
        }
        ?>
    </div>
</div>
</div>
<?php
    break;
    
    case "edit":
        $bulan = $_GET['bulan'];
        $tahun = $_GET['tahun'];
        $bulantahun = $bulan.$tahun;
    ?>
    <div class="row">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Edit Data Kehadiran Pegawai</h3>
            </div>
            <div class="panel-body">
                <?php
                if(isset($_POST['update'])) {
                    $jumlah_data = count($_POST['nip']);
                    
                    for($i = 0; $i < $jumlah_data; $i++) {
                        $nip = $_POST['nip'][$i];
                        $masuk = $_POST['masuk'][$i];
                        $izin = $_POST['izin'][$i];
                        $alpha = $_POST['alpha'][$i];
                        $lembur = $_POST['lembur'][$i];
                        $potongan = $_POST['potongan'][$i];
                        
                        mysqli_query($konek, "UPDATE master_gaji SET 
                            masuk='$masuk',
                            izin='$izin',
                            alpha='$alpha',
                            lembur='$lembur',
                            potongan='$potongan'
                            WHERE nip='$nip' AND bulan='$bulantahun'
                        ");
                    }
                    echo "<div class='alert alert-success'>Data berhasil diupdate!</div>";
                    echo "<meta http-equiv='refresh' content='1;url=data_kehadiran.php'>";
                }
    
                $query = mysqli_query($konek, "SELECT master_gaji.*, pegawai.nama_pegawai 
                    FROM master_gaji 
                    INNER JOIN pegawai ON master_gaji.nip = pegawai.nip
                    WHERE master_gaji.bulan='$bulantahun' 
                    ORDER BY master_gaji.nip ASC");
                ?>
                <form action="" method="POST">
                    <table class="table table-bordered">
                        <tr>
                            <th>NIP</th>
                            <th>Nama Pegawai</th>
                            <th>Masuk</th>
                            <th>Izin</th>
                            <th>Alpha</th>
                            <th>Lembur</th>
                            <th>Potongan</th>
                        </tr>
                        <?php
                        while($data = mysqli_fetch_array($query)) {
                            echo "<tr>
                                <td>$data[nip]<input type='hidden' name='nip[]' value='$data[nip]'></td>
                                <td>$data[nama_pegawai]</td>
                                <td><input type='number' name='masuk[]' value='$data[masuk]' class='form-control' required></td>
                                <td><input type='number' name='izin[]' value='$data[izin]' class='form-control' required></td>
                                <td><input type='number' name='alpha[]' value='$data[alpha]' class='form-control' required></td>
                                <td><input type='number' name='lembur[]' value='$data[lembur]' class='form-control' required></td>
                                <td><input type='number' name='potongan[]' value='$data[potongan]' class='form-control' required></td>
                            </tr>";
                        }
                        ?>
                    </table>
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <a href="data_kehadiran.php" class="btn btn-danger">Kembali</a>
                </form>
            </div>
        </div>
    </div>
    <?php
    break;
    }
    ?>
    </div>
    <?php include 'footer.php'; ?>