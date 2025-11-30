<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("koneksi/koneksi.php");
  require_once("class/module.php");

  // Ambil variabel pada $_POST
  $password1=$_GET['password1'];
  $sql = "SELECT password FROM tb_setting " .
         "WHERE id = '1'";
  $hasil = mysql_query($sql);
  $baris = mysql_fetch_array($hasil);
  if($baris['password']==$password1)
  {
  echo "true";
  }else{
  echo "false";
  }
        
  mysql_close($id_mysql);    
?>
