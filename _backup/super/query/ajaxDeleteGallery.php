<?php
	include("../koneksi/koneksi.php");
	
	mysql_query("DELETE FROM tb_gallery WHERE id = " . $_POST["id"]);
	mysql_query("DELETE FROM tb_gallery_catgallery WHERE gallery_id = " . $_POST["id"]);
?>