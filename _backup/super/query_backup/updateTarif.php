<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST["id"]);
  $provinsi			= cegahInject($_POST["provinsi"]);
  $kabupaten		= cegahInject($_POST["kabupaten"]);
  $kotamadya		= cegahInject($_POST["kotamadya"]);
  $hargaok			= cegahInject($_POST["hargaok"]);
  $etdo				= cegahInject($_POST["etdo"]);
  $hargaregular		= cegahInject($_POST["hargaregular"]);
  $etdr				= cegahInject($_POST["etdr"]);
  $hargayes			= cegahInject($_POST["hargayes"]);
  $etdy				= cegahInject($_POST["etdy"]);
  $kurir			= cegahInject($_POST["kurir"]);
  $daerah			= cegahInject($_POST["daerah"]);

  $sql="Update tb_tarif set provinsi='".$provinsi."', daerah='" . $daerah . "', hargaok='".$hargaok."',etdo='".$etdo."',hargaregular='".$hargaregular."',etdr='".$etdr."',hargayes='".$hargayes."', etdy='".$etdy."',kurir='".$kurir."' where id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error());
?>
