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

        
        <link href="../plugins/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="../plugins/datatables/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        
        <link href="../plugins/datatables/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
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
                            <li>
                                <a href="diagnosa.php" class="waves-effect"><i class="mdi mdi-account-search"></i><span> DATA DIAGNOSA </span></a>
                            </li>
                            <li>
                                <a href="logout.php" class="waves-effect"><i class="mdi mdi-logout"></i><span> LOGOUT </span></a>
                            </li>

                        </ul>
                    </div>
                    <div class="clearfix"></div>
                </div> <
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
                                    <h3 class="page-title">DATA PASIEN</h3>
                                </li>
                            </ul>

                            <div class="clearfix"></div>
                        </nav>

                    </div>

                    

                    <div class="page-content-wrapper">

                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-9">
                                    <div class="card m-b-20">
                                        <div class="card-body">

                                            <h4 class="mt-0 header-title"><button type="submit" class="btn btn-primary waves-effect waves-light m-r-5" data-toggle="modal" data-target="#tambah">TAMBAH PASIEN</button></h4>
											<div id="tambah" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
												<div class="modal-dialog">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title mt-0" id="myModalLabel">Tambah Data Pasien</h5>
															<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
														</div>
														<form action="" method="post">
														<div class="modal-body">
															<div class="form-group">
																<label>Nama Lengkap</label>
																<input type="text" class="form-control" required="" name="nama" oninput="this.value = this.value.replace(/[^A-Za-z .]/g, '').replace(/(\..*)\./g, '$1');">
															</div>
															<div class="form-group">
																<label>Nomor Ponsel</label>
																<input type="text" class="form-control" required="" name="no_hp" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
															</div>
															<div class="form-group">
																<label>Jenis Kelamin</label>
																<select name="gender" class="form-control" id="">
																	<option value="LAKI-LAKI">LAKI-LAKI</option>
																	<option value="PEREMPUAN">PEREMPUAN</option>
																</select>
															</div>
															<div class="form-group">
																<label>Umur</label>
																<input type="text" class="form-control" required="" name="umur" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
															</div>
															<div class="form-group">
																<label>Password</label>
																<input type="password" class="form-control" required="" name="password">
															</div>
														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">BATAL</button>
															<button type="submit" class="btn btn-primary waves-effect waves-light" name="tambah">SIMPAN</button>
														</div>
														</form>
													</div>
												</div>
											</div>
											<?php 				
												if(isset($_POST['tambah'])){
													$nama		= $_POST['nama'];
													$no_hp		= $_POST['no_hp'];
													$umur		= $_POST['umur'];
													$gender		= $_POST['gender'];
													$password	= md5($_POST['password']);

													$input  	= "insert into pasien (nama, no_hp, umur, gender, password) values ('$nama','$no_hp','$umur','$gender','$password')";
													$query_input= mysql_query($input);

													if($query_input) {
														$sukses = "<div class='alert alert-success' role='alert'>Well done! Data Pasien <strong>$nama</strong> berhasil tersimpan di database</div><br>";
													} else { 
														$gagal 	= "<div class='alert alert-danger' role='alert'>Oh snap! Tambah Data Pasien GAGAL ! Mohon periksa kembali</div>".mysql_error();
													}
												}

												if(isset($_POST['hapus'])){
													$nama		= $_POST['nama'];
													$id_pasien	= $_POST['id_pasien'];

													$input  	= "delete from pasien where id_pasien ='$id_pasien'";
													$query_input= mysql_query($input);

													if($query_input) {
														$sukses = "<div class='alert alert-success' role='alert'>Well done! Data Pasien <strong>$nama</strong> berhasil dihapus dari database</div><br>";
													} else {
														$gagal 	= "<div class='alert alert-danger' role='alert'>Oh snap! Hapus Pasien Gagal ! Mohon ulangi kembali</div>";
													}
												}

												if(isset($_POST['edit'])){
													$nama		= $_POST['nama'];
													$no_hp		= $_POST['no_hp'];
													$umur		= $_POST['umur'];
													$gender		= $_POST['gender'];
													$id_pasien	= $_POST['id_pasien'];

													$input  	= "update pasien set nama ='" . $nama . "', no_hp ='" . $no_hp . "', umur ='" . $umur . "', gender ='" . $gender . "' where id_pasien ='" . $id_pasien . "'";
													$query_input= mysql_query($input);

													if($query_input) {
														$sukses = "<div class='alert alert-success' role='alert'>Well done! Data Pasien <strong>$nama</strong> berhasil dirubah</div><br>";
													} else {
														$gagal 	= "<div class='alert alert-danger' role='alert'>Oh snap! Ubah data Pasien GAGAL ! Mohon periksa kembali</div>".mysql_error();
													}
												}		

												if(isset($sukses)) { echo $sukses; }
												if(isset($gagal)) { echo $gagal; } 
											?>
                                            <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Nama Pasien</th>
                                                        <th>Nomor Ponsel</th>
                                                        <th>Umur</th>
                                                        <th>Jenis Kelamin</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>


                                                <tbody>
													<?php
														$no=0;
														$query = mysql_query("select * from pasien");
														while ($row = mysql_fetch_array($query)) {
														$no++;
													?>
													<tr>
                                                        <td><?php echo $no; ?></td>
														<td><?php echo $row['nama']; ?></td>
                                                        <td><?php echo $row['no_hp']; ?></td>
                                                        <td><?php echo $row['umur']; ?> Tahun</td>
                                                        <td><?php echo $row['gender']; ?></td>
                                                        <td>
															<div class="btn-group m-b-10">
																<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">AKSI</button>
																<div class="dropdown-menu">
																	<a class="dropdown-item" href="#" data-toggle="modal" data-target="#edit<?php echo $no; ?>">EDIT</a>
																	<a class="dropdown-item" href="#" data-toggle="modal" data-target="#hapus<?php echo $no; ?>">HAPUS</a>
																</div>
															</div>
														</td>
                                                    </tr>
													<div id="edit<?php echo $no; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
														<div class="modal-dialog">
															<div class="modal-content">
																<div class="modal-header">
																	<h5 class="modal-title mt-0" id="myModalLabel">Edit Data Pasien</h5>
																	<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
																</div>
																<form action="" method="post">
																<div class="modal-body">
																	<div class="form-group">
																		<label>Nama Lengkap</label>
																		<input type="text" class="form-control" required="" name="nama" value="<?php echo $row['nama']; ?>" oninput="this.value = this.value.replace(/[^A-Za-z .]/g, '').replace(/(\..*)\./g, '$1');">
																	</div>
																	<div class="form-group">
																		<label>Nomor Ponsel</label>
																		<input type="text" class="form-control" required="" name="no_hp" value="<?php echo $row['no_hp']; ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
																	</div>
																	<div class="form-group">
																		<label>Jenis Kelamin</label>
																		<select name="gender" class="form-control" id="">
																			<option value="LAKI-LAKI" <?php if($row['gender']=='LAKI_LAKI'){ echo 'selected'; } ?>>LAKI-LAKI</option>
																			<option value="PEREMPUAN" <?php if($row['gender']=='PEREMPUAN'){ echo 'selected'; } ?>>PEREMPUAN</option>
																		</select>
																	</div>
																	<div class="form-group">
																		<label>Umur</label>
																		<input type="text" class="form-control" required="" name="umur" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" value="<?php echo $row['umur']; ?>">
																	</div>
																	<input type="hidden" name="id_pasien" value="<?php echo $row['id_pasien']; ?>">
																</div>
																<div class="modal-footer">
																	<button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">BATAL</button>
																	<button type="submit" class="btn btn-primary waves-effect waves-light" name="edit">EDIT</button>
																</div>
																</form>
															</div>
														</div>
													</div>
													<div id="hapus<?php echo $no; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
														<div class="modal-dialog">
															<div class="modal-content">
																<div class="modal-header">
																	<h5 class="modal-title mt-0" id="myModalLabel">Hapus Data Pasien</h5>
																	<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
																</div>
																<form action="" method="post">
																<div class="modal-body">
																	<h5>Yakin akan menghapus data pasien <strong><?php echo $row['nama']; ?></strong> ?</h5>
																	<input type="hidden" name="id_pasien" value="<?php echo $row['id_pasien']; ?>">
																	<input type="hidden" name="nama" value="<?php echo $row['nama']; ?>">
																</div>
																<div class="modal-footer">
																	<button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">BATAL</button>
																	<button type="submit" class="btn btn-danger waves-effect waves-light" name="hapus">HAPUS</button>
																</div>
																</form>
															</div>
														</div>
													</div>
													<?php } ?>
												</tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div> 
                            </div> 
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
        <script src="../plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="../plugins/datatables/dataTables.bootstrap4.min.js"></script>
        <script src="../plugins/datatables/dataTables.buttons.min.js"></script>
        <script src="../plugins/datatables/buttons.bootstrap4.min.js"></script>
        <script src="../plugins/datatables/jszip.min.js"></script>
        <script src="../plugins/datatables/pdfmake.min.js"></script>
        <script src="../plugins/datatables/vfs_fonts.js"></script>
        <script src="../plugins/datatables/buttons.html5.min.js"></script>
        <script src="../plugins/datatables/buttons.print.min.js"></script>
        <script src="../plugins/datatables/buttons.colVis.min.js"></script>
        <script src="../plugins/datatables/dataTables.responsive.min.js"></script>
        <script src="../plugins/datatables/responsive.bootstrap4.min.js"></script>
        <script src="../assets/pages/datatables.init.js"></script>
        <script src="../assets/js/app.js"></script>

    </body>
</html>