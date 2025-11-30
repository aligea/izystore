<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("koneksi/koneksi.php");

  // Ambil variabel pada $_POST
  $id_kecamatan = $_GET["id_kecamatan"]; 

  $sql = "SELECT
		A.nama AS namakabupaten,
		B.nama AS namakecamatan,
		B.idcamat AS idkabupaten,
		B.id AS idkecamatan
		FROM
		tb_kabupaten AS A
		left JOIN tb_kecamatan AS B ON B.idcamat = A.id" .
        " WHERE A.nama = '$id_kecamatan'";
  $qry = mysql_query($sql);
  
  echo '<select name="kecamatan" id="kecamatan">';
		
  echo "<option value=''>--Kecamatan--</option>";
  while($row=mysql_fetch_array($qry)){
  echo "<option value='".$row['namakecamatan']."'>".$row['namakecamatan']."</option>";
  }
  echo '</select>';
?>