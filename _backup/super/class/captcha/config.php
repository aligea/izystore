<?php

error_reporting(E_ALL); 

require('class/captcha.php');

$width = '100';
$height = '25';
$characters = '5';
$imageurl = 'images/captcha/';
$imagepath = './images/captcha/';
$fontpath = './captcha/fonts/elephant.ttf';
$cap = new Captcha();
$capimage = $cap->create_captchaImage($fontpath,$imagepath,$imageurl,$width,$height,$characters);


ha