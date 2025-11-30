<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $idproduk 		= cegahInject($_POST["idproduk"]);
  $dealer	 		= cegahInject($_POST["dealer"]);
  $customer 		= cegahInject($_POST["customer"]);
  $tglmulai			= cegahInject($_POST["tglmulai"]);
  $deskripsi		= cegahInject(urldecode($_POST["deskripsi"]));
  $solusi			= cegahInject($_POST["solusi"]);
  $pic				= cegahInject($_POST["pic"]);
  $note				= cegahInject($_POST["note"]);
  $status			= "-";

  $sql="INSERT INTO tb_case(idproduk,dealer,customer,tglmulai,deskripsi,solusi,pic,tglselesai,status) VALUES('$idproduk','$dealer','$customer', '$tglmulai', '$deskripsi', '$solusi', '$pic', '$tglselesai', '$status')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  
?>
