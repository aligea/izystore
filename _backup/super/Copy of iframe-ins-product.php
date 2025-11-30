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
<form name="frm-multiple" id="frm-multiple" action="submit-multi-ins.php" method="post" enctype="multipart/form-data">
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
	<tr class="header">
    	<td>Kategori</td>
        <td colspan="3">
        	<select name="kategori" class="txtinput" style="width:25%; padding:3px;">
            <?php
				include("koneksi/koneksi.php");
				$sql1 = "select * from tb_catproducts where parent_id= 0";
				$qry1 = mysql_query($sql1);
				while($row1=mysql_fetch_array($qry1)){
					$sql2="select * from tb_catproducts where parent_id='".$row1['id']."'";
					$qry2=mysql_query($sql2);
					$jumlah_anak = mysql_num_rows($qry2);
					echo '<option id="'.$row1['id'].'" value="'.$row1['id'].'">'.$row1['id'].'</option>';
					$i=0;
					while($row2=mysql_fetch_array($qry2)){
						if($jumlah_anak > 0){
						echo '<option value="'.$row2['id'].'">'.$row2['id'].'</option>';
						}
					}
					$i++;
					if($i==$jumlah_anak){
					$i=0;
					}
				}
			?>
            </select>
        </td>
    </tr>
	<tr class="header">
    	<td width="27%">Nama</td>
        <td>Harga</td>
        <td width="26%">Harga Spesial</td>
        <td width="19%">Images</td>
    </tr>
    <?php
		for($i=1; $i<=$jmlUpl; $i++){
			echo("
				<tr>
					<td><input class='txtinput' type='text' name='nama" . $i . "'></td>
					<td><input class='txtinput' type='text' name='harga" . $i . "' value='0'></td>
					<td><input class='txtinput' type='text' name='spesial" . $i . "' value='0'></td>
					<td><input border='0' size='25' type='file' name='image" . $i . "'></td>
				</tr>
			");
		}
	?>
</table>
</form>
</div>