<?php
//-- setting config server
header("Access-Control-Allow-Origin: *");
error_reporting(E_ALL ^ E_NOTICE);
//error_reporting(0);
//date_default_timezone_set('Asia/Jakarta');
date_default_timezone_set('Europe/London');
session_start();

//-- setting variabel global 
//-- tulis nama server local = http://localhost/namafolder ; server http://namadomain.com
define('basepath', dirname(__FILE__));
define('baseurl', 'http://'.$_SERVER['SERVER_NAME'].'/izystore');
define('baseurlroot', 'http://'.$_SERVER['SERVER_NAME'].'/izystore');


setcookie("baseurl", baseurl);
setcookie("baseurlroot", baseurlroot);

define('dbserver', 'localhost');
define('dbname', 'db_izystore');
define('dbuser', 'root');
define('dbpassword', '');


//-- koneksi izy
if ($izyredbean) {
    izy::setup('mysql:host=' . dbserver . ';dbname=' . dbname . '', '' . dbuser . '', '' . dbpassword . '');
    izy::setStrictTyping(false);
    izy::freeze(TRUE);
}

//-- koneksi mysqli
function mysqliConnection(){
    $koneksidb =  new mysqli(dbserver, dbuser, dbpassword, dbname);
    if($koneksidb->connect_errno > 0){
        die($koneksidb->connect_error);
    }
    return $koneksidb;
}

//-- PDO
function pdoConnection(){
    $dbhost = dbserver;
    $dbuser = dbuser;
    $dbpass = dbpassword;
    $dbname = dbname;
    $dbh = new PDO("mysql:host=$dbhost;dbname=$dbname", $dbuser, $dbpass);	
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $dbh;
}

function d($d,$f = TRUE){
    echo "<pre>";
        print_r($d);
    echo "</pre>";
    if ($f) {
        die();
    }
}
?>