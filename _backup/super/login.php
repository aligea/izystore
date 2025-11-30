<?php
session_start();
require_once("class/module.php");


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
		<title>Simpla Admin | Sign In</title>
		<link rel="stylesheet" href="css/reset.css" type="text/css" media="screen" />
		<link rel="stylesheet" href="css/style.css" type="text/css" media="screen" />
		<link rel="stylesheet" href="css/invalid.css" type="text/css" media="screen" />	
        <link rel="stylesheet" type="text/css" href="css/dialog/jquery.alerts.css"><!-- Table Filter -->
		
		<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
        <script type="text/javascript" src="js/jquery.validate.js"></script>
        <script type="text/javascript" src="js/jquery.alerts.js"></script>
		<!--[if lte IE 7]>
			<link rel="stylesheet" href="resources/css/ie.css" type="text/css" media="screen" />
		<![endif]-->
		<!--[if IE 6]>
			<script type="text/javascript" src="resources/scripts/DD_belatedPNG_0.0.7a.js"></script>
			<script type="text/javascript">
				DD_belatedPNG.fix('.png_bg, img, li');
			</script>
		<![endif]-->

<script type="text/javascript" >
$(document).ready(function() {
jQuery.validator.addMethod("validateDate", function(strValue, element) 
    {       
        
  var objRegExp = /^\d{1,2}(\-|\/|\.)\d{1,2}\1\d{4}$/
 
  //check to see if in correct format
  if(!objRegExp.test(strValue))
    return false; //doesn't match pattern, bad date
  else{
    var strSeparator = strValue.substring(2,3) 
    var arrayDate = strValue.split(strSeparator); 
    //create a lookup for months not equal to Feb.
    var arrayLookup = { '01' : 31,'03' : 31, 
                        '04' : 30,'05' : 31,
                        '06' : 30,'07' : 31,
                        '08' : 31,'09' : 30,
                        '10' : 31,'11' : 30,'12' : 31}
    var intDay = parseInt(arrayDate[1],10); 

    //check if month value and day value agree
    if(arrayLookup[arrayDate[0]] != null) {
      if(intDay <= arrayLookup[arrayDate[0]] && intDay != 0)
        return true; //found in lookup table, good date
    }
    
    //check for February (bugfix 20050322)
    //bugfix  for parseInt kevin
    //bugfix  biss year  O.Jp Voutat
    var intMonth = parseInt(arrayDate[0],10);
    if (intMonth == 2) { 
       var intYear = parseInt(arrayDate[2]);
       if (intDay > 0 && intDay < 29) {
           return true;
       }
       else if (intDay == 29) {
         if ((intYear % 4 == 0) && (intYear % 100 != 0) || 
             (intYear % 400 == 0)) {
              // year div by 4 and ((not div by 100) or div by 400) ->ok
             return true;
         }   
       }
    }
  }  
  return false; //any other values, bad date
});    

// Jika berhasil divalidasi, Eksekusi
SubmittingForm=function() { // 1. Buat Validasi 
	var username    	= $('#username').attr('value');  
	var password     	= $('#password').attr('value');
		$("#frmlogin").slideUp(500, function(){
			$("#loaderlogin").slideDown(500, function(){
				$.ajax({
					type: "POST",
					url: "include/inc_login.php", // 2. Ubah nama file script untuk tambah edit dan hapus
					data: "username="+username+"&password="+password,
					success: function(r){
						//$('form#simpan').hide(function(){$('div.success').fadeIn();});
						if(jQuery.trim(r)=="berhasil"){
						//jAlert("Akan di redirect", 'Pesan');
							$("#loaderlogin").slideUp(500, function(){
								window.location = "index.php";
							});
						}else if(jQuery.trim(r)=="aktif"){
						//jAlert("Maaf, User ini sedang digunakan","Pesan");
							$("#loaderlogin").slideUp(500, function(){
								jAlert("Maaf, User ini sedang digunakan","Pesan", function(r){
									$("#frmlogin").slideDown(500);
								});
							});
						}else{
						//jAlert("Masukkan username dan password anda dengan benar"+r, 'Pesan');
							$("#loaderlogin").slideUp(500, function(){
								jAlert("Masukkan username dan password dengan benar","Pesan", function(r){
									$("#frmlogin").slideDown(500);
								});
							});
						}
					}
				});
			});
		});
	return false;
}
// Validate signup form
// 4. Sesuaikan Form input dengan Nama ID dan Name yang dibawah 
// 5. Form yang dibawah sudah disesuaikan input nya
// 6. Script untuk Insert, Update dan delete sudah diganti (*.php)

$("#frmlogin").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
            username: {
                required: true,
            },
			password: {
                required: true,
            },
},
        messages: {
            username: {
               	required: "Perlu diisi",
            },
            password: {
                required: "Perlu diisi",
            },
		}
});
});

function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}
</script>


  
	<body id="login">
		<div id="login-wrapper" class="png_bg">
			<div id="login-top">
				<h1>Simpla Admin</h1>
			    <img id="logo" src="images/logo00.png" alt="Simpla Admin logo" /></div> 
			<div id="login-content">
				<form name="frmlogin" id="frmlogin" action="#" method="post">
					<div class="notification information png_bg">
						<div>
							Masukkan username &amp; Password.
						</div>
					</div>
					<p>
					  <label>Username</label>
						<input type="text" class="text-input" onFocus="if(this.value=='username'){this.value=''};" onBlur="if(this.value==''){this.value='username'};" value="username" name="username" id="username" />
					</p>
					<div class="clear"></div>
					<p>
						<label>Password</label>
						<input type="password" class="text-input" onFocus="if(this.value=='password'){this.value=''};" onBlur="if(this.value==''){this.value='password'};" value="password" name="password" id="password"/>
					</p>
					<div class="clear"></div>
					<p>
						<input class="button" type="submit" value="Sign In" />
					</p><br style="clear:both;" />

				</form>
                <div id="loaderlogin" style="display:none;">
                	<p><img src="images/loader4.gif" /></p>
					<p>Otentikasi...</p>
                </div>
			</div> <!-- End #login-content -->
		</div> <!-- End #login-wrapper -->
        <?php
								$useragent = $_SERVER['HTTP_USER_AGENT'];
								//echo("<h3>" . $useragent . "</h3>");
								if (preg_match("|MSIE ([0-9].[0-9]{1,2})|",$useragent,$matched)) {
									$browser_version=$matched[1];
									$browser = "IE";
								} elseif (preg_match("|Opera ([0-9].[0-9]{1,2})|",$useragent,$matched)) {
									$browser_version=$matched[1];
									$browser = "Opera";
								} elseif(preg_match("|Firefox/([0-9\.]+)|",$useragent,$matched)) {
										$browser_version=$matched[1];
										$browser = "Firefox";
								} elseif(preg_match("|Safari/([0-9\.]+)|",$useragent,$matched)) {
										$browser_version=$matched[1];
										$browser = "Safari";
								} else {
										// browser not recognized!
									$browser_version = 0;
									$browser= "other";
								}
								//echo("<h3>Engine browser anda : " . $browser . " " . $browser_version . "</h3>");
								$browser_compatible = true;
								if($browser == "IE"){
									if($browser_version < 9.0)
										$browser_compatible = false;
								}
								else if($browser == "Safari"){
									if($browser_version < 535.19)
										$browser_compatible = false;
								}
								else if($browser == "Firefox"){
									if($browser_version < 10.0)
										$browser_compatible = false;
								}
								if(!$browser_compatible){
									if($browser == "IE"){
										$pakai = "Internet Explorer 9";
										$link = "http://windows.microsoft.com/en-us/internet-explorer/products/ie/home";
									}
									else if($browser == "Firefox"){
										$pakai = "Mozilla Firefox 10";
										$link = "http://www.mozilla.org/en-US/firefox/new/";
									}
									else if($browser == "Safari"){
										$pakai = "Chrome 18";
										$link = "http://support.google.com/chrome/bin/answer.py?hl=en&answer=95346";
									}
										
									echo("<div class='warningbrowser'>Browser anda tidak mendukung Izy Admin. Demi kenyamanan dalam menggunakan Izy Admin, kami menyarankan 
										agar menggunakan browser: <strong>" . $pakai . "</strong>, atau klik <a href='" . $link . "' target='_blank'>disini</a> untuk download " . $pakai . " terbaru Karena Izy Admin menggunakan script terbaru.Jika membutuhkan bantuan, silahkan hubungi Support Izy Webstore disini: <a href='ymsgr:sendim?izystore02' border='0'><img align='texttop' src='http://opi.yahoo.com/online?u=izystore02&m=g&t=1' alt='izystore02' /></a></div>");
								}
							?>
  </body>
</html>