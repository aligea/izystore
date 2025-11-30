<?php
	$emailadmin = 'support@mjsolusindo.com';
	//$emailwebsite = "info@indoball.com";
	$namawebsite = 'hydrozoneponic.com';
	$namaperusahaan = "hydrozoneponic";

	$headers = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
	$headers .= "Reply-To: $namaperusahaan <$emailadmin> \r\n";
	$headers .= "Return-Path: $namaperusahaan <$emailadmin> \r\n";
	$headers .= "From: $namaperusahaan " . "\r\n";

	$to = 'it@mjsolusindo.com';
	$subject = 'testing ' . time();
	$message = 'testing aja. masuk gak ?';

	echo mail($to, $subject, $message, $headers);


?>