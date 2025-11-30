<?php  
/**
 * summary
 * No sumary this code was has version V 1.0.0
 * @package for get details product as like other
 * @author Benyamin Ginting 
 */

 $detproduct  = izy::getRow("SELECT A.id, A.tag as tag, A.name as judul,FORMAT(A.price,0) as price ,A.spesial ,dayname(A.tanggal) as namahari,A.tanggal,A.description as keterangan,A.images,A.simple,A.add1,A.add2,A.add3, C.id as catid, C.name as kategori 
  FROM tb_products A 
  INNER JOIN tb_products_catproducts B ON A.id=B.product_id 
  inner join tb_catproducts C ON B.category_id=C.id 
  WHERE A.id=?",array($id));

 	// $detproduct['price'] = str_replace(',', '.', $detproduct['price']);
 	$detproduct['tag'] =  explode(";", $rowdetproduct["tag"]);
	$detproduct['adatag'] = (empty($rowdetproduct["tag"])) ? 0 : 1;
	$detproduct['add1'] = (!empty($detproduct['add1'])) ? str_replace(array("../"),"",$detproduct["add1"]) : "images/no_images.jpg" ;
	$detproduct['add2'] = (!empty($detproduct['add2'])) ? str_replace(array("../"),"",$detproduct["add2"]) : "images/no_images.jpg" ;
	$detproduct['add3'] = (!empty($detproduct['add3'])) ? str_replace(array("../"),"",$detproduct["add3"]) : "images/no_images.jpg" ;
	$detproduct['images'] = (!empty($detproduct['images'])) ? str_replace(array("../"),"",$detproduct["images"]) : "images/no_images.jpg" ;
	$detproduct["ket_title"] =" Product List - ". $detproduct['judul'];
	$detproduct["urlbreadcrumb"] ="products/".$detproduct["catid"];

    $smarty->assign('details',$detproduct);
?>