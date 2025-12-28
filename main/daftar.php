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
                        PENDAFTARAN
                    </h3>

                    <div class="p-3">
                        <h4 class="font-18 m-b-5 text-center">SISTEM PAKAR</h4>
                        <p class="text-muted text-center">DETEKSI AWAL TBC</p>
						<?php 
							if(isset($_POST['daftar'])){
								$nama	 	= $_POST['nama'];
								$no_hp	 	= $_POST['no_hp'];
								$gender	 	= $_POST['gender'];
								$umur	 	= $_POST['umur'];
								$password 	= md5($_POST['password']);
								$sql 		= "select * from pasien where no_hp='".$no_hp."'";
								$query 		= mysql_query($sql) or die (mysql_error());
								// pengecekan query valid atau tidak
								if($query){
									$row = mysql_num_rows($query);
									$rows = mysql_fetch_array($query);
									// jika $row > 0 atau username dan password ditemukan
									if($row > 0){
										echo 				
											"<div class='alert bg-danger text-white' align='center'>
												<strong>Oh snap!</strong> Nomor Handphone sudah terdaftar. mohon ulangi kembali !
											</div>";
									}else{
										$input  		= "insert into pasien (nama, no_hp, gender, umur, password) values ('$nama','$no_hp','$gender','$umur','$password')";
										$query_input 	= mysql_query($input);
										echo 				
											"<div class='alert bg-success text-white' align='center'>
												Pendaftaran Berhasil. mohon kembali ke halaman login untuk dapat masuk kedalam sistem !
											</div>";
									}
								}
							}
						?>
                        <form class="form-horizontal m-t-30" action="" method="post">

                            <div class="form-group">
                                <label for="useremail">Nama Lengkap</label>
                                <input type="text" class="form-control" id="useremail" name="nama" required oninput="this.value = this.value.replace(/[^A-Za-z .]/g, '').replace(/(\..*)\./g, '$1');">
                            </div>

                            <div class="form-group">
                                <label for="username">Nomor Ponsel</label>
                                <input type="text" class="form-control" id="username" name="no_hp" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required>
                            </div>
							
							<div class="form-group">
                                <label for="username">Jenis Kelamin</label>
								<select name="gender" id="" class="form-control">
									<option value="LAKI-LAKI">LAKI-LAKI</option>
									<option value="PEREMPUAN">PEREMPUAN</option>
								</select>
                            </div>
							
							<div class="form-group">
                                <label for="username">Umur</label>
                                <input type="text" class="form-control" id="username" name="umur" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" required>
                            </div>

                            <div class="form-group">
                                <label for="userpassword">Password</label>
                                <input type="password" class="form-control" id="userpassword" name="password" required>
                            </div>

                            <div class="form-group row m-t-20">
                                <div class="col-12 text-center">
                                    <button class="btn btn-primary w-md waves-effect waves-light" type="submit" name="daftar">DAFTAR</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

            <div class="m-t-40 text-center">
                <p class="text-white">Sudah Punya Akun ? <a href="login.php" class="font-500 font-14 text-white font-secondary"> Login Disini</a> </p>
                <p class="text-white">© <?php echo date('Y'); ?> UNISNU. Crafted with <i class="mdi mdi-heart text-danger"></i> by Khoirul Mizan</p>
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