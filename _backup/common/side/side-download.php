<?php
	$sql_download	= "SELECT * FROM tb_download ORDER BY id DESC";
	$res_download	= mysql_query($sql_download);
	$i=0;
	while($ds_download = mysql_fetch_array($res_download)){
		$download[$i]["id"] = $ds_download["id"];
		$download[$i]["judul"] = $ds_download["judul"];
		//$download[$i]["namafile"] = ganti_kata(array("../download", "download/"), "", $ds_download["namafile"]);
		$download[$i]["namafile"] = ganti_kata(array("../"), "", $ds_download["namafile"]);
		$i++;
	}
	$smarty->assign("download", $download);
?>