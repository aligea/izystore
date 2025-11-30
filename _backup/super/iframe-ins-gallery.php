<link rel="stylesheet" href="css/button.css" type="text/css" />
<link rel="stylesheet" href="css/table.css" type="text/css" />
<link rel="stylesheet" type="text/css" href="css/tipsy.css"  media="screen" />
<link rel="stylesheet" type="text/css" href="css/jquery.lightbox-0.5.css" media="screen" />
        <link rel="stylesheet" href="css/jquery.notice.css" type="text/css" />
		<script type="text/javascript" src="js/jquery-1.5.2.min.js"></script>
        <script type="text/javascript" src="js/jquery.tipsy.js"></script>
        

		<script type='text/javascript'>
          $(function() {
            $('.west').tipsy({gravity: 'w'});
            $('.north').tipsy({gravity: 'n'});
            $('.south').tipsy({gravity: 's'});
            $('.east').tipsy({gravity: 'e'});
          });
          
        </script>

<div class="dashboard">
<form name="frm-multiple" id="frm-multiple" action="submit-multi-gallery.php" method="post" enctype="multipart/form-data">
<?php
	/* Ganti disini untuk menambah jumlah upload*/
	$jmlUpl	= 10;
	echo("<input type='hidden' value='" . $jmlUpl . "' name='jmlUpl' />");
	/********************************************/
?>

<p style="width:99%;" align="right">
<button class="izy_submit east m-right30" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
</p>

<table id="viewdata" width="100%" cellpadding="10">
	<tr class="header" height="20">
    	<td width="28%">KATEGORI</td>
      <td colspan="3">
        	<select name="kategori" class="txtinput" style="width:25%; padding:3px;">
            <?php
				include("koneksi/koneksi.php");
				$sql_kategori	= "SELECT * FROM tb_catgallery WHERE parent_id <> 0";
				$res_kategori	= mysql_query($sql_kategori);
				while($ds_kategori	= mysql_fetch_array($res_kategori))
					echo("<option value='" . $ds_kategori["id"] . "'>" . $ds_kategori["name"] . "</option>");
			?>
            </select>
        </td>
    </tr>
	<tr class="header">
    	<td>NAMA</td>
        <td width="27%">TANGGAL</td>
        <td width="26%">SIMPLE</td>
        <td width="19%">IMAGES</td>
    </tr>
    <?php
		for($i=1; $i<=$jmlUpl; $i++){
			echo("
				<tr>
					<td><input class='txtinput' type='text' name='nama" . $i . "'></td>
					<td><input class='txtinput' type='text' name='tanggal" . $i . "' value='yyyy-mm-dd'></td>
					<td><input class='txtinput' type='text' name='simple" . $i . "'></td>
					<td><input type='file' border='0' size='25' name='image" . $i . "'></td>
				</tr>
			");
		}
	?>
</table>


</form>
<div class="clear"></div>
</div>
<div class="clear"></div>
