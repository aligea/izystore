<?php
$alexa=array();
$namaweb= ($_SERVER['SERVER_NAME']=='mjs1' || $_SERVER['SERVER_NAME']=='localhost')? 'izywebstore.com' : $_SERVER['SERVER_NAME'];
$type = 'a';

//$alexa = "http://xslt.alexa.com/site_stats/js/s/b?url=izywebstore.com";
$alexa = "http://xslt.alexa.com/site_stats/js/s/b?url=$namaweb";
$smarty->assign("alexa", $alexa);
?>