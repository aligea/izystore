<?php
	ob_start();
	require_once("koneksi/koneksi.php");
	require_once("class/module.php");
	
	$idParent = $_POST["kategori"];
	// 1. Defenisikan yang kita butuhkan
	$file_dest		= "../images/gallery/";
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
	
	
	$jmlUpl = $_POST["jmlUpl"];
	$ctrUpl = 0;
	for($i=1; $i<=$jmlUpl; $i++){
		if(empty($_POST["nama" . $i]) || $_FILES["image" . $i]["name"] == "")
			continue;
		move_uploaded_file($_FILES["image" . $i]["tmp_name"], $file_dest . $_FILES["image" . $i]["name"]);
		
		$sql_insert	= "INSERT INTO tb_gallery(name, tanggal, simple, images, images_large) VALUES('" . $_POST["nama" . $i] . "', '" . $_POST["tanggal" . $i] . "', '" . $_POST["simple" . $i] . "', '" . $file_dest_save . $_FILES["image" . $i]["name"] . "', '" . $file_dest_save . $_FILES["image" . $i]["name"] . "')";
		
		mysql_query($sql_insert);
		$sql_insert2 = "INSERT INTO tb_gallery_catgallery(gallery_id, category_id) 
  					VALUES (
							(SELECT MAX(id) FROM tb_gallery)
							,
							'".$_POST["kategori"]."')";
		mysql_query($sql_insert2);
		$ctrUpl++;
		//echo $sql_insert . "<br><br>" . $sql_insert2 . "<hr>";
	}
	echo("<h3>" . $ctrUpl . " Data telah selesai disimpan</h3>");
	echo("<input type='button' value='kembali' onclick='document.location.href=\"iframe-ins-gallery.php\";' />");
	ob_end_flush();
?>