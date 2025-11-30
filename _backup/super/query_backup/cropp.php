<?php
require("../class/classImage.php");

$src = $_GET['gambar'];
$src_folder = '../images/';
$thumb_folder = '../images/thumbnails/'; 

$objimage = new SimpleImage();
$objimage->load($src_folder.$src);


$objimage->resizeToWidth($_GET['iwidth']);
header("Content-Type: image/jpeg");
$objimage->output();
//$objimage->save($src_folder.$src);
 
?>

