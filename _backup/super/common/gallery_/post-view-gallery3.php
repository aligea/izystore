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

var p="gallery";
	function hapus(id){
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){
		var goUrl= "query/delData.php?p="+p+"&id="+id;
		window.location = goUrl;}
		});
	}
</script>


<div class="dashboard">
<div class="grid_15">
<h2>Maintenance Data Gallery</h2>
</div>
<script type="text/javascript">
function toggle(id){
	if($("#tree" + id).children().length == 1){
		//$("#tree" + id).append("<ul><li>satu</li><li>satu</li><li>satu</li></ul>");
		$.ajax({
			type	: "POST",
			url		: "query/expandingCatGallery.php",
			dataType: "json",
			data	: "id=" + id,
			success	: function(r){
				$("#tree" + id).append(r.child);
				$("#imageCont").html(r.image);
				alert(r.image);
			}
		});
	}
	else{
		$("#tree" + id + " ul").slideToggle();
	}
}
</script>
<div class="grid_1">
<p align="right"><button class="izy_add east" title="Add / Tambah" onclick="window.location = '?mod=insgallery'"></button></p>
</div>
<div class="clear"></div>
<table width="100%" border="1" style="border-collapse:collapse; border:solid 0px black;">
	<tr>
    	<!-- catgallery -->
    	<td valign="top" width="30%" style="border:green solid 1px; margin:0; padding:0;">
        	<?php
				$sql_cat	= "SELECT * FROM tb_catgallery WHERE parent_id = 0";
				$res_cat	= mysql_query($sql_cat);
				echo("<ul>");
				while($ds_cat	= mysql_fetch_array($res_cat)){
					echo("<li id='tree" . $ds_cat["id"] . "'><a href='javascript:toggle(" . $ds_cat["id"] . ")'>" . $ds_cat["name"] . "</a></li>");
				}
				echo("</ul>");
			?>
        </td>
        <!---------------->
        
        <!-- gallery -->
        <td id="imageCont" style="border:solid 1px;">
        	<table cellspacing='0' cellpadding='0' style='border: solid 1px;'>
                <tr valign="top">
                    <td style='border:blue solid 1px; padding: 3px;'>
                        <img src='../images/products/gallery/wedding-ceremony.jpg' width="150px">
                    </td>
                    <td style='border: solid 1px; padding: 3px;'>
                        <img src='../images/products/gallery/jane-birthday-party.jpg' width="150px">
                    </td>
                    <td style='border:blue solid 1px; padding: 3px;'>
                        <img src='../images/products/gallery/wedding-ceremony.jpg' width="150px">
                    </td>
                    <td style='border: solid 1px; padding: 3px;'>
                        <img src='../images/products/gallery/jane-birthday-party.jpg' width="150px">
                    </td>
                </tr>
                <tr valign="top">
                    <td style='border:blue solid 1px; padding: 3px;'>
                        <img src='../images/products/gallery/wedding-ceremony.jpg' width="150px">
                    </td>
                    <td style='border: solid 1px; padding: 3px;'>
                        <img src='../images/products/gallery/jane-birthday-party.jpg' width="150px">
                    </td>
                    <td style='border:blue solid 1px; padding: 3px;'>
                        <img src='../images/products/gallery/wedding-ceremony.jpg' width="150px">
                    </td>
                    <td style='border: solid 1px; padding: 3px;'>
                        <img src='../images/products/gallery/jane-birthday-party.jpg' width="150px">
                    </td>
                </tr>
            </table>
        </td>
        <!------------->
	</tr>
</table>
</div>
<div class="clear"></div>
