<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  $nomorseri	 	= cegahInject($_POST["nomorseri"]);
  $status	 		= cegahInject($_POST["status"]);
  $urut		 		= cegahInject($_POST["urut"]);
  $id		 		= cegahInject($_POST["id"]);
  
  $sql1= 'SELECT * FROM tb_nomorcantik  A INNER JOIN tb_user B ON A.user = B.email INNER JOIN tb_kartu C ON A.kartu = C.kartu WHERE ( A.kartu="%1") AND  (substr(A.nomor1,5,4) = "'.$nomorseri.'") AND A.status !="X" ORDER BY A.harga DESC';
  $sql2= 'SELECT * FROM tb_nomorcantik  A INNER JOIN tb_user B ON A.user = B.email INNER JOIN tb_kartu C ON A.kartu = C.kartu WHERE  (substr(A.nomor1,5,4) = "'.$nomorseri.'")  AND A.status !="X"  ORDER BY A.harga DESC';
  $sql3= 'SELECT * FROM tb_nomorcantik  A INNER JOIN tb_user B ON A.user = B.email INNER JOIN tb_kartu C ON A.kartu = C.kartu WHERE  (substr(A.nomor1,5,4) = "'.$nomorseri.'") AND A.user="%2" AND A.status !="X"  ORDER BY A.harga DESC';
  $sql4= 'SELECT * FROM tb_nomorcantik  A INNER JOIN tb_user B ON A.user = B.email INNER JOIN tb_kartu C ON A.kartu = C.kartu WHERE (A.kartu="%1") AND  (substr(A.nomor1,5,4) = "'.$nomorseri.'")  AND A.user="%2"  AND A.status !="X" ORDER BY A.harga DESC';


  $sql="UPDATE tb_module_kartu SET ngmodule_title='Seri ".$nomorseri."',ngmodule_name='seri".$nomorseri."', ngmodule_php='".$sql1."', ngmodule_masterphp='".$sql2."', ngmodule_masterphpcust='".$sql3."', ngmodule_phpcust='".$sql4."',kategori='F. NOMOR SERI',urut='".$urut."', status='".$status."' WHERE id='".$id."'"; 
$qry = mysql_query($sql) or die(mysql_error());  
?>
