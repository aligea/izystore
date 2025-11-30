<?php
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  

require_once("../super/koneksi/koneksi.php");
require_once("../super/class/module.php");
mysql_select_db("db_newsexy");

$sql="SELECT * from tb_customer WHERE email='".$_GET['username']."'";
$qry=mysql_query($sql);

if(mysql_num_rows($qry) > 0){
	echo "false";
}else{
	echo "true";
}

?>