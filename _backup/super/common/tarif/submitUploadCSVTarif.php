<?php
	include("../../koneksi/koneksi.php");
	
	$csv = $_FILES["csv"];
	$pecah_file = explode(".", $csv["name"]);
	
	if(strtolower($pecah_file[1]) != "csv"){
		echo("Format file salah. Format file harus *.csv");
	}
	else{
		$temp_file	= $csv["tmp_name"];
		// 1. proses membaca CSV
		if (($handle = fopen($temp_file, "r")) !== FALSE) {
			while (($data = fgetcsv($handle, 0, $_POST["separator"])) !== FALSE) {
				//echo($data[0] . " " . $data[1] . " " . $data[2] . "<br>");
				$sql = "INSERT INTO tb_tarif(idKurir, provinsi,daerah, hargaok, etdo, hargaregular, etdr, hargayes, etdy, kurir) VALUES
						('" . $_POST["kurir"] . "', '" . $data[0] . "', '" . $data[1] . "', '" . $data[2] . "', '" . $data[3] . "', '" . $data[4] . "', '" . $data[5] . "', '" . $data[6] . "', '" . $data[7] . "', '" . $data[8] . "')";
				//echo($sql . "<br>");
				mysql_query($sql);
			}
			fclose($handle);
		}
	}
?>
<script language="javascript" type="text/javascript">
	window.top.window.selesaiUpload();
</script> 