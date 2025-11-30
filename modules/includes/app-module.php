<?php
function initApp(){
	$app = \Slim\Slim::getInstance();
	$rooturi = $app->request->getRootUri();

	//-- batasi penggunaan index.php
	if (in_array('index.php', explode('/', $_SERVER['REQUEST_URI']))) {
		$app->redirect(baseurl.'/');
	}
}

function validatesessionform($sessionform){
	if($sessionform != $_SESSION['sessionform']){
		exit('No direct access allowed');
	}
}

function createsessionform(){
	$string = str_replace('==', '', base64_encode(session_id()));
	$_SESSION['sessionform'] = substr($string, strlen($string)-4);
	return $sessionform  = $_SESSION['sessionform'];
}

function cekLoginCustomer(){	
	if($_SESSION['login_customer']['token'] !== session_id()){
		unset($_SESSION['login_customer']);
	}
	$login_customer = (!$_SESSION['login_customer'])? array() : $_SESSION['login_customer'];

	return $login_customer;
}

function resizeImage($source, $width, $height){
	include_once basepath.'/libraries/php-image-magician/php_image_magician.php';
	//$source = 'images/Desert.jpg';
	//$path=array(PATHINFO_DIRNAME,PATHINFO_BASENAME,PATHINFO_EXTENSION,PATHINFO_FILENAME);

	$source = str_replace('[baseurlroot]', baseurlroot, $source);

	if($source == ''){
		return $source;
	}
	
	//-- jika file di internal server, lalu file gambar tsb tidak ada ?
	//-- jika file gambar eksternal, lalu url gambar nya gak valid ?
	//-- jika source gambar tidak ada, maka keluar dari fungsi ini
	$is_file_in_localserver = (strpos($source, baseurlroot) == false) ? false : true;
	if($is_file_in_localserver){
		if(!file_exists(str_replace(baseurlroot, basepath, $source))){
			return $source;
		}
	}else{
		$file_headers = @get_headers($source);
		if($file_headers[0] == 'HTTP/1.1 404 Not Found') {
			return $source;
		}
	}


	//-- jika folder images/ temp tidak ada, maka create folder tsb dulu
	if(!is_dir(basepath.'/images/temp')){
		mkdir(basepath.'/images/temp');
	}

	//-- sesuaikan nama folder dengan ukuran gambar
	$foldername = $width.'x'.$height;
	if(!is_dir(basepath.'/images/temp/'.$foldername)){
		mkdir(basepath.'/images/temp/'.$foldername);
	}

	//-- sesuaikan nama file gambar yang baru
	$uniqmaker = substr(md5($source), 0, 8);
	$filename = $uniqmaker.'_'.friendlyString(pathinfo($source, PATHINFO_FILENAME));
	$file = $filename.'_'.$width.'x'.$height.'.'.pathinfo($source, PATHINFO_EXTENSION);

	//-- konversi gambar baru, output nya berupa url gambar
	$outputfile = basepath.'/images/temp/'.$foldername.'/'.$file;
	if(is_file($outputfile)){
		return str_replace(basepath, baseurl, $outputfile);
	}

	$magicianObj = new imageLib($source);

	$magicianObj-> resizeImage($width, $height, 'crop');
	$magicianObj-> saveImage($outputfile);
	return str_replace(basepath, baseurl, $outputfile);
}


function Smarty(){
	$smarty = new Smarty;
	//$smarty->caching = FALSE;
	
	$smarty->assign('waktu_server', date("F d, Y H:i:s", time()));
	$smarty->assign('basepath', basepath);
	$smarty->assign('baseurl', baseurl);
	$smarty->assign('baseurlroot', baseurlroot);
	
	return $smarty;
}

function newSmarty(){
	return smarty();
}

function friendlyString($str){
    $alias = preg_replace('/[^A-Za-z0-9\']/', '-', $str);
    $alias = str_replace(' ', '-', $alias);
    $alias = str_replace('---', '-', $alias);
    $alias = str_replace('--', '-', $alias);

    return $alias;
}


function selfURL(){ 
    $s = empty($_SERVER["HTTPS"]) ? '' : ($_SERVER["HTTPS"] == "on") ? "s" : ""; 
    $protocol = strleft(strtolower($_SERVER["SERVER_PROTOCOL"]), "/").$s; 
    $port = ($_SERVER["SERVER_PORT"] == "80") ? "" : (":".$_SERVER["SERVER_PORT"]); 
    return $protocol."://".$_SERVER['SERVER_NAME'].$port.$_SERVER['REQUEST_URI']; 
} 

function strleft($s1, $s2) { 
	return substr($s1, 0, strpos($s1, $s2)); 
}

function cegahInject($var) {
	list($a, $b) = explode("<?php", $var);
	list($c, $d) = explode("?>", $b);
	$data = str_replace($c, '', $var);
	$data = str_replace(array("'", '"'), array("", ""), $var);
	$data = antiInject($data);
	return $data;
}
function antiinject($var) {
	if (get_magic_quotes_gpc()) {
		$var1 = stripslashes($var);
	} else {
		$var1 = $var;
	}
	return $var1;
}
function cegah_inject($var) {
	list($a, $b) = explode("<?php", $var);
	list($c, $d) = explode("?>", $b);
	$data = str_replace($c, '', $var);
	$data = antiinject($data);
	return $data;
}
function convert_string_to_integer2($str){
	$str = str_replace(array('+','-'), '', $str);
	preg_match_all('!\d+!', $str, $matches);
	$result = (isset($matches[0])) ? end($matches[0]) : filter_var(str_replace(array('+','-'), '', $str), FILTER_SANITIZE_NUMBER_INT);
	$result = ltrim($result, '0');
	return (int)$result;
}

function convert_string_to_integer($str){
	$str = str_replace(array('+','-'), '', $str);
	preg_match_all('!\d+!', $str, $matches);
	$result = end($matches[0]);
	$result = ltrim($result, '0');
	return (int)$result;
}

?>