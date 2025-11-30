<?php
	include("../../koneksi/koneksi.php");
	require_once("../../class/module.php");
	
	$inputDate			= yyyymmdd($_POST["inputDate"]);
	$namafile			= cegahInject($_POST["namafile"]);
  	$status				= cegahInject($_POST["status"]);
  	$kategori			= cegahInject($_POST["kategori"]);
  	$description		= cegahInject($_POST["description"]); 
  	$judul				= cegahInject($_POST["judul"]);
	$jenis_download		= cegahInject($_POST["jenis_download"]);
	$namauploadfile		= $_FILES["namauploadfile"];
	
	//if(empty($namauploadfile["name"]) || empty($judul) || $jenis_download == 0){
	if($jenis_download == 0 || ($jenis_download == 2 && empty($namauploadfile["name"])) || ($jenis_download == 1 && empty($namafile)) || empty($judul)){
		echo("
			<script language=\"javascript\" type=\"text/javascript\">
				window.top.window.showJA(\"Tidak ada data yang diupload\");
			</script> 
		");
		exit;
	}
	
	if($jenis_download == 2){
		echo("
			<script language=\"javascript\" type=\"text/javascript\">
				window.top.window.showJA(\"Uploading ...\");
			</script> 
		");
		// artinya dia mau upload file kesukaannya..
		// 1. persiapkan semua variable
		$file_name		= $namauploadfile["name"];
		$file_tmp_name	= $namauploadfile["tmp_name"];
		$file_dest		= "../../../download/";
		$file_dest_save	= "../download/";
		$file_name		= str_replace(" ", "_", $file_name);
		// end 1. ---------------------
		
		// 2. Upload dulu filenya ke dalam $file_dest
		move_uploaded_file($file_tmp_name, $file_dest . $file_name);
		// end 2. -----------------------------------
		
		// 3. Simpan ke database
		$sql="INSERT INTO tb_download(judul,keterangan,namafile,status,kategori, tanggal) VALUES('$judul','$description','" . $file_dest_save . $file_name . "','$status','$kategori','$inputDate')"; 
		$qry = mysql_query($sql) or die(mysql_error());
		// end 3.---------------
		echo $sql;
		
		echo("
			<script language=\"javascript\" type=\"text/javascript\">
				window.top.window.showJA(\"Selesai\");
				window.top.window.clearContent();
			</script> 
		");
	}
	else if($jenis_download == 1){
		echo("
			<script language=\"javascript\" type=\"text/javascript\">
				window.top.window.showJA(\"Please Wait...\");
			</script> 
		");
		$sql="INSERT INTO tb_download(judul,keterangan,namafile,status,kategori, tanggal) VALUES('$judul','$description','$namafile','$status','$kategori','$inputDate')"; 
		$qry = mysql_query($sql) or die(mysql_error());
		echo $sql;
		echo("
			<script language=\"javascript\" type=\"text/javascript\">
				window.top.window.showJA(\"Selesai\");
				window.top.window.clearContent();
			</script> 
		");
	}
?>