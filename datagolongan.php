<?php
include 'header.php';
?>

<!-- Begin page content -->
<div class="container">

<?php
$view = isset($_GET['view']) ? $_GET['view'] : null;
switch ($view) {
    default: 
        if (isset($_GET['e'])) {
            if ($_GET['e'] == 'sukses') {
                echo '<div class="alert alert-success" role="alert">Proses Berhasil</div>';
            } elseif ($_GET['e'] == 'gagal') {
                echo '<div class="alert alert-danger" role="alert">Proses Gagal</div>';
            }
        }
        ?>
        <div class="row">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Data Golongan</h3>
                </div>
                <div class="panel-body">
                    <a href="datagolongan.php?view=tambah" class="btn btn-primary" style="margin-bottom: 10px;">Tambah data</a>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode </th>
                                <th>Nama golongan</th>
                                <th>Tunjangan S/I</th>
                                <th>Tunjangan Anak</th>
                                <th>Uang Makan</th>
                                <th>Uang Lembur</th>
                                <th>Askes</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Query untuk menampilkan data jabatan
                            $sql = mysqli_query($konek, "SELECT * FROM golongan ORDER BY kode_golongan ASC");
                            $no = 1;
                            while ($d = mysqli_fetch_array($sql)) {
                                echo "<tr>
                                    <td class='text-center'>$no</td>
                                    <td>$d[kode_golongan]</td>
                                    <td>$d[nama_golongan]</td>
                                    <td>$d[tunjangan_suami_istri]</td>
                                    <td>$d[tunjangan_anak]</td>
                                    <td>$d[uang_makan]</td>
                                    <td>$d[uang_lembur]</td>
                                    <td>$d[askes]</td>
                                    <td class='text-center'>
                                        <a href='datagolongan.php?view=edit&kode_golongan=$d[kode_golongan]' class='btn btn-warning btn-sm'>Edit</a>
                                        <a href='aksigolongan.php?act=delete&kode_golongan=$d[kode_golongan]' onclick='return confirm(\"Apakah anda yakin ingin menghapus data ini?\")' class='btn btn-danger btn-sm'>Hapus</a>

                                    </td>
                                </tr>";
                                $no++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php
        break;

    case "tambah":
        $simbol = "G";
        $query = mysqli_query($konek, "SELECT MAX(RIGHT(kode_golongan, 2)) AS last FROM golongan WHERE kode_golongan LIKE '$simbol%'");

        if ($query) {
            $data = mysqli_fetch_array($query);
            $kodeterakhir = $data['last'];
            $nomorterakhir = $kodeterakhir ? (int)$kodeterakhir : 0;
            $nextNomor = $nomorterakhir + 1;
            $nextKode = $simbol . sprintf('%02d', $nextNomor);
        } else {
            echo "Error: " . mysqli_error($konek);
            $nextKode = $simbol . '01';
        }
        ?>
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Tambah Data Golongan</h3>
            </div>
            <div class="panel-body">
                <form action="aksigolongan.php?act=insert" method="POST" class="form-horizontal">
                    <div class="form-group">
                        <label for="kode_golongan" class="col-md-2">Kode Golongan</label>
                        <div class="col-md-4">
                            <input type="text" name="kode_golongan" id="kode_jabatan" class="form-control" value="<?php echo $nextKode; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="nama_golongan" class="col-md-2">Nama Golongan</label>
                        <div class="col-md-4">
                            <input type="text" name="nama_golongan" id="nama_golongan" class="form-control" placeholder="Nama golongan" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tunjangansi" class="col-md-2">Tunjangan S/I</label>
                        <div class="col-md-4">
                            <input type="text" name="tunjangansi" id="si" class="form-control" placeholder="RP.-" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tunjangananak" class="col-md-2">Tunjangan Anak</label>
                        <div class="col-md-4">
                            <input type="text" name="tunjangananak" id="tunjangananak" class="form-control" placeholder="RP.-" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="uangmakan" class="col-md-2">Uang Makan</label>
                        <div class="col-md-4">
                            <input type="text" name="uangmakan" id="uangmakan" class="form-control" placeholder="RP.-" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="uanglembur" class="col-md-2">Uang Lembur</label>
                        <div class="col-md-4">
                            <input type="text" name="uanglembur" id="tunjangananak" class="form-control" placeholder="RP.-" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="askes" class="col-md-2">Askes</label>
                        <div class="col-md-4">
                            <input type="text" name="askes" id="askes" class="form-control" placeholder="RP.-" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-2"></div>
                        <div class="col-md-4">
                            <input type="submit" class="btn btn-primary" value="Tambah">
                            <a href="datagolongan.php" class="btn btn-danger">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php
        break;

    case "edit":
        $sqlEdit = mysqli_query($konek, "SELECT * FROM golongan WHERE kode_golongan = '$_GET[kode_golongan]'");
        $e = mysqli_fetch_array($sqlEdit);
        ?>
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Edit Data golongan</h3>
            </div>
            <div class="panel-body">
                <form action="aksigolongan.php?act=update" method="POST" class="form-horizontal">
                    <div class="form-group">
                        <label for="kode_golongan" class="col-md-2">Kode Golongan</label>
                        <div class="col-md-4">
                            <input type="text" name="kode_golongan" id="kode_golongan" class="form-control" value="<?php echo $e['kode_golongan']; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="nama_golongan" class="col-md-2">Nama Golongan</label>
                        <div class="col-md-4">
                            <input type="text" name="nama_golongan" id="nama_golongan" class="form-control" value="<?php echo $e['nama_golongan']; ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tunjangansi" class="col-md-2">Tunjangan S/I</label>
                        <div class="col-md-4">
                            <input type="text" name="tunjangansi" id="si" class="form-control" value="<?php echo $e['tunjangan_suami_istri']; ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tunjangananak" class="col-md-2">Tunjangan Anak</label>
                        <div class="col-md-4">
                            <input type="text" name="tunjangananak" id="tunjangananak" class="form-control"value="<?php echo $e['tunjangan_anak']; ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="uangmakan" class="col-md-2">Uang Makan</label>
                        <div class="col-md-4">
                            <input type="text" name="uangmakan" id="uangmakan" class="form-control" value="<?php echo $e['uang_makan']; ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="uanglembur" class="col-md-2">Uang Lembur</label>
                        <div class="col-md-4">
                            <input type="text" name="uanglembur" id="tunjangananak" class="form-control" value="<?php echo $e['uang_lembur']; ?>"required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="askes" class="col-md-2">Askes</label>
                        <div class="col-md-4">
                            <input type="text" name="askes" id="askes" class="form-control" value="<?php echo $e['askes']; ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-2"></div>
                        <div class="col-md-4">
                            <input type="submit" class="btn btn-primary" value="Simpan">
                            <a href="datagolongan.php" class="btn btn-danger">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php
        break;
}
?>

<?php 
include 'footer.php';
?>
