<?php 

  //this is the file you are loading your tables from
  $file = fopen("backup20070303.sql","w");
  $line_count = load_backup_sql($file);
  fclose($file);
  echo "lines read: ".$line_count;


  function load_backup_sql($file) {
    $line_count = 0;
    $db_connection = db_connect();
    mysql_select_db (db_name()) or exit();
    $line_count = 0;
    while (!feof($file)) {
      $query = NULL;
      while (!feof($file)) {
        $query .= fgets($file);
      }
      if (NULL != $query) {
        $line_count++;
        mysql_query($query) or die("sql not successful: ".mysql_error()." query: ".$query);
      }
    }  
    return $line_count;
  }
  
  function db_name() {
      return ("your_db_name_here");
  }
  
  function db_connect() {
    $db_connection = mysql_connect("localhost", "your_mysql_id_here", "your_mysql_pw_here");
    return $db_connection;
  } 
  ?>