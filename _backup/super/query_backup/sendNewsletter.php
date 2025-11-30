<?php
	include("../koneksi/koneksi.php");
	include("../../class/module.php");
	$news = $_POST["news"];
	//echo($news);
	$sql = "SELECT A.*, B.email AS c_email, B.nama AS c_nama, B.hp AS c_hp, B.alamat AS c_alamat
			FROM tb_newsletter_receiver A LEFT JOIN tb_customer B ON A.email = B.username";
	$res = mysql_query($sql);
	while($ds = mysql_fetch_array($res)){
		$find = array("{NAMA}", "{ALAMAT}", "{EMAIL}", "{TELEPON}");
		$change_customer = array($ds["c_nama"], $ds["c_alamat"], $ds["c_email"], $ds["c_hp"]);
		$change_visitor = array("Visitor", "--", $ds["email"], "--");
		
		/* JIKA DIA VISITOR, MAKA GANTI MAIL MERGE DENGAN $change_visitor */
		if(empty($ds["c_email"]))
			$news_send = str_replace($find, $change_visitor, $news);
		else
			$news_send = str_replace($find, $change_customer, $news);
		
		echo("\ndikirim ke " . $ds["email"] . " dari " . get_setting("email") . "\n" . "ISI : " . $news_send);
		kirim_email($ds["email"], "Our newsletter", "<span>" . $news_send . "</span>", get_setting("email"));
	}
?>