<?php
require("../class/classimage.php");
$src = '../'.$_GET['file'];
$w = $_GET['w'];
$h = $_GET['h'];
$objimage = new SimpleImage();
$objimage->load($src);

if($_GET['h']==""){
$objimage->resizeToWidth($w);
}else{
$objimage->resizeToHeight($h);
}
$objimage->output();

?>