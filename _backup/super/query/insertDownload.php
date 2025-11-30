<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST  
  	$inputDate			= yyyymmdd($_POST["inputDate"]);
	$namafile			= cegahInject($_POST["namafile"]);
  	$status				= cegahInject($_POST["status"]);
  	$kategori			= cegahInject($_POST["kategori"]);
  	$description		= cegahInject($_POST["description"]); 
  	$judul				= cegahInject($_POST["judul"]);
	$jenis_download		= cegahInject($_POST["jenis_download"]);
	$namauploadfile		= cegahInject($_POST["namauploadfile"]);
	
	if($jenis_download == 2){
		$sql="INSERT INTO tb_download(judul,keterangan,namafile,status,kategori, tanggal) VALUES('$judul','$description','$namauploadfile','$status','$kategori','$inputDate')"; 
		$qry = mysql_query($sql) or die(mysql_error());
		echo $sql;
	}
	else{
		$sql="INSERT INTO tb_download(judul,keterangan,namafile,status,kategori, tanggal) VALUES('$judul','$description','$namafile','$status','$kategori','$inputDate')"; 
		$qry = mysql_query($sql) or die(mysql_error());
		echo $sql;
	}
?>

