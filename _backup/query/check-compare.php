<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");

//-- deklarasi variabel umum/get/post
$compare = $_SESSION[session_id()]['compare'];

$data = array();
$data['compare'] = $compare;
$data['total'] = count($compare);
echo json_encode($data);
?>