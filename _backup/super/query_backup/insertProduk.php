<?php
  header("Cache-Control: no-cache, must-revalidates");
  header("Expires: Mon, 26 Jul 1997 00:00:00 GMT");
  
  require_once("../koneksi/koneksi.php");
  require_once("../class/module.php");
  
  // Ambil variabel pada $_POST
  $nama 		= cegahInject($_POST["nama"]);
  $keterangan	= cegahInject($_POST["keterangan"]);

  $sql="INSERT INTO tb_produk(nama,keterangan) VALUES('$nama', '$keterangan')"; 
  $qry = mysql_query($sql) or die(mysql_error());
    
  				// --------------------------------------------------------------------- disisipkan script untuk upload File
				
				
				$MAXIMUM_FILESIZE = 5 * 1024 * 1024;
				$rEFileTypes =
				  "/^\.(jpg|jpeg|gif|png|doc|docx|txt|rtf|pdf|xls|xlsx|
						ppt|pptx){1}$/i";
				$dir_base = "images/";
				
				$isFile = is_uploaded_file($_FILES['fileToUpload1']['tmp_name']);
				if ($isFile)    //  do we have a file?
				   {
					$safe_filename = preg_replace(
									 array("/\s+/", "/[^-\.\w]+/"),
									 array("_", ""),
									 trim($_FILES['fileToUpload1']['name']) );
					if ($_FILES['fileToUpload1']['size'] <= $MAXIMUM_FILESIZE && preg_match($rEFileTypes, strrchr($safe_filename, '.')))
					  {$isMove = move_uploaded_file ( $_FILES['fileToUpload1']['tmp_name'], $dir_base.$safe_filename); }
				   } 			
				
				
				// --------------------------------------------------------------------- 

?>
