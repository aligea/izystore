<?php
	ob_start();
	require_once("../class/module.php");
	
	//move_uploaded_file($_FILES["file_csv"]["tmp_name"], $_FILES["file_csv"]["name"]);
	echo($_FILES["file_csv"]["tmp_name"]);
	importFromCSV($_POST["id"], $_FILES["file_csv"]["tmp_name"], $_POST["delimiter"]);
	header("location:../index.php");
	ob_end_flush();
?>