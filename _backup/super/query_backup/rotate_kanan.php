<?php
	//echo($_GET["img"]);
	//include("class/classimage.php");
	$filename = "../" . $_POST["img"];
	$degrees = 90;
	
	// Content type
	header('Content-type: image/jpeg');
	
	// Load
	$source = imagecreatefromjpeg($filename);
	
	// Rotate
	$rotate = imagerotate($source, $degrees, 0);
	
	// Output
	imagejpeg($rotate, $filename);
	//imagesavealpha($rotate, true);
?>