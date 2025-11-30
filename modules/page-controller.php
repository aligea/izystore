<?php
$app->map('/page/:alias', 'page_alias')->via('POST', 'GET');


//-- halaman page - detail page 
function page_alias($alias){
  require_once basepath.'/libraries/smarty/Smarty.class.php';
  require_once basepath.'/modules/includes/meta.php';
  require_once basepath.'/modules/common/catproducts.php';

  $alias = str_replace('.html', '', $alias);
  $detailpage = izy::getRow("SELECT * FROM tb_pages WHERE page=? ", array($alias));
  if(!$detailpage['id']){
    $app = \Slim\Slim::getInstance();
    $app->notFound();
  }
  $smarty->assign('meta_title', $detailpage['title'] . ' | ' . $allsettings['metatitle'] );
  $smarty->assign("meta_keyword", $detailpage['keyword']);
  $smarty->assign("meta_description", $detailpage['description']);


  $smarty->assign('detailpage', $detailpage);
  $smarty->display(basepath."/templates/$path_user/page.tpl");
}
?>
