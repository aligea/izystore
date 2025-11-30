<?php
// OK Aktivasi Pada tanggal aktivasi dan Aktivasi = 1 baru boleh login
// NOT OK 1. Validasi kalau sudah melakukan Aktivasi dan 2. kalau sudah selama n hari
// NOT OK Validasi gak muncul lagi
?>
<div class="left-body" id="loginku">
<h3 class="left-heading">AKUN SAYA</h3>
<div class="left-content" style="font-style:italic; padding-left:8px;">

<?php
if(!isset($_SESSION['session_email']) OR !isset($_SESSION['session_level'])){?>
<form action="include/inc_login.php" method="post" name="formLogin" id="formLogin">
    <ul class="loginku">
    <li><input name="email" id="email" type="text" value="Masukkan email anda" onfocus="this.value=''" onblur="if(this.value==''){ this.value='Masukkan Email anda'}" /></li>
    <li><input name="password"  id="password" type="password" value="Password"  onfocus="this.value=''" onblur="if(this.value==''){ this.value='Password'}" /></li>
    <li><a href="?mod=daftar">Pendaftaran Calon PNS</a></li>
    <li><input name="signin" id="signin" value="signin" type="submit" /></li>
    </ul>
</form>
<?php 
}else{ 
echo "Selamat datang, ".$_SESSION["session_email"];
?>


<ul>
<?php 

$sql = "SELECT * FROM tb_setting WHERE id='1'";
$qry = mysql_query($sql);
$row = mysql_fetch_array($qry);
$nday = $row['validasi']; // Parameter dari setting 

$sqlUser = "SELECT * FROM tb_user WHERE email='".$_SESSION['session_email']."'";
$qryUser = mysql_query($sqlUser);
$rowUser = mysql_fetch_array($qryUser);
$aktivasi    = $rowUser['tgldaftar'];
$hariini     = date("Y-m-d");

$hday = selisihHari( $aktivasi,  $hariini ); // Lama hari dari waktu Aktivasi
?>

<?php if($hday >= $nday AND $rowUser['validasi'] != '1'){ ?>
	<li><a href="?mod=validasi">Validasi</a></li>
<?php } ?>    
	<li><a href="logout.php">Logout</a></li>
	<li><a href="#" onclick="window.open('cetak.php','popup','width=700,scrollbars=no,resizable=no,toolbar=yes,directories=no,location=no,menubar=yes,status=no,left=0,top=0'); return false">Cetak</a></li>
</ul>

<?php
}
?>
</div></div>