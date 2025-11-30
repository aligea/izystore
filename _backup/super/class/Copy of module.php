<?php function alert($msg) { ?>
<script language="javascript">
<!--
alert(" <?php  echo $msg; ?>");
//-->
</script>
<?php
} 


function cekPage(){
if($_SESSION["session_page"]!=$_GET['p']){
		return false;
	}
}	


function strip_html_tags( $text )
{
    $text = preg_replace(
        array(
          // Remove invisible content
            '@<head[^>]*?>.*?</head>@siu',
            '@<style[^>]*?>.*?</style>@siu',
            '@<script[^>]*?.*?</script>@siu',
            '@<object[^>]*?.*?</object>@siu',
            '@<embed[^>]*?.*?</embed>@siu',
            '@<applet[^>]*?.*?</applet>@siu',
            '@<noframes[^>]*?.*?</noframes>@siu',
            '@<noscript[^>]*?.*?</noscript>@siu',
            '@<noembed[^>]*?.*?</noembed>@siu',
          // Add line breaks before and after blocks
            '@</?((address)|(blockquote)|(center)|(del))@iu',
            '@</?((div)|(h[1-9])|(ins)|(isindex)|(p)|(pre))@iu',
            '@</?((dir)|(dl)|(dt)|(dd)|(li)|(menu)|(ol)|(ul))@iu',
            '@</?((table)|(th)|(td)|(caption))@iu',
            '@</?((form)|(button)|(fieldset)|(legend)|(input))@iu',
            '@</?((label)|(select)|(optgroup)|(option)|(textarea))@iu',
            '@</?((frameset)|(frame)|(iframe))@iu',
        ),
        array(
            ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',
            "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0",
            "\n\$0", "\n\$0",
        ),
        $text );
    return strip_tags( $text );
}


function kata($kata){ // untuk memisahkan kata dalam satu kalimat 
$hasil=explode("|",$kata);
return $hasil;
}


function pisahKata($kata){ // untuk memisahkan kata dalam satu kalimat 
$simbol = array("/","\\","-");
for($k=0; $k< count($simbol); $k++){
	if(count(explode($simbol[$k],$kata)) > 1){
		$s=$simbol[$k]; break;
	}
}


for($i=1; $i<=10; $i++){
}
$hasil=explode($s,$kata);
return $hasil;
}


function ubah_kata($cari, $ganti, $kalimat){
$cari2=array();
	$jlhkatacari=count($cari)-1;
	for($i=0; $i<=$jlhkatacari; $i++){
		$cari2[$i]="/".$cari[$i]."/";
	}
	$hasil=preg_replace($cari2,$ganti,$kalimat);
	return $hasil;
}	

function viewcontent($menu){
$sql="SELECT * FROM tb_pages WHERE page='".$menu."'";
	$qry=mysql_query($sql);
	echo "<ul class='info'>";
	while($content=mysql_fetch_array($qry)){
		echo "<li>".html_entity_decode($content['content'])."</li>";
	}
	echo "<ul>";
}	

function listingmenu($menu){
$sql="SELECT * FROM tb_pages WHERE page='".$menu."'";
	$qry=mysql_query($sql);
	echo "<ul class='listingmenu'>";
	while($content=mysql_fetch_array($qry)){
		echo "<li><a href='?mod=detpage&id=".$content['id']."'>".$content['title']."</a></li>";
	}
	echo "<ul>";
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

function digitangka($nomor){
$sql="SELECT *FROM tb_setting WHERE id='1'";
$qry=mysql_query($sql);
$row=mysql_fetch_array($qry);
$settingdigit = $row['digit'];
$nomordigit   = strlen($nomor);

$selisihnomor = $settingdigit - $nomordigit;

$format1="";
for($i=1; $i<=$selisihnomor; $i++){
	$format=$format."0";
}
$nomor=$format.$nomor;
return $nomor;
}

function kirim($to, $subject, $message, $header){
$sql="SELECT * FROM tb_setting WHERE id='1'";
$qry = mysql_query($sql);
$row = mysql_fetch_array($qry);



$headers  = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
$headers .= 'From: <'.$row['email'].'>' . "\r\n";
$to       =  '"'.$to. '"';
$subject  ="Message from " .  $row['email'];
$message  = ""; 

mail($to, $subject, $message, $headers);	
}

function autorisasi($mod, $grupuser){
$mod = $_GET['mod'];
$sql="SELECT A.grupuser,A.linkmenu,C.password,C.email,A.idmenu FROM tb_autorisasi AS A INNER JOIN tb_grupuser AS B ON A.grupuser = B.grupuser INNER JOIN tb_user AS C ON B.grupuser = C.grupuser where linkmenu='".$_GET['mod']."' and A.grupuser='".$_SESSION['session_grupuserAdmin']."' ";
$qry=mysql_query($sql);
$row=mysql_fetch_assoc($qry);
//echo $sql;
if($grupuser!=$row['grupuser']){
	$linkmenu = $mod;
}else{
	redirect("main.php");
}
}


function ddmmyyyy($tanggal){
$var = explode("-",$tanggal);
$tanggal = $var[2]."-".$var[1]."-".$var[0];
return $tanggal;
}
function yyyymmdd($tanggal){
$var = explode("-",$tanggal);
$tanggal = $var[2]."-".$var[1]."-".$var[0];
return $tanggal;
}


function ceknoform(){
$sqluser="SELECT * FROM tb_user WHERE email='".$_SESSION["session_email"]."'";
$qryuser=mysql_query($sqluser);
$rowuser=mysql_fetch_array($qryuser);

$jabatan = $rowuser['jabatan']; 
$pendidikan = $rowuser['pendidikan']; 
$jurusan = $rowuser['programstudi'];

$sql  = "SELECT * FROM tb_jabatan WHERE id='".$jabatan."'";
$qry  = mysql_query($sql);
$rowJ = mysql_fetch_array($qry);
$kodeJabatan = $rowJ["kode"];
$urutNomor = $rowJ["runnumber"];

$sql = "SELECT * FROM tb_pendidikan WHERE id='".$pendidikan."'";
$qry  = mysql_query($sql);
$rowP = mysql_fetch_array($qry);
$kodePendidikan = $rowP["kode"];

$sql = "SELECT * FROM tb_studi WHERE id='".$jurusan."'";
$qry  = mysql_query($sql);
$rowU = mysql_fetch_array($qry);
$kodeJurusan = $rowU["kode"]; 

$sql  = "SELECT * FROM tb_setting WHERE id='1'";
$qry  = mysql_query($sql);
$rowK = mysql_fetch_array($qry);
$lebarNomor = $rowK["digit"];
$formatNomor = $rowK['format']; // Ambil Kode dan Nomor

$nomorSekarang   = $rowJ['runnumber']+1;
$JLnomorSekarang = strlen($rowJ['nomorSekarang']);
$JLNomor = $lebarNomor - $JLnomorSekarang;
$cdigit="";
for($l=1; $l<= $JLNomor; $l++){
	$cdigit="0".$cdigit;
}

$urutNomor=$cdigit.$urutNomor ; // Ambil Nomor urut

$updNomor = "UPDATE tb_jabatan SET runnumber='".$nomorSekarang."' WHERE id='".$jabatan."'";
$qryNomor = mysql_query($updNomor); // Update Nomor urut per Jabatan

$cari =array("{JABATAN}","{PENDIDIKAN}","{JURUSAN}","{URUT}");
$ganti=array($kodeJabatan, $kodePendidikan, $kodeJurusan, $urutNomor);
$nomor = ubah_kata($cari, $ganti, $formatNomor);  // Ubah dan ganti Format Nomor Registrasi

$cariRuang = "SELECT * FROM tb_ruang WHERE sisa > 0 Order by id ASC LIMIT 0,1";
$qryRuang = mysql_query($cariRuang);
$rowRuang = mysql_fetch_array($qryRuang);
$sisaRuang = $rowRuang['sisa'] - 1;

$idRuang    = $rowRuang['id'];
$sekolah    = $rowRuang['sekolah'];
$ruang 		= $rowRuang['ruang'];
$noruang	= $rowRuang['nomor']; // Cari Ruang Ujian yang masih tersisa

$updRuang = "UPDATE tb_ruang set sisa='".$sisaRuang."' WHERE id='".$idRuang."'";
$qryRuang = mysql_query($updRuang); // Potong daya tampung kelas 

$updKelas = "UPDATE tb_user SET ruang='".$ruang."', sekolah='".$sekolah."', noruang='".$noruang."' WHERE email='".$_SESSION["session_email"]."'";
$qryKelas = mysql_query($updKelas); // Update Nomor ruang , tempat ujian di Tb user

$updStatus = "UPDATE tb_user SET status='1' WHERE email='".$_SESSION["session_email"]."'";
$qryStatus = mysql_query($updStatus); // Update status

return $nomor;
}

function sqlinject($string){
	if(get_magic_quotes_gpc){
		$string = stripslashes($string);
	}
	$string = mysql_real_escape_string($string);
	return $string;
}

function antiInject($var){
	
   if (get_magic_quotes_gpc())
   {$var1=stripslashes($var);}
   else
   {$var1=mysql_real_escape_string($var);}
   
return $var1;
}

function cegahInject($var){
list($a,$b)=explode("<?php",$var);
list($c,$d)=explode("?>",$b);
$data=str_replace($c,'',$var);
$data=str_replace(array("'",'"'),array("",""),$var);
$data=antiInject($data);
return $data;
}

function encode($x) {
    return strtr(base64_encode(substr($_SESSION['Cksum'],rand(0,28),4) . $x), '+/=', '-_~');
}

function decode($x) {
    $y = base64_decode(strtr($x, '-_~', '+/='));
    if (strpos($_SESSION['Cksum'],substr($y,0,4)) === false) return false;
    return substr($y,4-strlen($y));
} 



function selisihHari($start, $end)
{
        $sdate = strtotime($start);
        $edate = strtotime($end);

        $time = $edate - $sdate;
        if($time>=0 && $time<=59) {
                // Seconds
                $timeshift = $time.' seconds ';

        } elseif($time>=60 && $time<=3599) {
                // Minutes + Seconds
                $pmin = ($edate - $sdate) / 60;
                $premin = explode('.', $pmin);
               
                $presec = $pmin-$premin[0];
                $sec = $presec*60;
               
                $timeshift = $premin[0].' min '.round($sec,0).' sec ';

        } elseif($time>=3600 && $time<=86399) {
                // Hours + Minutes
                $phour = ($edate - $sdate) / 3600;
                $prehour = explode('.',$phour);
               
                $premin = $phour-$prehour[0];
                $min = explode('.',$premin*60);
               
                $presec = '0.'.$min[1];
                $sec = $presec*60;

                $timeshift = $prehour[0].' hrs '.$min[0].' min '.round($sec,0).' sec ';

        } elseif($time>=86400) {
                // Days + Hours + Minutes
                $pday = ($edate - $sdate) / 86400;
                $preday = explode('.',$pday);

                //$phour = $pday-$preday[0];
                //$prehour = explode('.',$phour*24);

                //$premin = ($phour*24)-$prehour[0];
                //$min = explode('.',$premin*60);
               
                //$presec = '0.'.$min[1];
                //$sec = $presec*60;
               
                //$timeshift = $preday[0].' days '.$prehour[0].' hrs '.$min[0].' min '.round($sec,0).' sec ';
                $timeshift = $preday[0];

        }
        return $timeshift;
}


//$tomorrow  = mktime(0, 0, 0, date("m")  , date("d")+1, date("Y"));
//$lastmonth = mktime(0, 0, 0, date("m")-1, date("d"),   date("Y"));
//$nextyear  = mktime(0, 0, 0, date("m"),   date("d"),   date("Y")+1);
//$today = '2009-11-01';
//$tomorrow = strtotime('+1 day', strtotime($today));
//print date('Y-m-d', $tomorrow);


function cetakForm($page, $print){
$sql="SELECT * FROM tb_pages WHERE page='".$page."' ORDER BY id ASC";
$qry=mysql_query($sql);
$row = mysql_fetch_array($qry);
$kalimat=$row['content'];

$cari=array();
$ganti=array();
$sql="SELECT * FROM tb_user";
$qry=mysql_query($sql); $i=0; $j=0;
while($kolom=mysql_fetch_field($qry)){
	$cari[$i]="{".strtoupper($kolom->name)."}";

	$sqlEmail="SELECT * FROM tb_user where email='".$_SESSION['session_email']."'";
	$qryEmail=mysql_query($sqlEmail);
	$rowEmail=mysql_fetch_array($qryEmail);
	$ganti[$j]=$rowEmail[ $kolom->name ];

$i++;
$j++;
}

if($print!=""){
echo "<div style='text-align:right; width:100%'><a href='#' onclick='window.print()'>Cetak ke Kertas</a></div>"; }
echo ubah_kata($cari, $ganti, html_entity_decode($kalimat));
}


function sideModule($grupuser, $groupmenu){
$sqlmenu="SELECT
C.id AS idgrupuser,
A.grupuser AS grupuser,
B.namamenu,
A.tambah,
A.status,
A.ubah,
A.hapus,
A.tampil,
A.cetak,
A.id,
D.groupmenu AS groupmenu,
B.idgroup AS idgroupmenu,
B.namamodule,
B.linkmenu
FROM
tb_autorisasi AS A
INNER JOIN tb_menu AS B ON A.idmenu = B.id
INNER JOIN tb_grupuser AS C ON A.grupuser = C.grupuser
INNER JOIN tb_gmenu AS D ON B.idgroup = D.id WHERE A.grupuser='".$grupuser."' AND B.idgroup='".$groupmenu."' AND B.status!='N' ORDER BY B.namamenu 
";
$qrymn=mysql_query($sqlmenu);

while($rowmn=mysql_fetch_array($qrymn)) {
	$linkmenu ="?mod=".$rowmn['namamodule'];
	$namamenu =$rowmn['namamenu'];
	if($_GET['mod']==$rowmn['namamodule']){
		$addstyle="color:#d4197b";
	}else{
		$addstyle="color:#2a2a2a;";
	}
	echo '<li  style="border-bottom:1px dashed #999; line-height:30px;"><a style="'.$addstyle.'" href="'. $linkmenu .'">'.$namamenu .'</a></li>'; 
}

}


function includeModule($grupuser){
$sqlmenu="SELECT
C.id AS idgrupuser,
A.grupuser AS grupuser,
B.namamenu,
A.tambah,
A.ubah,
A.hapus,
A.tampil,
A.cetak,
A.id,
D.groupmenu AS groupmenu,
B.idgroup AS idgroupmenu,
B.namamodule,
B.linkmenu
FROM
tb_autorisasi AS A
INNER JOIN tb_menu AS B ON A.idmenu = B.id
INNER JOIN tb_grupuser AS C ON A.grupuser = C.grupuser
INNER JOIN tb_gmenu AS D ON B.idgroup = D.id WHERE A.grupuser='".$grupuser."'
";

$qrymenu=mysql_query($sqlmenu) or die(mysql_error());
$arraymenu = array();
$imenu = 0;
while($rowmenu=mysql_fetch_array($qrymenu)){
	$module = str_replace("view","",$rowmenu['namamodule']);
	
	if(substr($rowmenu['namamodule'],0,4)=="view"){
		$tambah=$rowmenu['tambah'];
		$ubah=$rowmenu['ubah'];
		$hapus=$rowmenu['hapus'];
		$tampil=$rowmenu['tampil'];
		$cetak=$rowmenu['cetak'];
		$status=$rowmenu['status']; // deklarasikan menu yang masih aktif dan tombol - tombol yang exist
		
		
		$arraymenu[$imenu] = array(1 => "common/".$rowmenu['linkmenu'], 2 => $rowmenu['namamodule']);
		
		if($tambah=="Y"){
		$imenu++;
		$arraymenu[$imenu] = array(1 => "common/post-ins-".$module.".php", 2 => "ins".$module);
		}

		if($ubah=="Y"){
		$imenu++;
		$arraymenu[$imenu] = array(1 => "common/post-upd-".$module.".php", 2 => "upd".$module);
		}
	
	}else{
		$arraymenu[$imenu] = array(1 => "common/".$rowmenu['linkmenu'], 2 => $rowmenu['namamodule']);
	}
$imenu++;
}


for($i=0; $i<=count($arraymenu)-1; $i++){
	if($_GET['mod']==$arraymenu[$i][2]){
		include $arraymenu[$i][1]; break;
	}
}
}






function modView($grupuser,$namamodule,$opt=1,$id){

$sqlmenu="SELECT
C.id AS idgrupuser,
A.grupuser AS grupuser,
B.namamenu,
A.tambah,
A.ubah,
A.hapus,
A.tampil,
A.cetak,
A.id,
D.groupmenu AS groupmenu,
B.idgroup AS idgroupmenu,
B.namamodule,
B.linkmenu,
B.id as idmenu
FROM
tb_autorisasi AS A
INNER JOIN tb_menu AS B ON A.idmenu = B.id
INNER JOIN tb_grupuser AS C ON A.grupuser = C.grupuser
INNER JOIN tb_gmenu AS D ON B.idgroup = D.id WHERE A.grupuser='".$grupuser."' AND B.namamodule = '".$namamodule."'
";

$qrymenu=mysql_query($sqlmenu) or die(mysql_error());
$rowmenu = mysql_fetch_array($qrymenu);
$module = str_replace("view","",$rowmenu['namamodule']);

	if(substr($rowmenu['namamodule'],0,4)=="view"){
		$tambah=$rowmenu['tambah'];
		$ubah=$rowmenu['ubah'];
		$hapus=$rowmenu['hapus'];
		$tampil=$rowmenu['tampil'];
		$cetak=$rowmenu['cetak'];
		$status=$rowmenu['status']; // deklarasikan menu yang masih aktif dan tombol - tombol yang exist
	}


	if($opt=="2"){
		if($hapus!="N"){
			echo "<a href='#' id=".$id." onclick='hapus(this.id)'><img style='float:right' src='images/but_del.gif' /> </a>";
		}
		if($ubah!="N"){
			echo "<a href='?mod="."upd".$module."&id=".$id."'><img style='float:right' src='images/but_edit.gif' /> </a>&nbsp; ";
		}
	}else{
		if($tambah!="N"){
			echo "<a href='?mod="."ins".$module."'><img style='float:right' src='images/ad.gif' /> </a>";
		}
	}

	
}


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
?>