 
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
        

        <!-- <script type="text/javascript" src="js/tablefilter/jquery-packed.js"></script>-->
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
    	<li ><a href="?mod=viewym&amp;gmenu=7">Live chat</a>
    	<li ><a href="?mod=viewbackup&amp;gmenu=7">View Backup </a>
    </ul>
</div>
<script type="text/javascript">
	function hapus(id){
		
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		//var goUrl= "query/delData.php?p="+p+"&id="+id;
		//window.location = goUrl;
			var p="tb_download";
			$.ajax({
				type : "POST",
				url : "query/ajaxDelete.php",
				data : "haveRelation=" + false + "&table=" + p + "&id=" + id,
				success : function(r){
					$("#tr" + id).fadeOut("slow");
				}
			});
		}
		});
	}
	function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

	function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row
		var p="user";
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
</script>


<div class="dashboard">

<div class="grid_15">
<h3>Maintenance Download</h3>
</div>

<div class="grid_1">
<p class="m-right10" align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=insdownload'"></button></p>
</div>
<div class="clear"></div>


<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
<colgroup><col><col><col></colgroup>
	<tr class="header" height=20>
		<td>Judul</td>
		<td>Nama File</td>
        <td>Kategori</td>
		<td>Status</td>
        <td></td>
	</tr>

<tr height="20" id="tr15" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td>Lady Gagak</td>
  <td>../download/12_Something_Crazy.mp3...</td>
  <td>2</td>
  <td>0</td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=upddownload&amp;id=15';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="15" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
  </td>
  </tr>
<tr height="20" id="tr12" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td>Testing Coy</td>
  <td>../download/avira_tone.mp3...</td>
  <td>1</td>
  <td>0</td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=upddownload&amp;id=12';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="12" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
  </td>
  </tr>
<tr height="20" id="tr10" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td>Maho Melulu pun</td>
  <td>../download/01_Electric_Kiss.mp3...</td>
  <td>0</td>
  <td>0</td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=upddownload&amp;id=10';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="10" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
  </td>
  </tr>
<tr height="20" id="tr9" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td>Lady gaga Lagi</td>
  <td>../download/avira_tone.mp3...</td>
  <td>2</td>
  <td>0</td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=upddownload&amp;id=9';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="9" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
  </td>
  </tr>
<tr height="20" id="tr8" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td>Maho 2</td>
  <td>http://www.facebook.com/nasigurih.mp3...</td>
  <td>2</td>
  <td>0</td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=upddownload&amp;id=8';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="8" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
  </td>
  </tr>
<tr height="20" id="tr7" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td>Lagu Maho</td>
  <td>../download/05_Blueberry_Kisses.mp3...</td>
  <td>2</td>
  <td>0</td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=upddownload&amp;id=7';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="7" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
  </td>
  </tr>
<tr height="20" id="tr4" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td>tes</td>
  <td>http://www.youtube.com/?watch=984kjh283...</td>
  <td>1</td>
  <td>0</td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=upddownload&amp;id=4';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="4" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
  </td>
  </tr>
<tr height="20" id="tr3" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td>Video Adriel Bersama Luna Daya dan Cut Tai</td>
  <td>Video Jav terbaru...</td>
  <td>0</td>
  <td>0</td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=upddownload&amp;id=3';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="3" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
  </td>
  </tr>
<tr height="20" id="tr2" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)"  >
  <td>Skandal Gubernur Sulawesi Tenggara di Ranjang</td>
  <td>../download/08_Wish_You_Were_Here.mp3...</td>
  <td>1</td>
  <td>0</td>
  <td>
  <div class="but_datalist">
      <button class="izy_edit south" title="Edit / Edit" onclick="window.location = '?mod=upddownload&amp;id=2';"></button>
      <button class="izy_delete south" title="Delete / Hapus" id="2" onclick="hapus(this.id)"></button>
  </div>
  <div class="clear"></div>
  </td>
  </tr>
</table>


</div>
<div class="clear"></div>

            
                    
		<div class="clear"></div>
		</div>
    <div class="container_16" style=" border-top: 6px solid #C06; position:fixed; bottom:0px;">
                <div class="clear"></div>
    </div>
  

</body>
</html>