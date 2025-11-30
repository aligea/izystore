<?php
require('../include/imagemanipulation.php');
require('../class/module.php');
$src_folder = '../../images/';
$thumb_folder = '../../images/thumbnails/'; 

$x = $_POST['x'];
$y = $_POST['y'];
$w = $_POST['w'];
$h = $_POST['h'];
$src = $_POST['src'];
$objImage = new ImageManipulation($src_folder . $src);
	if ( $objImage->imageok ) {
		$objImage->setCrop($_POST['x'], $_POST['y'], $_POST['w'], $_POST['h']);
		$objImage->save($thumb_folder . 'thumbnail.'.$src);
		echo ganti_kata("../../","../",$thumb_folder) .'thumbnail.' .$src."?i=".random_string();
	} else {
echo $src_folder . $src;
		'Error!';
	}
?>

