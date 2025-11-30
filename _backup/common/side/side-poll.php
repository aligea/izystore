<?php
	
	$sql_poll		= "SELECT *, A.id AS 'id_question', B.id AS 'id_option', B.warna AS 'warna', 
						(B.jumlah * 100 / ( SELECT SUM(jumlah) FROM tb_option E INNER JOIN tb_poll F ON E.idpoll = F.id WHERE F.status = 'Y')
						) AS persentase
						FROM tb_poll A INNER JOIN tb_option B ON. A.id = B.idpoll
						WHERE A.status = 'Y'";
	$res_poll		= mysql_query($sql_poll);
	$ds_question	= mysql_fetch_array($res_poll);
	
	$poll_question					= array();
	$poll_question["question"]		= $ds_question["question"];
	$poll_question["id_question"]	= $ds_question["id_question"];
	
	
	$i=0;
	$poll_option = array();
	$res_poll2		 = mysql_query($sql_poll);
	while($ds_option = mysql_fetch_array($res_poll2)){
		$poll_option[$i]["id_option"] = $ds_option["id_option"];
		$poll_option[$i]["pilihan"] = $ds_option["pilihan"];
		$poll_option[$i]["jumlah"] = $ds_option["jumlah"];
		$poll_option[$i]["persentase"] = round($ds_option["persentase"]);
		$poll_option[$i]["warna"] = $ds_option["warna"];
		$i++;
	}
	
	// cek apakah user sudah pernah mengikuti polling ini
	$sql_cek_polling	= "SELECT *
							FROM (tb_pollresult A INNER JOIN tb_option B ON A.idpilihan = B.id) 
							INNER JOIN tb_poll C ON C.id = B.idpoll
							WHERE C.status = 'y' AND A.ipaddress = '" . $_SERVER['REMOTE_ADDR'] . "'";
	$res_cek_polling	= mysql_query($sql_cek_polling);
	if(mysql_num_rows($res_cek_polling) > 0)
		$boleh_polling = 0;
	else
		$boleh_polling = 1;
	
	$smarty->assign("ipuser", $_SERVER['REMOTE_ADDR']);
	$smarty->assign("boleh_polling", $boleh_polling);
	$smarty->assign("session_id", session_id());
	$smarty->assign("poll_question", $poll_question);
	$smarty->assign("poll_option", $poll_option);
?>