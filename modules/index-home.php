<?php
$app->get('/', 'home');
$app->get('/home', 'home');


function home(){
    require_once basepath.'/libraries/smarty/Smarty.class.php';
    require_once basepath.'/modules/includes/meta.php';
    require_once basepath.'/modules/common/catproducts.php';
    //require_once basepath.'/modules/includes/post-bestseller.php';
    //require_once basepath.'/modules/includes/post-featuredproduct.php';
    //require_once basepath.'/modules/includes/post-cart.php';
    require_once basepath.'/modules/common/banner.php';

	//-- featurd product
	$sql = "SELECT A.id, A.alias, A.name, A.simple ,A.spesial , A.images, A.price,  C.id as category_id, C.name as category_name, C.alias as category_alias
	FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
	INNER JOIN tb_catproducts C ON B.category_id = C.id
	WHERE A.status = 'Y' AND A.featured = 1
	ORDER BY C.name ASC, A.name ASC
	LIMIT 6
	";
	$featuredproducts = izy::getAll($sql);

	//-- terlaris / best seller
	$sql = "SELECT A.id, A.alias, A.name, A.simple, A.images, A.spesial, A.price,  C.id as category_id, C.name as category_name, C.alias as category_alias
	FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
	INNER JOIN tb_catproducts C ON B.category_id = C.id
	WHERE A.status = 'Y' AND A.terlaris = 1
	ORDER BY C.name ASC, A.name ASC
	LIMIT 6
	";
	$bestsellerproducts = izy::getAll($sql);

	//-- latest/ terakhir
	$sql = "SELECT A.id, A.alias, A.name, A.simple, A.images, A.spesial, A.price,  C.id as category_id, C.name as category_name, C.alias as category_alias
	FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
	INNER JOIN tb_catproducts C ON B.category_id = C.id
	WHERE A.status = 'Y'
	ORDER BY A.id DESC
	LIMIT 6
	";
	$latestproducts = izy::getAll($sql);

	//-- top new/
	$sql = "SELECT A.id, A.alias, A.name, A.simple, A.images, A.spesial, A.price,  C.id as category_id, C.name as category_name, C.alias as category_alias
	FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
	INNER JOIN tb_catproducts C ON B.category_id = C.id
	WHERE A.status = 'Y' AND A.new = 'Y'
	ORDER BY A.id DESC
	LIMIT 6
	";
	$topnewproducts = izy::getAll($sql);
	
	$smarty->assign('topnewproducts', $topnewproducts);
	$smarty->assign('latestproducts', $latestproducts);
	$smarty->assign('bestsellerproducts', $bestsellerproducts);
	$smarty->assign('featuredproducts', $featuredproducts);
    $smarty->display(basepath."/templates/$path_user/index.tpl");
}
?>