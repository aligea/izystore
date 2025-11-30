<style type="text/css">
	ul#navigation {
		list-style: none;
		height: 36px;
		padding: 20px 20px 0 30px;
		width: 960px;
		margin: 0 auto;
		position: relative;
		overflow: hidden;
	}

	ul#navigation li {
		-webkit-border-radius: 6px;
		-moz-border-radius: 6px;
		border-radius: 6px;
		float: left;
		width: 130px;
		margin: 0 10px 0 0;
		background-color: #2B477D;
		border: solid 1px #415F9D;
		position: relative;
		z-index: 1;
		padding-right: 5px;
	}

	ul#navigation li.selected {
		z-index: 3;
	}

	ul#navigation li.shadow {
		width: 100%;
		height: 2px;
		position: absolute;
		bottom: -3px;
		left: 0;
		border: none;
		background: none;
		z-index: 2;
		-webkit-box-shadow: #111 0 -2px 6px;
		-moz-box-shadow: #111 0 -2px 6px;
		box-shadow: #111 0 -2px 6px;
	}

	ul#navigation li a:link, ul#navigation li a:visited {
		-webkit-border-radius: 6px;
		-moz-border-radius: 6px;
		border-radius: 6px;
		display: block;
		text-align: center;
		width: 130px;
		height: 40px;
		line-height: 36px;
		font-family: Arial, Helvetica, sans-serif;
		text-transform: uppercase;
		text-decoration: none;
		font-size: 13px;
		font-weight: bold;
		color: #fff;
		letter-spacing: 1px;
		outline: none;
		float: left;
		background: #2B477D;
		-webkit-transition: background-color 0.3s linear;
		-moz-transition: background-color 0.3s linear;
		-o-transition: background-color 0.3s linear;
		padding-right: 5px;
	}

	ul#navigation li a:hover {
		background-color: #5a87dd;
	}

	ul#navigation li.selected a:link, ul#navigation li.selected a:visited {
		color: #2B477D;
		border: solid 1px #fff;
		-webkit-transition: background-color 0.2s linear;
		background: -moz-linear-gradient(top center, #d1d1d1, #f2f2f2 80%) repeat scroll 0 0 #f2f2f2;
		background: -webkit-gradient(linear,left bottom,left top,color-stop(.2, #f2f2f2),color-stop(.8, #d1d1d1));
		background-color: #f2f2f2;
	}

	#content {
		width: 95%;
		padding: 30px 0 50px 0;
		margin: 0 auto;
	}

</style>

<script type="text/javascript">
	$(document).ready(function() {
		var idtab = "";
		$("ul#navigation li a").click(function() {
			$("ul#navigation li").removeClass("selected");
			$(this).parents().addClass("selected");
			ajaxTab(idtab);
			return false;
		});
	});

	function ajaxTab(idtab) {
		if (idtab != "") {
			$("#content").html("<div style='position:absolute;padding-top:20px; float:left; top:0px; color:white; text-align:center; margin:0 auto; width:900px;'><img src='images/loader.gif' width='40'> Waiting....</div>");
			$("#content").load("query/dashboard.php?vid=" + idtab).slideDown("fast");
		}
	}

	function ajaxLoad(namafile) {
		$("#content").slideDown("slow").html("<div style='position:absolute;padding-top:20px; float:left; top:0px; color:white; text-align:center; margin:0 auto; width:900px;'><img src='images/loader.gif' width='40'> Waiting....</div>");

		$("#content").slideDown("fast").load('common/' + namafile);

	}

</script>

<div class="dashboard">

<?php
$dashboard = 0;
$stats = new Count_visitors;

$is_design = ($_SESSION['session_grupuserAdmin'] !="MIS") ? "none" : "block";

$sqlcustomer = "select count(*) as totalcustomer from tb_customer";
$qrycustomer = mysql_query($sqlcustomer);
$rowcustomer = mysql_fetch_array($qrycustomer);
mysql_free_result($qrycustomer);

$sqltrans = "select count(*) as totaltrans from tb_headtrans";
$qrytrans = mysql_query($sqltrans);
$rowtrans = mysql_fetch_array($qrytrans);
mysql_free_result($qrytrans);

$sqlproduct = "select count(*) as totalproduct from tb_products";
$qryproduct = mysql_query($sqlproduct);
$rowproduct = mysql_fetch_array($qryproduct);
mysql_free_result($qryproduct);

$sqlconfirm = "select count(*) as totalconfirm from tb_confirm";
$qryconfirm = mysql_query($sqlconfirm);
$rowconfirm = mysql_fetch_array($qryconfirm);
mysql_free_result($qryconfirm);
?>

<div class="grid_8" style="margin-bottom:20px; display:none;">
 <div class="dash_stat">
    <div class="stat_head"><img class="imgdash" src="images/icons/transaction.png" />Transaction</div>
    <div class="clear"></div>
        <table class="stat_content" width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="75%">+ Sales Order Pending</td>
        <td width="16%" style="color:#000;"><strong>(<?php echo $rowtrans['totaltrans']; ?>)</strong></td>
        <td width="9%"><a href="?mod=viewtrans">View</a></td>
      </tr>
      <tr>
        <td width="75%">+ Total Member / Customer</td>
        <td width="16%" style="color:#000;"><strong>(<?php echo $rowcustomer['totalcustomer']; ?>)</strong></td>
        <td width="9%"><a href="?mod=viewcustomer">View</a></td>
      </tr>
      <tr>
        <td width="75%">+ Total Products</td>
        <td width="16%" style="color:#000;"><strong>(<?php echo $rowproduct['totalproduct']; ?>)</strong></td>
        <td width="9%"><a href="?mod=viewcatproducts">View</a></td>
      </tr>
      <tr>
        <td width="75%">+ Payment Confirmation</td>
        <td width="16%" style="color:#000;"><strong>(<?php echo $rowconfirm['totalconfirm']; ?>)</strong></td>
        <td width="9%"><a href="?mod=viewconfirm">View</a></td>
      </tr>
    </table>

 </div>
</div>

<div class="grid_8" style="margin-bottom:20px; display:none;">
 <div class="dash_stat">
    <div class="stat_head"><img src="images/icons/graph.png" /> Website Statistic</div>
    <div class="clear"></div>
        <table class="stat_content" width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="87%">+ Total Visitors</td>
        <td width="13%" style="color:#000;"><strong>(<?php echo $stats -> show_all_visits(); ?>)</strong></td>
      </tr>
      <tr>
        <td width="87%">+ Today Visitors</td>
        <td width="13%" style="color:#000;"><strong>(<?php echo $stats -> show_visits_today(); ?>)</strong></td>
      </tr>
    </table>

 </div>
</div>
<div class="clear"></div>



<ul class="css-tabs" id="navigation">
	<li class="selected"><a id="all" href="#" onclick="ajaxTab('all'); return false;">List ALL</a></li>
	<li><a id="data" href="#" onclick="ajaxTab('data'); return false;">Data</a></li>
	<li><a id="tools"   href="#" onclick="ajaxTab('tools')">Tools</a></li>
	<li style="display:<?php echo $is_design; ?>;"><a id="design"  href="#" onclick="ajaxLoad('layout/post-view-layout.php'); return false;">Design</a></li>
	<li><a id="setting" href="#" onclick='window.location="?mod=setting";'>Setting</a></li>
	<li class="shadow"></li>
    <li style="clear:both"></li>
</ul>

<div id="content">

<?php
$sqldash="SELECT B.namamenu,B.idgroup, B.setting, B.namamodule, B.linkmenu, B.namafile, B.status, B.urut, C.groupmenu, C.keterangan from tb_autorisasi A inner join tb_menu B on A.idmenu = B.id inner join tb_gmenu C on B.idgroup = C.id
where A.grupuser='".$_SESSION['session_grupuserAdmin']."' AND B.setting='dashboard'
ORDER BY B.namamenu ASC ";
$qrydash=mysql_query($sqldash);
$kol = 1;
while($rowdash=mysql_fetch_array($qrydash)){
?>
<div class="grid_4 north" title="Click me"  style="heigh:77px; margin-bottom:15px; cursor:pointer" onclick="window.location='?mod=<?php echo $rowdash['namamodule']; ?>&gmenu=<?php echo $rowdash['idgroup']; ?>'">
<div class="bgdashboard">  
    <img class="imgdash" src="<?php echo $rowdash['namafile']; ?>">
	<div class="dash_title" style="margin-top:5px;"><strong><?php echo $rowdash['namamenu']; ?></strong></div>
    <div class="dash_simple"><?php echo $rowdash['keterangan']; ?></div>
</div>
</div>
<?php
$kol++;
if ($kol >= 5) {
	echo "<div class='clear'></div>";
	$kol = 1;
}
}
?>
<div class="clear"></div>


</div>


</div>

