<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Gaji Karyawan</title>

    <!-- Bootstrap -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html{
        position: relative;
        min-height: 100%;
        }
        body{
        background-image: url('assets/img/bg-blur.png');
        background-size: cover; 
        background-repeat: no-repeat; 
        background-position: center; 
        }
        body .container{
        margin-top: 150px;
        }




    </style>
  </head>
  <body>
  <div class="container">
    <div class="col-md-4 col-md-offset-4">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title"><span class="glyphicon glyphicon-lock"></span></span> LOGIN APLIKASI PENGGAJIAN</h3>
                
            </div>
            <div class="panel-body">
            <center>
            <img src="assets/img/uin.png" alt="logo" class="logo" style="height: 150px;" >
            </center>

                <?php
                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        include "koneksi.php";

                       
                        $user = $_POST['username'];
                        $pass = $_POST['password'];
                        $p = md5($pass);

                        
                        if ($user == "" || $pass == "") {
                            ?>
                            <div class="alert alert-warning" role="alert">Username dan password tidak boleh kosong</div>
                            <?php
                        } else {
                            // Query untuk login
                            $sqlLogin = mysqli_query($konek, "SELECT * FROM admin WHERE username = '$user' AND password = '$p'");
                            $jml = mysqli_num_rows($sqlLogin);

                            if ($jml > 0) {
                                session_start();
                                $d = mysqli_fetch_array($sqlLogin);

                                $_SESSION['login'] = TRUE;
                                $_SESSION['id'] = $d['idadmin'];
                                $_SESSION['username'] = $d['username'];
                                $_SESSION['namalengkap'] = $d['namalengkap'];

                                header('Location: index.php');
                                exit;
                            } else {
                                ?>
                                <div class="alert alert-danger" role="alert">Username atau password salah</div>
                                <?php
                            }
                        }
                    }
                    ?>
                <form action="" method="POST" role="form">
                    <div class="form-group">
                        <input type="text" class="form-control" name="username" placeholder="Username">
                    </div> 

                    <div class="form-group" style="margin-top: 15px;">
                        <input type="password" class="form-control" name="password" placeholder="Password">
                    </div>

                    <div class="form-group" style="margin-top: 15px;">
                        <input type="submit" class="btn btn-primary btn-block" value="Login">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) 
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>-->
    <script src="assets/js/jquery.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="assets/js/bootstrap.min.js"></script>
  </body>
</html>