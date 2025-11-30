<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("koneksi/koneksi.php");
  require_once("class/module.php");

  // Ambil variabel pada $_POST
  $nama  		= cegahInject($_POST["nama"];
  $alamat		= cegahInject($_POST["alamat"];
  $kecamatan 	= cegahInject($_POST["kecamatan"];
  $kelurahan 	= cegahInject($_POST["kelurahan"];
  $tempatlahir 	= cegahInject($_POST["tempatlahir"];
  $tgllahir  	= cegahInject($_POST["tgllahir"];
  $sex	 		= cegahInject($_POST["sex"];
  $pendidikan 	= cegahInject($_POST["pendidikan"];
  $ln			= cegahInject($_POST["ln"];
  $perguruantinggi	= cegahInject($_POST["perguruantinggi"];
  $programstudi		= cegahInject($_POST["programstudi"];
  $ipk			= cegahInject($_POST["ipk"];
  $noijazah		= cegahInject($_POST["nomorijazah"];
  $tglijazah	= cegahInject($_POST["tglijazah"];
  $domisili		= cegahInject($_POST["domisili"];
  $tglktp		= cegahInject($_POST["tglktp"];
  $email		= cegahInject($_POST["email"];
  $password		= cegahInject($_POST["password"];
  $tgldaftar	= date("m-d-Y");
  $verifikasi 	= md5(cegahInject($_POST['email']);
  
  $arr_tgllahir=explode("/",$tgllahir);
  $tgllahir=$arr_tgllahir[2]."-".$arr_tgllahir[0]."-".$arr_tgllahir[1];
  
  $arr_tglijazah=explode("/",$tglijazah);
  $tglijazah=$arr_tglijazah[2]."-".$arr_tglijazah[0]."-".$arr_tglijazah[1];
  
  $arr_tglktp=explode("/",$tglktp);
  $tglktp=$arr_tglktp[2]."-".$arr_tglktp[0]."-".$arr_tglktp[1];
  
  $noform = ceknoform();  
  $sql="INSERT INTO tb_user(nama, password, noform, alamat, kecamatan, kelurahan, tempatlahir, tgllahir, sex, pendidikan, ln,
						   perguruantinggi, programstudi, ipk, noijazah, tglijazah, domisili, tglktp, verifikasi, status,tgldaftar) VALUES (
						  '$nama','$password','$noform','$alamat','$kecamatan','$kelurahan','$tempatlahir','$tgllahir','$sex',
						  '$pendidikan','$ln','$perguruantinggi','$programstudi','$ipk','$noijazah','$tglijazah','$domisili',
						  '$tglktp','$verifikasi','$status','$tgldaftar')";
  $qry = mysql_query($sql);

  
  
?>
