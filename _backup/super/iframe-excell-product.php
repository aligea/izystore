<div class="dashboard">
<form name="frm-multiple" id="frm-multiple" action="submit-multi-ins.php" method="post" enctype="multipart/form-data">
<?php
	/* Ganti disini untuk menambah jumlah upload*/
	$jmlUpl	= 10;
	echo("<input type='hidden' value='" . $jmlUpl . "' name='jmlUpl' />");
	/********************************************/
?>
<table border="1px" width="100%" style="border-collapse:collapse;" cellpadding="5px">
	<tr>
    	<td>Kategori</td>
        <td colspan="3">
        	<select name="kategori">
            <?php
				include("koneksi/koneksi.php");
				$sql_kategori	= "SELECT * FROM tb_catproducts";
				$res_kategori	= mysql_query($sql_kategori);
				while($ds_kategori	= mysql_fetch_array($res_kategori))
					echo("<option value='" . $ds_kategori["id"] . "'>" . $ds_kategori["name"] . "</option>");
			?>
            </select>
        </td>
    </tr>
	<tr>
    	<td>Export file excell anda</td>
        <td>:</td>
        <td colspan="2">
        	<input type="file" name="xls" />
        </td>
    </tr>
    <tr>
    	<td colspan="4"><input type="submit" value="OK" /></td>
    </tr>
</table>
</form>
</div>