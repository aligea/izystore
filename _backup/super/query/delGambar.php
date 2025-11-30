<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id	  		= $_GET["id"];
  $p			= $_GET["p"];

// query unuk dptkn nm file
sql="select * from tb_".$p." WHERE id='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());
$row= mysql_fetch_array($qry);
// hapus nm file dgn unlink
unlink("images/kategori/".$row['images']);
// update kosongkn field images

$images = cegahInject($_POST['images'];
$sql="UPDATE FROM tb_".$p." SET images='".$images."' WHERE id='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());
redirect("../?mod=upd".$p);
  
?>
