<?php 
    $konek = mysqli_connect("localhost","root","")
        or die ("Koneksi Kedatabase Gagal");

    mysqli_select_db($konek,"dbgaji")
        or die ("Data Base Yang dipilih tidak ada");
?>   