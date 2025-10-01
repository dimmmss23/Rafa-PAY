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
                    <h3 class="panel-title">Data Jabatan</h3>
                </div>
                <div class="panel-body">
                    <a href="datajabatan.php?view=tambah" class="btn btn-primary" style="margin-bottom: 10px;">Tambah data</a>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Jabatan</th>
                                <th>Nama Jabatan</th>
                                <th>Gaji Pokok</th>
                                <th>Tunjangan Jabatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Query untuk menampilkan data jabatan
                            $sql = mysqli_query($konek, "SELECT * FROM jabatan ORDER BY kode_jabatan ASC");
                            $no = 1;
                            while ($d = mysqli_fetch_array($sql)) {
                                echo "<tr>
                                    <td class='text-center'>$no</td>
                                    <td>$d[kode_jabatan]</td>
                                    <td>$d[nama_jabatan]</td>
                                    <td>$d[gapok]</td>
                                    <td>$d[tunjangan_jabatan]</td>
                                    <td class='text-center'>
                                        <a href='datajabatan.php?view=edit&kode_jabatan=$d[kode_jabatan]' class='btn btn-warning btn-sm'>Edit</a>
                                        <a href='aksijabatan.php?act=delete&kode_jabatan=$d[kode_jabatan]' onclick='return confirm(\"Apakah anda yakin ingin menghapus data ini?\")' class='btn btn-danger btn-sm'>Hapus</a>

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
        $simbol = "J";
        $query = mysqli_query($konek, "SELECT MAX(RIGHT(kode_jabatan, 2)) AS last FROM jabatan WHERE kode_jabatan LIKE '$simbol%'");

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
                <h3 class="panel-title">Tambah Data Jabatan</h3>
            </div>
            <div class="panel-body">
                <form action="aksijabatan.php?act=insert" method="POST" class="form-horizontal">
                    <div class="form-group">
                        <label for="kode_jabatan" class="col-md-2">Kode Jabatan</label>
                        <div class="col-md-4">
                            <input type="text" name="kode_jabatan" id="kode_jabatan" class="form-control" value="<?php echo $nextKode; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="nama_jabatan" class="col-md-2">Nama Jabatan</label>
                        <div class="col-md-4">
                            <input type="text" name="nama_jabatan" id="nama_jabatan" class="form-control" placeholder="Nama Jabatan" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="gapok" class="col-md-2">Gaji Pokok</label>
                        <div class="col-md-4">
                            <input type="text" name="gapok" id="gapok" class="form-control" placeholder="RP.-" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tunjangan_jabatan" class="col-md-2">Tunjangan Jabatan</label>
                        <div class="col-md-4">
                            <input type="text" name="tunjangan_jabatan" id="tunjangan_jabatan" class="form-control" placeholder="RP.-" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-2"></div>
                        <div class="col-md-4">
                            <input type="submit" class="btn btn-primary" value="Simpan">
                            <a href="datajabatan.php" class="btn btn-danger">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php
        break;

    case "edit":
        $sqlEdit = mysqli_query($konek, "SELECT * FROM jabatan WHERE kode_jabatan = '$_GET[kode_jabatan]'");
        $e = mysqli_fetch_array($sqlEdit);
        ?>
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Edit Data Jabatan</h3>
            </div>
            <div class="panel-body">
                <form action="aksijabatan.php?act=update" method="POST" class="form-horizontal">
                    <input type="hidden" name="kode_jabatan" value="<?php echo $e['kode_jabatan']; ?>">
                    <div class="form-group">
                        <label for="nama_jabatan" class="col-md-2">Nama Jabatan</label>
                        <div class="col-md-4">
                            <input type="text" name="nama_jabatan" id="nama_jabatan" class="form-control" value="<?php echo $e['nama_jabatan']; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="gapok" class="col-md-2">Gaji Pokok</label>
                        <div class="col-md-4">
                            <input type="number" name="gapok" id="gapok" class="form-control" value="<?php echo $e['gapok']; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tunjangan_jabatan" class="col-md-2">Tunjangan Jabatan</label>
                        <div class="col-md-4">
                            <input type="number" name="tunjangan_jabatan" id="tunjangan_jabatan" class="form-control" value="<?php echo $e['tunjangan_jabatan']; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-2"></div>
                        <div class="col-md-4">
                            <input type="submit" class="btn btn-primary" value="Update Data">
                            <a href="datajabatan.php" class="btn btn-danger">Batal</a>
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
