<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nomorseri	 	= cegahInject($_POST["nomorseri"]);
  $status	 		= cegahInject($_POST["status"]);
  $urut		 		= cegahInject($_POST["urut"]);
  
  $sql1= 'SELECT * FROM tb_nomorcantik  A INNER JOIN tb_user B ON A.user = B.email INNER JOIN tb_kartu C ON A.kartu = C.kartu WHERE ( A.kartu="%1") AND  (substr(A.nomor1,5,4) = "'.$nomorseri.'") AND A.status !="X" ORDER BY A.harga DESC';
  $sql2= 'SELECT * FROM tb_nomorcantik  A INNER JOIN tb_user B ON A.user = B.email INNER JOIN tb_kartu C ON A.kartu = C.kartu WHERE  (substr(A.nomor1,5,4) = "'.$nomorseri.'")  AND A.status !="X"  ORDER BY A.harga DESC';
  $sql3= 'SELECT * FROM tb_nomorcantik  A INNER JOIN tb_user B ON A.user = B.email INNER JOIN tb_kartu C ON A.kartu = C.kartu WHERE  (substr(A.nomor1,5,4) = "'.$nomorseri.'") AND A.user="%2" AND A.status !="X"  ORDER BY A.harga DESC';
  $sql4= 'SELECT * FROM tb_nomorcantik  A INNER JOIN tb_user B ON A.user = B.email INNER JOIN tb_kartu C ON A.kartu = C.kartu WHERE (A.kartu="%1") AND  (substr(A.nomor1,5,4) = "'.$nomorseri.'")  AND A.user="%2"  AND A.status !="X" ORDER BY A.harga DESC';

  $sql="INSERT INTO tb_module_kartu(ngmodule_title, ngmodule_name, ngmodule_php, ngmodule_masterphp, ngmodule_masterphpcust, ngmodule_phpcust, kategori, ngmodule_aktif, urut) VALUES('Seri ".$nomorseri."','seri".$nomorseri."','".$sql1."','".$sql2."','".$sql3."','".$sql4."','F. NOMOR SERI','1','1')"; 
  $qry = mysql_query($sql) or die(mysql_error());

?>
