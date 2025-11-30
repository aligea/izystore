<?php
session_start();
require("../../koneksi/koneksi.php");
require("../../class/module.php");
require_once('../../class/classpage.php');
?>

<link rel="stylesheet" type="text/css" href="../../../template/002/css/pagination.css" media="screen" />
<style type="text/css">
.grid_product{
	float:left; width:150px;
}
</style>
<?php
$path=cegahInject($_GET['path']);
$jumlahdata =15;
$ngaris = 3;
$lebartabel=8;
$parentgrid=16;
$childgrid=3;
$title="Produk List";
$statuspegination=1;


$Paging = new PagedResults();
$Paging->ResultsPerPage = $jumlahdata;
$Paging->LinksPerPage = 6;
$Paging->PageVarName = "page";
$url_tambahan=$url_tambahan;
if($_GET['page'] > 1){
$endoffset = ($_GET['page'] - 1) * $Paging->ResultsPerPage;
}


if(!isset($path) OR $path=="0"){
$sqlproduk="SELECT
C.id as catid,
C.`name` AS kategori,
A.id AS id,
A.`name` AS judul,
A.`price` AS harga,
A.simple,
A.description AS deskripsi,
A.images AS gambar,
A.images_large AS gambar_besar
FROM
tb_products AS A
LEFT JOIN tb_products_catproducts AS B ON A.id = B.product_id
LEFT JOIN tb_catproducts AS C ON B.category_id = C.id" ;
}else{

$sqlproduk="SELECT
C.id as catid,
C.`name` AS kategori,
C.id as catid,
A.id AS id,
A.`name` AS judul,
A.`price` AS harga,
A.simple,
A.description AS deskripsi,
A.images AS gambar,
A.images_large AS gambar_besar
FROM
tb_products AS A
LEFT JOIN tb_products_catproducts AS B ON A.id = B.product_id
LEFT JOIN tb_catproducts AS C ON B.category_id = C.id  WHERE C.id='".$path."'" ;
}

		$sqlproduk_limit = sprintf("%s LIMIT %d, %d", $sqlproduk,  $endoffset, $Paging->ResultsPerPage);
		$qryproduk=mysql_query($sqlproduk_limit) or die(mysql_error());
		
		$Paging->TotalResults = mysql_num_rows(mysql_query($sqlproduk));
		$InfoArray = $Paging->InfoArray();


$nkolom=1;
$c=1;
?>
<div>
<?php
$sqlthumb="select thumb_width, thumb_height, thumb_margin, thumb_total, thumb_column from tb_setting where id='1'";
$qrythumb=mysql_query($sqlthumb);
$rowthumb=mysql_fetch_array($qrythumb);

$thumbwidth=$rowthumb['thumb_width'];
$thumbheight=$rowthumb['thumb_height'];
$thumbtotal=$rowthumb['thumb_total'];
$thumbcolumn=$rowthumb['thumb_column'];
$thumbmargin=$rowthumb['thumb_margin'];

if($statuspegination==1){
echo '<div class="grid_1" align="center" style="margin-bottom:10px;"><h5>Page</h5></div><div class="grid_11 omega">';
echo "<ul class='number'>";
  /* Print our first link */
   if($InfoArray["CURRENT_PAGE"]!= 1) {
      echo "<li><a class='pageposition' onclick='showpage("."1".")'  title='First Page'>&laquo; First</a></li> ";
   } else {
   }
   /* Print out our prev link */
   if($InfoArray["PREV_PAGE"]) {
      echo "<li><a class='pageposition' onclick='showpage(".$InfoArray["PREV_PAGE"].")' title='Previous Page'>&laquo; Previous</a></li>";
   } else {
   }

   /* Example of how to print our number links! */
   for($i=0; $i<count($InfoArray["PAGE_NUMBERS"]); $i++) {
      if($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
         echo "<li><a class='number current' onclick='showpage(".$InfoArray["PAGE_NUMBERS"][$i].")' >".$InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
      } else {
         echo "<li><a class='number' onclick='showpage(".$InfoArray["PAGE_NUMBERS"][$i].")' >" . $InfoArray["PAGE_NUMBERS"][$i] . "</a></li>";
      }
   }
   /* Print out our next link */
   if($InfoArray["NEXT_PAGE"]) {
      echo "<li><a  class='pageposition' onclick='showpage(".$InfoArray["NEXT_PAGE"].")' title='Next Page'>Next &raquo;</a></li>";
   } else {
   }
   /* Print our last link */
   if($InfoArray["CURRENT_PAGE"]!= $InfoArray["TOTAL_PAGES"] AND $InfoArray['TOTAL_PAGES']<>"") {
      echo "<li><a  class='pageposition'  onclick='showpage(".$InfoArray["TOTAL_PAGES"].")' title='Last Page'>"."Last &raquo;"."</a></li>";
	 
   } else {
      echo "";
   }
   echo "</ul>";
echo "</div>";
}
echo "<div class='clear'></div>";
while($rowproduk=mysql_fetch_array($qryproduk)){
$labelheight=$thumbheight-80;
if($c==($thumbcolumn)){
$addstyle="margin-bottom:20px; width:".$thumbwidth."px; height:".$thumbheight."px; padding-right:0px;";
}else{
$addstyle="margin-bottom:20px; width:".$thumbwidth."px; height:".$thumbheight."px; padding-right:".$thumbmargin."px;";
}
if($disc==""){			
echo '<div style="float:left;'.$addstyle.'" id="list'.$rowproduk['id'].'" >
<span id="pro'.$rowproduk['id'].'" style="position:absolute; z-index:9999"></span>
<div class="box bg_grey" style="padding:0px;" >
				 <div style="width:'.$thumbwidth.'px; height:'.$labelheight.'px; overflow:hidden">
				 <a href=' . $rowproduk['gambar'] . ' target=_blank><img src="'.$rowproduk['gambar'].'"></a>
				 </div>
				 <div style="padding:5px;">
				 <h3 style="margin:0px; padding:0px;">'.$rowproduk['judul'].'</h3>
				 <span style="font-size:14px;"><b>Rp. </b>'.rupiah($rowproduk['harga']).'</span>
				 <div>
				 <a href="?mod=updproducts&id='.$rowproduk['id'].'&path='.$rowproduk['catid'].'"><img src="images/but_edit.png" id="edit_'.$rowproduk['id'].'"></a> <img style="cursor:pointer" id="del'.$rowproduk['id'].'" src="images/but_del.gif" onclick="deletepro('.$rowproduk['id'].');" > <img id="move" src="images/but_move.png" onclick="movepro('.$rowproduk['catid'].','.$rowproduk['id'].')" style="cursor:pointer">
				 </div>
				 </div>
		</div>
	   </div>';

	   
} else {	   
echo '<div style="float:left;'.$addstyle.'" id="list'.$rowproduk['id'].'" >
<span id="pro'.$rowproduk['id'].'" style="position:absolute; z-index:9999"></span>
<div class="box bg_grey" style="padding:0px;" >
				 <div style="width:'.$thumbwidth.'px; height:'.$labelheight.'px; overflow:hidden">
				 <img src="../images/products/small/'.$rowproduk['gambar'].'">
				 </div>
				 <div class="disc-label">
				 	<div class="disc-amount">Disc. <span class="disc-nominal">95</span>%</div></div></div>
				 </div>
				 <div style="padding:5px;">
				 <h3 style="margin:0px; padding:0px;">'.$rowproduk['judul'].'</h3>
				 <span style="font-size:14px;"><b>Rp. </b>'.rupiah($rowproduk['harga']).'</span>
				 <div>
				 <a href="?mod=updproducts&id='.$rowproduk['id'].'&path='.$rowproduk['catid'].'"><img src="images/but_edit.png" id="edit_'.$rowproduk['id'].'"></a> <img style="cursor:pointer" id="del'.$rowproduk['id'].'" src="images/but_del.gif" onclick="deletepro('.$rowproduk['id'].');" > <img id="move" src="images/but_move.png" onclick="movepro('.$rowproduk['catid'].','.$rowproduk['id'].')" style="cursor:pointer">
				 </div>
				 </div>
		</div>
	   </div>';
}   
	   
$nkolom++;
if($c==$thumbcolumn){
echo '<div class="clear"></div>';
	$c=0;
			}

$c++;
}
echo '</div><div class="clear"></div>';
?>	