<?php
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");

require_once("../super/koneksi/koneksi.php");
require_once("../class/module.php");

// Ambil variabel pada $_POST
$username			= $_POST["username"];
$password			= $_POST["password"];
$nama				= $_POST["nama"];
$sex				= $_POST["sex"];
$alamat			= $_POST["alamat"];
$grupuser			= "2";
$kodepos			= $_POST["kodepos"];
$kota				= $_POST["kota"];
$phone			= $_POST["phone"];
$hp				= $_POST["hp"];
$ym				= $_POST["ym"];
$tanggal1			= date("d-m-Y");
$tanggal			= yyyymmdd($tanggal1);

$sql="INSERT INTO tb_customer(grupuser, email, password,nama, sex, alamat, kota, kodepos, telpon, hp, ym, tgldaftar,username) 		
	VALUES('$grupuser','$username','$password', '$nama', '$sex','$alamat', '$kota',  '$kodepos', '$phone', '$hp', '$ym','$tanggal','$username')"; 
$qry = mysql_query($sql) or die(mysql_error());



$sql_setting="select * from tb_setting where id='1'";
$qry_setting=mysql_query($sql_setting);
$row_setting=mysql_fetch_array($qry_setting);

$headers  = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
$headers .= "Reply-To: ".$username." <".$username.">\r\n"; 
$headers .= "Return-Path: ".$username." <".$username.">\r\n"; 
$headers .= 'From: <'.$row_setting['email'].'>' . "\r\n";
$to=$username;
$subject="Registrasi Customer baru dari $nama";
$message=page("regselesai");

mail($to, $subject, $message, $headers);	


$headers  = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
$headers .= "Reply-To: ".$row_setting['email']." <".$row_setting['email'].">\r\n"; 
$headers .= "Return-Path: Utama Laundry <".$row_setting['email'].">\r\n"; 
$headers .= 'From: <'.$row_setting['email'].'>' . "\r\n";
$to=$row_setting['email'];
$subject="registrasi agen baru";

$message='
<div><b>Nama</b> :'. $nama .'</div>
<div><b>Email</b> :'. $username .'</div>
<div><b>Alamat</b> :'. $alamat .'</div>
<div><b>Kota</b> :'. $kota.'</div>
<div><b>Nomor HP</b> :'. $hp.'</div>
<div><b>Tgl. Daftar</b> :'. $tanggal.'</div>
';

mail($to, $subject, $message, $headers);	

echo $message;
  
?>
