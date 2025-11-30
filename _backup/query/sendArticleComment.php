<?php
	include("../Connections/dbconn.php");
	
	$sql = "INSERT INTO tb_comment(comment, tanggal, nama, email, website, id_news) VALUES('" . $_POST["komentar"] . "', '" . date("Y-m-d") . "', '" . $_POST["nama"] . "', '" . $_POST["email"] . "', '" . $_POST["website"] . "', '" . $_POST["idnews"] . "')";
	echo($sql);
	mysql_query($sql);
?>