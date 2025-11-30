<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
	$id	  		= cegahInject($_POST["auth_id"]);
	$m			= cegahInject($_POST["action"]);


	if($m=="aktif"){
		$status='Y';
	}else{
		$status='N';
	}
	$sqlstatus="update tb_customer set status='$status' where id='".$id."'";
	
	$qrystatus=mysql_query($sqlstatus);
	echo $id;
?>
