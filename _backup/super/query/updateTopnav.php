<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $category 		= cegahInject($_POST["category"]);
  $keterangan 		= cegahInject($_POST["keterangan"]);
  $status	 		= cegahInject($_POST["status"]);
  $namafile	 		= cegahInject($_POST["namafile"]);
  $path		 		= cegahInject($_POST["path"]);
  $selpages	 		= cegahInject($_POST["selpages"]);
  $manual	 		= cegahInject($_POST["manual"]);
  $metodeLink 		= cegahInject($_POST["metodeLink"]);
  $idnav	 		= cegahInject($_POST["idnav"]);

  if($metodeLink=="manual"){
  $sql="UPDATE tb_menu_top SET parent_id ='".$path."',name='".$category."',description='".$keterangan."',url='".$manual."',pageid='' WHERE id='".$idnav."'";
  }else{
  $sql="UPDATE tb_menu_top SET parent_id ='".$path."',url='',name='".$category."',description='".$keterangan."', page='".$selpages."' WHERE id='".$idnav."'"; 
  }
  $qry = mysql_query($sql) or die(mysql_error());
echo $sql;
?>
