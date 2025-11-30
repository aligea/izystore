<?php
$sql  = "SELECT A.id, A.name, A.alias, A.simple, A.tanggal
 	FROM tb_content A INNER JOIN tb_content_catcontent B ON A.id=B.product_id INNER JOIN tb_catcontent C ON B.category_id=C.id 
	WHERE C.name='News' AND A.status = '1'
	ORDER BY A.id DESC
	LIMIT 6
	";
$datalastnews = izy::getAll($sql);

$smarty->assign('datalastnews', $datalastnews);
?>