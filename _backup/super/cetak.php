<?php
session_start();
require_once("koneksi/koneksi.php");
include "class/module.php";
mysql_select_db("dbpns");
?>

<html>
<head>
<link rel="stylesheet" href="css/print.css" type="text/css" media="print" />
<link rel="stylesheet" href="css/default.css" type="text/css" media="screen" />
</head>
<body>

<?php
cetakForm("{CETAK}","");
?>

</body>
</html>
