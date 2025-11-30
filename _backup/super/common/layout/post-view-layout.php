<?php
require_once ("../../koneksi/koneksi.php");
require_once ("../../class/module.php");

/* *************************************** WIDGET SIDE *************************************************** */
// ambil directory dari ../../../template/001/common/side
$dir = "../../../template/" . get_setting("path_user") . "/common/side";
$dirContent = scandir($dir, 1);

// ambil semua widget samping. jika tidak ada di file, maka hapus lah dia
$sql_getSideWidget = "SELECT * FROM tb_layout WHERE posisi = 'left' OR posisi = 'right'";
$res_getSideWidget = mysql_query($sql_getSideWidget);
while ($ds_getSideWidget = mysql_fetch_array($res_getSideWidget)) {
	$ada = false;
	foreach ($dirContent as $content) {
		if ($ds_getSideWidget['module'] == $content) {
			$ada = true;
			break;
		}
	}
	// jika file nya tidak ada, maka widget otomatis dihapus
	if (!$ada) {
		mysql_query("DELETE FROM tb_layout WHERE id=" . $ds_getSideWidget['id']);
	}
}

// ambil semua widget dari file. jika dia tidak ada dalam database, maka tambahkan lah dia
$not_allowed_side = array("side-right.tpl", "side-left.tpl");
foreach ($dirContent as $content) {
	if ($content != "." && $content != ".." && get_extension($content) == "tpl") {
		$allowed = true;
		foreach ($not_allowed_side as $not_allowed) {
			if ($content == $not_allowed) {
				$allowed = false;
				//echo("NO");
			}
		}
		if ($allowed == true) {
			$sql_findWidget = "SELECT * FROM tb_layout WHERE module = '" . $content . "'";
			$res_findWidget = mysql_query($sql_findWidget);
			if (mysql_num_rows($res_findWidget) == 0)
				mysql_query("INSERT INTO tb_layout(name, module, status, urut, posisi) VALUES('" . rem_extension($content) . "', '" . $content . "', '0', '0', 'left')");

			//echo("<li>" . $content . " " . $allowed . "</li>");
		}
	}
}
/* ************************************ END WIDGET SIDE *************************************************** */

/* *************************************** WIDGET CENTER *************************************************** */
// ambil directory dari ../../../template/001/common/center
$path_user = get_setting("path_user");

$dir = "../../../template/$path_user/common/center";
$dirContent = scandir($dir, 1);

// ambil semua widget center. jika tidak ada di file, maka hapus lah dia
$sql_getSideWidget = "SELECT * FROM tb_layout WHERE posisi = 'center'";
$res_getSideWidget = mysql_query($sql_getSideWidget);
while ($ds_getSideWidget = mysql_fetch_array($res_getSideWidget)) {
	$ada = false;
	foreach ($dirContent as $content) {
		if ($ds_getSideWidget['module'] == $content) {
			$ada = true;
			break;
		}
	}
	// jika file nya tidak ada, maka widget otomatis dihapus
	if (!$ada) {
		mysql_query("DELETE FROM tb_layout WHERE id=" . $ds_getSideWidget['id']);
	}
}

// ambil semua widget dari file. jika dia tidak ada dalam database, maka tambahkan lah dia
$alowed_center = array("post-home.tpl", "post-featuredproduct.tpl", "post-special.tpl", "post-bestseller.tpl");
foreach ($dirContent as $content) {
	foreach ($alowed_center as $allow) {
		if ($content == $allow) {
			if ($content != "." && $content != ".." && get_extension($content) == "tpl") {
				$sql_findWidget = "SELECT * FROM tb_layout WHERE module = '" . $content . "'";
				$res_findWidget = mysql_query($sql_findWidget);
				if (mysql_num_rows($res_findWidget) == 0)
					mysql_query("INSERT INTO tb_layout(name, module, status, urut, posisi) VALUES('" . rem_extension($content) . "', '" . $content . "', '0', '0', 'center')");
			}
		}
	}
}

/* ************************************ END WIDGET CENTER *************************************************** */
?>
<script type="text/javascript" src="js/jquery-ui-1.8.custom.min.js"></script>
<script type="text/javascript">
	function procAddsub(id) {
		if ($("#statusSubtop").attr("value") == "0") {
			$("ul.sortable-list li#" + id).addClass("dashactive");
			$("#statusSubtop").val("1");
			$("#subtop" + id).load("common/layout/post-view-sub.php?path=" + id);
		} else {
			jAlert("Simpan / Batalkan dulu Update yang sebelumnya", "Pesan");
		}
	}

	function edittop(path, id) {
		//alert(id);
		if ($("#statustop").attr("value") == "0") {
			$("ul.sortable-list li#" + id).addClass("dashactive");
			$("#statustop").val("1");
			$(".topdash").load("common/layout/load-upd-nav.php?id=" + id + "&path=" + path);
		} else {
			jAlert("Simpan / Batalkan dulu Update yang sebelumnya", "Pesan");
		}
	}

	function canceltop(id) {
		$("#subtop" + id).html("");
		$(".topdash").html("");
		$("#statustop").val("0");
		$("ul.sortable-list li#" + id).removeClass("dashactive");
	}

	function simpan() {
		var sortorder = '';
		$('.column').each(function() {
			var itemorder = $(this).sortable('toArray');
			var columnId = $(this).attr('id');
			sortorder += columnId + '=' + itemorder.toString() + '&';
		});

		jConfirm('Anda yakin sudan benar?', 'Confirmatixon Dialog', function(r) {
			if (r)// 3. Ubah Variabel FORM sesuai dengan form input
				$.ajax({
					type : "POST",
					url : "query/updateviewLayout.php", // 2. Ubah nama file script untuk tambah edit dan hapus
					data : "sortorder=" + encodeURIComponent(sortorder),
					success : function(r) {
						//$('form#simpan').hide(function(){$('div.success').fadeIn();});
						jAlert('Data sudah berhasil disimpan' + r, 'Pesan');
					}
				});
		});
		return false;

	}

	function tambahtop() {
		$("#loader").html("<div style='position:absolute;padding-top:20px; float:left; top:0px; color:white; text-align:center; margin:0 auto; width:900px;'><img src='images/loader.gif' width='40'> Waiting....</div>");

		$.ajax({
			type : "POST",
			url : "query/addtopnav.php", // 2. Ubah nama file script untuk tambah edit dan hapus
			success : function(r) {
				$("#layout-top ul").append('<li class="sortable-item top-item"  style="width:150px;" id="' + r + '"><div style="position:relative"><a onclick="hapustop(' + r + ')"  href="#" title="Hapus" class="south"><img src="images/but_del.gif" width="15" height="15" /></a> <a  title="Edit" class="south" onclick="edittop(0,' + r + ')"  href="#"><img src="images/but_edit.png" width="15" height="15" /></a><a class="south" title="Add sub" onclick="procAddsub(' + r + ')"  href="#"> <img src="images/but_add.png" width="15" height="15" /></a></div><span class="namatop' + r + '">Navigasi topmenu</span><div style="z-index:999;  position:absolute;"  id="subtop' + r + '"></div></li>');

				$("#loader").html("");

				// jAlert('Data sudah berhasil dihapus', 'Pesan');
			}
		});
		return false;
	}

	function hapustop(id) {
		jConfirm('Anda yakin mau hapus?', 'Confirmatixon Dialog', function(r) {
			if (r) {// 3. Ubah Variabel FORM sesuai dengan form input
				$("#loader").html("<div style='position:absolute;padding-top:20px; float:left; top:0px; color:white; text-align:center; margin:0 auto; width:900px;'><img src='images/loader.gif' width='40'> Waiting....</div>");
				$.ajax({
					type : "POST",
					url : "query/deltopnav.php", // 2. Ubah nama file script untuk tambah edit dan hapus
					data : "id=" + id,
					success : function(r) {
						//$('form#simpan').hide(function(){$('div.success').fadeIn();});
						$("#" + id).hide();
						$("#loader").html("");
						jAlert('Data sudah berhasil dihapus', 'Pesan');

					}
				});
			}
		});
	}


	$(document).ready(function() {
		$("#id-body a").click(function() {
			return false;
		});

		$("#id-body").slideDown("slow");

		$('#layoutLR-off .sortable-list').sortable({
			connectWith : '#column-left, #column-right',
		});

		$('#layout-top .sortable-list').sortable({
			connectWith : '#column-off',
		});

		$('#layout-left .sortable-list').sortable({
			connectWith : '#column-right, #columnLR-off',
			update : function(event, ui) {
				var sortorder = '';
				$('.column').each(function() {
					var itemorder = $(this).sortable('toArray');
					var columnId = $(this).attr('id');
					sortorder += columnId + '=' + itemorder.toString() + '&';
				});

				/* alert(sortorder);Pass sortorder variable to server using ajax to save state*/
			}
		});

		$('#layout-right .sortable-list').sortable({
			connectWith : '#column-left,#columnLR-off',
		});

		$('#layout-center .sortable-list').sortable({
			connectWith : '#column-center-off',
			update : function(event, ui) {
				var sortorder = '';
				$('.column').each(function() {
					var itemorder = $(this).sortable('toArray');
					var columnId = $(this).attr('id');
					sortorder += columnId + '=' + itemorder.toString() + '&';
				});

				/*alert(sortorder);Pass sortorder variable to server using ajax to save state*/
			}
		});

		$('#layout-center-off .sortable-list').sortable({
			connectWith : '#column-center',
			update : function(event, ui) {
				var sortorder = '';
				$('.column').each(function() {
					var itemorder = $(this).sortable('toArray');
					var columnId = $(this).attr('id');
					sortorder += columnId + '=' + itemorder.toString() + '&';
				});

				/*alert(sortorder);Pass sortorder variable to server using ajax to save state*/
			}
		});

		$('#layout-off .sortable-list').sortable({
			connectWith : '#column-top',
			update : function(event, ui) {
				var sortorder = '';
				$('.column').each(function() {
					var itemorder = $(this).sortable('toArray');
					var columnId = $(this).attr('id');
					sortorder += columnId + '=' + itemorder.toString() + '&';
				});

				/*alert(sortorder);Pass sortorder variable to server using ajax to save state*/
			}
		});

	});

	function cancelSubtop(id) {
		$("#subtop" + id).html("");
		$(".topdash").html("");
		$("#statusSubtop").val("0");
		$("ul.sortable-list li#" + id).removeClass("dashactive");
	}

	function addsub(id) {
		$.ajax({
			type : "POST",
			url : "query/insertTopnav.php?id=" + id, // 2. Ubah nama file script untuk tambah edit dan hapus
			success : function(r) {
				//$('form#simpan').hide(function(){$('div.success').fadeIn();});
				$("ul.ulsubtop").append('<li id="' + r + '"><span class="namatop' + r + '">Sub menu </span><a class="south" title="Edit" onclick="edittop(' + id + ',' + r + ')" href="#"> Edit</a> <a class="south" title="Hapus" onclick="hapustop(' + r + ')" href="#"> Hapus</a>  </li>');
			}
		});
		return false;
	}

	function ganti_background() {
		document.location.href = "?mod=viewwallpaper";
	}

</script>

<link rel="stylesheet" type="text/css" href="css/layout-manager.css" />
<link rel="stylesheet" type="text/css" href="css/grid.css" />

<table width="100%" cellpadding="0" cellspacing="0">
	<tr>
		<td><h2 style="margin:0px; padding:0px;">Layout Website</h2></td>
		<td align="right"><button class="izy_background m-right10" title="Ganti Background" onclick="ganti_background();"></button><button class="izy_save" title="Simpan" onclick="simpan();"></button></td>
	</tr>
</table>

<div id="id-body" class="dashOn" style="display:none;">
	<div id="layout-top">
		<p style="position:absolute; cursor:pointer; background-color:#000; padding:3px; color:#FFF; margin-left:860px;">
			<a class="south" title="Tambah" href='#' onclick="tambahtop()">Add (+)</a>
			<input type="hidden" name="statustop" id="statustop" value="0" />
			<input type="hidden" name="statusSubtop" id="statusSubtop" value="0" />
		</p>
		<ul class="sortable-list column" id="column-top">
			<?php
			$sqltop = "select * from tb_menu_top where parent_id='0' AND status='1' order by urut ASC";
			$qrytop = mysql_query($sqltop);
			while ($rowtop = mysql_fetch_array($qrytop)) {
				$var = "0," . $rowtop['id'] . "";
				echo '<li class="sortable-item top-item" id="' . $rowtop['id'] . '"><div style="position:relative"><a onclick="hapustop(' . $rowtop['id'] . ')"  href="#" class="south" title="Hapus"><img src="images/but_del.gif" width="15" height="15" /></a>&nbsp; <a class="south" title="Edit" onclick="edittop(' . $var . ')"  href="#"> <img src="images/but_edit.png" width="15" height="15" /></a> <a class="south" title="Add sub" onclick="procAddsub(' . $rowtop['id'] . ')"  href="#"> <img src="images/but_add.png" width="15" height="15" /></a> </div><span class="namatop' . $rowtop['id'] . '">' . $rowtop['name'] . '</span><div style="z-index:999;  position:absolute;"  id="subtop' . $rowtop['id'] . '"></div></li>';
			}
			?>
		</ul>
		<span style="z-index:9999; position:absolute; left:330px;" class="topdash"></span>
		<div class="clearer">
			&nbsp;
		</div>
	</div>

	<div id="layout-left">
		<ul class="sortable-list column" id="column-left">
			<?php
			$sqlleft = "select * from tb_layout where posisi='left' AND status='1' order by urut ASC";
			$qryleft = mysql_query($sqlleft);
			while ($rowleft = mysql_fetch_array($qryleft)) {
				echo '<li class="sortable-item" id="' . $rowleft['id'] . '">' . $rowleft['name'] . ' </li>';
			}
			?>
		</ul>
		<div class="clearer">
			&nbsp;
		</div>
	</div>

	<div id="layout-center">
		<ul class="sortable-list column" id="column-center">
			<?php
			$sqlcenter = "select * from tb_layout where posisi='center' AND status='1' order by urut ASC";
			$qrycenter = mysql_query($sqlcenter);
			while ($rowcenter = mysql_fetch_array($qrycenter)) {
				echo '<li class="sortable-item" id="' . $rowcenter['id'] . '">' . $rowcenter['name'] . ' </li>';
			}
			?>
		</ul>
	</div>
	<div id="layout-right">
		<ul class="sortable-list column" id="column-right">
			<?php
			$sqlright = "select * from tb_layout where posisi='right' AND status='1' order by urut ASC";
			$qryright = mysql_query($sqlright);
			while ($rowright = mysql_fetch_array($qryright)) {
				echo '<li class="sortable-item" id="' . $rowright['id'] . '">' . $rowright['name'] . ' </li>';
			}
			?>
		</ul>
		<div class="clearer">
			&nbsp;
		</div>
	</div>
	<div class="clear"></div>

</div>
<div class="clear"></div>

<div class="dashOff">
	<div class="grid_14">
		<h2 style="margin:0px; padding:0px;">Widget Collection</h2>
	</div>
	<div class="clear"></div>

	<div id="layout-off">
		<ul class="sortable-list column widgetOff" id="column-off">
			<?php
			$sqloff = "select * from tb_menu_top where status='0' order by urut ASC";
			$qryoff = mysql_query($sqloff);
			while ($rowoff = mysql_fetch_array($qryoff)) {
				echo '<li class="sortable-item widget-off-item" id="' . $rowoff['id'] . '"><div style="position:relative"><a onclick="hapustop(' . $rowoff['id'] . '); "  href="#"><img src="../images/but_hapus.png" width="15" height="15" /></a></div>' . $rowoff['name'] . '</li>';
			}
			?>
		</ul>
		<div class="clearer">
			&nbsp;
		</div>
	</div>

	<div id="layoutLR-off">
		<ul class="sortable-list column widgetOff" id="columnLR-off">
			<?php
			$sqlLRoff = "select * from tb_layout where status='0' AND (posisi = 'left' OR posisi = 'right') AND name <> '' AND module <> '' order by urut ASC";
			$qryLRoff = mysql_query($sqlLRoff);
			while ($rowLRoff = mysql_fetch_array($qryLRoff)) {
				echo '<li class="sortable-item" id="' . $rowLRoff['id'] . '">' . $rowLRoff['name'] . ' </li>';
			}
			?>
		</ul>
	</div>

	<div id="layout-center-off">
		<ul class="sortable-list column widgetOff" id="column-center-off">
			<?php
			$sqlcenteroff = "select * from tb_layout where posisi='center' AND status='0' order by urut ASC";
			$qrycenteroff = mysql_query($sqlcenteroff);
			while ($rowcenteroff = mysql_fetch_array($qrycenteroff)) {
				echo '<li class="sortable-item" id="' . $rowcenteroff['id'] . '">' . $rowcenteroff['name'] . ' </li>';
			}
			?>
		</ul>
	</div>
	<div class="clear">
		&nbsp;
	</div>
</div>
