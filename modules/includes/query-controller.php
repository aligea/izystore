<?php
if (!defined('basepath')) {
	exit('<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>');
}

$app->map('/query/validate-contact-form', function(){
	require_once basepath.'/libraries/securimage/securimage.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();
	
	$arrayToJs = array();
	$i = 0;
				
	$textcaptcha = $request->params('textcaptcha');
	
	if (strtolower($_SESSION['securimage_code_value'] == strtolower($_REQUEST['textcaptcha']))) {
			$arrayToJs[$i][0] = 'textcaptcha';
			$arrayToJs[$i][1] = true;
			//$arrayToJs[$i][2] = "Correct Captcha";
		} else {
			$arrayToJs[$i][0] = 'textcaptcha';
			$arrayToJs[$i][1] = false;
			$arrayToJs[$i][2] = "Wrong Captcha";
		}
	
	
	echo json_encode($arrayToJs);
})->via('POST');

$app->map('/query/submit-contact-form', function(){
	error_reporting(0);
	require_once basepath.'/libraries/securimage/securimage.php';

	$app = \Slim\Slim::getInstance();
	$request = $app->request();

	if (strtolower($_SESSION['securimage_code_value'] != strtolower($_REQUEST['textcaptcha']))) {
		$app->pass();
		exit();
	}
	
	$setting = izy::getRow("select * from tb_setting");

	$email_customer = $request->params('email');
	$message_customer = $request->params('messagge');
	$name_customer = $request->params('name');
	

	$headers = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
	$headers .= "Reply-To: $email_customer \r\n";
	$headers .= "Return-Path: $email_customer \r\n";
	$headers .= "From: $email_customer \r\n";

	$to = $setting['email'];
	$subject = $setting['nama']. ", contact from ".$email_customer;
	$message = '<table width="100%" height="176" border="0" cellpadding="0" cellspacing="0">
					  <tr>
						  <td width="200">Name</td>
						  <td width="400">: ' . $name_customer . '</td>
					  </tr>
					  <tr>
						  <td>Email</td>
						  <td>:  ' . $email_customer . '</td>
					  </tr>
					  <tr>
						<td>Message</td>
						<td>: ' . $message_customer . '</td>
					  </tr>
					</table>
					
					';

	mail($to, $subject, $message, $headers);
	echo 'berhasil';
})->via('POST');
?>