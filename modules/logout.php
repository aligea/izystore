<?php
$app->map('/logout.html',  function() {
	unset($_SESSION['login_customer']);
	$app = \Slim\Slim::getInstance();
	$app->redirect(baseurl);

})->via('POST', 'GET');

?>