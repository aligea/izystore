<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
	$nomor		    	= $_POST['nomor']; 
	$lokasi				= $_POST['lokasi'];
	$hargabeli			= $_POST['hargabeli'];
	$hargajual			= $_POST['hargajual'];
	$kartu				= $_POST['kartu'];
	$pulsa				= $_POST['pulsa'];
	$status				= $_POST['status'];
	$tambah_pulsa		= $_POST['tambah_pulsa'];
	$tgl_beli			= yyyymmdd($_POST['tgl_beli']);
	$tgl_jual			= yyyymmdd($_POST['tgl_jual']);
	$tgl_expired		= yyyymmdd($_POST['tgl_expired']);


  $sql="UPDATE tb_nomorcantik SET lokasi='".$lokasi."',harga_beli='".$hargabeli."', harga='".$hargajual."', kartu='".$kartu."',
  								   pulsa='".$pulsa."', status='".$status."', tambah_pulsa='".$tambah_pulsa."', tgl_beli='".$tgl_beli."',
								   tgl_jual='".$tgl_jual."', tgl_expired='".$tgl_expired."' WHERE nomor1='".$nomor."'"; 
  $qry = mysql_query($sql);
  
  
?>
