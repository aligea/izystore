<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nama				= cegahInject($_POST["nama"]);
  $namafile			= cegahInject($_POST["namafile"]);
  $status			= cegahInject($_POST["status"]);

	if($status == 0){
  		$sql="INSERT INTO tb_wallpaper(nama,namafile,status) VALUES('$nama','$namafile','$status')"; 
  		$qry = mysql_query($sql) or die(mysql_error());
    }
	else{
		mysql_query("UPDATE tb_wallpaper SET status = 0");
		$sql="INSERT INTO tb_wallpaper(nama,namafile,status) VALUES('$nama','$namafile','$status')"; 
  		$qry = mysql_query($sql) or die(mysql_error());
	}
  
?>
