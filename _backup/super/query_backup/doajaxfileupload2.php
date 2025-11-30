<?php
	$error = "";
	$msg = "";
	$fileElementName = 'fileToUpload';  // 1. Upload File - mengambil Nilai dari <input type=file id=filetoupload dari file post-upd-setting.php
	if(!empty($_FILES[$fileElementName]['error']))  // 2. Upload File - Jika Nilai dari fileupload tidak kosong maka lanjutkan ke langkah 3
	{
		switch($_FILES[$fileElementName]['error'])  // 3. Upload File - Jika Nilai dari fileupload terjadi kesalahan atau tidak sesuai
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
	}elseif(empty($_FILES['fileToUpload']['tmp_name']) || $_FILES['fileToUpload']['tmp_name'] == 'none')   //4. Upload File - Jika filetoupload tidak diisi tapi di tekan tombol Upload 
	{
		$error = 'No file was uploaded..';
	}else 							

	{
			$msg = $_FILES['fileToUpload']['type'];      // 5. Upload File - menyimpan type file (.jpg, .gif, dsb ) ke var msg
			$namafile = $_FILES['fileToUpload']['name']; // 6. Upload File - menyimpan nama file ke variabel namafile
			
			
			// --------------------------------------------------------------------- 7. Upload File - disisipkan script untuk upload File
			$MAXIMUM_FILESIZE = 5 * 1024 * 1024;
			$rEFileTypes =
			  "/^\.(jpg|jpeg|gif|png|doc|docx|txt|rtf|pdf|xls|xlsx|
					ppt|pptx){1}$/i";
			$dir_base = "../download/";
			
			$isFile = is_uploaded_file($_FILES['fileToUpload']['tmp_name']);
			if ($isFile)    
			   {
				$safe_filename = preg_replace(
								 array("/\s+/", "/[^-\.\w]+/"),
								 array("_", ""),
								 trim($_FILES['fileToUpload']['name']) );
				if ($_FILES['fileToUpload']['size'] <= $MAXIMUM_FILESIZE && preg_match($rEFileTypes, strrchr($safe_filename, '.')))
				  {$isMove = move_uploaded_file ( $_FILES['fileToUpload']['tmp_name'], $dir_base.$safe_filename); }
			   } 			
			// --------------------------------------------------------------------- 
			
			
			//@unlink($_FILES['fileToUpload']);		
	}		
	echo "{";
	echo				"error: '" . $error . "',\n";
	echo				"msg: '" . $msg . "',\n";   	// attention, Perhatikan tanda koma nya, pada baris namafile/ terakhir, tidak ada tanda koma.
	echo				"namafile: '" . $namafile . "'\n"; // 8. Upload File - mengirimkan nama file ke post-upd-setting.php
	echo "}";
?>