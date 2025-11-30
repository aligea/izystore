<?php
	include("../koneksi/koneksi.php");
	include("../class/module.php");
	
	// 1. create for the *.sql file for each table
	$strToSend = $_POST["strToSend"];
	$table = explode(";", $strToSend);
	for($i=0; $i<count($table); $i++){
		$fileTujuan	= "../backup-db/" . $table[$i] . ".sql";
		$fileHandle = fopen($fileTujuan, "w+");
		fwrite($fileHandle, write_table_to_sql($table[$i]));
		fclose($fileHandle);
	}
	// end 1. ------------------------------------------
	
	// 2. find which the best name for the zip archieve file name
	$zip_file_name = "Backup-DB";
	$isChoosen = false;
	
	$ctrFN = 1;
	$temp_name = $zip_file_name . ".zip";
	while(file_exists("../backup-db/" . $temp_name)){
		$temp_name = $zip_file_name . $ctrFN . ".zip";
		$ctrFN++;
	}
	$zip_file_name = $temp_name;
	// end 2. ---------------------------------------------------
	
	// 3. archieving all of the table
	$dirBersangkutan = "../backup-db/";
	$dirBersangkutanSuper = "backup-db/";
	$zip = new ZipArchive; 
	$zip->open($dirBersangkutan . $zip_file_name, ZipArchive::CREATE);
	for($i=0; $i<count($table); $i++){
		$zip->addFile($dirBersangkutan . $table[$i] . ".sql", $table[$i] . ".sql");
	}
	// end 3. -----------------------
	
	echo($dirBersangkutanSuper . $zip_file_name);
?>