<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_dbconn = "localhost";
$database_dbconn = "db_template";
$username_dbconn = "root";
$password_dbconn = "";

define("NAMA_SERVER", $hostname_dbconn);
define("PEMAKAI", $username_dbconn);
define("PASSWORD", $password_dbconn);
define("DATABASE", $database_dbconn);


$dbconn = mysql_pconnect($hostname_dbconn, $username_dbconn, $password_dbconn) or trigger_error(mysql_error(),E_USER_ERROR); 
mysql_select_db($database_dbconn);


//include("super/koneksi/koneksi.php");
?>