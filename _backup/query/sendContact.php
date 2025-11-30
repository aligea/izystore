<?php
	include("../class/module.php");
	include("../Connections/dbconn.php");
	
	$nama = $_POST["nama"];
	$perusahaan = $_POST["perusahaan"];
	$email = $_POST["email"];
	$alamat = $_POST["alamat"];
	$phone = $_POST["phone"];
	$kota = $_POST["kota"];
	$message = $_POST["message"];
	
	$pesan = "
		<h2>Costumer Contact</h2>
		Pesan dari
		<ul>
			<li>Nama : " . $nama . "</li>
			<li>Perusahaan : " . $perusahaan . "</li>
			<li>Email : " . $email . "</li>
			<li>Alamat : " . $alamat . "</li>
			<li>Phone : " . $phone . "</li>
			<li>Kota : " . $kota . "</li>
		</ul>
		<p>
		" . $message . "
		</p>
	";
	
	kirim_email(get_setting("email"), "Costumer Contact", "<span>" . $pesan . "</span>", $email);
	echo($pesan);
?>