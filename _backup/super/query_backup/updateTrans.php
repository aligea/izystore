<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $nofak 			= cegahInject($_POST["nofak"]);
  $email	 		= cegahInject($_POST["email"]);
  $tracking	 		= cegahInject($_POST["tracking"]);
  $status 			= cegahInject($_POST["status"]);
  $kulirservice 	= cegahInject($_POST["kulirservice"]);
  $gambar_shipping	= cegahInject($_POST["gambar_shipping"]);

if($status=="done" or $status=="prosessing"){
	 $tracking=$tracking;
} else{ $status=="pending";
		$tracking="";
}

  $sql="UPDATE tb_headtrans SET status='".$status."',tracking='".$tracking."',kulirservice='".$kulirservice."', gambar_shipping='" . $gambar_shipping . "' WHERE id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());  
?>
