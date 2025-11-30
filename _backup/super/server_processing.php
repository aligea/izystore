<?php
	session_start();
	require("koneksi/koneksi.php");
	/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
	 * Easy set variables
	 */
	
	/* Array of database columns which should be read and sent back to DataTables. Use a space where
	 * you want to insert a non-database field (for example a counter or static image)
	 */
	$aColumns 	= array( 'nomor1', 'lokasi', 'kartu', 'harga', 'tgl_expired','pulsa','isi_pulsa','status' );
	$aCari 		= array( 'nomor1', 'lokasi', 'kartu', 'harga', 'tgl_expired','pulsa','isi_pulsa','status' );
	
	/* Indexed column (used for fast and accurate table cardinality) */
	$sIndexColumn = "id";
	
	/* DB table to use */
	$sTable = "tb_nomorcantik";
	
	/* Database connection information */
	$gaSql['user']       = PEMAKAI;
	$gaSql['password']   = PASSWORD;
	$gaSql['db']         = DATABASE;
	$gaSql['server']     = "localhost";

	
	$gaSql['link'] =  mysql_pconnect( $gaSql['server'], $gaSql['user'], $gaSql['password']  ) or
	die( 'Could not open connection to server' );
	
	mysql_select_db( $gaSql['db'], $gaSql['link'] ) or 
	die( 'Could not select database '. $gaSql['db'] );
	
	$sLimit = "";
	if ( isset( $_POST['iDisplayStart'] ) && $_POST['iDisplayLength'] != '-1' )
	{
		$sLimit = "LIMIT ".mysql_real_escape_string( $_POST['iDisplayStart'] ).", ".
			mysql_real_escape_string( $_POST['iDisplayLength'] );
	}
	
	
	/*
	 * Ordering
	 */
	if ( isset( $_POST['iSortCol_0'] ) )
	{
		$sOrder = "ORDER BY  ";
		for ( $i=0 ; $i<intval( $_POST['iSortingCols'] ) ; $i++ )
		{
			if ( $_POST[ 'bSortable_'.intval($_POST['iSortCol_'.$i]) ] == "true" )
			{
				$sOrder .= $aColumns[ intval( $_POST['iSortCol_'.$i] ) ]."
				 	".mysql_real_escape_string( $_POST['sSortDir_'.$i] ) .", ";
			}
		}
		
		$sOrder = substr_replace( $sOrder, "", -2 );
		if ( $sOrder == "ORDER BY" )
		{
			$sOrder = "";
		}
	}
if($_POST['operator'] == "semua" && $_POST['kota'] == "semua"  && $_POST['harga'] == "semua"  && $_POST['posnomor'] == "semua" && $_POST['pulsa'] == "semua" && $_POST['lokasi']=="semua" ){
	$sWhere = "";
	if ( $_POST['combocari1'] != "semua" )
	{
		$sWhere = "WHERE (";
			if($_POST['combocari1']==""){
			$sWhere .= "nomor1 LIKE '%".mysql_real_escape_string( $_POST['sSearch'] )."%' OR ";
			}else{
			$sWhere .= $_POST['combocari1']." LIKE '%".mysql_real_escape_string( $_POST['sSearch'] )."%' OR ";
			}
		$sWhere = substr_replace( $sWhere, "", -3 );
		$sWhere .= ')';
	}
	
	/* Individual column filtering */
	for ( $i=0 ; $i<count($aCari) ; $i++ )
	{
		if ( $_POST['bSearchable_'.$i] == "true" && $_POST['sSearch_'.$i] != '' )
		{
			if ( $sWhere == "" )
			{
				$sWhere = "WHERE ";
			}
			else
			{
				$sWhere .= " AND ";
			}
			$sWhere .= $aCari[$i]." LIKE '%".mysql_real_escape_string($_POST['sSearch_'.$i])."%' ";
		}
	}
}else{
// Begin Search here
//$sWhere .= "where (nomor1 LIKE '%111') ";
$i=0;
$jlhcari=-(strlen($_POST['sSearch']));


if($_POST['operator'] !="semua")
{	
	$i=$i+1;
	$arrcari[$i]=" kartu='" .$_POST['operator']."' ";
}

if($_POST['lokasi'] !="semua")
{	
	$i=$i+1;
	$arrcari[$i]=" lokasi='" .$_POST['lokasi']."' ";
}

if($_POST['kota'] !="semua"){
	$i=$i+1;
	$arrcari[$i]=" kota='".$_POST['kota']."' ";
}

if($_POST['harga'] !="semua")
{
	$i=$i+1;
	switch ($_POST['harga']) {
		case "50-100" : 
			$arrcari[$i]=" harga <= 100000 AND harga >= 50000 ";break;
		case "100-200":
			$arrcari[$i]=" harga <= 200000 AND harga >= 100000 ";break;
		case "200-300":
			$arrcari[$i]=" harga <= 300000 AND harga >= 200000 ";break;
		case "300-500":
			$arrcari[$i]=" harga <= 500000 AND harga >= 300000 ";break;
		case "500-1000":
			$arrcari[$i]=" harga <= 1000000 AND harga >= 500000 ";break;
		case "1000-5000":
			$arrcari[$i]=" harga <= 5000000 AND harga >= 1000000 ";break;
		case "5000";
			$arrcari[$i]=" harga >= 5000000 ";break;
	}
}

if($_POST['pulsa'] !="semua")
{
	$i=$i+1;
	switch ($_POST['pulsa']) {
		case "<=10" : 
			$arrcari[$i]=" pulsa <= 10000 ";break;
		case "10-20":
			$arrcari[$i]=" pulsa <= 20000 AND pulsa >= 10000 ";break;
		case "20-50":
			$arrcari[$i]=" pulsa <= 500000 AND pulsa >= 20000 ";break;
		case "50-100":
			$arrcari[$i]=" pulsa <= 100000 AND pulsa >= 50000 ";break;
		case ">=100":
			$arrcari[$i]=" pulsa >= 100000 ";break;
	}
}


if($_POST['posnomor'] !="semua")
{	$i=$i+1;
	switch ($_POST['posnomor']) {
		case "buntut" : 
			$arrcari[$i]=" nomor1 LIKE '%".$_POST['sSearch']."' "; break;   // buntut
		case "tengah":
			$arrcari[$i]=" nomor1 LIKE '%" . $_POST['sSearch'] . "%' AND substr(nomor1,$jlhcari)<> '".$_POST['sSearch']."' "; break; //tengah
		case "depan":
			$arrcari[$i]=" nomor1 LIKE '" . $_POST['sSearch'] . "%' "; break;  // nomor depan
	}
}




$jlharr=count($arrcari);
$sqlb="";
if($jlharr>0){
for($j=0; $j<=$jlharr;$j++){
	if($j>0 AND $j<>$jlharr){
	$sqlb=$sqlb.$arrcari[$j]." AND ";
	}elseif($j==$jlharr){
	$sqlb=$sqlb.$arrcari[$j];
	}else{
	$sqlb=$arrcari[$j];
	}
}

if($_POST['posnomor']=="semua"){
$sWhere = " where (".$sqlb.") AND nomor1 LIKE '%".$_POST['sSearch']."%'";
}else{
$sWhere = " where (".$sqlb.")";
}
}

// Ending Search here
}
	
	
	/* 
	 * Filtering
	 * NOTE this does not match the built-in DataTables filtering which does it
	 * word by word on any field. It's possible to do here, but concerned about efficiency
	 * on very large tables, and MySQL's regex functionality is very limited
	 */  
	
	// Sampai dengan disini

	
	/*
	 * SQL queries
	 * Get data to display
	 */

	$sQuery = "
		SELECT SQL_CALC_FOUND_ROWS nomor1,tambah_pulsa, isi_pulsa,lokasi,kartu,harga,kota,tgl_beli,tgl_expired,pulsa,status
FROM tb_nomorcantik
		$sWhere
		$sOrder
		$sLimit
	";
	$rResult = mysql_query( $sQuery, $gaSql['link'] ) or die(mysql_error());
	/* Data set length after filtering */
	$sQuery = "
		SELECT FOUND_ROWS()
	";
	$rResultFilterTotal = mysql_query( $sQuery, $gaSql['link'] ) or die(mysql_error());
	$aResultFilterTotal = mysql_fetch_array($rResultFilterTotal);
	$iFilteredTotal = $aResultFilterTotal[0];
	
	/* Total data set length */
	$sQuery = "
		SELECT COUNT(".$sIndexColumn.")
		FROM   $sTable
	";
	$rResultTotal = mysql_query( $sQuery, $gaSql['link'] ) or die(mysql_error());
	$aResultTotal = mysql_fetch_array($rResultTotal);
	$iTotal = $aResultTotal[0];
	
	
	/*
	 * Output
	 */
	$sOutput = '{';
	$sOutput .= '"sEcho": '.intval($_POST['sEcho']).', ';
	$sOutput .= '"iTotalRecords": '.$iTotal.', ';
	$sOutput .= '"iTotalDisplayRecords": '.$iFilteredTotal.', ';
	$sOutput .= '"aaData": [ ';
	while ( $aRow = mysql_fetch_array( $rResult ) )
	{
		$sOutput .= "[";
		for ( $i=0 ; $i<count($aColumns) ; $i++ )
		{
			if ( $aColumns[$i] == "version" )
			{
				/* Special output formatting for 'version' */
				$sOutput .= ($aRow[ $aColumns[$i] ]=="0") ?
					'"-",' :
					'"'.str_replace('"', '\"', $aRow[ $aColumns[$i] ]).'",';
			}
			else if ( $aColumns[$i] != ' ' )
			{
				/* General output */
				if($aColumns[$i]=="tglmulai"){
				if($rowat['tambah']=="Y"){
					if($_SESSION['session_grupuserAdmin']=="ADMIN"){
					$schedule="<a href='?mod=insschedule2&case=".$aRow['namacase']."' style='padding-left:10px; color:red'>Schedule</a>";
					}else{
					$schedule="<a href='?mod=insschedule3&case=".$aRow['namacase']."' style='padding-left:10px; color:red'>Schedule</a>";
					}
				}else{
					$schedule="";
				}
				$sOutput .= '"'.str_replace('"', '\"', $aRow[ $aColumns[$i] ])."<a href='?mod=viewhistory&case=".$aRow['namacase']."' style='padding-left:10px; color:red'>History</a>".$schedule.'",';
				}elseif($aColumns[$i]=="nomor1"){
				$sOutput .= '"'."<a href='?mod=updnomor&nomor=".$aRow['nomor1']."' style='padding-left:10px; color:grey'>Edit &nbsp; &nbsp;</a>".str_replace('"', '\"', $aRow[ $aColumns[$i] ]).'",';
				}elseif($aColumns[$i]=="pulsa"){
				$sOutput .= '"'.str_replace('"', '\"', $aRow[ "pulsa" ] + $aRow["tambah_pulsa"]).'",';
				}
				else{
				$sOutput .= '"'.str_replace('"', '\"', $aRow[ $aColumns[$i] ]).'",';
				}
			}
		}
		/*
		 * Optional Configuration:
		 * If you need to add any extra columns (add/edit/delete etc) to the table, that aren't in the
		 * database - you can do it here
		 */
		
		
		$sOutput = substr_replace( $sOutput, "", -1 );
		$sOutput .= "],";
	}
	$sOutput = substr_replace( $sOutput, "", -1 );
	$sOutput .= '] }';
	
	echo $sOutput;
?>