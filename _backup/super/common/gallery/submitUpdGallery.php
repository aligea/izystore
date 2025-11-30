<?php
	include("../../koneksi/koneksi.php");
	include("../../class/module.php");
	
	$id = $_POST["id"];
	$idParent = 0;
	$file = $_FILES["image"];
	$namaCat = $_POST["namaCat"];
	$tanggal = date("Y-m-d");
	$keterangan= $_POST['keterangan'];
	//$imageDir	= "../../images/gallery/";
	
	// jika dia cuma mau ganti nama gallery / image
	if($file["name"] == ""){
		mysql_query("UPDATE tb_gallery SET description= '" .$keterangan. "', name = '" . $namaCat . "' WHERE id = " . $id);
		echo("
				<script language=\"javascript\" type=\"text/javascript\">
					window.top.window.finish();
				</script> 
			");
		exit;
	}
	// --------------------------------------------
	
	//echo("<h3>" . $idParent . "</h3>");
	
	// pertama dan yang paling utama : we find idParent
	$sql_cari_parent = "SELECT * FROM tb_gallery_catgallery WHERE gallery_id = " . $id;
	$res_cari_parent = mysql_query($sql_cari_parent);
	$ds_cari_parent = mysql_fetch_array($res_cari_parent);
	$idParent = $ds_cari_parent["category_id"];
	// end ..------------------------------------------
	
	// 1. Defenisikan yang kita butuhkan
	$file_dest		= "../../../images/gallery/";
	$file_dest_save	= "../images/gallery/";
	// end 1. ---------------------------
	
	// 1. cont. tentukan folder dimana akan diupload
	$sql_ayah = "SELECT * FROM tb_catgallery WHERE id = " . $idParent;
	$res_ayah = mysql_query($sql_ayah);
	$ds_ayah = mysql_fetch_array($res_ayah);
	if($ds_ayah["parent_id"] == 0){
		$file_dest .= str_replace(" ", "_", $ds_ayah["folder"]) . "/";
		$file_dest_save .= str_replace(" ", "_", $ds_ayah["folder"]) . "/";
	}
	else{
		$sql_ayah2 = "SELECT * FROM tb_catgallery WHERE id = " . $ds_ayah["parent_id"];
		$res_ayah2 = mysql_query($sql_ayah2);
		$ds_ayah2 = mysql_fetch_array($res_ayah2);
		$file_dest .= str_replace(" ", "_", $ds_ayah2["folder"]) . "/" . str_replace(" ", "_", $ds_ayah["folder"]) . "/";
		$file_dest_save .= str_replace(" ", "_", $ds_ayah2["folder"]) . "/" . str_replace(" ", "_", $ds_ayah["folder"]) . "/";
	}
	// end 1. cont ---------------------------------
	
	// 2. Upload filenya terlebih dahulu
	echo($file["tmp_name"] . "<br>" . $file_dest . $file["name"]);
	move_uploaded_file($file["tmp_name"], $file_dest . $file["name"]);
	// end 2. --------------------------
	
	// 3. Simpan ke database
	$sql = "UPDATE tb_gallery SET description= '" .$keterangan. "', name = '" . $namaCat . "', images = '" . $file_dest_save . $file["name"] . "', images_large = '" . $file_dest_save . $file["name"] . "' WHERE id = " . $id;
	mysql_query($sql);
	// end 3. --------------
	
	// 4. call the finishing function
	echo("
		<script language=\"javascript\" type=\"text/javascript\">
			window.top.window.finish();
		</script> 
	");
	// end 4. -----------------------

?>
