<?php
	include("../koneksi/koneksi.php");
	require_once("../class/json.php");

	
	$sql = "SELECT * FROM tb_catgallery WHERE parent_id = " . $_POST["id"];
	$res = mysql_query($sql);
	if(mysql_num_rows($res) == 0)
		$child = "";
	else{
	$child = "<ul>";
		while($ds = mysql_fetch_array($res))
			$child .= "<li id='tree" . $ds["id"] . "'><a href='javascript:toggle(" . $ds["id"] . ")'>" . $ds["name"] . "</a></li>";
		$child .= "</ul>";
	}
	
	$sql2 = "SELECT A.*
			FROM tb_gallery A, tb_gallery_catgallery B
			WHERE A.id = B.gallery_id AND B.category_id = " . $_POST["id"];
	$res2 = mysql_query($sql2);
	if(mysql_num_rows($res2) == 0)
		$image = "";
	else{
		$ptr = 1;
		$image = "<table cellspacing='0' cellpadding='0' style='border: solid 1px;'>";
		while($ds2 = mysql_fetch_array($res2)){
			if($ptr == 1)
				$image .= "<tr>";
			$image .= "<td style='border: solid 1px; padding: 3px;'><img src='" . $ds2["images"] . "'></td>";
			
			if($ptr == 4){
				$image .= "</tr>";
				$ptr = 0;
			}
			$ptr++;
		}
		if($ptr < 4)
			$image .= "</tr>";
		$image .= "</table>";
	}
	$jr = array();
	$jr["child"] = $child;
	$jr["image"] = $image;
	
	echo json_encode($jr);
?>