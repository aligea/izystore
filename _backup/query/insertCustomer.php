<?php if(!$_POST) exit('No direct script access allowed');?>
<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../super/koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $username			= $_POST["username"];
  $password			= $_POST["password"];
  $nama				= $_POST["nama"];
  $sex				= $_POST["sex"];
  $alamat			= $_POST["alamat"];
  $kabupaten		= $_POST["kabupaten"];
  $kecamatan		= $_POST["kecamatan"];
  $negara			= $_POST["negara"];
  $grupuser			= "1";
  $kodepos			= $_POST["kodepos"];
  $kota				= $_POST["kota"];
  $phone			= $_POST["phone"];
  $hp				= $_POST["hp"];
  $ym				= $_POST["ym"];
  $tanggal1			= date("d-m-Y");
  $tanggal			= yyyymmdd($tanggal1);
  $sql="INSERT INTO tb_customer(grupuser, email, password,nama, sex, alamat, kota, kabupaten, kecamatan, negara, kodepos, telpon, hp, ym, tgldaftar,username) 		
  		VALUES('$grupuser','$username','$password', '$nama', '$sex','$alamat', '$kota', '$kabupaten', '$kecamatan', '$negara', '$kodepos', '$phone', '$hp', '$ym','$tanggal','$username')"; 
  $qry = mysql_query($sql) or die(mysql_error());
 echo $sql;
   
   $message = "<h3>Registrasi Berhasil</h3><br />
			  Anda telah terdaftar sebagai anggota " . get_setting('nama') . " dengan data sebagai berikut : <br />
			  Username : " . $username . "<br />
			  Password : " . $password . "<br />
			  <p>Dengan ini anda bisa menikmati fitur-fitur didalam layanan website kami</p>";
   echo($message . "\n\n" . get_setting("email"));
   kirim_email($username, "Registrasi Website", "<span>" . $message . "</span>", get_setting("email"));
  
?>
