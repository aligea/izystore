<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("koneksi/koneksi.php");
  require_once("class/module.php");

  // Ambil variabel pada $_POST
  $username=$_GET['username'];
  $sql = "SELECT email FROM tb_user " .
         "WHERE email = '$username'";
  $hasil = mysql_query($sql);
  $baris = mysql_fetch_array($hasil);
  if($baris['email']==$username)
  {
  echo "false";
  }else{
  echo "true";
  }
        
  mysql_close($id_mysql);    
?>
