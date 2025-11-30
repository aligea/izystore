<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("koneksi/koneksi.php");

  // Ambil variabel pada $_POST
  $id_pendidikan = $_GET["id_pendidikan"]; 
  
  $sql = "SELECT id,nama FROM tb_jabatan " .
         "WHERE pendidikan = '$id_pendidikan'";
  $qry = mysql_query($sql);
  
  echo '<select name="jabatan" id="jabatan">';
		
  echo "<option value=''>--Pilih Jabatan--</option>";
  while($row=mysql_fetch_array($qry)){
  echo "<option value='".$row['id']."'>".$row['nama']."</option>";
  }
  echo '</select>';

  mysql_close($id_mysql);    
?>
