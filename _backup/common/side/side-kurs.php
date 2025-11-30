<?php
	$sql_kurs = "SELECT * FROM tb_kurs ORDER BY negara ASC";
	$res_kurs = mysql_query($sql_kurs);
	$default_kurs = 0;
	$i = 0;
	$kurs = array();
	while($ds_kurs = mysql_fetch_array($res_kurs)){
		if($default_kurs == 0)
			$default_kurs = $ds_kurs["rupiah"];
		$kurs[$i]["id"] = $ds_kurs["id"];
		$kurs[$i]["mata_uang"] = $ds_kurs["mata_uang"];
		$kurs[$i]["negara"] = $ds_kurs["negara"];
		$kurs[$i]["rupiah"] = $ds_kurs["rupiah"];
		$i++;
	}
	$smarty->assign("kurs", $kurs);
	$smarty->assign("default_kurs", $default_kurs);
?>