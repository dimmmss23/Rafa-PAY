<?php
session_start();
include 'koneksi.php';

// Cek apakah pengguna sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit; // Pastikan skrip berhenti setelah redirect
}

// Cek aksi yang dikirim melalui GET
if (isset($_GET['act'])) {
    if ($_GET['act'] == 'insert') {
        // Ambil data dari form
        $kode = $_POST['kode_jabatan']; // Perbaikan nama variabel
        $nama = $_POST['nama_jabatan']; // Menghapus hash md5 karena tidak perlu
        $gapok = $_POST['gapok'];
        $tunj = $_POST['tunjangan_jabatan'];

        // Validasi form tidak boleh kosong
        if (empty($kode) || empty($nama) || empty($gapok) || empty($tunj)) {
            echo "Form belum lengkap!";
        } else {
            // Query untuk menyimpan data
            $simpan = mysqli_query($konek, "INSERT INTO jabatan (kode_jabatan, nama_jabatan, gapok, tunjangan_jabatan) 
                                            VALUES ('$kode', '$nama', '$gapok', '$tunj')");

            if ($simpan) {
                header("Location: datajabatan.php?e=sukses");
            } else {
                header("Location: datajabatan.php?e=gagal");
            }
            exit; 
        }
    } elseif ($_GET['act'] == 'update') {
        // Ambil data dari form
        $kode = $_POST['kode_jabatan']; 
        $nama = $_POST['nama_jabatan']; 
        $gapok = $_POST['gapok'];
        $tunj = $_POST['tunjangan_jabatan'];

        // Validasi form tidak boleh kosong
        if (empty($kode) || empty($nama) || empty($gapok) || empty($tunj)) {
            echo "Form belum lengkap!";
        } else {
            // Query untuk mengupdate data
            $update = mysqli_query($konek, "UPDATE jabatan 
                                            SET nama_jabatan = '$nama', gapok = '$gapok', tunjangan_jabatan = '$tunj' 
                                            WHERE kode_jabatan = '$kode'");

            if ($update) {
                header("Location: datajabatan.php?e=sukses");
            } else {
                header("Location: datajabatan.php?e=gagal");
            }
            exit; 
        }
    } elseif ($_GET['act'] == 'delete') {
        $kode_jabatan = $_GET['kode_jabatan'];
        
        // Cek apakah ada pegawai yang menggunakan jabatan ini
        $cek_pegawai = mysqli_query($konek, "SELECT COUNT(*) as jumlah FROM pegawai WHERE kode_jabatan = '$kode_jabatan'");
        $data_pegawai = mysqli_fetch_assoc($cek_pegawai);
        
        if ($data_pegawai['jumlah'] > 0) {
            // Jika ada pegawai yang menggunakan jabatan ini
            $_SESSION['pesan'] = "Jabatan tidak dapat dihapus karena masih digunakan oleh " . $data_pegawai['jumlah'] . " pegawai!";
            header("Location: datajabatan.php?e=gagal");
            exit;
        }
        
        // Jika tidak ada pegawai yang menggunakan, lakukan penghapusan
        $hapus = mysqli_query($konek, "DELETE FROM jabatan WHERE kode_jabatan = '$kode_jabatan'");
    
        if ($hapus) {
            $_SESSION['pesan'] = "Data jabatan berhasil dihapus!";
            header("Location: datajabatan.php?e=sukses");
        } else {
            $_SESSION['pesan'] = "Gagal menghapus data jabatan!";
            header("Location: datajabatan.php?e=gagal");
        }
        exit;
    } else {
        header("Location: datajabatan.php");
        exit;
    }
    } else {
        header("Location: datajabatan.php");
        exit;
    }
    ?>
<?php if(isset($_SESSION['pesan'])) { ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <?php 
            echo $_SESSION['pesan'];
            unset($_SESSION['pesan']); 
            ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php } ?>