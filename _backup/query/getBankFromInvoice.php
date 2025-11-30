<?php
	session_start();

	require_once('../Connections/dbconn.php'); 
	require_once('../class/module.php');
	require_once("../class/json.php");

	unset($dataJson);
	$dataBank = array();
	$json = new Json();
	
	$sql = "SELECT * FROM tb_headtrans WHERE email = '" . $_SESSION['session_emailUser'] . "' AND nofak = '" . $_POST["invoice"] . "' AND bank <> ''";
	$res = mysql_query($sql);
	if(mysql_num_rows($res) == 0){
		$dataBank['status']		= "no";
		$dataBank['nama']		= "";
		$dataBank['pemilik']	= "";
	}
	else{
		$ds	= mysql_fetch_array($res);
		// ambil data bank
		$sql_bank	= "SELECT * FROM tb_bank WHERE id = " . $ds['bank'];
		$res_bank	= mysql_query($sql_bank);
		$ds_bank	= mysql_fetch_array($res_bank);
		$nama_bank	= $ds_bank['nama'];
		$pemilik	= $ds_bank['atas_nama'];
		
		$dataBank['status']		= "yes";
		$dataBank['nama']		= $nama_bank;
		$dataBank['pemilik']	= $pemilik;
	}
	echo $json->encode($dataBank);
?>