<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $kode		 		= cegahInject($_POST["kode"]);
  $nama		 		= cegahInject($_POST["nama"]);
  $price	 		= cegahInject($_POST["price"]);
  $disc		 		= cegahInject($_POST["disc"]);
  $tgl_dari	 		= cegahInject(yyyymmdd($_POST["tgl_dari"]));
  $tgl_exp 			= cegahInject(yyyymmdd($_POST["tgl_exp"]));
  $status 			= cegahInject($_POST["status"]);

  $sql="INSERT INTO tb_voucher(kode,nama,price,disc,tanggal_dari,tanggal_sampai,status) VALUES ('".$kode."','".$nama."','".$price."','".$disc."','".$tgl_dari."','".$tgl_exp."','".$status."')"; 
  $qry = mysql_query($sql) or die(mysql_error());
   echo $sql; 
   
  
?>
