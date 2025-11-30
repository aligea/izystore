<div>
<ul style="margin:0; padding:0; border:1px solid red">
<?php
	include("../../koneksi/koneksi.php");
	
	//echo($_GET["id"]);
	$id_cat		= $_GET["id"];
	$sql_gal	= "SELECT A.*
					FROM
						tb_gallery A INNER JOIN tb_gallery_catgallery B ON A.id = B.gallery_id
					WHERE B.category_id = " . $id_cat;
	$res_gal	= mysql_query($sql_gal);
	while($ds_gal = mysql_fetch_array($res_gal)){
		$image = str_replace("../", "", $ds_gal["images"]);
		echo("<li style='list-style:none; float:left; width:130px; height:81px; background-color:#fff; padding:5px; margin:0 5px; border:1px solid #b7cad7;'><img src=../../../query/crop.php?file=" . $image . "&h=50 width='130' height='81'></li>");
	}
?>
</ul>
</div>
