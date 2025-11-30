<?php
$stats = new Count_visitors;
$my_visitors = new Count_visitors; 
$my_visitors->delay = 1; // how often (in hours) a visitor is registered in the database (default = 1 hour)
$my_visitors->insert_new_visit(); // That's all, the validation is with this method, too.

$smarty->assign("jumlahpengunjung", $stats->show_visits_today());
$smarty->assign("totalpengunjung", $stats->show_all_visits());
?>

