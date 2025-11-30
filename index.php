<?php
session_start();
session_cache_limiter(false);
require 'config.php';
require 'libraries/class/izyredbean.php';
require 'libraries/Slim-2.6.2/Slim/Slim.php';
require 'modules/includes/app-module.php';

$app = new \Slim\Slim();

$app->hook('slim.before', 'initApp');

//-- load module yang di request
$path = explode('/', $app->request()->getResourceUri());
$module_folder = basepath.'/modules/'.$path[1];
if(is_dir($module_folder)){
	//echo $module_folder;
	$filelist = scandir($module_folder);
	foreach ($filelist as $file) {
		if(pathinfo($file, PATHINFO_EXTENSION) == 'php'){
			include_once $module_folder.'/'.$file;
		}
	}	
}

//-- include kan semua file php yg ada di folder module sebagai controller-router nya
$controller_folder = scandir(basepath.'/modules');
foreach ($controller_folder as $file_controller) {
  if(pathinfo($file_controller, PATHINFO_EXTENSION) == 'php'){
    include_once basepath.'/modules/'.$file_controller;
  }
}

//-- lanjutkan pindahkan router / controller ke halaman php baru, taruh di folder module. seperti contoh bagian page. (ali)
//-- controller
$app->get('/style.css', function(){
  $app = \Slim\Slim::getInstance();
  $app->response->headers->set('Content-Type', 'text/css');
  include basepath.'/templates/eshopper/assets/css/style.css';

});

$app->map('/cart',function(){
  require_once basepath.'/libraries/smarty/Smarty.class.php';
  require_once basepath.'/modules/includes/meta.php';
  require_once basepath.'/modules/common/catproducts.php';
  
  $smarty->display(basepath."/templates/$path_user/cart.tpl");
})->via('POST', 'GET');

$app->map('/test',function(){
  echo  convert_string_to_integer($_GET['str']);
  

})->via('POST', 'GET');

$app->run();
?>
