<?php
$string = 'FKT189';
$a = 'FKT'.(intval(str_replace('FKT', '', $string)) + 1);
echo date('Y-m-d H:i:s');

?>