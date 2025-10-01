<?php
session_start();
include 'koneksi.php';

// Cek apakah pengguna sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['act'])) {
    if ($_GET['act'] == 'insert') {
        // Ambil data dari form
        $nip = trim($_POST['nip']); 
        $nama = trim($_POST['namapegawai']); 
        $jab = trim($_POST['jabatan']);
        $gol = trim($_POST['golongan']);
        $status = trim($_POST['status']);
        $anak = isset($_POST['jumlahanak']) ? $_POST['jumlahanak'] : '';
        $p= trim($_POST['hari_pertama']);

        // Validasi form tidak boleh kosong, tapi memperbolehkan nilai 0 untuk jumlah anak
        if (empty($nip) || empty($nama) || empty($jab) || empty($gol) || empty($status) || !isset($_POST['jumlahanak'])) {
            echo "Form belum lengkap!";
        } else {
            // Query untuk menyimpan data
            $simpan = mysqli_query($konek, "INSERT INTO pegawai (nip, nama_pegawai, kode_jabatan, kode_golongan, stat, jumlah_anak, hari_pertama) 
                                            VALUES ('$nip', '$nama', '$jab', '$gol', '$status', '$anak', '$p')");

            if ($simpan) {
                header("Location: datapegawai.php?e=sukses");
            } else {
                header("Location: datapegawai.php?e=gagal");
            }
            exit;
        }
    } 
    elseif ($_GET['act'] == 'update') {
        // Ambil data dari form
        $nip = trim($_POST['nip']);
        $nama = trim($_POST['namapegawai']);
        $jabatan = trim($_POST['jabatan']);
        $golongan = trim($_POST['golongan']);
        $status = trim($_POST['status']);
        $jumlahanak = isset($_POST['jumlahanak']) ? $_POST['jumlahanak'] : '';
        $p= trim($_POST['hari_pertama']); 

        // Validasi form tidak boleh kosong, tapi memperbolehkan nilai 0 untuk jumlah anak
        if (empty($nip) || empty($nama) || empty($jabatan) || empty($golongan) || empty($status) || !isset($_POST['jumlahanak'])) {
            echo "Form belum lengkap!";
        } else {
            // Query untuk update data
            $update = mysqli_query($konek, "UPDATE pegawai SET 
                                            nama_pegawai = '$nama',
                                            kode_jabatan = '$jabatan',
                                            kode_golongan = '$golongan',
                                            stat = '$status',
                                            jumlah_anak = '$jumlahanak',
                                            hari_pertama = '$p'
                                            WHERE nip = '$nip'");

            if ($update) {
                header("Location: datapegawai.php?e=sukses");
            } else {
                header("Location: datapegawai.php?e=gagal");
            }
            exit;
        }
    }elseif ($_GET['act'] == 'delete') {
        $nip = $_GET['id'];
        
        
        mysqli_begin_transaction($konek);
        
        try {
            
            $hapus_gaji = mysqli_query($konek, "DELETE FROM master_gaji WHERE nip = '$nip'");
            
            
            $hapus_pegawai = mysqli_query($konek, "DELETE FROM pegawai WHERE nip = '$nip'");
            
            
            mysqli_commit($konek);
            header("Location: datapegawai.php?e=sukses");
        } catch (Exception $e) {
            
            mysqli_rollback($konek);
            header("Location: datapegawai.php?e=gagal");
        }
        exit;
    }
    else {
        header("Location: datapegawai.php");
        exit;
    }
} else {
    header("Location: datapegawai.php");
    exit;
}
?>