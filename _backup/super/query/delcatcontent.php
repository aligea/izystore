<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $id	  		= $_POST["id"];
  $p			= $_GET["p"];

$csql1="SELECT * FROM tb_catcontent WHERE parent_id='".$id."'";
$qry1=mysql_query($csql1);
$nrec=mysql_num_rows($qry1);


$csql2= "SELECT * FROM tb_content A inner join tb_content_catcontent B ON A.id = B.product_id WHERE B.category_id='".$id."'";
$qry2=mysql_query($csql2);
$nrec2=mysql_num_rows($qry2);
if($nrec==0 AND $nrec2==0){


	if($id > 0){
		$sql_folder1 = "select parent_id, folder from tb_catcontent where id='".$id."'";
		$qry_folder1 = mysql_query($sql_folder1);
		$row_folder1 = mysql_fetch_array($qry_folder1);
		
		$sql_folder2 = "select folder from tb_catcontent where id='".$row_folder1['parent_id']."'";
		$qry_folder2 = mysql_query($sql_folder2);
		$row_folder2 = mysql_fetch_array($qry_folder2);
		
		deleteAll("../../images/news/".$row_folder2['folder']."/".$row_folder1['folder']);
		//rmdir("../../images/news/".$row_folder2['folder']."/".$row_folder1['folder']);
		
	}else if($id==0){
		$sql_folder = "select folder from tb_catcontent where id='".$id."'";
		$qry_folder = mysql_query($sql_folder);
		$row_folder = mysql_fetch_array($qry_folder);
		deleteAll("../../images/news/".$row_folder['folder']);
		//rmdir("../../images/news/".$row_folder['folder']);

	}
$sql="DELETE FROM tb_catcontent WHERE id='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());
		echo("yes");
}
else{
	echo("no");
}
//redirect("../?mod=view".$p . "&path=" . $_GET["path"]);
  
?>
