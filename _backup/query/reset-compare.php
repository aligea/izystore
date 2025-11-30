<?php
session_start();
header("Cache-Control: no-cache, must-revalidates");
header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
$sessionuser=session_id();
unset($_SESSION[session_id()]['compare']);
echo 'berhasil';
?>