<?php
	include("../koneksi/koneksi.php");
	
	/*
	// 1. Define the gallery path from front-end area
	$dir_path = "../../images/gallery/";
	// end 1. ---------------------------------------
	
	// 2. Find wheather it is parent or it is the last
	$sql_find_folder1 = "SELECT * FROM tb_catgallery WHERE id = " . $_POST["id"];
	$res_find_folder1 = mysql_query($sql_find_folder1);
	$ds_find_folder1 = mysql_fetch_array($res_find_folder1);
	
	if($ds_find_folder1["parent_id"] == 0){
		$dir_path .= $ds_find_folder1["folder"] . "/";
		// 2.1. it's mean we have to delete the subcategories to
		mysql_query("DELETE FROM tb_catgallery WHERE id = " . $_POST["id"]);
		$sql_find_deepest = "SELECT * FROM tb_catgallery WHERE parent_id = " . $_POST["id"];
		$res_find_deepest = mysql_query($sql_find_deepest);
		while($ds_find_deepest = mysql_fetch_array($res_find_deepest)){
			$delete1 = "DELETE FROM tb_catgallery WHERE id = " . $ds_find_deepest["id"];
			mysql_query($delete1);
			$delete2 = "SELECT * 
						FROM tb_gallery A INNER JOIN tb_gallery_catgallery B ON A.id = B.gallery_id
						WHERE B.category_id = " . $ds_find_deepest["id"];
			$res_delete2 = mysql_query($delete2);
			while($ds_delete2 = mysql_fetch_array($res_delete2)){
				$delete31 = "DELETE FROM tb_gallery WHERE id = " . $ds_delete2["gallery_id"];
				$delete32 = "DELETE FROM tb_gallery_catgallery WHERE category_id = " . $ds_delete2["category_id"];
				mysql_query($delete31);
				mysql_query($delete32);
			}
		}
		// end 2.1. --------------------------------------------
	}
	else{
		$sql_find_folder2 = "SELECT * FROM tb_catgallery WHERE id = " .$ds_find_folder1["parent_id"];
		$res_find_folder2 = mysql_query($sql_find_folder2);
		$ds_find_folder2 = mysql_fetch_array($res_find_folder2);
		$dir_path .= $ds_find_folder2["folder"] . "/" . $ds_find_folder1["folder"] . "/";
		
		// 2.2 it's mean we need not to delete the sub coz this is the downest path
		mysql_query("DELETE FROM tb_catgallery WHERE id = " . $_POST["id"]);
		mysql_query("DELETE FROM tb_gallery_catgallery WHERE category_id = " . $_POST["id"]);
		// end 2.2. ---------------------------------------------------------------
	}
	// end 2. ----------------------------------------
	*/
	
	// 1. chek if it has gallery or sub category
	$condition = 0;
	
	$sql_check = "SELECT * FROM tb_catgallery WHERE parent_id = " . $_POST["id"];
	$res_check = mysql_query($sql_check);
	if(mysql_num_rows($res_check) > 0)
		$condition++;
		
	$sql_check2 = "SELECT * FROM tb_gallery_catgallery WHERE category_id = " . $_POST["id"];
	$res_check2 = mysql_query($sql_check2);
	if(mysql_num_rows($res_check2) > 0)
		$condition++;
	
	if($condition == 0){
		mysql_query("DELETE FROM tb_catgallery WHERE id = " . $_POST["id"]);
	}
	echo($condition);
	// end 1. ----------------------------------
	//rmdir($dir_path);
	//echo("dihapus : " . $dir_path);
?>