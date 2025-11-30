<script type="text/javascript">
$(function() {
        $('.gallery a').lightBox();
});

function hovertr(id){
		var idhover = id;
		$('#'+idhover).css('background-color','#fffb9b');
	}//fuction hover row

function outtr(id){
		var idhover = id;
		$('tr#'+idhover+':even').css('background-color','');
	}//fuction hover row

var p="banner";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delData.php?p="+p+"&id="+id;
		window.location = goUrl;}
		});
	}
	
	$(document).ready(function(){
		$("#chkTotal").click(function(){
			$(".chkProduct").each(function(){
				$(this).attr("checked", $("#chkTotal").attr("checked"));
			});
			//alert($(this).attr('checked'));
		});
	});
	
	function doBackUp(){
		jConfirm("Anda yakin ingin backup?", "Backup data", function(r){
			if(r){
				var array_table = new Array();
				var ctr_array = 0;
				$(".chkProduct").each(function(){
					if($(this).attr("checked")){
						array_table[ctr_array] = $(this).val();
						ctr_array++;
					}
				});
				
				$(".chkProduct").each(function(){
					if($(this).attr("checked")){
						//alert("Dibackup : " + $(this).val());
						$.ajax({
							type	: "POST",
							data	: "table=" + $(this).val(),
							url		: "query/doBackUp.php",
							success	: function(r){
								//alert(r);
							}
						});
					}
				}); // end $(".chkProduct").each
				
				var nama_files = "";
				for(var i=0; i<array_table.length; i++){
					//alert(array_table[i]);
					if(i == 0)
						nama_files += array_table[i];
					else
						nama_files += ";" + array_table[i];
				}
				
				$.ajax({
					type	: "POST",
					data	: "files=" + nama_files,
					url		: "query/archievingBackUp.php",
					success	: function(r){
						jAlert("Back up selesai");
						document.location.href = r;
					}
				})
			} // end if
		}); // end jConfirm
	}
	
	function doBackUp2(){
		jConfirm("Anda yakin ingin backup data", "Backup Data", function(r){
			if(r){
				// 1. get the tables which gonna be back up
				var array_table = new Array();
				var ctr_array = 0;
				$(".chkProduct").each(function(){
					if($(this).attr("checked")){
						array_table[ctr_array] = $(this).val();
						ctr_array++;
					}
				});
				// end 1. ------------------------------------
				
				// 2. create the string send with ';' separator
				var strToSend = "";
				for(var i=0; i<array_table.length; i++){
					if(i == 0)
						strToSend += array_table[i];
					else
						strToSend += ";" + array_table[i];
				}
				// end 2. -----------------------------------------------
				
				// 3. send the string send to the backend php via ajax post
				$.ajax({
					type	: "POST",
					url		: "query/doBackUp.php",
					data	: "strToSend=" + strToSend,
					success	: function(r){
						//alert(r);
						document.location.href = r;
					}
				});
				// end 3. -------------------------------------------------
			} // END : if
		}); // END : jConfirm
	}
</script>

<div class="dashboard">
<div class="grid_15">
<h3>Maintenance Data Backup</h3>
</div>

<div class="grid_1">
<p class="m-right10" align="right">
<!--<button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=insbanner'"></button>-->
<button class="izy_backup south" title="Backup data terpilih" id="<?php echo $baris['id']; ?>" onclick="doBackUp2();"></button>
</p>
</div>
<div class="clear"></div>

<table id="viewdata"> <!-- 2. Sesuaikan jumlah <col> dengan Kolom TD -->
	<tr class="header" height=20>
		<td><input type="checkbox" id="chkTotal" />&nbsp;NAMA TABEL</td>
		<td></td>
	</tr>
    
 <?php 
$sql = "SHOW TABLES";
$qry = mysql_query($sql);
$id = 1;
while($row=mysql_fetch_array($qry)){
?>
<tr height="20" id="<?php echo "$id";?>" onmouseover="hovertr(this.id)" onmouseout="outtr(this.id)">
<td>
<input type="checkbox" id="<?php echo("chk" . $id); ?>" class="chkProduct" value="<?php echo($row[0]); ?>" /> <?php echo($row[0]); ?>
</td> 
<td>
<div class="but_datalist">
    <button class="izy_backup south" title="Backup / Backup" id="<?php echo $baris['id']; ?>" onclick='document.location.href="query/proses1.php";'></button>
</div>
<div class="clear"></div>
</td>
</tr>
<?php 
$id++;
} ?>
</table>
</div>
<div class="clear"></div>
