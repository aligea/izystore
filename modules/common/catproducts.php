<?php
require_once basepath.'/modules/common/recent-article.php';

//-- listing data category product
$datacatproduct = izy::getAll("SELECT id, name, alias 
	FROM tb_catproducts 
	WHERE parent_id = 0
	ORDER BY name ASC, id ASC");


foreach ($datacatproduct as $key => $catproduct) {
	$datasubcatproduct = izy::getAll("SELECT id, name, alias 
		FROM tb_catproducts 
		WHERE parent_id=?
		ORDER BY name ASC", array($catproduct['id']));


	$datacatproduct[$key]['jumlahsubcat'] = count($datasubcatproduct);
	$datacatproduct[$key]['datasubcat'] = $datasubcatproduct;
	$i++;
}

$smarty->assign('datacatproduct', $datacatproduct);
?>