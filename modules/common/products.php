<?php
//-- ambil semua data produk sebagai listing, beberapa kolom saja
$sql = "SELECT A.id, A.alias, A.name, A.simple, A.images, C.id as category_id, C.name as category_name, C.alias as category_alias
FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
INNER JOIN tb_catproducts C ON B.category_id = C.id
WHERE A.status = 'Y'
ORDER BY C.name ASC, A.name ASC
";
$dataproduct = izy::getAll($sql);

$dataproduct_bycategory = array();
foreach ($dataproduct as $key => $value) {
  	//-- sesuaikan gambar kecil
  	$product_width = ($allsettings['image_product_width'] != "")? $allsettings['image_product_width'] : 200;
	$product_height = ($allsettings['image_product_height'] != "")? $allsettings['image_product_height'] : 145;

    $image = str_replace('../', '', $dataproduct[$key]['images']);
    $image = str_replace('[baseurlroot]', baseurlroot, $image);
    $dataproduct[$key]['image_small'] = resizeImage($image, $product_width, $product_height);


    //-- kelompokkan per kategori nya
    $dataproduct_bycategory[$dataproduct[$key]['category_name']]['category_id'] = $dataproduct[$key]['category_id'];
    $dataproduct_bycategory[$dataproduct[$key]['category_name']]['category_name'] = $dataproduct[$key]['category_name'];
    $dataproduct_bycategory[$dataproduct[$key]['category_name']]['category_alias'] = $dataproduct[$key]['category_alias'];
    $dataproduct_bycategory[$dataproduct[$key]['category_name']]['dataproduct'][$key] = $dataproduct[$key];
}


$smarty->assign('dataproduct', $dataproduct);
$smarty->assign('dataproduct_bycategory', $dataproduct_bycategory);
?>