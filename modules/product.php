<?php
$app->map('/product/:alias', 'productController')->via('POST', 'GET');


//-- halaman page - detail page 
function productController($alias){
  require_once basepath.'/libraries/smarty/Smarty.class.php';
  require_once basepath.'/modules/includes/meta.php';
  require_once basepath.'/modules/common/catproducts.php';

  $alias = str_replace('.html', '', $alias);

  $product = izy::getRow("SELECT A.*, C.id as category_id, C.name as category_name, C.alias as category_alias
  FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id = B.product_id
  INNER JOIN tb_catproducts C ON B.category_id = C.id
  WHERE A.status = 'Y' AND A.alias =? ", array($alias));

  if(!$product['id']){
    $app = \Slim\Slim::getInstance();
    $app->notFound();
  }
  $product['atribut'] = json_decode($product['atribut']);
  $product['atribut2'] = json_decode($product['atribut2']);


  $datatag = (!empty($product['tag'])) ? explode(';', $product['tag']) : array();
  $atribut = (!empty($product['atribut']->data)) ? array('name' =>$product['atribut']->name ,'data' => explode(';', $product['atribut']->data)) : array();
  $atribut2 = (!empty($product['atribut2']->data)) ? array('name' =>$product['atribut2']->name ,'data' => explode(';', $product['atribut2']->data)) : array();
  
  $smarty->assign('atribut', $atribut);
  $smarty->assign('atribut2', $atribut2);
  $smarty->assign('datatag', $datatag);
  $smarty->assign('product', $product);
  $smarty->assign('detproduct', $product);

  $smarty->assign('meta_title', $product['name']. ' | ' . $allsettings['metatitle'] );
  $smarty->assign("meta_keyword", $product['name']);
  $smarty->assign("meta_description", $product['simple']);

  $smarty->display(basepath."/templates/$path_user/product.tpl");
}
?>
