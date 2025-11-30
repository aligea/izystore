<?php
date_default_timezone_set('Asia/Jakarta');
  define("NAMA_SERVER", "localhost");
  define("PEMAKAI", "hydrozon_user");
  define("PASSWORD", "alpabetagama123");
  define("DATABASE", "hydrozon_data");
  
  if (!mysql_connect(NAMA_SERVER, PEMAKAI, PASSWORD))
     die("Koneksi ke server gagal");
  if (!mysql_select_db(DATABASE))
     die("Koneksi ke server gagal");  
	 
//function hapus folder dan isinya 
function deleteAll($directory, $empty = false) {
    if(substr($directory,-1) == "/") {
        $directory = substr($directory,0,-1);
    }

    if(!file_exists($directory) || !is_dir($directory)) {
        return false;
    } elseif(!is_readable($directory)) {
        return false;
    } else {
        $directoryHandle = opendir($directory);
       
        while ($contents = readdir($directoryHandle)) {
            if($contents != '.' && $contents != '..') {
                $path = $directory . "/" . $contents;
               
                if(is_dir($path)) {
                    deleteAll($path);
                } else {
                    unlink($path);
                }
            }
        }
       
        closedir($directoryHandle);

        if($empty == false) {
            if(!rmdir($directory)) {
                return false;
            }
        }
       
        return true;
    }
} 

?>
