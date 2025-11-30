<script type="text/javascript">
var p="products";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delData.php?p="+p+"&id="+id;
		window.location = goUrl;}
		});
	}
  $(function() {
    $('.coba').tipsy({gravity: 'n'});
  });
</script>
<h3 class="dashboard-heading">Maintenance Manage Products</h3>
<?php
if($_GET['path']=="")
{ $path=0; }else{
  $path=$_GET['path'];
}
/*------ step 1 */
$Paging = new PagedResults();
$Paging->ResultsPerPage = 10;
$Paging->LinksPerPage = 12;
$Paging->PageVarName = "page";
$url_tambahan="mod=viewproducts&amp;path=".$_GET['path'];
if($_GET['page'] > 1){
  $endoffset = ($_GET['page'] - 1) * $Paging->ResultsPerPage;
}
/*------ end step 1 */

if($_GET['do']=="del" OR $nrec > 0){
//=====================================  Jika record kosong pada saat filter kategori didalamnya maka kosong nilainya
	
	$cekcat="SELECT * FROM tb_categories WHERE parent_id='".$_GET['id']."'";
	$ncekcat=mysql_num_rows(mysql_query($cekcat));

	if($ncekcat>0 OR $nrec<>0){
	  echo "Masih ada subcategories didalamnya";
	}else{
	
	  $cekpro="SELECT * FROM tb_products A inner join tb_products_categories B on A.id = B.product_id WHERE B.category_id ='".$_GET['id']."'";
	  $ncekpro=mysql_num_rows(mysql_query($cekpro));
	  if($ncekpro>0){
	  echo "Masih ada product didalamnya";
	  }else{
		  $csql="DELETE FROM tb_categories WHERE id='".$_GET['id']."'";
		  mysql_query($csql);
	?>
			<div class="notification error png_bg">
				<a href="#" class="close"><img src="resources/images/icons/cross_grey_small.png" title="Close this notification" alt="close" /></a>
				<div>
					Data sudah berhasil dihapus.
				</div>
			</div>
	 <?php
	 }
	}
} elseif ($_GET['do']=="delp"){
		  $csql="DELETE FROM tb_products WHERE id='".$_GET['id']."'";
		  mysql_query($csql);
		  $csql="DELETE FROM tb_products_categories WHERE product_id='".$_GET['id']."'";
		  mysql_query($csql);
	 ?>
			<div class="notification error png_bg">
				<a href="#" class="close"><img src="resources/images/icons/cross_grey_small.png" title="Close this notification" alt="close" /></a>
				<div>
					Data sudah berhasil dihapus.
				</div>
			</div>
  	 <?php
}

	$sql="SELECT * FROM tb_categories WHERE parent_id='".$path."'";
	$result=mysql_query($sql);
	$nrec=mysql_num_rows($result);


//===================================================== category sudahg kosong, maka dimunculkan data product
if($nrec == 0) {
$query_rcat = "SELECT * FROM tb_products A inner join tb_products_categories B ON A.id = B.product_id WHERE B.category_id='".$path."'";
$query_limit_rcat = sprintf("%s LIMIT %d, %d", $query_rcat,  $endoffset, $Paging->ResultsPerPage);
$rcat = mysql_query($query_limit_rcat) or die(mysql_error());
$nbaris=mysql_num_rows($rcat);

}else{
$query_rcat = "SELECT * FROM tb_categories WHERE parent_id='".$path."'";
$query_limit_rcat = sprintf("%s LIMIT %d, %d", $query_rcat,  $endoffset, $Paging->ResultsPerPage);
$rcat = mysql_query($query_limit_rcat) or die(mysql_error());
$nbaris=mysql_num_rows($rcat);
}

// ====================================================


/*---- step 2 */
   $Paging->TotalResults = mysql_num_rows(mysql_query($query_rcat));
/*---- end step 2 */
   /* If you want to change options, do so like this INSTEAD of changing them directly in the class! */

   /* Get our array of valuable paging information! */
   $InfoArray = $Paging->InfoArray();



  $sqlcat="SELECT * FROM tb_categories WHERE id='".$_GET['path']."'";
  $qrycat=mysql_query($sqlcat);
  $namacat=mysql_fetch_assoc($qrycat);
  $sqlbread="select 
       node.name as node_name 
     , up1.name as up1_name 
     , up2.name as up2_name 
     , up3.name as up3_name 
     , node.id as node_id 
     , up1.id as up1_id 
     , up2.id as up2_id 
     , up3.id as up3_id 
  from tb_categories as node
left outer 
  join tb_categories as up1 
    on up1.id = node.parent_id  
left outer 
  join tb_categories as up2
    on up2.id = up1.parent_id  
left outer 
  join tb_categories as up3
    on up3.id = up2.parent_id
WHERE node.id='".$_GET['path']."'
order
    by node_name";
   $qrybread=mysql_query($sqlbread);
   $row_bread=mysql_fetch_assoc($qrybread);
   
?>
       
	  <p style="padding-top:0px; padding-bottom:10px;"></p> 
	  <?php echo "<a href='?mod=viewproducts&amp;path=0'>".Parent."</a>"; ?>
       
	  <?php if($_GET['path']<>$row_bread['up3_id']){ 
	  			echo "&raquo;<a href='?mod=viewproducts&amp;path=".$row_bread['up3_id']."'>".$row_bread['up3_name']."</a>"; }else{ 
				echo "&raquo;". $row_bread['up3_name']; } ?> 

			  
	  <?php if($row_bread['up3_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['up2_id']){ 
	  			echo "<a href='?mod=viewproducts&amp;path=".$row_bread['up2_id']."'>".$row_bread['up2_name']."</a>"; }else{ 
				echo $row_bread['up2_name']; } ?> 

	  <?php if($row_bread['up2_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['up1_id']){ 
	  			echo "<a href='?mod=viewproducts&amp;path=".$row_bread['up1_id']."'>".$row_bread['up1_name']."</a>"; }else{ 
				echo $row_bread['up1_name']; } ?> 

	  <?php if($row_bread['up1_name']!=""){ echo "&raquo;"; } ?>

	  <?php if($_GET['path']<>$row_bread['node_id']){ 
	  			echo "<a href='?mod=viewproducts&amp;path=".$row_bread['node_id']."'>".$row_bread['unode_name']."</a>"; }else{ 
				echo $row_bread['node_name']; } ?> 

      <ul style="background-color:none; list-style:none; padding-left:0; margin-left:0; margin-bottom:5px;">            
      <?php
	  $silang=0;
	  while ($row_rcat = mysql_fetch_assoc($rcat)){ ?>

      <?php 
	  if($nrec>0){ 
	  $cclass="display:block; float:left; width:70%";	  
	  }else{
	  $cclass="display:block; float:left; width:70%";	  
	  }
	  
	  if($silang==0){
	  $cbg="background-color:#f5f5f5;";
  	  $silang = 1;
	  }else{
	  $cbg="background-color:#ffffff;";
  	  $silang = 0;
	  }
	  
	  ?>
      <li style="float:none; line-height:25px;<?php echo $cbg; ?>">
      <span style=" <?php echo $cclass; ?>">
      
      <?php  	
	  if($nrec>0){ ?>
      <a class="act" href="?mod=viewproducts&amp;path=<?php echo $row_rcat['id']; ?>">
      <img src="images/folder01.png" style="padding:2px 10px 0px 5px;" /> </a>
	  <?php } ?>
      <?php echo $row_rcat['name']; ?>
      </span>
      <span style="padding-right:20px">
	  <?php if($nrec==0) {?>
        <a href="?mod=moveproducts&amp;id=<?php echo $row_rcat['id']; ?>&amp;path=<?php echo $path; ?>" class="act">Move</a>
        <?php }else{ ?>
        <a href="?mod=movecatproducts&amp;id=<?php echo $row_rcat['id']; ?>&amp;path=<?php echo $path; ?>" class="act">Move</a>
        <?php } ?>
      </span>
	  

      <span style="padding-right:20px">
	  <?php if($nrec==0) {?>
      <a href="?mod=updproducts&amp;id=<?php echo $row_rcat['id']; ?>&amp;path=<?php echo $path; ?>" class="act">Edit</a>
	  <?php }else{ ?>
      <a href="?mod=updcatproducts&amp;id=<?php echo $row_rcat['id']; ?>&amp;path=<?php echo $path; ?>" class="act">Edit</a>
      <?php } ?>
	  </span>
      
      
      <span style="padding-right:20px">
	  <?php if($nrec==0){ ?>
      <a href="?mod=viewproducts&amp;do=delp&amp;id=<?php echo $row_rcat['id']; ?>&amp;path=<?php echo $path; ?>" class="act">Delete</a>
	  <?php }else{ ?>
      <a href="?mod=viewproducts&amp;do=del&amp;id=<?php echo $row_rcat['id']; ?>&amp;path=<?php echo $path; ?>" class="act">Delete</a>
	  <?php } ?>
	  </span>
      
      </li>
      <?php } ?>

  </ul>

<fieldset>
<div class="addnew">
<a class=isi href="javascript:history.back();"><img class="noborder" src="images/button_back.gif" width="65" height="22" /></a>  
  <?php if($nrec == 0 AND $nbaris==0 ){  // jika data yang dimunculkan ada data produk ?> 
  <a href="?mod=inscatproducts&amp;path=<?php echo $path; ?>"><img src="images/button_new_category.gif" width="105" height="22" class="noborder" /></a>
  <a href="?mod=insproducts&amp;path=<?php echo $path; ?>"><img src="images/button_new_product.gif" width="100" height="22" class="diskotak" /></a>      
  <?php }elseif($nbaris>0 AND $nrec>0){ ?>
  <a href="?mod=inscatproducts&amp;path=<?php echo $path; ?>"><img src="images/button_new_category.gif" width="105" height="22" class="noborder" /></a>
  <?php  
  }elseif($nbaris>0 AND $nrec==0){ ?>
  <a href="?mod=insproducts&amp;path=<?php echo $path; ?>"><img src="images/button_new_product.gif" width="100" height="22" class="diskotak" /></a>      
  <?php  
  }
  ?>

</div>
</fieldset>

<div class="pagination">
  <?php
  /* Print our first link */
   if($InfoArray["CURRENT_PAGE"]!= 1) {
      echo "<a href='?page=1&amp;".$url_tambahan."'  title='First Page'>&laquo; First</a> ";
   } else {
   }
   /* Print out our prev link */
   if($InfoArray["PREV_PAGE"]) {
      echo "<a href='?page=" . $InfoArray["PREV_PAGE"]."&amp;" .$url_tambahan ."' title='Previous Page'>&laquo; Previous</a>";
   } else {
   }

   /* Example of how to print our number links! */
   for($i=0; $i<count($InfoArray["PAGE_NUMBERS"]); $i++) {
      if($InfoArray["CURRENT_PAGE"] == $InfoArray["PAGE_NUMBERS"][$i]) {
         echo "<a class='number current'>".$InfoArray["PAGE_NUMBERS"][$i] . "</a>";
      } else {
         echo "<a class='number' href='?page=" . $InfoArray["PAGE_NUMBERS"][$i] ."&amp;" .$url_tambahan ."'>" . $InfoArray["PAGE_NUMBERS"][$i] . "</a>";
      }
   }
   /* Print out our next link */
   if($InfoArray["NEXT_PAGE"]) {
      echo " <a href='?page=" . $InfoArray["NEXT_PAGE"] ."&amp;" .$url_tambahan ."' title='Next Page'>Next &raquo;</a>";
   } else {
   }
   /* Print our last link */
   if($InfoArray["CURRENT_PAGE"]!= $InfoArray["TOTAL_PAGES"] AND $InfoArray['TOTAL_PAGES']<>"") {
      echo " <a href='"."?page=" . $InfoArray["TOTAL_PAGES"]."&amp;" .$url_tambahan ."'  title='Last Page'>"."Last &raquo;"."</a>";
   } else {
      echo "";
   }
  ?>
</div>
  
  
