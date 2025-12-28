<?php include "sesi.php";
include "../koneksi.php"; ?>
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
                                <a href="analisa.php" class="waves-effect"><i class="mdi mdi-pencil"></i><span> MULAI DIAGNOSA </span></a>
                            </li>
                            <li>
                                <a href="diagnosa.php" class="waves-effect"><i class="mdi mdi-account-search"></i><span> DATA DIAGNOSA </span></a>
                            </li>
							<li>
                                <a href="rs.php" class="waves-effect"><i class="mdi mdi-hospital"></i><span> DATA RUMAH SAKIT </span></a>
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
                                    <h3 class="page-title">MULAI DIAGNOSA</h3>
                                </li>
                            </ul>

                            <div class="clearfix"></div>
                        </nav>

                    </div>

                    

                    <div class="page-content-wrapper">

                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card m-b-20">
                                        <div class="card-body">

                                            <h4 class="mt-0 header-title" align="center">MOHON MENJAWAB SELURUH PERTANYAAN YANG ADA</h4><br><br>
											<form action="hasil.php" method="post">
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
														$query = mysql_query("select * from gejala");
														while ($row = mysql_fetch_array($query)) {
														$no++;
													?>
													<tr>
                                                        <td><?php echo $no; ?></td>
														<td>
															<?php echo $row['nama_gejala']; ?>
															<input type="hidden" name="gejala[]" value="<?php echo $row['id_gejala']; ?>">
														</td>
                                                        <td>
															<div class="col-3">
																<select name="bobot[]" id="" class="form-control">
																<?php
																	$query1 = mysql_query("select * from bobot");
																	while ($row1 = mysql_fetch_array($query1)) {
																?>
																	<option value="<?php echo $row1['id_bobot']; ?>"><?php echo $row1['pilihan']; ?></option>
																<?php } ?>
																</select>															
															</div>
														</td>
                                                    </tr>
													<div id="hapus<?php echo $no; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
														<div class="modal-dialog">
															<div class="modal-content">
																<div class="modal-header">
																	<h5 class="modal-title mt-0" id="myModalLabel">Hapus Data Admin</h5>
																	<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
																</div>
																<form action="" method="post">
																<div class="modal-body">
																	<h5>Yakin akan menghapus data admin <strong><?php echo $row['nama_admin']; ?></strong> ?</h5>
																	<input type="hidden" name="id_admin" value="<?php echo $row['id_admin']; ?>">
																	<input type="hidden" name="nama_admin" value="<?php echo $row['nama_admin']; ?>">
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
											<p align="center"><button type="submit" name="kirim" class="btn btn-primary w-md waves-effect waves-light">SUBMIT DIAGNOSA PASIEN</button></p>
											</form>
                                        </div>
                                    </div>
                                </div> 
                            </div> 
                        </div>

                    </div> 

                </div> 

                <footer class="footer">
                    © <?php echo date('Y'); ?> UNISNU <span class="text-muted d-none d-sm-inline-block float-right">Crafted with <i class="mdi mdi-heart text-danger"></i> by Khoirul Mizan</span>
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