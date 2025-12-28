<?php
ob_start();
session_start();
$nama_admin = $_SESSION['nama_admin'];
$id_admin = $_SESSION['id_admin'];
$isLoggedIn = $_SESSION['isLoggedIn'];
if($isLoggedIn != '2'){
    session_destroy();
    header('Location: login.php');
}
ob_flush(); ?>