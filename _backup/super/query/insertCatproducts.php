<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $category 		= cegahInject($_POST["category"]);
  $keterangan 		= cegahInject(urldecode($_POST["keterangan"]));
  $status	 		= cegahInject($_POST["status"]);
  $namafile	 		= cegahInject($_POST["namafile"]);
  $path		 		= cegahInject($_POST["path"]);
  $datepicker	 	= date("Y-m-d");


  $sql="INSERT INTO tb_catproducts (parent_id,name,tanggal,description,images,status) VALUES ('".
		$path."','".$category."','".$datepicker."','".$keterangan."','".
				$namafile."','".$status."')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
?>
