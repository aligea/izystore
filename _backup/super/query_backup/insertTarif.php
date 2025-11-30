<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $provinsi			= cegahInject($_POST["provinsi"]);
  $kabupaten		= cegahInject($_POST["kabupaten"]);
  $kotamadya		= cegahInject($_POST["kotamadya"]);
  $daerah			= cegahInject($_POST["daerah"]);
  $hargaok			= cegahInject($_POST["hargaok"]);
  $etdo				= cegahInject($_POST["etdo"]);
  $hargaregular		= cegahInject($_POST["hargaregular"]);
  $etdr				= cegahInject($_POST["etdr"]);
  $hargayes			= cegahInject($_POST["hargayes"]);
  $etdy				= cegahInject($_POST["etdy"]);
  $kurir			= cegahInject($_POST["kurir"]);
  $idKurir			= cegahInject($_POST["idKurir"]);

  $sql="INSERT INTO tb_tarif(provinsi,daerah,hargaok,etdo,hargaregular,etdr,hargayes,etdy,kurir, idKurir) VALUES('$provinsi','$daerah','$hargaok','$etdo','$hargaregular','$etdr','$hargayes','$etdy','$kurir', '$idKurir')"; 
  $qry = mysql_query($sql) or die(mysql_error());
?>
