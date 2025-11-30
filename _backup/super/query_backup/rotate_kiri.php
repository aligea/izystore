<?php
	//echo($_GET["img"]);
	$filename = "../" . $_POST["img"];
	$degrees = 270;
	
	// Content type
	header('Content-type: image/jpeg');
	
	// Load
	$source = imagecreatefromjpeg($filename);
	
	// Rotate
	$rotate = imagerotate($source, $degrees, 0);
	
	// Output
	imagejpeg($rotate, $filename);
	
?>