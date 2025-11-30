<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
$sqlqry="Select A.id, B.nama, A.namafield, A.type, A.value, A.indexkey, A.autoincrement, A.primarykey from tb_detproduk A inner join tb_produk B on B.id = A.idproduk where B.id=6";
$qry=mysql_query($sqlqry);
$row=mysql_fetch_array($qry);

//$row= mysql_fetch_array($qry);
$id		= $row["id"];
$tbl 	= $row["nama"];
$field	= $row["namafield"];
$type	= $row["type"];
$val	= $row["value"];
$au		= $row['autoincrement'];

$sql="CREATE TABLE IF NOT EXISTS `tb_$tbl` (`$field` $type($val));"; 
$qry = mysql_query($sql) or die(mysql_error());
//header ("Location:../common/post-view-detproduk.php");
?>