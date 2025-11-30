<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= $_GET['id'];
  $idproduk 		= $_GET["idproduk"];
  $idproduk 		= cegahInject($_POST["idproduk"]);
  $tglmulai			= cegahInject($_POST["tglmulai"]);
  $deskripsi		= cegahInject($_POST["deskripsi"]);
  $solusi			= cegahInject($_POST["solusi"]);
  $pic				= cegahInject($_POST["pic"]);
  $status			= cegahInject($_POST["status"]);
  $note				= cegahInject($_POST["note"]);
  
if($status=='selesai'){
	$tglselesai="$tglmulai" ;
} else {
	$tglselesai="";
}
  $sql="INSERT INTO tb_history(idproduk,tglmulai,deskripsi,solusi,pic,tglselesai,status,note) VALUES('$idproduk', '$tglmulai', '$deskripsi', '$solusi', '$pic','$tglselesai','$status', '$note')"; 
  $qry = mysql_query($sql) or die(mysql_error());
   
//$sql1="UPDATE tb_case SET tglselesai='".$tglselesai."', status='".$status."' WHERE id='".$id."' "; 
//$qry1 = mysql_query($sql1) or die(mysql_error());

   
  
?>
