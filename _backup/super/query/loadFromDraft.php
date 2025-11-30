<?php
	include("../koneksi/koneksi.php");
	$id = $_POST["id"];
	$sql = "SELECT * FROM tb_newsletter_draft WHERE id = " . $id;
	$res = mysql_query($sql);
	$ds = mysql_fetch_array($res);
	echo($ds["draft"]);
?>