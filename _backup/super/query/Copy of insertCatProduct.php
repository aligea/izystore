<?php
	include("../koneksi/koneksi.php");
	include("../class/module.php");
	
	$idParent	= $_POST["path"];
	$namaCat	= $_POST["category"];
	//$images		= $_POST['namafile'];
	$keterangan = $_POST['keterangan'];
	$imageDir	= "../../images/products/";
	
	$sql = "INSERT INTO tb_catproducts(parent_id, name, tanggal, folder,description) VALUES('" . $idParent . "', '" . $namaCat . "', '" . date("Y-m-d") . "', '" . str_replace(" ", "_", $namaCat) . "','".$keterangan."')";
	
	// jangan ijinkan dia membuat sub kedua
	$sql_cek_sub = "SELECT * FROM tb_catproducts WHERE id = " . $idParent;
	$res_cek_sub = mysql_query($sql_cek_sub);
	$ds_cek_sub = mysql_fetch_array($res_cek_sub);
	if($ds_cek_sub["parent_id"] > 0){
		echo("no");
		exit;
	}
	// ------------------------------------
	mysql_query($sql);
	
		if($idParent == 0)
		mkdir($imageDir . str_replace(" ", "_", $namaCat));
	else{
		$sql_parent = "SELECT * FROM tb_catproducts WHERE id = " . $idParent;
		$res_parent = mysql_query($sql_parent);
		$ds_parent = mysql_fetch_array($res_parent);
		$dir_parent = $ds_parent["folder"] . "/";
		mkdir($imageDir . str_replace(" ", "_", $dir_parent) . str_replace(" ", "_", $namaCat));
	}
?>