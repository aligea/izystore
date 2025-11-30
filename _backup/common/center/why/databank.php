<?php
$sqlbank="SELECT * from tb_bank";
$qrybank=mysql_query($sqlbank);

while($rowbank=mysql_fetch_array($qrybank)){
$bank[$rowbank['id']]['id'] 		= $rowbank["id"];
$bank[$rowbank['id']]['nama'] 		= $rowbank["nama"];
$bank[$rowbank['id']]['rekening'] 	= $rowbank["rekening"];
$bank[$rowbank['id']]['atas_nama'] 	= $rowbank["atas_nama"];
$bank[$rowbank['id']]['logo'] 		= $rowbank["logo"];
}

$smarty->assign("namaBank", $bank);
$smarty->assign("bank", $bank);

?>