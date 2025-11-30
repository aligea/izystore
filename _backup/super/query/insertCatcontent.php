<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  include("../class/json.php");
  
  // Ambil variabel pada $_POST
  $namaCat 		= cegahInject($_POST["category"]);
  $keterangan 		= cegahInject(urldecode($_POST["keterangan"]));
  $status	 		= cegahInject($_POST["status"]);
  $namafile	 		= cegahInject($_POST["namafile"]);
  $idParent	 		= cegahInject($_POST["path"]);
  $tanggal	 		= date("Y-m-d");
  $imageDir			= "../../images/news/";

	$sql_cek = "select * from tb_catcontent where name = '".$namaCat."' and parent_id='".$idParent."'";
	$qry_cek = mysql_query($sql_cek);
	$hasil_cek = mysql_num_rows($qry_cek);
	
 if($hasil_cek == 0){
  $sql="INSERT INTO tb_catcontent (parent_id,name,tanggal,description,images,status, folder) VALUES ('".
		$idParent."','".$namaCat."','".$tanggal."','".$keterangan."','".
				$namafile."','".$status."', '" . str_replace(" ", "_", $namaCat) . "')"; 
  
  	// jangan ijinkan dia membuat sub kedua
	$sql_cek_sub = "SELECT * FROM tb_catcontent WHERE id = " . $idParent;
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
		$sql_parent = "SELECT * FROM tb_catcontent WHERE id = " . $idParent;
		$res_parent = mysql_query($sql_parent);
		$ds_parent = mysql_fetch_array($res_parent);
		$dir_parent = $ds_parent["folder"] . "/";
		mkdir($imageDir . str_replace(" ", "_", $dir_parent) . str_replace(" ", "_", $namaCat));
	}
}else{
	$sama = "sama";
}
	
unset($dataJson);
$dataJson = array();
$json = new Json();
$dataJson['id']=$row1['id'];
$dataJson['status']=$status;
$dataJson['sama']=$sama;

echo $json->encode($dataJson);
die();


?>
