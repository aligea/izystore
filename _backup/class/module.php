<?php

function cek_login_customer(){
	if(!isset($_SESSION['customer'])){
		redirect('logout.php');
	}
	if($_SESSION['customer']['session_id'] != session_id()){
		redirect('logout.php');
	}
}

function random_string($l = 10){
    $c = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxwz0123456789";
    for(;$l > 0;$l--) $s .= $c{rand(0,strlen($c))};
    return str_shuffle($s);
}


function ganti_kata($arrkata,$kataganti,$kalimat){
$hasil = str_replace($arrkata, $kataganti, $kalimat);
return $hasil; 
}

function page($page){
$sqlpage="select * from tb_pages where page='".$page."'";
$qrypage=mysql_query($sqlpage);
$rowpage=mysql_fetch_array($qrypage);
echo $rowpage['content'];
}

//function digitangka($nomor){
//if(strlen($nomor)==5){
	//$nomor="".$nomor;
//}elseif(strlen($nomor)==4){
	//$nomor ="0".$nomor;
//}elseif(strlen($nomor)==3){
	//$nomor = "00".$nomor;
//}elseif(strlen($nomor)==2){
//	$nomor = "000".$nomor;
//}elseif(strlen($nomor)==1){
	//$nomor = "0000".$nomor;
//}
//return $nomor;
//}


function tampilbanner($posisi,$url,$css){
if($posisi==""){
	$posisi="atas";
}

$sqlbanner="SELECT * FROM dbbanner WHERE jenis='".$posisi."' ORDER BY id DESC";
$qrybanner=mysql_query($sqlbanner);
if(mysql_num_rows($qrybanner)>0){
echo "<ul class='".$css."'>";
while($rowbanner=mysql_fetch_array($qrybanner)){
$namafilegambar=pisahstring($rowbanner['banner'],".",0);
echo '<li class="'.$css.'">';
echo '<img src="images/banner/'. $rowbanner['banner'] . '" style="border:none;" />';
echo '</li>';}
}
echo "</ul>";
}


function tampilbanner1($posisi,$url,$dbconn){
if($posisi==""){
	$posisi="atas";
}

echo "<ul>";
$sqlbanner="SELECT * FROM dbbanner WHERE jenis='".$posisi."' ORDER BY id DESC";
$qrybanner=mysql_query($sqlbanner,$dbconn);

if(mysql_num_rows($qrybanner)>0){
while($rowbanner=mysql_fetch_array($qrybanner)){
$namafilegambar=pisahstring($rowbanner['banner'],".",0);
echo '<li>';
if($url<>""){
echo '<a href="images/banner/'. $namafilegambar.'_LRG.jpg" >'; }
echo '<img src="images/banner/'. $rowbanner['banner'] . '" />';
if($url<>""){
echo '</a>';}
echo '</li>';
}
echo '<li><br clear:"all" /></li>';
echo "</ul>";
}
}


function pisahstring($kalimat, $simbol,$angka){
	$array_string=explode($simbol,$kalimat);
	$kata = $array_string[$angka];
	return $kata;
}

function hari($hari,$bulan,$tahun){
	$hari = mktime(0,0,0,$bulan,$hari,$tahun);
	$hari = date("D", $hari);
	switch ($hari){
		case "Sun" : 
			$hari = "Minggu"; break;
		case "Mon" :
			$hari = "Senin"; break;
		case "Tue" :
			$hari = "Selasa"; break;
		case "Wed" :
			$hari = "Rabu"; break;
		case "Thu" :
			$hari = "Kamis"; break;
		case "Fri" :
			$hari = "Jumat"; break;
		case "Sat" :
			$hari = "Sabtu"; break;
	}
	return $hari;
}

function bulan($bulan){
	switch ($bulan){
		case "Jan" : 
			$bulan = "01";
		case "Feb" :
			$bulan = "02";
		case "Mar" :
			$bulan = "03";
		case "Apr" :
			$bulan = "04";
		case "May" :
			$bulan = "05";
		case "Jun" :
			$bulan = "06";
		case "Jul" :
			$bulan = "07";
		case "Aug" :
			$bulan = "08";
		case "Sep" :
			$bulan = "09";
		case "Oct" :
			$bulan = "10";
		case "Nov" :
			$bulan = "11";
		case "Dec" :
			$bulan = "12";
	}
	return $bulan;
}

function redirect($url){
    if (!headers_sent()){    //If headers not sent yet... then do php redirect
        header('Location: '.$url); exit;
    }else{                    //If headers are sent... do java redirect... if java disabled, do html redirect.
        echo '<script type="text/javascript">';
        echo 'window.location.href="'.$url.'";';
        echo '</script>';
        echo '<noscript>';
        echo '<meta http-equiv="refresh" content="0;url='.$url.'" />';
        echo '</noscript>'; exit;
    }
}//==== End -- Redirect


function rupiah($angka)
{
$rupiah="";
$rp=strlen($angka);
while ($rp>3)
{
$rupiah = ".". substr($angka,-3). $rupiah;
$s=strlen($angka) - 3;
$angka=substr($angka,0,$s);
$rp=strlen($angka);
}
$rupiah = $angka . $rupiah . ",-";
return $rupiah;
}

function spasi($cvar) {
$angka=strlen($cvar);
switch($angka) {
	case 1: $hasil="&nbsp;&nbsp;".$cvar; break;
	case 2: $hasil="&nbsp;".$cvar; break;
	case 3: $hasil="".$cvar; break;
}
return $hasil;
}

function ymstatus($yahooid, $img_ol_path, $img_off_path, $title) {
      $yahoo_url = "http://opi.yahoo.com/online?u={$yahooid}&m=a&t=1";
      if (ini_get('allow_url_fopen')) {
      error_reporting(0);
      $yahoo = file_get_contents($yahoo_url);
      } elseif(function_exists('curl_init')) {
      $ch = curl_init($yahoo_url);
      curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt ($ch, CURLOPT_HEADER, 0);
      $yahoo = curl_exec($ch);
      curl_close($ch);
      }
      $yahoo = trim($yahoo);
      if ( empty($yahoo) ) {
      /* Maybe failed connection.*/
      $imgsrc = $img_off_path;
      } elseif($yahoo == "01") {
      $imgsrc = $img_ol_path;
      } elseif($yahoo == "00") {
      $imgsrc = $img_off_path;
      } else {
      $imgsrc = $img_off_path;
      }
      echo '<a href="ymsgr:sendim?' . $yahooid . '" title="' . $title . '">';
      echo '<img style="border:0px;" src="' . $imgsrc . '" alt="' . $title . '" /></a>';
}

	  
	  function antiinject($var)
      {
      if (get_magic_quotes_gpc())
      {
      $var1=stripslashes($var);
      }
      else
      {
      $var1=$var;
      }
      return mysql_real_escape_string($var1);
      }



  	  function cegah_inject($var)
      {
      list($a,$b)=explode("<?php",$var);
      list($c,$d)=explode("?>",$b);
      $data=str_replace($c,'',$var);
	  $data=antiinject($data);
	  return $data;
      }

function yyyymmdd($tanggal){
$var = explode("-",$tanggal);
$tanggal = $var[2]."-".$var[1]."-".$var[0];
return $tanggal;
}

function numbering($table, $id_column) {
if ($table && $id_column) {
    $result = mysql_query("SELECT " . $id_column . " FROM " . $table . " LIMIT 0,1");
    $stuff = mysql_fetch_assoc($result); 
	if($stuff[$id_column]==0){
	$stuff[$id_column]=1;
	}
	$nomor = $stuff[$id_column]+1;
    $result = mysql_query("update $table set nomor='".$nomor."' where id='1'");
	
	return $stuff[$id_column]; 
  } else {
    return false;
  }
}  

function digitangka($kode,$nomor,$jlhdigit){
$digit = $jlhdigit - strlen($nomor);
$nol="";
for($i=1; $i<=$digit;$i++){
	$nol= $nol . "0";
}
return $kode.$nol.$nomor;
}

function cegahInject($var){
	list($a,$b)=explode("<?php",$var);
	list($c,$d)=explode("?>",$b);
	$data=str_replace($c,'',$var);
	$data=str_replace(array("'",'"'),array("",""),$var);
	$data=antiInject($data);
	return $data;
}
function kirim_email($to, $subject, $message, $from){
	$headers  = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
	$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
	$headers .= "Reply-To: $to <$to>\r\n"; 
	$headers .= "Return-Path: $to <$to>\r\n"; 
	$headers .= 'From: <'.$from.'>' . "\r\n";
	
	mail($to, $subject, $message, $headers);	
}
function get_setting($namaField){
	$sql_setting	= "SELECT * FROM tb_setting WHERE id = 1";
	$res_setting	= mysql_query($sql_setting);
	$ds_setting		= mysql_fetch_array($res_setting);
	
	return $ds_setting[$namaField];
}

function tanggal_indonesia($tanggal){
$tglArr = explode("-", $tanggal);
switch ($tglArr[1]) {
   case '01':
         $bulan = "Januari";
         break;
   case '02':
         $bulan = "Februari";
         break;
   case '03':
         $bulan = "Maret";
         break;
   case '04':
         $bulan = "April";
         break;
   case '05':
         $bulan = "Mei";
         break;
   case '06':
         $bulan = "Juni";
         break;
   case '07':
         $bulan = "Juli";
         break;
   case '08':
         $bulan = "Agustus";
         break;
   case '09':
         $bulan = "September";
         break;
   case '10':
         $bulan = "Oktober";
         break;
   case '11':
         $bulan = "November";
         break;
   case '12':
         $bulan = "Desember";
         break;
}	
	
$idt = $tglArr[2] . " " . $bulan . " " . $tglArr[0];
return $idt;
}

?>