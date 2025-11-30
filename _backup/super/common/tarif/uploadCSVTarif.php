<script type="text/javascript">
function selesaiUpload(){
	$("#infoload").html("");
	jAlert("Upload CSV selesai");
}

function mulaiUpload(){
	$("#infoload").html("Uploading, Please wait...");
}
</script>
<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="common/tarif/submitUploadCSVTarif.php" enctype="multipart/form-data" target="iframesubmit">
<div class="grid_14 alpha m-left10">
<h3>Upload CSV Data Tarif <span id="infoload"></span></h3>
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewkurir&gmenu=4&id=<?php echo($_GET["idKurir"]); ?>'; return false;"></button>
</p>
</div>
<div class="clear"></div>
<fieldset class="formcss1">
	<p>
    	<label>Pilih Kurir</label>
        <select name="kurir">
        <?php
			$sql	= "SELECT * FROM tb_kurir";
			$res	= mysql_query($sql);
			while($ds = mysql_fetch_array($res)){
				echo("<option value='" . $ds['id'] . "'>" . $ds["nama"] . "</option>");
			}
		?>
        </select>
    </p>
    <p>
    	<label>Upload file CSV Tarif</label>
        <input type="file" name="csv" />
    </p>
    <p>
    	<label>Separator Filed CSV</label>
        <select name="separator">
        	<option>;</option>
            <option>,</option>
        </select>
    </p>
    <p>
    	<label>Perhatian !!!</label><br />
        Harap diperhatikan separator file CSV anda agar tidak salah dalam proses. kemudian urutan filednya adalah :
        <ul>
        	<li>Provinsi</li>
            <li>Daerah</li>
            <li>Harga OK</li>
            <li>etdo</li>
            <li>Harga Regular</li>
            <li>etdr</li>
            <li>Harga Yes</li>
            <li>etdy</li>
            <li>Nama Kurir</li>
        </ul>
    </p>
</fieldset>
</form>
<iframe name="iframesubmit" src="#" style="display:none;"></iframe>
</div>
<div class="clear"></div>
