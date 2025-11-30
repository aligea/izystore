 
<!DOCTYPE HTML>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<title>Izy Webstore - CMS System</title>
		<link rel="stylesheet" type="text/css" href="css/reset.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="css/text.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="css/grid.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="css/layout.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="css/nav.css" media="screen" />
		<link rel="stylesheet" type="text/css" href="css/button.css" media="screen" />
		<!--[if IE 6]><link rel="stylesheet" type="text/css" href="css/ie6.css" media="screen" /><![endif]-->
		<!--[if IE 7]><link rel="stylesheet" type="text/css" href="css/ie.css" media="screen" /><![endif]-->
        
        <link rel="stylesheet" href="css/validate/validate.css" type="text/css"> <!-- Body New list -->
        <link rel="stylesheet" type="text/css" href="css/dialog/jquery.alerts.css"><!-- Table Filter -->
        <link rel="stylesheet" href="css/pagination.css" type="text/css" />
        <!-- <link rel="stylesheet" href="css/select.css" type="text/css" /> -->
        <link rel="stylesheet" type="text/css" href="css/tipsy.css"  media="screen" />
        

        <link rel="stylesheet" href="css/jquery.notice.css" type="text/css" />
        <link rel="stylesheet" type="text/css" href="css/jquery.lightbox-0.5.css" media="screen" />
        <link rel="stylesheet" href="css/table.css" type="text/css"> <!-- Body website -->
        <link rel="stylesheet" type="text/css" href="css/tablefilter/tableFilter.css"><!-- Table Filter -->
        <link rel="stylesheet" type="text/css" href="css/tablefilter/tableFilter.aggregator.css"><!-- Table Filter -->
        <link rel="stylesheet" type="text/css" href="css/dashboard.css" media="screen" />
        <link rel="stylesheet" type="text/css" href="css/statistik.css" media="screen" />
        <link rel="stylesheet" href="css/breadcrumb.css" type="text/css">
        <link rel="stylesheet" type="text/css" href="js/fancybox/jquery.fancybox-1.3.4.css" media="screen" />

		<script type="text/javascript" src="js/jquery-1.5.2.min.js"></script>
        <script type="text/javascript" src="js/tablefilter/daemachTools-packed.js"></script>
		<script type="text/javascript" src="js/jquery.tools.min.js"></script>
        <script type="text/javascript" src="js/jquery-ui.js"></script>
        <script type="text/javascript" src="js/jquery.validate.js"></script>
        <script type="text/javascript" src="js/jquery.alerts.js"></script>
        <script type="text/javascript" src="js/jquery.busy.js"></script>
        <!--for tooltipsmenu-->
        <script type="text/javascript" src="js/jquery.tipsy.js"></script>
        

        <script type="text/javascript" src="js/tablefilter/jquery-packed.js"></script>
        <script type="text/JavaScript" src="js/tablefilter/jquery.cookies-packed.js"></script>
		<script src="js/fancybox/jquery.fancybox-1.3.4.js" type="text/javascript"></script>
        <script type="text/javascript" src="js/tablefilter/prototypes-packed.js"></script>
		<script type="text/javascript" src="js/tablefilter/json-packed.js"></script>
        <script type="text/javascript" src="js/tablefilter/jquery.truemouseout-packed.js"></script>
		<script type="text/javascript" src="js/tablefilter/jquery.tableFilter-packed.js"></script>
        <script type="text/javascript" src="js/tablefilter/jquery.tableFilter.aggregator-packed.js"></script>
        <script type="text/javascript" src="js/tablefilter/jquery.tableFilter.columnStyle-packed.js"></script>
		<script type="text/javascript" src="js/jquery.lightbox-0.5.js"></script>

		<script type='text/javascript'>
          $(function() {
            $('.west').tipsy({gravity: 'w'});
            $('.north').tipsy({gravity: 'n'});
            $('.south').tipsy({gravity: 's'});
            $('.east').tipsy({gravity: 'e'});
          });
          
        </script>
		<link rel="stylesheet" type="text/css" href="css/external.css" media="screen" />

	</head>
	<body onLoad='$("#viewdata").eq(0).tableFilter();' style="margin-bottom:0px; padding-bottom:0px;">
    

    
		<div class="container_16" style="background-color:#EAEAEA">
        <div class="headbar">
        <div style="width:1024px; margin:0 auto">
        <span style="float:left; padding-top:14px;"><a href="http://www.izywebstore.com/" target="_blank"><img src="images/izy_admin_logo.png" /></a></span>
        		<div id="loader" style="margin:0 auto; background-color:#999"></div>
        <div style="float:right; padding-top:14px;">
        <ul>
        <li><span class="nomargin jam" style="float:right; display:block; width:100px; margin-left:20px;">16:29</span>
        <span class="putih">Rabu , </span><span class="hari abu2" >25-04-2012</span></li>
        <li><strong>User : santi</strong> | <a  style="color:#CCC" href="logout.php">Logout</a></li>
        </ul>
        </div>
        
        <div class="clear"></div>
        </div>
        </div>
        
        <!-- End of Header -->
        		<div class="clear"></div>

                                        <div class="dashtoolbar">
<ul id="toolbar">
		<li ><a href="index.php">Home</a></li>
    	<li ><a href="?mod=viewcurrency&amp;gmenu=21">Currency</a>
    	<li ><a href="?mod=multiinsproduct&amp;gmenu=21">Multiple Insert</a>
    </ul>
</div>
<link rel="stylesheet" href="css/tab-viewdata.css" type="text/css" />

<script type="text/javascript">
$(document).ready(function(){
$("ul#navigation li a").click(function() {
	$("ul#navigation li").removeClass("selected");
	$(this).parents().addClass("selected");	

});

$("input").keyup(function(e){
	var lebarHalaman = $("#content").width();
	var thumb_column = $("#thumb_column").attr("value");
	var thumb_total = $("#thumb_total").attr("value");
	var thumb_margin = $("#thumb_margin").attr("value");
	var thumb_width = $("#thumb_width").attr("value");

	thumb_width = Math.round((lebarHalaman - Math.round(((thumb_column-1) * thumb_margin)))  /thumb_column);
	$("#thumb_width").val(thumb_width);
	tempvar = Math.round(( lebarHalaman - (thumb_column*thumb_width) )/ (thumb_column - 1));
	
	tempLebar = ( $("#thumb_margin").attr("value") * ($("#thumb_column").attr("value") -1 )) + ( $("#thumb_column").attr("value") * $("#thumb_width").attr("value") );	
	if(tempLebar > lebarHalaman){
//		tempLebar = tempLebar - 1;
	$("#thumb_width").val(thumb_width -1);
	}

	//$("#thumb_margin").val(thumb_margin);
	$("#lebarHalaman").val(tempLebar);
	
	
});


SubmitThumb=function() { 
	var thumbwidth    		= $('#thumb_width').attr('value');
	var thumbheight    		= $('#thumb_height').attr('value');
	var thumbmargin    		= $('#thumb_margin').attr('value');
  	var thumbcolumn			= $("#thumb_column").attr('value');
  	var thumbtotal			= $("#thumb_total").attr('value');
	jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
			if(r)
			$.ajax({
			type: "POST",
			url: "query/updateThumb.php", 
			data: "thumbwidth="+encodeURIComponent(thumbwidth) +"& thumbheight="+encodeURIComponent(thumbheight)+"& thumbmargin="+encodeURIComponent(thumbmargin)+"& thumbcolumn="+encodeURIComponent(thumbcolumn) + "& thumbtotal=" +encodeURIComponent(thumbtotal),  // Tahap 4, Sisipkan variabel 
			success: function(r){
				jAlert('Data sudah berhasil diupdate', 'Pesan');

			}
			});
	});
	return false;
}

$("#simpanThumb").validate({
		submitHandler:function(form) {
		SubmitThumb();
		},
        rules: {
            thumb_width: {
                required: true,
				number:true,
            },
            thumb_height: {
                required: true,
				number:true,
            },
            thumb_column: {
                required: true,
				number:true,
            },
            thumb_total: {
                required: true,
				number:true,
            },
},
        messages: {
            thumb_width: {


                required: "Perlu diisi",
                number: "Masukkan angka",
            },
            thumb_height: {
                required: "Perlu diisi",
                number: "Masukkan angka",
            },
            thumb_column: {
                required: "Perlu diisi",
                number: "Masukkan angka",
            },
            thumb_total: {
                required: "Perlu diisi",
                number: "Masukkan angka",
            },
		}
});
});

function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });


function hitungLayout(){
}



</script>



<script type="text/javascript">
function hovertr(id){
	var idhover = id;
	$('#'+idhover).css('background-color','#fffb9b');
}//fuction hover row

function outtr(id){
	var idhover = id;
	$('tr#'+idhover+':even').css('background-color','');
}//fuction hover row
	
function hapus(id){
var p="catproducts";
var id=id;
	// 1. kita cek dulu apakah ada subkategori atau produk didalamnya
	$.ajax({
		type	: "POST",
		data	: "id=" + id,
		url		: "query/countMemberCatproduct.php",
		success : function(r){
			//alert(r);
			if(r > 0)
				jAlert("Ditemukan subkategori atau produk didalam kategori ini. Kategori tidak dapat dihapus");
			else{
				jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
					if(r){
						var goUrl= "query/delcatdata.php?p="+p+"&id="+id;
						window.location = goUrl;
					}
				});
			}
		}
	});
	// end 1. -------------------------------------------------------
	/*jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
			var goUrl= "query/delcatdata.php?p="+p+"&id="+id;
			window.location = goUrl;
		}
	});*/
}
	
var b="products";
function hapus2(id){
	jConfirm('Anda yakin ?', 'Confirmation Dialog', function(r) {
	if(r){
	var goUrl= "query/delDataproducts.php?p=products"+"&id="+id+"&path="+0;
	window.location = goUrl;}
	});
}

function pindahproduk(id){
var p="products";
	jConfirm('Pindah Produk?', 'Confirmation Dialog', function(r) {
	if(r){
	var goUrl= "query/moveproduk.php?p="+p+"&id="+id;
	window.location = goUrl;}
	});
}

$(function() {
	$('.coba').tipsy({gravity: 'n'});
});
  
function movecat(id){
	$("#cat"+id).load("common/product/load-move-catproduct.php?id="+id);
 }
 
function showpage(page){
	$("#content").html("<div style='position:absolute;padding-top:20px; float:left; top:0px; color:white; text-align:center; margin:0 auto; width:900px;'><img src='images/loader.gif' width='40'> Waiting....</div>");
	$("#content").load("common/product/load-view-catproducts.php?page="+page+"&path="+"0");
}
 
function deletepro(id){
		jConfirm('Anda yakin untuk Hapus Produk ini?', 'Confirmation Dialog', function(r) {
		if(r)			// 3. Ubah Variabel FORM sesuai dengan form input
		$.ajax({
			type: "POST",
			url: "query/delProducts.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			data: "id="+id	,
			success: function(r){
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				jAlert('Data sudah berhasil dihapus', 'Pesan');
				$("#list"+id).fadeOut("fast");
			}
		});
		});
}
 

function movepro(catid,id){
	$("#pro"+id).load("common/product/load-move-products.php?id="+id+"&path="+catid);
}
  
function cancelpro(id){
	$("#pro"+id).html("");
}

function cancelcat(id){
	$("#cat"+id).html("");
}

  
function viewproduk(path){
	$("#content").html("<div style='position:absolute;padding-top:20px; float:left; top:0px; color:white; text-align:center; margin:0 auto; width:900px;'><img src='images/loader.gif' width='40'> Waiting....</div>");

	$("#content").slideUp('fast', function(){ 
	$("#content").load("common/product/load-view-catproducts.php?path="+path).slideDown("fast");
	});
}

function editproduk(id){
// alert($(".css-tabs li").eq(-2).attr("class"));
if($("#editproduk").length){
jAlert("Tutup terlebih dahulu Form Edit sebelumnya","Pesan");
}else{

$("ul#navigation").append("<li id='editproduk'><a href=''>Edit Produk</a></li>")
$("#content").load("common/load-upd-products.php?id="+id).slideDown("fast");
}
}

</script>



<div class="dashboard">
<!-- this fieldset is hidden for bussiness -->


<ul class="css-tabs" id="navigation">
	<li class="selected"><a id="all" href="?mod=viewcatproducts" >TABLE VIEW</a></li>
	<li><a id="viewproduk"   href="#" onclick="viewproduk('0'); return false;">View</a></li>
	<li class="shadow"></li>
</ul>

<div id="content"> 	   

<div class="grid_13 alpha">
<ul id="breadcrumbs" class="m-left10">
<li><a href='?mod=viewcatproducts&amp;path=0'>Parent</a></li> 
 

<li>&raquo;</li><li></li> 

  <li>&raquo;</li><li></li> 

  <li>&raquo;</li><li><a href='?mod=viewcatproducts&amp;path='></a></li> 
</ul>
</div>

<div class="grid_3">
<p align="right">
<button class="izy_back south" title="Back / Kembali" onclick="javascript:history.back();"></button>
<button class="izy_addcat east" title="Add Category / Tambah Kategori"onclick="window.location = '?mod=inscatproducts&amp;path='"></button>
</p>
</div>
<div class="clear"></div>

<table width="98%" class="border1" id="srcproduk">
<tr>
<td width="213">CARI PRODUK DISINI</td>
<td width="944">
<form action="?mod=srcproduk" method="post">
<input class="txt_srcproduk fleft" type="text" name="produk" style="padding:0px 5px;" />
<input class="but_srcproduk fleft" type="submit" value="" />
<div class="clear"></div>
</form>
</td>
</tr>
</table>

<div class="clear"></div>


<script type="text/javascript">
$(document).ready(function(){
	$("#chkTotal").click(function(){
		$(".chkProduct").each(function(){
			$(this).attr("checked", $("#chkTotal").attr("checked"));
		});
		//alert($(this).attr('checked'));
	});
	
	$("#hapusCek").click(function(){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
			if(r){
				$("#deleteStatus").html("Counting..");
				var ctrHapus = 0;
				$(".chkProduct").each(function(){
					//ctrHapus += 1;
					if($(this).attr("checked")){
						ctrHapus += 1;
					}
				});
				
				var ctrDelete = 0;
				$(".chkProduct").each(function(){
					if($(this).attr("checked")){
						$.ajax({
							type	: "POST",
							url		: "query/deleteMultiProduct.php",
							data	: "id=" + $(this).attr("value"),
							success	: function(r){
								//alert(r);
								ctrDelete++;
								$("#deleteStatus").html("Del " + ctrDelete + "/" + ctrHapus);
							}
						});
							$("#tr" + $(this).val()).slideUp();
						
					}
				});
				jAlert(ctrHapus + " Product telah dihapus");
			}
		});
	});
});
</script>
<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height="20">
	            <td width="55%">KATEGORI PRODUK</td>
        	    <td width="20%"></td>
        
	</tr>


<tr class="table-view" id="tr1" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >  


<td><span style=" ">
<span class="west" title="Folder / Folder" style="cursor:pointer" onclick="window.location = '?mod=viewcatproducts&amp;path=1'"> <img src="images/inventory.png" style="float:left; padding-right:5px;" /></span>  
</span>
Lingerie<span id="cat1" style="position:absolute; z-index:9999"></span>
</td>

   <td colspan="2">
  <div class="but_datalist">
	        <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcatproducts&amp;id=1&amp;path='"></button>
      

	        <button class="izy_delete south" title="Delete / Hapus" id="1" onclick="hapus(this.id)"></button>
      
	        <button class="izy_move south" title="Move / Pindah"  id="1" onclick="movecat('1'); return false;"></button>
           
  </div>
  <div class="clear"></div>
   </td>
 </tr>
 
 

<tr class="table-view" id="tr2" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >  


<td><span style=" ">
<span class="west" title="Folder / Folder" style="cursor:pointer" onclick="window.location = '?mod=viewcatproducts&amp;path=2'"> <img src="images/inventory.png" style="float:left; padding-right:5px;" /></span>  
</span>
Aksesoris<span id="cat2" style="position:absolute; z-index:9999"></span>
</td>

   <td colspan="2">
  <div class="but_datalist">
	        <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcatproducts&amp;id=2&amp;path='"></button>
      

	        <button class="izy_delete south" title="Delete / Hapus" id="2" onclick="hapus(this.id)"></button>
      
	        <button class="izy_move south" title="Move / Pindah"  id="2" onclick="movecat('2'); return false;"></button>
           
  </div>
  <div class="clear"></div>
   </td>
 </tr>
 
 

<tr class="table-view" id="tr6" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >  


<td><span style=" ">
<span class="west" title="Folder / Folder" style="cursor:pointer" onclick="window.location = '?mod=viewcatproducts&amp;path=6'"> <img src="images/inventory.png" style="float:left; padding-right:5px;" /></span>  
</span>
Home<span id="cat6" style="position:absolute; z-index:9999"></span>
</td>

   <td colspan="2">
  <div class="but_datalist">
	        <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcatproducts&amp;id=6&amp;path='"></button>
      

	        <button class="izy_delete south" title="Delete / Hapus" id="6" onclick="hapus(this.id)"></button>
      
	        <button class="izy_move south" title="Move / Pindah"  id="6" onclick="movecat('6'); return false;"></button>
           
  </div>
  <div class="clear"></div>
   </td>
 </tr>
 
 

<tr class="table-view" id="tr4" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >  


<td><span style=" ">
<span class="west" title="Folder / Folder" style="cursor:pointer" onclick="window.location = '?mod=viewcatproducts&amp;path=4'"> <img src="images/inventory.png" style="float:left; padding-right:5px;" /></span>  
</span>
Bantal<span id="cat4" style="position:absolute; z-index:9999"></span>
</td>

   <td colspan="2">
  <div class="but_datalist">
	        <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=updcatproducts&amp;id=4&amp;path='"></button>
      

	        <button class="izy_delete south" title="Delete / Hapus" id="4" onclick="hapus(this.id)"></button>
      
	        <button class="izy_move south" title="Move / Pindah"  id="4" onclick="movecat('4'); return false;"></button>
           
  </div>
  <div class="clear"></div>
   </td>
 </tr>
 
 
</table>

</div>
</div>

<div class="clear"></div>
            
                    
		<div class="clear"></div>
		</div>
    <div class="container_16" style=" border-top: 6px solid #C06; position:fixed; bottom:0px;">
                <div class="clear"></div>
    </div>
  

</body>
</html>