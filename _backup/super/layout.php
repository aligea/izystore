<?php
require_once("koneksi/koneksi.php");
require_once("class/module.php");
mysql_select_db("dbpns");

$lebar_website="100%";
$margin_produk=15;
$margin_container_kiri=15; /* untuk margin container-left */
$margin_container_kanan=15; /* untuk margin container-right */
$margin_kiri_website=260; /* untuk margin left di container center */
$margin_kanan_website=0; /* untuk right right di container center */

if($margin_kiri_website > 0 AND $margin_container_kiri==0){$margin_container_kiri=$margin_produk;} /* jika margin container-left lupa diisi*/
if($margin_kanan_website > 0 AND $margin_container_kanan==0){$margin_container_kanan=$margin_produk;} /* jika margin container-kanan lupa diisi*/

if($margin_kiri_website == 0 AND $margin_container_kiri>0){$margin_container_kiri=0;} /* jika margin kiri container-center lupa diisi*/
if($margin_kanan_website == 0 AND $margin_container_kanan>0){$margin_container_kanan=0;} /* jika margin kanan container-center lupa diisi*/

$jumlah_produk=4;
$jumlah_berita=2;


$margin_container_left=$margin_kiri_website+($margin_produk + $margin_container_kiri);
$margin_container_right=$margin_kanan_website+($margin_produk + $margin_container_kanan);

$lebar_produk=hitung_lebar_produk($lebar_website,$margin_kiri_website,$margin_kanan_website,
								  $jumlah_produk,$margin_produk,$margin_container_kiri,$margin_container_kanan);
$lebar_berita=hitung_lebar_produk($lebar_website,$margin_kiri_website,$margin_kanan_website,
								  $jumlah_berita,$margin_produk,$margin_container_kiri,$margin_container_kanan);


function hitung_lebar_produk($lebar_website,$margin_kiri_website,$margin_kanan_website,$jumlah_produk,$margin_produk,$margin_container_kiri,$margin_container_kanan){
$total_margin_kiri=$margin_kiri_website+($margin_produk + $margin_container_kiri);
$total_margin_kanan=$margin_kanan_website+($margin_produk + $margin_container_kanan);
$total_margin_produk=($jumlah_produk + 1) * $margin_produk;
$lebar_container_center=($lebar_website - $total_margin_kiri - $total_margin_kanan); 
$lebar_produk=($lebar_container_center-$total_margin_produk)/$jumlah_produk;
return $lebar_produk;
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<style type="text/css">
BODY{
	background-color:#a3ccff; 
	margin:0px; padding:0px;
	font-family:arial; font-size:12px;
}

h3{
	margin:0px; padding:0px;
}

ul, fieldset, form{
	margin:0px; padding:0px; list-style:none; border:none;
}

.clearfix{
	clear:both;
}

div.container-center{
	margin: 0px <?php echo $margin_container_right; ?>px
	 		    <?php echo $margin_produk; ?>px <?php echo $margin_container_left; ?>px;
	padding-top:<?php echo $margin_produk; ?>px;
}

div.center-body{
	 margin-bottom:<?php echo $margin_produk; ?>px;
}

label.error
{
font-size:11px;
background-color:#cc0000;
color:#FFFFFF;
padding:3px;
margin-left:5px;
-moz-border-radius: 4px;
-webkit-border-radius: 4px;
}

/* margin_kiri_website */
div.container-left{ 
	background-color:#FC0;
	float:left; 
	width:<?php echo $margin_kiri_website; ?>px; 
	margin:<?php echo $margin_produk; ?>px <?php echo $margin_produk; ?>px <?php echo $margin_produk; ?>px <?php echo $margin_container_kiri; ?>px;	
}

/* margin_kanan_website */
div.container-right{
	background-color:#FC0;
	float:right; 
	width:<?php echo $margin_kanan_website; ?>px; 
	margin:<?php echo $margin_produk; ?>px <?php echo $margin_container_kanan; ?>px <?php echo $margin_produk; ?>px <?php echo $margin_produk; ?>px;	
}


div.left-body, div.right-body{
	 margin-bottom:<?php echo $margin_produk; ?>px;
}


ul.topnav li{
	float:left; padding:5px;
	margin-left:<?php echo $margin_produk; ?>px;
}

div.post-product-view1, div.post-product-view2, div.post-product-view3, div.post-product-view4,
div.post-see-also1, div.post-more-new1,
div.post-new-view1, div.post-new-view2, div.post-new-view3, div.post-new-view4,
div.post-new-detail1, div.center-content {
	background-color:#CC0;
}

div.post-new-view1 ul.ul-post-new, div.post-new-view2 ul.ul-post-new, div.post-new-view3 ul.ul-post-new,
div.post-product-view1 ul.ul-post-product, div.post-new-detail ul.ul-post-new-detail{
	padding-top:<?php echo $margin_produk; ?>px;
}

div.post-more-new1 ul.ul-post-more-new, div.post-see-also1 ul.ul-post-see-also{
	margin:<?php echo $margin_produk; ?>px;
}

fieldset.formcss1{
	background-color:#CCC;
	padding:5px;
}

div.center-content{
	padding:<?php echo $margin_produk; ?>px;
}

/* margin produk */
 
li.post-product{  /* jumlah berita */
	float:left;
	background-color:#FFF;
	width:<?php echo $lebar_produk; ?>px; 
	margin:0px 0px <?php echo $margin_produk; ?>px <?php echo $margin_produk;?>px; /* atas kanan bawah kiri */
}

li.post-new{
	float:left;
	background-color:#FFF;
	width:<?php echo $lebar_berita; ?>px; 
	margin:0px 0px <?php echo $margin_produk; ?>px <?php echo $margin_produk;?>px; /* atas kanan bawah kiri */
}

li.post-new-detail{
	background-color:#FFF;
	margin:<?php echo $margin_produk; ?>px;
}

li.post-see-also{
	background-color:#FFF;
}

li.post-more-new{
	background-color:#FFF;
}


</style>


<link rel="stylesheet" href="css/body.css" type="text/css"> <!-- Body website -->
<link rel="stylesheet" href="css/form.css" type="text/css"> <!-- Body website -->
<link rel="stylesheet" href="css/product-list.css" type="text/css"> <!-- Body Product list -->
<link rel="stylesheet" href="css/new.css" type="text/css"> <!-- Body New list -->
<link rel="stylesheet" href="css/side.css" type="text/css"> <!-- Body New list -->

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<head>
<title>Pendaftar Calon PNS</title>

<script type="text/javascript" src="js/jquery.min.js"></script>
<script type="text/javascript" src="js/jquery.validate.js"></script>

<script type="text/javascript" >
$(document).ready(function() {
$.validator.addMethod("user",function(value,element)
{
return this.optional(element) || /^[a-zA-Z0-9._-]{3,16}$/i.test(value);
},"Username are 3-15 characters");


$("#signup").validate({
rules: {
user: "required username",
},
});
});

</script>

</head>
<body>

<div class="body-container" style="width:<?php echo $lebar_website; ?>">
		<?php //echo '<div class="container-header"></div>'; ?>
		<?php //include "common/post-top.php"; ?>
        
        <?php if($margin_kiri_website>0){?>
        <div class="container-left">
			<?php include "side/side-profile.php"; ?>
			<?php include "side/side-categories.php"; ?>

        </div>
		<?php } ?>
        
        <?php if($margin_kanan_website>0){?>
        <div class="container-right">
                <div class="right-body">
                <h3 class="right-heading">Heading kanan</h3>
                <div class="right-content">Ini berita untuk kolom di sebelah kanan website</div>
                </div>
    
                <div class="right-body">
                <h3 class="right-heading">Heading kanan</h3>
                <div class="right-content">Ini berita untuk kolom di sebelah kanan website</div>
                </div>
    
                <div class="right-body">
                <div class="right-content">Lokasi untuk banner kanan</div>
                </div>
        </div>
		<?php } ?>


    <div class="container-center">            
	    <?php include "common/post-form.php"; ?>
    </div>
	
    <div class="clearfix"></div>
	<div class="footer">
    	Copyright 2010 Powered By KOMINFO
    </div>

</div>



</body>
</html>
