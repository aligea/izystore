<?php  
$app->map('/news','news')->via('POST', 'GET');
$app->map('/news/:alias','news')->via('POST', 'GET');


function news($alias = FALSE){
  require_once basepath.'/libraries/smarty/Smarty.class.php';
  require_once basepath.'/modules/includes/meta.php';
  require_once basepath.'/modules/common/catproducts.php';
  //require_once basepath.'/modules/common/banner.php';
  require_once basepath.'/libraries/class/classpage.php';
  
  $alias = cegahInject($alias);
  $where_id = (!empty($alias)) ? "  AND A.alias = '$alias' " : "" ;

  $smarty->assign('kategory',$category);
  $sql  = "SELECT A.id, A.name as judul,A.alias, A.description AS keterangan, DATE_FORMAT(A.tanggal,'%d-%m-%Y') AS tanggal,A.viewed,A.oleh,A.images,A.simple,C.description, C.name as jenisberita 
	  FROM tb_content A INNER JOIN tb_content_catcontent B ON A.id=B.product_id 
	  inner join tb_catcontent C ON B.category_id=C.id 
	  WHERE C.name='News' AND A.status = '1' $where_id
	  ORDER BY A.id DESC";

  $Paging = new PagedResults();
  $Paging->ResultsPerPage = $allsettings['row_per_page'];
  $Paging->LinksPerPage = $allsettings['row_per_page'];
  $Paging->PageVarName = "page";
  if(cegahInject($_GET['page']) > 1)   $endoffset = (cegahInject($_GET['page']) - 1) * $Paging->ResultsPerPage;


  $sql_limit = sprintf("%s LIMIT %d, %d", $sql,  $endoffset, $Paging->ResultsPerPage);

  $db = mysqliConnection();
  $rs = $db->query($sql) or die($db->error);
  $Paging->TotalResults = $rs->num_rows;
  $db = $rs = null;
  $InfoArray = $Paging->InfoArray();
  $resultdata = izy::getAll($sql_limit);

  $resultdata = (!empty($alias)) ? reset($resultdata) : $resultdata ;
  $smarty->assign("statuspagination", 1);
  $smarty->assign("jlhdata", $Paging->TotalResults);
  $smarty->assign("articlelist", $resultdata);
  $smarty->assign("InfoArray", $InfoArray);
  $smarty->assign("alias",$alias);
  $smarty->display(basepath."/templates/$path_user/news.tpl");
}


?>