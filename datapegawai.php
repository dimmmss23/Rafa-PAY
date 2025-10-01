<?php
include 'header.php';
?>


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
                    <h3 class="panel-title">Data Pegawai</h3>
                </div>
                <div class="panel-body">
                    <a href="datapegawai.php?view=tambah" class="btn btn-primary" style="margin-bottom: 10px;">Tambah data</a>
                    <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIP</th>
                            <th>Nama Pegawai</th>
                            <th>Jabatan</th> <
                            <th>Golongan</th> 
                            <th>Status</th>
                            <th>Jumlah Anak</th>
                            <th>Tanggal Pertama Masuk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query untuk menampilkan data jabatan dan golongan
                        $sql = mysqli_query($konek, "SELECT pegawai.nip, pegawai.nama_pegawai, Jabatan.nama_jabatan, golongan.nama_golongan, pegawai.stat, pegawai.jumlah_anak,pegawai.hari_pertama
                        FROM pegawai 
                        INNER JOIN Jabatan ON pegawai.kode_jabatan = Jabatan.kode_jabatan
                        INNER JOIN golongan ON pegawai.kode_golongan = golongan.kode_golongan
                        ORDER BY pegawai.nama_pegawai;");
                        
                        if ($sql) {
                            $no = 1;
                            while ($d = mysqli_fetch_array($sql)) {
                                echo "<tr>
                                    <td class='text-center'>$no</td>
                                    <td>$d[nip]</td>
                                    <td>$d[nama_pegawai]</td>
                                    <td>$d[nama_jabatan]</td>
                                    <td>$d[nama_golongan]</td>
                                    <td>$d[stat]</td>
                                    <td>$d[jumlah_anak]</td>
                                    <td>$d[hari_pertama]</td>
                                    <td class='text-center'>
                                        <a href='datapegawai.php?view=edit&id=$d[nip]' class='btn btn-warning btn-sm'>Edit</a>
                                        <a href='aksipegawai.php?act=delete&id=$d[nip]' onclick='return confirm(\"Apakah anda yakin ingin menghapus data ini?\")' class='btn btn-danger btn-sm'>Hapus</a>
                                    </td>
                                </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center'>Data tidak ditemukan</td></tr>";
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
        
        ?>
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Tambah Data Pegawai</h3>
            </div>
            <div class="panel-body">
                
                <form action="aksipegawai.php?act=insert" method="POST" class="form-horizontal">
                <table class="table">
                    <tr>
                        <td width="150px"> NIP </td>
                        <td>
                            <input type="text" name="nip" id="nip" class="form-control" required>
                        </td>
                    </tr>
                    <tr>
                        <td>Nama Pegawai</td>
                        <td>
                            <input type="text" name="namapegawai" class="form-control" required>
                        </td>
                    </tr>
                    <tr>
                        <td>Jabatan</td>
                        <td>
                        <select class="form-control" name="jabatan" id="">
                            <option value="">-Pilih-</option>
                            <?php
                            $sql = mysqli_query($konek, "SELECT * FROM jabatan ORDER BY kode_jabatan ASC");
                            while ($d = mysqli_fetch_array($sql)) {
                                echo "<option value='$d[kode_jabatan]'>$d[nama_jabatan]</option>";
                            }
                            ?>
                        </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Golongan</td>
                        <td>
                        <select class="form-control" name="golongan" id="">
                            <option value="">-Pilih-</option>
                            <?php
                            $sql = mysqli_query($konek, "SELECT * FROM golongan ORDER BY kode_golongan ASC");
                            while ($d = mysqli_fetch_array($sql)) {
                                echo "<option value='$d[kode_golongan]'>$d[kode_golongan]</option>";
                            }
                            ?>
                        </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>
                            <select name="status" id="" class=" form-control">
                                <option value="">-Pilih-</option>
                                <option value="Menikah">Menikah</option>
                                <option value="Belum Menikah">Belum Menikah</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Jumlah Anak</td>
                        <td>
                        <input type="number" name="jumlahanak" class="form-control" min="0" value="<?php echo isset($e['jumlah_anak']) ? $e['jumlah_anak'] : '0'; ?>" required>
                        </td>
                    </tr>
                    <tr>
                        <td>Hari Pertama Masuk</td>
                        <td>
                        <input type="date" name="hari_pertama" class="form-control" min="0" value="" required>
                        </td>
                    </tr>
                    
                    </tr>
                        </div>
                    </div>
                </form>
                <tr>
                    <td></td>
                    <td>
                    <input type="submit" class="btn btn-primary" value="Tambah">
                    <a href="datapegawai.php" class="btn btn-danger">Batal</a>
                    </td>
                    </tr>
                </table>
            </div>
        </div>
        <?php
        break;

        case "edit":
            $nip = isset($_GET['id']) ? $_GET['id'] : '';
            
            
            $sqlEdit = mysqli_query($konek, "SELECT * FROM pegawai WHERE nip = '$nip'");
            if (!$sqlEdit) {
                die("Error pada query: " . mysqli_error($konek));
            }
        
            $e = mysqli_fetch_array($sqlEdit);
            if (!$e) {
                echo "<div class='alert alert-danger'>Data pegawai tidak ditemukan</div>";
                exit;
            }
?>
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Edit Data Pegawai</h3>
            </div>
            <div class="panel-body">
                <form action="aksipegawai.php?act=update" method="POST" class="form-horizontal">
                    <table class="table">
                        <tr>
                            <td width="150px">NIP</td>
                            <td>
                                <input type="text" name="nip" id="nip" class="form-control" value="<?php echo $e['nip']; ?>" readonly>
                            </td>
                        </tr>
                        <tr>
                            <td>Nama Pegawai</td>
                            <td>
                                <input type="text" name="namapegawai" class="form-control" value="<?php echo $e['nama_pegawai']; ?>" required>
                            </td>
                        </tr>
                        <tr>
                            <td>Jabatan</td>
                            <td>
                                <select class="form-control" name="jabatan" id="" required>
                                    <option value="">-Pilih-</option>
                                    <?php
                                    $sql = mysqli_query($konek, "SELECT * FROM jabatan ORDER BY kode_jabatan ASC");
                                    while ($d = mysqli_fetch_array($sql)) {
                                        $selected = ($d['kode_jabatan'] == $e['kode_jabatan']) ? 'selected="selected"' : '';
                                        echo "<option value='$d[kode_jabatan]' $selected>$d[nama_jabatan]</option>";
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Golongan</td>
                            <td>
                                <select class="form-control" name="golongan" id="" required>
                                    <option value="">-Pilih-</option>
                                    <?php
                                    $sql = mysqli_query($konek, "SELECT * FROM golongan ORDER BY kode_golongan ASC");
                                    while ($d = mysqli_fetch_array($sql)) {
                                        $selected = ($d['kode_golongan'] == $e['kode_golongan']) ? 'selected="selected"' : '';
                                        echo "<option value='$d[kode_golongan]' $selected>$d[kode_golongan]</option>";
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Status</td>
                            <td>
                                <select name="status" id="" class="form-control" required>
                                    <option value="">-Pilih-</option>
                                    <option value="Menikah" <?php echo ($e['stat'] == 'Menikah') ? 'selected' : ''; ?>>Menikah</option>
                                    <option value="Belum Menikah" <?php echo ($e['stat'] == 'Belum Menikah') ? 'selected' : ''; ?>>Belum Menikah</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Jumlah Anak</td>
                            <td>
                                <input type="number" name="jumlahanak" class="form-control" value="<?php echo $e['jumlah_anak']; ?>" required>
                            </td>
                        </tr>
                        <tr>
                        <td>Pertama Masuk</td>
                        <td>
                        <input type="date" name="hari_pertama" class="form-control" min="0" value="<?php echo $e['hari_pertama']; ?>" required>
                        </td>
                    </tr>
                        <tr>
                            <td></td>
                            <td>
                                <input type="submit" class="btn btn-primary" value="Simpan">
                                <a href="datapegawai.php" class="btn btn-danger">Batal</a>
                            </td>
                        </tr>
                        
                    </table>
                </form>
            </div>
        </div>
<?php
        break;
}
?>
<?php include 'footer.php'; ?>