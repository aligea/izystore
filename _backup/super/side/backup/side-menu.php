    <script type="text/javascript"> 
      $(document).ready(function(){
         $("#accordion").tabs("#accordion div.pane", {tabs: 'h2', effect: 'slide', initialIndex: null});
	  });
	</script>
    
    <!-- accordion -->
<?php
if($_SESSION['session_grupuserAdmin']=="MIS"){
$sqlgmenu="SELECT * FROM tb_gmenu ORDER BY id DESC";
}else{
$sqlgmenu="SELECT * FROM tb_gmenu where status='Y' ORDER BY id DESC";
}
$qrygmenu=mysql_query($sqlgmenu);

?>
   
    <div id="accordion">
	<?php
	$i=1;
    while($rowgmenu=mysql_fetch_array($qrygmenu)){
        $groupmenu = $rowgmenu['groupmenure'];
        $id = $rowgmenu['id'];
		$cekmenu="select B.id as idgroup, B.groupmenu from tb_menu A inner join tb_gmenu B ON A.idgroup=B.id where A.namamodule='".$_GET['mod']."'";
		$qrycekmenu=mysql_query($cekmenu);
		$rowcekmenu=mysql_fetch_array($qrycekmenu);
		if($rowcekmenu['groupmenu']==$rowgmenu['groupmenu']){
			$addcss="style='display:block;'";
		}else{
			$addcss="";
		}
    ?>	    
	 <h2 class="current"><?php echo $rowgmenu['groupmenu']; ?></h2>
	       <div class="pane" <?php echo $addcss; ?>>
               <p style="clear: both;">
                    <ul>
					<?php
                    sideModule($_SESSION['session_grupuserAdmin'], $id);  // Ubah Module Login disini 
                    ?>
                    </ul>
               </p>
           </div>
	
 <?php 
 $i++;
 }?>
  </div>
