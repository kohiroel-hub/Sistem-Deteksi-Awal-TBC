<?php error_reporting(0); ?>
<?php ob_start(); session_start(); include '../koneksi.php'; ?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>SISTEM PAKAR DETEKSI AWAL PENYAKIT TBC MENGGUNAKAN METODE CERTAINTY FACTOR</title>
        <meta content="" name="description" />
        <meta content="Tutut Destri Atmoko" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <link href="../assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="../assets/css/icons.css" rel="stylesheet" type="text/css">
        <link href="../assets/css/style.css" rel="stylesheet" type="text/css">

    </head>


    <body class="fixed-left">
        <div id="preloader"><div id="status"><div class="spinner"></div></div></div>
        <div class="accountbg"></div>
        <div class="wrapper-page">

            <div class="card">
                <div class="card-body">
					<h3 class="text-center m-0">
                        LOGIN PAGE
                    </h3>

                    <div class="p-3">
                        <h4 class="font-18 m-b-5 text-center">SISTEM PAKAR</h4>
                        <p class="text-muted text-center">DETEKSI AWAL TBC</p>
						<?php 
							if(isset($_POST['login'])){
								$no_hp	 	= $_POST['no_hp'];
								$password 	= md5($_POST['password']);
								$sql 		= "select * from pasien where no_hp='".$no_hp."' and password='".$password."'";
								$query 		= mysql_query($sql) or die (mysql_error());
								// pengecekan query valid atau tidak
								if($query){
									$row = mysql_num_rows($query);
									$rows = mysql_fetch_array($query);
									// jika $row > 0 atau username dan password ditemukan
									if($row > 0){
										$_SESSION['isLoggedIn']=1;
										$_SESSION['id_pasien']=$rows['id_pasien'];
										$_SESSION['nama']= $rows['nama'];
										header('Location: index.php');
									}else{
										echo 				
										"<div class='alert bg-danger text-white' align='center'>
											<strong>Oh snap!</strong> Nomor Handphone / Password Salah. Mohon ulangi kembali !
										</div>";
									}
								}

							}
							if(isset($sukses)) { echo $sukses; }
							if(isset($gagal)) { echo $gagal; }
						?>
                        <form class="form-horizontal m-t-30" action="" method="post">

                            <div class="form-group">
                                <label for="username">Nomor Ponsel</label>
                                <input type="text" class="form-control" id="username" name="no_hp" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                            </div>

                            <div class="form-group">
                                <label for="userpassword">Password</label>
                                <input type="password" class="form-control" id="userpassword" name="password">
                            </div>

                            <div class="form-group row m-t-20">
                                <div class="col-sm-12 text-center">
                                    <button class="btn btn-primary w-md waves-effect waves-light" type="submit" name="login">LOGIN</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

            <div class="m-t-40 text-center">
                <p class="text-yellow">Belum Punya Akun ? <a href="daftar.php" class="font-500 font-14 text-white font-secondary"> Daftar Disini </a> </p>
                <p class="text-yellow">© <?php echo date('Y'); ?> UNISNU. <br>Crafted with <i class="mdi mdi-heart text-danger"></i> by Khoirul Mizan</p>
            </div>

        </div>
        <script src="../assets/js/jquery.min.js"></script>
        <script src="../assets/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/modernizr.min.js"></script>
        <script src="../assets/js/jquery.slimscroll.js"></script>
        <script src="../assets/js/waves.js"></script>
        <script src="../assets/js/jquery.nicescroll.js"></script>
        <script src="../assets/js/jquery.scrollTo.min.js"></script>
        <script src="../assets/js/app.js"></script>

    </body>
</html>