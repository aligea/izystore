<?php
//-- 
$app->map('/search', 'searchController')->via('POST', 'GET');


function searchController(){
    require_once basepath.'/libraries/smarty/Smarty.class.php';
    require_once basepath.'/modules/includes/meta.php';
    require_once basepath.'/modules/common/catproducts.php';

    require_once basepath.'/libraries/class/classpage.php';
    
    //-- dibuat gini menangkap variabel untuk mencegah sql injection 
    $app = \Slim\Slim::getInstance();
	$request = $app->request();
	$searchq = $request->params('q');
	$orderq = $request->params('order');
	//-- ./

	//-- ini nanti untuk manipulasi penambahan filter, var diambil dari url
	$url_tambahan = "";
	//-- ./

	$Paging = new PagedResults();
	$Paging->ResultsPerPage = $allsettings['row_per_page'];
	$Paging->LinksPerPage = $allsettings['row_per_page'];
	$Paging->PageVarName = "page";

	$url_tambahan="&q=".cegahInject($searchq)."&order=".cegahInject($orderq);

	$query_order = " ORDER BY A.name ASC "; 
	if(!empty($orderq)){
		if ($orderq == 'name') {
			$query_order = "ORDER BY A.name ASC ";
		}elseif ($orderq == 'dname') {
			$query_order = "ORDER BY A.name DESC ";
		}elseif ($orderq == 'newest') {
			$query_order = "ORDER BY A.id DESC ";
		}elseif ($orderq == 'oldest') {
			$query_order = "ORDER BY A.id ASC ";
		}elseif ($orderq == 'highest') {
			$query_order = "ORDER BY A.price DESC ";
		}elseif ($orderq == 'lowest') {
			$query_order = "ORDER BY A.price ASC ";
		}
	}
	
	if(cegahInject($_GET['page']) > 1){
		$endoffset = (cegahInject($_GET['page']) - 1) * $Paging->ResultsPerPage;
	}

	$sql = "SELECT A.id, A.alias, A.name, A.simple, A.images, A.price, A.spesial, A.new, A.terlaris, A.featured, A.disc,
		C.id as category_id, C.name as category_name, C.alias as category_alias
		FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
		INNER JOIN tb_catproducts C ON B.category_id = C.id
		WHERE A.status = 'Y' AND A.name LIKE '%$searchq%'
		$query_order
		-- ORDER BY C.name ASC, A.name ASC
		";
	$sql_limit = sprintf("%s LIMIT %d, %d", $sql,  $endoffset, $Paging->ResultsPerPage);

	$db = mysqliConnection();
	$rs = $db->query($sql) or die($db->error);
	$Paging->TotalResults = $rs->num_rows;
	$InfoArray = $Paging->InfoArray();
	$db = $rs = null;

	$resultdata = izy::getAll($sql_limit);

	$smarty->assign("statuspagination", 1);
	$smarty->assign("InfoArray", $InfoArray);
	$smarty->assign("halaman", $halaman);
	$smarty->assign("jlhcari", $Paging->TotalResults);
	$smarty->assign("url_tambahan", $url_tambahan);
	$smarty->assign("resultdata", $resultdata);

    $smarty->assign('searchq', $searchq);
    $smarty->display(basepath."/templates/$path_user/search.tpl");
}
?>