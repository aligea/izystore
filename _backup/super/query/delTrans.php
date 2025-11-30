<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id	  		= $_POST["id"];
  $p			= "headtrans";
  $path			= $_GET['path'];
  
  
  // ambil nofak dulu sebelum dihapus
  $sql_nofak	= "SELECT * FROM tb_headtrans WHERE id = " . $id;
  $res_nofak	= mysql_query($sql_nofak);
  $ds_nofak		= mysql_fetch_array($res_nofak);
  $nofak		= $ds_nofak["nofak"];
  
	$sql="DELETE FROM tb_".$p." WHERE id='".$id."'";
	$qry = mysql_query($sql) or die(mysql_error());
	
	$sql2 = "DELETE FROM tb_detailtrans WHERE nofak = '" . $nofak . "'";
	mysql_query($sql2) or die(mysql_error());

if (isset ($path)){
redirect("../?mod=viewtrans&id=$id&path=$path");
}else{redirect("../?mod=viewtrans&id=$id");
}
?>
