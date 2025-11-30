<link rel="stylesheet" href="css/scrollbar.css" type="text/css" media="screen"/>
<script type="text/javascript" src="js/js-scrollbar/jquery.tinyscrollbar.min.js"></script>
<script language="javascript">
function aktif(id){
	$.ajax({  
	type: "POST",  
	url: "query/autorisasi.php",  
	data: { auth_id: id, action: "aktif", group_user:"<?php echo $_GET['gid']; ?>" },  
	success: function(r) {
			r = jQuery.trim(r);
			$(".off"+r).html('<span class="on'+r+'"><b style="cursor:pointer;color:#00ac00;" onclick="noaktif('+r+')" class="on"> ON </b></span>');
	}  
	}); 
	
}

function checkAll(){
jConfirm('Anda yakin mau Aktifkan semua menu ?', 'Confirmation Dialog', function(r) {
if(r)		
	$.ajax({  
	type: "POST",  
	url: "query/checkall.php",  
	data: { status:"checkall",group_user:"<?php echo $_GET['gid']; ?>" },  
	success: function(r) {
			r = jQuery.trim(r);
			jAlert("Sudah berhasil diproses","Pesan");
			window.location="?mod=viewautorisasi&gid=<?php echo $_GET['gid']; ?>";
	}  
	}); 
});	
}

function enableGroupmenu(id){
jConfirm('Anda mau Aktifkan Group menu ini ?', 'Confirmation Dialog', function(r) {
if(r)		
	$.ajax({  
	type: "POST",  
	url: "query/checkall.php",  
	data: { gid:id,status:"enableGroupmenu",group_user:"<?php echo $_GET['gid']; ?>" },  
	success: function(r) {
			jAlert("Sudah berhasil diproses","Pesan");
			window.location="?mod=viewautorisasi&gid=<?php echo $_GET['gid']; ?>";
	}  
	}); 
});	
}

function disableGroupmenu(id){
jConfirm('Anda mau Non Aktifkan Group menu ini ?', 'Confirmation Dialog', function(r) {
if(r)		
	$.ajax({  
	type: "POST",  
	url: "query/checkall.php",  
	data: { gid:id,status:"disableGroupmenu",group_user:"<?php echo $_GET['gid']; ?>" },  
	success: function(r) {
			r = jQuery.trim(r);
			jAlert("Sudah berhasil diproses"+r,"Pesan");
			window.location="?mod=viewautorisasi&gid=<?php echo $_GET['gid']; ?>";
	}  
	}); 
});	
}

function uncheckAll(){
jConfirm('Anda yakin untuk non aktifkan semua menu ?', 'Confirmation Dialog', function(r) {
if(r)		
	$.ajax({  
	type: "POST",  
	url: "query/checkall.php",  
	data: { status:"uncheckall", group_user:"<?php echo $_GET['gid']; ?>" },  
	success: function(r) {
			r = jQuery.trim(r);
			jAlert("Sudah berhasil diproses","Pesan");
			window.location="?mod=viewautorisasi&gid=<?php echo $_GET['gid']; ?>";
	}  
	}); 
});	
}



function noaktif(id){
	$.ajax({  
	type: "POST",  
	url: "query/autorisasi.php",  
	data: { auth_id: id, action: "noaktif", group_user:"<?php echo $_GET['gid']; ?>" },  
	success: function(r) {
			r = jQuery.trim(r);
			$(".on"+r).html('<span class="off'+r+'"><b style="cursor:pointer; color:#ff0000;" onclick="aktif('+r+')" class="off"> OFF </b></span>');
	}  
	}); 
	
}
</script>

<script type="text/javascript">
$(document).ready(function(){
	$('.scrollbar1').tinyscrollbar();	
});
</script>	


<?php
$sqlgrup = "SELECT * FROM tb_grupuser WHERE id='".$_GET['gid']."'";
$qrygrup = mysql_query($sqlgrup);
$rowgrup = mysql_fetch_array($qrygrup);

$grupuser = $rowgrup['grupuser'];
?>

<div class="dashboard">
<div class="block" style="margin-left:10px; margin-right:15px;">
<button id="checkAll" class="tombol" style="float:right" onclick="checkAll()">Enable All</button>
<button id="uncheckAll" class="tombol" style="float:right" onclick="uncheckAll()">Disable All</button>
<h3>Autorisasi User <?php echo $rowgrup['grupuser']; ?> </h3> 
</div>            
<?php
$sqlgmenu="select * from tb_gmenu";
$qrygmenu=mysql_query($sqlgmenu);
$rowgmenu=mysql_num_rows($qrygmenu);
$a=1;
$b=1;
while ($rowgmenu=mysql_fetch_array($qrygmenu)){
?>
<div style="width:310px; margin-left:15px; margin-right:16px; float:left">

<div class="box bg_autuser">

<button id="disableGroupmenu" style="float:right; margin-top:-3px;" onclick="disableGroupmenu(<?php echo $rowgmenu['id']; ?>)">Disable</button>
<button id="enableGroupmenu" style="float:right; margin-top:-3px;" onclick="enableGroupmenu(<?php echo $rowgmenu['id']; ?>)">Enable</button>
<?php
echo'<h2 class="heading_style1" style="background-color:#666666; padding-left:20px;">MANAGE '.$rowgmenu['groupmenu'].'</h2>';
?>
<div class="clear"></div>
<div class="block">
		<?php
		$sql="select * from tb_menu where idgroup='".$rowgmenu['id']."' order by urut";
		$qry=mysql_query($sql);
		echo '
		<div class="scrollbar1">
		<div class="scrollbar"><div class="track"><div class="thumb"><div class="end"></div></div></div></div>
		<div class="viewport">
		<div class="overview">
		<ul class="scroll_autuser">';

		while ($row=mysql_fetch_array($qry)){
		echo '<li class="menu'.$row['id'].'" style="margin-left:15px">'.$row['namamenu'];
		
		$cekoto="select * from tb_autorisasi where idmenu='".$row['id']."' AND grupuser='".$rowgrup['grupuser']."'";
		$qryoto=mysql_query($cekoto);
		$rowoto=mysql_num_rows($qryoto);
		
		if($rowoto>0){
		echo ' <span style="float:right;" class="on'.$row['id'].'"><b style="cursor:pointer;color:#00ac00;" onclick="noaktif('.$row['id'].')" class="on" >'."ON </b></span>";
		}else{
		echo ' <span style="float:right;" class="off'.$row['id'].'"><b style="cursor:pointer; color:#ff0000;"  onclick="aktif('.$row['id'].')"  class="off" >'."  OFF".'</b></span>';
		}
		echo '</li>';
		}
		echo '</ul></div></div></div><div class="clear"></div>';
		?>
</div>
</div>
</div>
<?php
if($a==3 or $b==$rowgmenu){
	echo '<div class="clear"></div>';
	$a=0;
}
$a++;
$b++;
}
?>
                
</div>
        
<div class="clear"></div>
