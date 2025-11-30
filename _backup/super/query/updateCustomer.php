<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id				= cegahInject($_POST['id']);
  $password			= cegahInject($_POST["password"]);
  $nama				= cegahInject($_POST["nama"]);
  $sex				= cegahInject($_POST["sex"]);
  $alamat			= cegahInject($_POST["alamat"]);
  $kabupaten		= cegahInject($_POST["kabupaten"]);
  $kecamatan		= cegahInject($_POST["kecamatan"]);
  $negara			= cegahInject($_POST["negara"]);
  $grupuser			= "2";
  $kodepos			= cegahInject($_POST["kodepos"]);
  $kota				= cegahInject($_POST["kota"]);
  $phone			= cegahInject($_POST["phone"]);
  $hp				= cegahInject($_POST["hp"]);
  $ym				= cegahInject($_POST["ym"]);
  $tanggal1			= date("d-m-Y");
  $tanggal			= yyyymmdd($tanggal1);
  $sql="UPDATE tb_customer SET nama='".$nama."', alamat='".$alamat."', sex='".$sex."', kabupaten='".$kabupaten."' ,kota='".$kota."',kecamatan='".$kecamatan."',kodepos='".$kodepos."', password='".$password."',telpon='".$phone."', hp='".$hp."',ym='".$ym."' where id='".$id."'"; 
  $qry = mysql_query($sql) or die(mysql_error()); 
?>
