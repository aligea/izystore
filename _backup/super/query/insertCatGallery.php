<?php
	include("../koneksi/koneksi.php");
	include("../class/module.php");
	
	$idParent	= $_POST["idParent"];
	$namaCat	= $_POST["namaCat"];
	$sold		= $_POST["sold"];
	$keterangan	= $_POST["keterangan"];
	$images 	= cegahInject($_POST["images"]);
	$imageDir	= "../../images/gallery/";
	
	$sql = "INSERT INTO tb_catgallery(parent_id, images, name, description, sold, tanggal, folder) VALUES('" . $idParent . "','" . $images . "', '" . $namaCat . "', '".$keterangan."', '" . $sold. "', '" . date("Y-m-d") . "', '" . str_replace(" ", "_", $namaCat) . "')";
	//echo $sql;
	
	// jangan ijinkan dia membuat sub kedua
	$sql_cek_sub = "SELECT * FROM tb_catgallery WHERE id = " . $idParent;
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
		$sql_parent = "SELECT * FROM tb_catgallery WHERE id = " . $idParent;
		$res_parent = mysql_query($sql_parent);
		$ds_parent = mysql_fetch_array($res_parent);
		$dir_parent = $ds_parent["folder"] . "/";
		mkdir($imageDir . str_replace(" ", "_", $dir_parent) . str_replace(" ", "_", $namaCat));
	}
	echo $sql;
?>