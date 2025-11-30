<?php
error_reporting(E_ALL ^ E_NOTICE);
date_default_timezone_set('Asia/Jakarta');

  define("NAMA_SERVER", "localhost");
  define("PEMAKAI", "root");
  define("PASSWORD", "");
  define("DATABASE", "db_hydrozone");
  
  if (!mysql_connect(NAMA_SERVER, PEMAKAI, PASSWORD))
     die("Koneksi ke server gagal");
  if (!mysql_select_db(DATABASE))
     die("Koneksi ke server gagal");  
?>
