<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $username			= cegahInject($_POST["username"]);
  $password			= cegahInject($_POST["password"]);
  $nama				= cegahInject($_POST["nama"]);
  $sex				= cegahInject($_POST["sex"]);
  $alamat			= cegahInject($_POST["alamat"]);
  $kabupaten		= cegahInject($_POST["kabupaten"]);
  $kecamatan		= cegahInject($_POST["kecamatan"]);
  $negara			= cegahInject($_POST["negara"]);
  $grupuser			= "2";
  $kodepos			= cegahInject($_POST["kodepos"]);
  $kota				= cegahInject($_POST["kota"]);
  $phone			= cegahInject($_POST["phone"]);
  $hp				= cegahInject($_POST["hp"]);
  $ym				= cegahInject($_POST["ym"]);
  $tanggal1			= date("d-m-Y");
  $tanggal			= yyyymmdd($tanggal1);
  $sql="INSERT INTO tb_customer(grupuser, email, password,nama, sex, alamat, kota, kabupaten, kecamatan, negara, kodepos, telpon, hp, ym, tgldaftar) 		
  		VALUES('$grupuser','$username','$password', '$nama', '$sex','$alamat', '$kota', '$kabupaten', '$kecamatan', '$negara', '$kodepos', '$phone', '$hp', '$ym','$tanggal')"; 
  $qry = mysql_query($sql) or die(mysql_error());
   
  
?>
