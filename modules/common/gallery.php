<?php
//-- ambil semua data produk sebagai listing, beberapa kolom saja
$sql = "SELECT A.id, A.name, A.simple, A.images, C.id as category_id, C.name as category_name, C.images as category_image
FROM tb_gallery A INNER JOIN tb_gallery_catgallery B ON A.id = B.gallery_id
INNER JOIN tb_catgallery C ON B.category_id = C.id
ORDER BY C.name ASC, A.name ASC
";
$datagallery = izy::getAll($sql);

$datagallery_bycategory = array();
foreach ($datagallery as $key => $value) {
  	//-- sesuaikan gambar kecil
  	$product_width = ($allsettings['image_product_width'] != "")? $allsettings['image_product_width'] : 200;
	$product_height = ($allsettings['image_product_height'] != "")? $allsettings['image_product_height'] : 145;


    //-- sisip ukuran statis gambar kecil
    //$product_width = 200;
    //$product_height = 200;

    $image = str_replace('../', '', $datagallery[$key]['images']);
    $image = str_replace('[baseurlroot]', baseurlroot, $image);
    $datagallery[$key]['image_small'] = resizeImage($image, $product_width, $product_height); 


    //-- kelompokkan per kategori nya
    $image = str_replace('../', '', $datagallery[$key]['category_image']);
    $image = str_replace('[baseurlroot]', baseurlroot, $image);

    $datagallery_bycategory[$datagallery[$key]['category_name']]['category_id'] = $datagallery[$key]['category_id'];
    $datagallery_bycategory[$datagallery[$key]['category_name']]['category_name'] = $datagallery[$key]['category_name'];
    $datagallery_bycategory[$datagallery[$key]['category_name']]['category_image'] = $datagallery[$key]['category_image'];
    $datagallery_bycategory[$datagallery[$key]['category_name']]['category_image_small'] = resizeImage($image, $product_width, $product_height);
    $datagallery_bycategory[$datagallery[$key]['category_name']]['datagallery'][$key] = $datagallery[$key];
}


$smarty->assign('datagallery', $datagallery);
$smarty->assign('datagallery_bycategory', $datagallery_bycategory);
?>