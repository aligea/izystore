<?php
	$error = "";
	$msg = "";
	$fileElementName = 'fileToUpload2';
	if(!empty($_FILES[$fileElementName]['error']))
	{
		switch($_FILES[$fileElementName]['error'])
		{

			case '1':
				$error = 'The uploaded file exceeds the upload_max_filesize directive in php.ini';
				break;
			case '2':
				$error = 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form';
				break;
			case '3':
				$error = 'The uploaded file was only partially uploaded';
				break;
			case '4':
				$error = 'No file was uploaded.';
				break;

			case '6':
				$error = 'Missing a temporary folder';
				break;
			case '7':
				$error = 'Failed to write file to disk';
				break;
			case '8':
				$error = 'File upload stopped by extension';
				break;
			case '999':
			default:
				$error = 'No error code avaiable';
		}
	}elseif(empty($_FILES['fileToUpload2']['tmp_name']) || $_FILES['fileToUpload2']['tmp_name'] == 'none')
	{
		$error = 'No file was uploaded..';
	}else 							

	{
			$msg = $_FILES['fileToUpload2']['type'];
			$namafile = $_FILES['fileToUpload2']['name'];
			
			
			
			// --------------------------------------------------------------------- disisipkan script untuk upload File
			
			
			$MAXIMUM_FILESIZE = 5 * 1024 * 1024;
			$rEFileTypes =
			  "/^\.(jpg|jpeg|gif|png|doc|docx|txt|rtf|pdf|xls|xlsx|
					ppt|pptx){1}$/i";
					
			if($_GET['mod']==""){
			$dir_base = "../images/icon/";
			}elseif($_GET['mod']=="setting"){
			$dir_base = "../images/";
			}elseif($_GET['mod']=="favico"){
			$dir_base = "../images/";
			}
			$isFile = is_uploaded_file($_FILES['fileToUpload2']['tmp_name']);
			if ($isFile)    //  do we have a file?
			   {
				$safe_filename = preg_replace(
								 array("/\s+/", "/[^-\.\w]+/"),
								 array("_", ""),
								 trim($_FILES['fileToUpload2']['name']) );
				if ($_FILES['fileToUpload2']['size'] <= $MAXIMUM_FILESIZE && preg_match($rEFileTypes, strrchr($safe_filename, '.')))
				  {$isMove = move_uploaded_file ( $_FILES['fileToUpload2']['tmp_name'], $dir_base.$safe_filename); }
			   } 			
			
			
			// --------------------------------------------------------------------- 
			
			
			//for security reason, we force to remove all uploaded file
			@unlink($_FILES['fileToUpload2']);		
	}		
	echo "{";
	echo				"error: '" . $error . "',\n";
	echo				"msg: '" . $msg . "',\n";
	echo				"namafile: '" . $namafile . "'\n";
	echo "}";
?>