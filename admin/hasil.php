<?php include "sesi.php";
include "../koneksi.php"; ?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>SISTEM PAKAR DETEKSI AWAL PENYAKIT COVID-19 MENGGUNAKAN METODE CERTAINTY FACTOR</title>
        <meta content="" name="description" />
        <meta content="Tutut Destri Atmoko" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <link rel="stylesheet" href="../plugins/jquery-steps/jquery.steps.css">
        <link href="../assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="../assets/css/icons.css" rel="stylesheet" type="text/css">
        <link href="../assets/css/style.css" rel="stylesheet" type="text/css">

    </head>


    <body class="fixed-left">
        <div id="preloader"><div id="status"><div class="spinner"></div></div></div>
        <div id="wrapper">
            <div class="left side-menu">
                <div class="topbar-left">
                </div>

                <div class="sidebar-inner slimscrollleft">
                    <div id="sidebar-menu">
                        <ul>

                            <li class="menu-title">SISTEM PAKAR</li>
                            <li>
                                <a href="index.php" class="waves-effect"><i class="mdi mdi-home"></i> <span> BERANDA </span> </a>
                            </li>
                            <li>
                                <a href="admin.php" class="waves-effect"><i class="mdi mdi-key"></i><span> DATA ADMIN </span></a>
                            </li>
                            <li>
                                <a href="bobot.php" class="waves-effect"><i class="mdi mdi-weight"></i><span> DATA BOBOT </span></a>
                            </li>
                            <li>
                                <a href="gejala.php" class="waves-effect"><i class="mdi mdi-textbox"></i><span> DATA GEJALA </span></a>
                            </li>
                            <li>
                                <a href="hipotesa.php" class="waves-effect"><i class="mdi mdi-percent"></i><span> DATA HIPOTESA </span></a>
                            </li>
                            <li>
                                <a href="pasien.php" class="waves-effect"><i class="mdi mdi-account"></i><span> DATA PASIEN </span></a>
                            </li>
							<li>
                                <a href="rs.php" class="waves-effect"><i class="mdi mdi-hospital"></i><span> DATA RUMAH SAKIT </span></a>
                            </li>
                            <li class="active">
                                <a href="diagnosa.php" class="waves-effect active"><i class="mdi mdi-account-search"></i><span> DATA DIAGNOSA </span></a>
                            </li>
                            <li>
                                <a href="logout.php" class="waves-effect"><i class="mdi mdi-logout"></i><span> LOGOUT </span></a>
                            </li>

                        </ul>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
            <div class="content-page">
                <div class="content">
                    <div class="topbar">

                        <nav class="navbar-custom">

                            <ul class="list-inline float-right mb-0">
                                <li class="list-inline-item dropdown notification-list hidden-xs-down">
                                    <a class="nav-link waves-effect" href="#" id="btn-fullscreen">
                                        <i class="mdi mdi-fullscreen noti-icon"></i>
                                    </a>
                                </li>
                            </ul>
                            <ul class="list-inline menu-left mb-0">
                                <li class="list-inline-item">
                                    <button type="button" class="button-menu-mobile open-left waves-effect">
                                        <i class="ion-navicon"></i>
                                    </button>
                                </li>
                                <li class="hide-phone list-inline-item app-search">
                                    <h3 class="page-title">DIAGNOSA PENYAKIT</h3>
                                </li>
                            </ul>

                            <div class="clearfix"></div>
                        </nav>

                    </div>

                    

                    <div class="page-content-wrapper">

                        <div class="container-fluid">
							<?php 																
								if(isset($_POST['kirim'])){
									$gejala	 			= $_POST['gejala'];
									$bobot				= $_POST['bobot'];
									$jml				= count($gejala);

									$input  			= "insert into diagnosis (tgl_diagnosis, id_hipotesa, id_pasien) values (NOW(),'0','". $_SESSION['id_pasien'] ."')";
									$query_input 		= mysql_query($input);
									$iddiag 			= mysql_insert_id();

									for($x=0;$x<$jml;$x++){
										$input2  		= "insert into detail_diagnosis (pilihan_gejala, pilihan_bobot, id_diagnosis) values ('$gejala[$x]','$bobot[$x]','$iddiag')";
										$query_input2 	= mysql_query($input2);
									}																											

									if($query_input) {
										$sukses 		= "<div class='alert alert-success' role='alert'><strong>Well done! </strong>Data berhasil tersimpan di database.</div>";
									} else $gagal 	= "<div class='alert alert-danger' role='alert'><strong>Oh snap! </strong>Diagnosa GAGAL ! Mohon periksa kembali</div>".mysql_error();
							?>
                            <div class="row">
								<div class="col-12">
                                    <div class="card m-b-20">
                                        <div class="card-body">

                                            <h4 class="mt-0 header-title" align="center">JAWABAN PASIEN</h4><br><br>
                                            <table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Pertanyaan</th>
                                                        <th>Jawaban</th>
                                                    </tr>
                                                </thead>


                                                <tbody>
													<?php
														$no=0;
														$query = mysql_query("select * from detail_diagnosis inner join gejala on detail_diagnosis.pilihan_gejala=gejala.id_gejala inner join bobot on detail_diagnosis.pilihan_bobot=bobot.id_bobot where detail_diagnosis.id_diagnosis='". $iddiag ."'");
														while ($row = mysql_fetch_array($query)) {
														$no++;
													?>
													<tr>
                                                        <td><?php echo $no; ?></td>
														<td>
															<?php echo $row['nama_gejala']; ?>
														</td>
                                                        <td><?php echo $row['pilihan']; ?>
														</td>
                                                    </tr>
													<?php } ?>
												</tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="card m-b-20">
                                        <div class="card-body">

                                            <h4 class="mt-0 header-title">Perkalian CF<sub>user</sub> dan CF<sub>pakar</sub></h4>
                                            <p class="text-muted m-b-30 font-14"></p>
											<table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>CF<sub>user</sub> x CF<sub>pakar</sub></th>
                                                        <th>Hasil</th>
                                                    </tr>
                                                </thead>


                                                <tbody>
													<?php 
													
													$no=0;
													$query = mysql_query("select * from detail_diagnosis inner join gejala on detail_diagnosis.pilihan_gejala=gejala.id_gejala inner join bobot on detail_diagnosis.pilihan_bobot=bobot.id_bobot where detail_diagnosis.id_diagnosis='". $iddiag ."'");
													$rows = mysql_num_rows($query);
													while ($row = mysql_fetch_array($query)) {
													$no++;
													?>
													<tr>
														<td>CF[H,E] <sub><?php echo $no; ?></sub></td>
                                                        <td>
															<?php 
																$cf[$no] = $row['bobot_hipotesa'] * $row['bobot']; 
																echo $cf[$no];
															?>															
														</td>
                                                    </tr>
													<?php } ?>
												</tbody>
                                            </table>       
                                        </div>
                                    </div>
                                </div>
								<div class="col-sm-4">
                                    <div class="card m-b-20">
                                        <div class="card-body">

                                            <h4 class="mt-0 header-title">Perkalian CF<sub>combine</sub></h4>
                                            <p class="text-muted m-b-30 font-14"></p>
											<table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>CF<sub>combine</sub></th>
                                                        <th>Hasil</th>
                                                    </tr>
                                                </thead>


                                                <tbody>
													<tr>
														<td>CF<sub>combine</sub> [H,E] <sub>1</sub></td>
                                                        <td>
															<?php 
																$com[1] = $cf[1]+$cf[2]*(1-$cf[1]); 
																echo $com[1];
															?>															
														</td>
                                                    </tr>
													<?php 
														if($rows>2){
														for($x=2;$x<$rows;$x++){
													?>
													<tr>
														<td>CF<sub>combine</sub> [H,E] <sub><?php echo $x ?></sub></td>
                                                        <td>
															<?php 
																$com[$x] = $com[$x-1]+$cf[$x+1]*(1-$com[$x-1]); 
																echo $com[$x];
															?>															
														</td>
                                                    </tr>
													<?php } } ?>
												</tbody>
                                            </table>       
                                        </div>
                                    </div>
                                </div>
								<div class="col-sm-4">
                                    <div class="card m-b-20">
                                        <div class="card-body">

                                            <h4 class="mt-0 header-title">Persentase Nilai CF</h4>
                                            <p class="text-muted m-b-30 font-14"></p>
											<table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>Persentase CF</th>
                                                        <th>Hasil</th>
                                                    </tr>
                                                </thead>


                                                <tbody>
													<?php 
														if($rows<=2){
													?>
													<tr>
														<td>CF<sub>combine</sub> [H,E] <sub>1</sub></td>
                                                        <td>
															<?php 
																$persen[1] = $com[1]*100; 
																echo $persen[1];
															?>															
														 % </td>
                                                    </tr>
													<?php } else { ?>
													<tr>
														<td>CF<sub>combine</sub> [H,E] <sub><?php echo $rows ?></sub></td>
                                                        <td>
															<?php 
																$persen[1] = $com[$rows-1]*100; 
																echo $persen[1];
															?>															
														 % </td>
                                                    </tr>
													<?php } ?>
												</tbody>
                                            </table>       
                                        </div>
                                    </div>
                                </div>
								<div class="col-sm-12">
                                    <div class="card m-b-20">
                                        <div class="card-body">
											<?php 
												$query1 = mysql_query("select * from hipotesa where persentase >= '". $persen[1] ."' order by persentase asc limit 1");
												while ($row1 = mysql_fetch_array($query1)) {
													$input  	= "update diagnosis set id_hipotesa ='" . $row1['id_hipotesa'] . "' where id_diagnosis ='" . $iddiag . "'";
													$query_input= mysql_query($input);
											?>
                                            <h3 class="page-title" align="center"><strong><?php echo $row1['keterangan'] ?></strong></h3> <br>
											<h4 class="mt-0 header-title" align="center"><a href="rs.php" class="btn btn-primary waves-effect waves-light m-r-5">DAFTAR RUMAH SAKIT</a></h4>
											<?php } ?>
										</div>
                                    </div>
                                </div>
                            </div>
							<?php } ?>
							<?php 																
								if(isset($_GET['id_diagnosis'])){
							?>
							<div class="row">
								<div class="col-12">
                                    <div class="card m-b-20">
                                        <div class="card-body">

                                            <h4 class="mt-0 header-title" align="center">JAWABAN PASIEN</h4><br><br>
                                            <table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Pertanyaan</th>
                                                        <th>Jawaban</th>
                                                    </tr>
                                                </thead>


                                                <tbody>
													<?php
														$no=0;
														$query = mysql_query("select * from detail_diagnosis inner join gejala on detail_diagnosis.pilihan_gejala=gejala.id_gejala inner join bobot on detail_diagnosis.pilihan_bobot=bobot.id_bobot where detail_diagnosis.id_diagnosis='". $_GET['id_diagnosis'] ."'");
														while ($row = mysql_fetch_array($query)) {
														$no++;
													?>
													<tr>
                                                        <td><?php echo $no; ?></td>
														<td>
															<?php echo $row['nama_gejala']; ?>
														</td>
                                                        <td><?php echo $row['pilihan']; ?>
														</td>
                                                    </tr>
													<?php } ?>
												</tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="card m-b-20">
                                        <div class="card-body">

                                            <h4 class="mt-0 header-title">Perkalian CF<sub>user</sub> dan CF<sub>pakar</sub></h4>
                                            <p class="text-muted m-b-30 font-14"></p>
											<table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>CF<sub>user</sub> x CF<sub>pakar</sub></th>
                                                        <th>Hasil</th>
                                                    </tr>
                                                </thead>


                                                <tbody>
													<?php 
													
													$no=0;
													$query = mysql_query("select * from detail_diagnosis inner join gejala on detail_diagnosis.pilihan_gejala=gejala.id_gejala inner join bobot on detail_diagnosis.pilihan_bobot=bobot.id_bobot where detail_diagnosis.id_diagnosis='". $_GET['id_diagnosis'] ."'");
													$rows = mysql_num_rows($query);
													while ($row = mysql_fetch_array($query)) {
													$no++;
													?>
													<tr>
														<td>CF[H,E] <sub><?php echo $no; ?></sub></td>
                                                        <td>
															<?php 
																$cf[$no] = $row['bobot_hipotesa'] * $row['bobot']; 
																echo $cf[$no];
															?>															
														</td>
                                                    </tr>
													<?php } ?>
												</tbody>
                                            </table>       
                                        </div>
                                    </div>
                                </div>
								<div class="col-sm-4">
                                    <div class="card m-b-20">
                                        <div class="card-body">

                                            <h4 class="mt-0 header-title">Perkalian CF<sub>combine</sub></h4>
                                            <p class="text-muted m-b-30 font-14"></p>
											<table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>CF<sub>combine</sub></th>
                                                        <th>Hasil</th>
                                                    </tr>
                                                </thead>


                                                <tbody>
													<tr>
														<td>CF<sub>combine</sub> [H,E] <sub>1</sub></td>
                                                        <td>
															<?php 
																$com[1] = $cf[1]+$cf[2]*(1-$cf[1]); 
																echo $com[1];
															?>															
														</td>
                                                    </tr>
													<?php 
														if($rows>2){
														for($x=2;$x<$rows;$x++){
													?>
													<tr>
														<td>CF<sub>combine</sub> [H,E] <sub><?php echo $x ?></sub></td>
                                                        <td>
															<?php 
																$com[$x] = $com[$x-1]+$cf[$x+1]*(1-$com[$x-1]); 
																echo $com[$x];
															?>															
														</td>
                                                    </tr>
													<?php } } ?>
												</tbody>
                                            </table>       
                                        </div>
                                    </div>
                                </div>
								<div class="col-sm-4">
                                    <div class="card m-b-20">
                                        <div class="card-body">

                                            <h4 class="mt-0 header-title">Persentase Nilai CF</h4>
                                            <p class="text-muted m-b-30 font-14"></p>
											<table class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>Persentase CF</th>
                                                        <th>Hasil</th>
                                                    </tr>
                                                </thead>


                                                <tbody>
													<?php 
														if($rows<=2){
													?>
													<tr>
														<td>CF<sub>combine</sub> [H,E] <sub>1</sub></td>
                                                        <td>
															<?php 
																$persen[1] = $com[1]*100; 
																echo $persen[1];
															?>															
														 % </td>
                                                    </tr>
													<?php } else { ?>
													<tr>
														<td>CF<sub>combine</sub> [H,E] <sub><?php echo $rows ?></sub></td>
                                                        <td>
															<?php 
																$persen[1] = $com[$rows-1]*100; 
																echo $persen[1];
															?>															
														 % </td>
                                                    </tr>
													<?php } ?>
												</tbody>
                                            </table>       
                                        </div>
                                    </div>
                                </div>
								<div class="col-sm-12">
                                    <div class="card m-b-20">
                                        <div class="card-body">
											<?php 
												$query1 = mysql_query("select * from hipotesa where persentase >= '". $persen[1] ."' order by persentase asc limit 1");
												while ($row1 = mysql_fetch_array($query1)) {
											?>
                                            <h3 class="page-title" align="center"><strong><?php echo $row1['keterangan'] ?></strong></h3> <br>
											<h4 class="mt-0 header-title" align="center"><a href="rs.php" class="btn btn-primary waves-effect waves-light m-r-5">DAFTAR RUMAH SAKIT</a></h4>
											<?php } ?>
										</div>
                                    </div>
                                </div>
                            </div>
							<?php } ?>
                        </div>

                    </div> 

                </div> 

                <footer class="footer">
                    © <?php echo date('Y'); ?> Universitas Pamulang <span class="text-muted d-none d-sm-inline-block float-right">Crafted with <i class="mdi mdi-heart text-danger"></i> by Tutut Destri Atmoko</span>
                </footer>

            </div>

        </div>
        <script src="../assets/js/jquery.min.js"></script>
        <script src="../assets/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/modernizr.min.js"></script>
        <script src="../assets/js/jquery.slimscroll.js"></script>
        <script src="../assets/js/waves.js"></script>
        <script src="../assets/js/jquery.nicescroll.js"></script>
        <script src="../assets/js/jquery.scrollTo.min.js"></script>


        <script src="../plugins/jquery-steps/jquery.steps.min.js"></script>
        <script src="../assets/js/app.js"></script>

        <script>
            $(function ()
            {
                $("#form-horizontal").steps({
                    headerTag: "h3",
                    bodyTag: "fieldset",
                    transitionEffect: "slide"
                });
            });
        </script>

    </body>
</html>