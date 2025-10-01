<?php
session_start();
if(!isset($_SESSION['login'])){
    header('Location:login.php');
}
include 'koneksi.php'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi penggajian</title>

    <!-- Bootstrap core CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">    
    <link href="assets/style.css" rel="stylesheet">
    
    <style>
        .navbar-default {
            background-color:#337AB7; 
            border: none;
            min-height: 60px; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .navbar-default .navbar-brand,
        .navbar-default .navbar-nav > li > a {
            color: #666;
            padding-top: 20px; 
            padding-bottom: 10px; 
            transition: color 0.3s ease;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            font-weight: 600;
            font-size: 18px;
            height: 50px;
            padding: 10px 15px;
        }

        .company-logo {
            height: 60px;
            margin-right: 30px;
        }

        .navbar-nav > li > a {
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        .navbar-nav > li > a:hover {
            color:rgb(10, 117, 224) !important; /* Warna ungu saat hover */
            background-color: transparent !important;
        }

        .navbar-right {
            margin-right: 0;
        }

        .logout-btn {
            background-color:rgb(252, 9, 9); 
            color: white !important;
            border-radius: 4px;
            margin: 8px 0;
            padding: 6px 15px !important;
            transition: background-color 0.3s ease;
        }

        .logout-btn:hover {
            background-color:rgb(250, 59, 59);
        }

        
        .navbar-default .navbar-nav > .active > a,
        .navbar-default .navbar-nav > .active > a:hover,
        .navbar-default .navbar-nav > .active > a:focus {
            background-color: transparent;
            color:rgb(0, 0, 0);
        }

        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 20px;
            }
            
            .company-logo {
                height: 25px;
            }
        }
        body {
        padding-top: 60px; /* Sesuaikan dengan kebutuhan, bisa 60px, 70px, atau 80px */
    }
    
    .container {
        padding: 15px;
        margin-top: 20px; 
        background-color: #fff;
        border-radius: 5px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    </style>
</head>
<body>
    <nav class="navbar navbar-default navbar-fixed-top">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#">
                    <img src="assets/img/uin.png" alt="Logo Perusahaan" class="company-logo">
                    RAFA PAY
                </a>
            </div>
            <div id="navbar" class="collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active"><a href="index.php">Beranda</a></li>
                    <li><a href="datajabatan.php">Data Jabatan</a></li>
                    <li><a href="datagolongan.php">Data Golongan</a></li>
                    <li><a href="datapegawai.php">Pegawai</a></li>
                    <li><a href="data_kehadiran.php">Kehadiran</a></li>
                    <li><a href="data_penggajian.php">Gaji</a></li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="Logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Scripts -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.dropdown-toggle').dropdown();
        });
    </script>
</body>
</html>