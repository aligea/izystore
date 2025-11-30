<?php
require 'config.php';
require 'libraries/class/izyredbean.php';
require 'modules/includes/app-module.php';
include_once '/libraries/php-image-magician/php_image_magician.php';

$mode = $_REQUEST['mode'];

call_user_func($mode);

function fixTable(){
	$db = mysqliConnection();
	$sql = "SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES
        WHERE TABLE_SCHEMA = '".dbname."' 
        AND ENGINE = 'MyISAM'";

 	$result = $db->query($sql) or die($db->error);

    while($row = $result->fetch_array()){
    	
        $tbl = $row[0];
        $sql = "ALTER TABLE `$tbl` ENGINE=INNODB";
        $db->query($sql) or die($db->error);
        echo $tbl.' -- ok <br>';
    }
}

//echo testResize();
function testResize(){
	$source = 'http://tasbrandedandcollection.com/images/home/banner3.jpg';
	$magicianObj = new imageLib($source);
	$output = 'test.'.pathinfo($source, PATHINFO_EXTENSION);

	// ratio 26 x 20
	$magicianObj -> resizeImage(960, 340, 'crop');
	$magicianObj -> saveImage($output);
	return $output;
}

function fixProduct(){
	$result = ""; 
	izy::begin();
	try {
		$datapro = izy::find('tb_products');
		foreach ($datapro as $product) {
			$product->alias = friendlyString($product->name);
			izy::store($product);
		}

		izy::commit();
		$result = 'berhasil';
	}catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $mode.'-'. $result;
}

function fixCatproduct(){
	$result = "";
	izy::begin();
	try {
		$datacatpro = izy::find('tb_catproducts');
		foreach ($datacatpro as $catproduct) {		
			$catproduct->alias = friendlyString($catproduct->name);
			izy::store($catproduct);
		}

		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $mode.'-'. $result;
}

function fixContent(){
	$result = "";
	izy::begin();
	try {
		$datacontent = izy::find('tb_content');
		foreach ($datacontent as $content) {		
			$content->alias = friendlyString($content->name);
			izy::store($content);
		}

		izy::commit();
		$result = 'berhasil';
	} catch(Exception $e) {
		izy::rollback();
		$result = $e->getMessage();
	}
	echo $mode.'-'. $result;
}

function fixduplicatesProduct(){
	$db = mysqliConnection();
	$sql = "SELECT x.name,x.tahun, count(*)-1 as duplicate From tb_products x Group by name, tahun
			 ORDER BY tanggal ASC";

 	$result = $db->query($sql) or die($db->error);

    while($row = $result->fetch_array()){
    	
        $tbl = $row[0];
        $sql = "DELETE FROM tb_products WHERE name = '$row[0]' tahun='$row[1]' LIMIT $row[2]";
        $db->query($sql) or die($db->error);
        echo $tbl.' -- ok <br>';
    }
}

?>