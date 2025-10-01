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
        $kode = $_POST['kode_golongan']; 
        $nama = $_POST['nama_golongan']; 
        $tunjsi = $_POST['tunjangansi'];
        $tunjanak = $_POST['tunjangananak'];
        $uangmakan = $_POST['uangmakan'];
        $uanglembur = $_POST['uanglembur'];
        $askes = $_POST['askes'];

        // Validasi form tidak boleh kosong
        if (empty($kode) || empty($nama) || empty($tunjsi) || empty($tunjanak) || empty($uangmakan) || empty($uanglembur) || empty($askes)){
            echo "Form belum lengkap!";
        } else {
            // Query untuk menyimpan data
            $simpan = mysqli_query($konek, "INSERT INTO golongan (kode_golongan, nama_golongan,tunjangan_suami_istri, tunjangan_anak, uang_makan, uang_lembur, askes) 
                                            VALUES ('$kode', '$nama', '$tunjsi', '$tunjanak' , '$uangmakan', '$uanglembur', '$askes')");

            if ($simpan) {
                header("Location: datagolongan.php?e=sukses");
            } else {
                header("Location: datagolongan.php?e=gagal");
            }
            exit; 
        }
    } elseif ($_GET['act'] == 'update') {
        // Ambil data dari form
        $kode = $_POST['kode_golongan']; 
        $nama = $_POST['nama_golongan']; 
        $tunjsi = $_POST['tunjangansi'];
        $tunjanak = $_POST['tunjangananak'];
        $uangmakan = $_POST['uangmakan'];
        $uanglembur = $_POST['uanglembur'];
        $askes = $_POST['askes'];

        // Validasi form tidak boleh kosong
        if (empty($kode) || empty($nama) || empty($tunjsi) || empty($tunjanak) || empty($uangmakan) || empty($uanglembur) || empty($askes)){
            echo "Form belum lengkap!";
        } else {
            // Query untuk mengupdate data
            $update = mysqli_query($konek, "UPDATE golongan 
                                SET nama_golongan = '$nama', 
                                    tunjangan_suami_istri = '$tunjsi', 
                                    tunjangan_anak = '$tunjanak', 
                                    uang_makan = '$uangmakan', 
                                    uang_lembur = '$uanglembur', 
                                    askes = '$askes' 
                                WHERE kode_golongan = '$kode'");

            if ($update) {
            header("Location: datagolongan.php?e=sukses");
            } else {
            // Tampilkan error jika terjadi masalah
            echo "Error: " . mysqli_error($konek);
            header("Location: datagolongan.php?e=gagal");
            }
            exit; 
        }
    } elseif ($_GET['act'] == 'delete') {
        $kode_golongan = $_GET['kode_golongan'];
        
        // Cek apakah ada pegawai yang menggunakan golongan ini
        $cek_pegawai = mysqli_query($konek, "SELECT COUNT(*) as jumlah FROM pegawai WHERE kode_golongan = '$kode_golongan'");
        $data_pegawai = mysqli_fetch_assoc($cek_pegawai);
        
        if ($data_pegawai['jumlah'] > 0) {
            // Jika ada pegawai yang menggunakan golongan ini
            $_SESSION['pesan'] = "Golongan tidak dapat dihapus karena masih digunakan oleh " . $data_pegawai['jumlah'] . " pegawai!";
            header("Location: datagolongan.php?e=gagal");
            exit;
        }
        
        // Jika tidak ada pegawai yang menggunakan, lakukan penghapusan
        $hapus = mysqli_query($konek, "DELETE FROM golongan WHERE kode_golongan = '$kode_golongan'");

        if ($hapus) {
            $_SESSION['pesan'] = "Data golongan berhasil dihapus!";
            header("Location: datagolongan.php?e=sukses");
        } else {
            $_SESSION['pesan'] = "Gagal menghapus data golongan!";
            header("Location: datagolongan.php?e=gagal");
        }
        exit;
    }
} else {
    header("Location: datagolongan.php");
    exit;
}
?>