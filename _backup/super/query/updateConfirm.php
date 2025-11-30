<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id		= cegahInject($_POST["id"]);
  $email	= cegahInject($_POST["email"]);
  $tanggal	= cegahInject($_POST["tanggal"]);
  $invoice	= cegahInject($_POST["invoice"]);
  $total	= cegahInject($_POST["total"]);
  $status	= cegahInject($_POST["status"]);

  $sql="UPDATE tb_confirm SET 
  	email='".$email."', 
	tanggal='".$tanggal."', 
	inv_no='".$invoice."', 
	total='".$total."', 
	status = '$status'
	WHERE id='".$id."'
	"; 
  $qry = mysql_query($sql) or die(mysql_error());  
  echo 'berhasil';
?>
