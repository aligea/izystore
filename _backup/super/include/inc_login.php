<?php
session_start();
//session_register("session_emailAdmin","session_namaAdmin","session_grupuserAdmin");

require_once("../koneksi/koneksi.php");
require_once("../class/module.php");

$username	= $_POST['username'];
$password 	= $_POST['password'];

$sql="SELECT A.id,A.launch_time, A.sessid, B.grupuser, A.email, A.nama, A.password FROM tb_user AS A INNER JOIN tb_grupuser AS B ON B.grupuser = A.grupuser WHERE email='".$username."' and password='".$password."' ";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
if($row!="" AND $password==$row['password']){
	// user lain sedang login
	
	$waktu_timeout = 600;
	// user lain sedang login, cek waktu login nya
	$waktu = (time() - $row['launch_time'] );
	if(time()-$row['launch_time']>=600 ){
		$sql1="UPDATE tb_user set launch_time='".time()."', sessid='".session_id()."' where email='".$username."'";
		$qry1=mysql_query($sql1);
		$_SESSION['session_emailAdmin']=$username;
		$_SESSION['session_namaAdmin']=$row["nama"];
		$_SESSION['session_grupuserAdmin']=$row["grupuser"];
		echo "berhasil";			
	}else{
		echo "aktif";
	}

}else{
	$_SESSION['session_page']=="gagal_login";
	echo "gagal";
}

exit;
?>