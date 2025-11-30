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
    while($rowgmenu=mysql_fetch_array($qrygmenu)){
        $groupmenu = $rowgmenu['groupmenu'];
        $id = $rowgmenu['id'];
    ?>	    
	 <h2 class="current"><?php echo $rowgmenu['groupmenu']; ?></h2>
	       <div class="pane">
               <p style="clear: both;">
                    <ul>
					<?php
                    sideModule($_SESSION['session_grupuserAdmin'], $id);  // Ubah Module Login disini 
                    ?>
                    </ul>
               </p>
           </div>
	
 <?php }?>
  </div>
