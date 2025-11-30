<?php
	$sql_comment = "SELECT * FROM tb_comment WHERE id_news = " . $_GET["id"] . " ORDER BY id DESC";
	$res_comment = mysql_query($sql_comment);
	$i = 0;
	$comment = array();
	while($ds_comment = mysql_fetch_array($res_comment)){
		$comment[$i]["id"] = $ds_comment["id"];
		$comment[$i]["comment"] = $ds_comment["comment"];
		$comment[$i]["tanggal"] = tanggal_indonesia($ds_comment["tanggal"]);
		$comment[$i]["nama"] = $ds_comment["nama"];
		$comment[$i]["email"] = $ds_comment["email"];
		$comment[$i]["website"] = $ds_comment["website"];
		$i++;
	}
	$smarty->assign("comment", $comment);
?>