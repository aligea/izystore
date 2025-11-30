<?php
include "Connections/dbconn.php";
include "class/module.php";
include "class/classpage.php";
require('libs/Smarty.class.php');

$parentgrid=12;
$childgrid=4;
$data=12;
$statuspegination=1;
$url="sexy-jokes";
$url_tambahan="&mod=more-sexy-jokes";

		$jumlahdata =$data;
		
		$Paging = new PagedResults();
		$Paging->ResultsPerPage = $jumlahdata;
		$Paging->LinksPerPage = 6;
		$Paging->PageVarName = "page";
		$url_tambahan=$url_tambahan;
		if($_GET['page'] > 1){
		$endoffset = ($_GET['page'] - 1) * $Paging->ResultsPerPage;
		}

		$sqlnews="SELECT
					a.name AS judul,
					a.id,
					a.tanggal,
					a.simple,
					a.description,
					c.name AS kategori
					FROM
					tb_content AS a
					INNER JOIN tb_content_catcontent AS b ON a.id = b.product_id
					INNER JOIN tb_catcontent AS c ON b.category_id = c.id
					WHERE c.name='".$kat."'" ;
		
		$sqlnews_limit = sprintf("%s LIMIT %d, %d", $sqlnews,  $endoffset, $Paging->ResultsPerPage);
		$qrynews=mysql_query($sqlnews_limit) or die(mysql_error());
		
		$Paging->TotalResults = mysql_num_rows(mysql_query($sqlnews));
		$InfoArray = $Paging->InfoArray();
		
		$jumlahkolom=$parentgrid/$childgrid;
		
	
if($statuspegination==1){
echo "<ul class='number'>";
  /* Print our first link */
   if($InfoArray["CURRENT_PAGE"]!= 1) {
      echo "<li><a class='pageposition' href='?page=1".$url_tambahan."'  title='First Page'>&laquo; First</a></li> ";
   } else {
   }
   /* Print out our prev link */
   if($InfoArray["PREV_PAGE"]) {
      echo "<li><a class='pageposition' href='?page=" . $InfoArray["PREV_PAGE"].$url_tambahan ."' title='Previous Page'>&laquo; Previous</a></li>";
   } else {
   }

   /* Example of how to print our number links! */
   for($i=0; $i<count($InfoArray["PAGE_NUMBERS"]); $i++) {
      if($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
         echo "<li><a class='number current'>".$InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
      } else {
         echo "<li><a class='number' href='?page=" . $InfoArray["PAGE_NUMBERS"][$i]  .$url_tambahan ."'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
      }
   }
   /* Print out our next link */
   if($InfoArray["NEXT_PAGE"]) {
      echo "<li><a  class='pageposition' href='?page=" . $InfoArray["NEXT_PAGE"] .$url_tambahan ."' title='Next Page'>Next &raquo;</a></li>";
   } else {
   }
   /* Print our last link */
   if($InfoArray["CURRENT_PAGE"]!= $InfoArray["TOTAL_PAGES"] AND $InfoArray['TOTAL_PAGES']<>"") {
      echo "<li><a  class='pageposition' href='"."?page=" . $InfoArray["TOTAL_PAGES"].$url_tambahan ."'  title='Last Page'>"."Last &raquo;"."</a></li>";
	 
   } else {
      echo "";
   }
   echo "</ul>";
}
?>