<?php
	include("../koneksi/koneksi.php");
	$draft = $_POST["news"];
	$sql = "INSERT INTO tb_newsletter_draft(draft) VALUES('" . $draft . "')";
	mysql_query($sql);
?>