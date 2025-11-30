<style type="text/css" title="currentStyle">
	@import "css/tablegrid/demo_table.css";
</style>

<script type="text/javascript" language="javascript" src="js/tablegrid/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8">
	$(document).ready(function() {

				$('#example2').dataTable( {
					"bProcessing": true,
					"bServerSide": true,
					"sAjaxSource": "server_penjualan.php",
					"fnServerData": function ( sSource, aoData, fnCallback ) {
						aoData.push( );
						$.ajax( {
							"dataType": 'json', 
							"type": "POST", 
							"url": sSource, 
							"data": aoData, 
							"success": fnCallback
						} );
					}
				} );
							   
			} );
</script>


<div class="dashboard">
<div class="dashboard">
<h4 style="margin-top:20px; margin-bottom:10px;">Update Data Penjualan Nomor Cantik</h4><!-- ubah sini -->
</div>

<div class="grid_6" style="margin-bottom:20px;"> </div>
<div class="clear"></div>

<div class="clear"></div>

	
<div class="dashboard">
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example2" style="margin-top:20px;">
	<thead>
		<tr>
            <th align="left" style="width:15%">Nomor</th>
            <th align="left" style="width:20%">Lokasi</th>
            <th align="left" style="width:30%">Operator</th>
            <th align="left" style="width:15%">Harga</th>
            <th align="left" style="width:20%">Tgl.Jual</th>
            <th align="left" style="width:20%">Tgl.Aktif</th>
            <th align="left" style="width:20%">Pulsa</th>
            <th align="left" style="width:20%">Status</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td colspan="9" class="dataTables_empty">Loading data from server</td>
		</tr>
	</tbody>
</table>
</div>

<div class="dashboard">

</div>

</div>