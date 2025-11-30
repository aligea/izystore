<?php
	$dirBersangkutan = "../backup-db/";
	$dirBersangkutanSuper = "backup-db/";
	$strFiles = $_POST["files"];
	$zip = new ZipArchive;
	// 1. kita pecah dulu satu per satu katanya
	$arrFiles = explode(";", $strFiles);
	// end 1. ---------------------------------
	
	// 2. Create the zip files first
	$zip->open($dirBersangkutan . "Backup-DB.zip", ZipArchive::CREATE);
	// end 2. ----------------------
	
	// 3. Add all of the files into archieve
	for($i=0; $i<count($arrFiles); $i++){
		$zip->addFile($dirBersangkutan . $arrFiles[$i] . ".sql", $arrFiles[$i] . ".sql");
		//unlink($dirBersangkutan . $arrFiles[$i] . ".sql");
	}
	// end 3. ------------------------------
	
	// 4. Redirect user to download the zip
	header("location : " . $dirBersangkutan . "Backup-DB.zip");
	echo($dirBersangkutanSuper . "Backup-DB.zip");
	// end 4. -----------------------------
	
	/* $zip->addFile('/path/to/index.txt', 'newname.txt'); */
	/* echo($strFiles); */
?>