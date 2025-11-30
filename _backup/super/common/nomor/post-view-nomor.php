<style type="text/css" title="currentStyle">
	@import "css/tablegrid/demo_table.css";
</style>

<script type="text/javascript" language="javascript" src="js/tablegrid/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8">
	$(document).ready(function() {

	$("#operator").change(function(){
		if($("#kota").attr("value")!="semua" || $("#operator").attr("value")!="semua" || $("#harga").attr("value")!="semua" || $("#posnomor").attr("value")!="semua" || $("#lokasi").attr("value")!="semua" || $("#pulsa").attr("value")!="semua" ){
			$("#combocari1").val("semua");
			$("#combocari1").attr("disabled",true);
		}else{
			$("#combocari1").attr("value","semua");
			$("#combocari1").attr("disabled",false);
		}
	});

	$("#harga").change(function(){
		if($("#kota").attr("value")!="semua" || $("#operator").attr("value")!="semua" || $("#harga").attr("value")!="semua" || $("#posnomor").attr("value")!="semua" || $("#pulsa").attr("value")!="semua" || $("#lokasi").attr("value")!="semua" ){
			$("#combocari1").val("semua");
			$("#combocari1").attr("disabled",true);
		}else{
			$("#combocari1").attr("value","semua");
			$("#combocari1").attr("disabled",false);
		}
	});

	$("#kota").change(function(){
		if($("#kota").attr("value")!="semua" || $("#operator").attr("value")!="semua" || $("#harga").attr("value")!="semua" || $("#posnomor").attr("value")!="semua" || $("#pulsa").attr("value")!="semua" || $("#lokasi").attr("value")!="semua"  ){
			$("#combocari1").val("semua");
			$("#combocari1").attr("disabled",true);
		}else{
			$("#combocari1").attr("value","semua");
			$("#combocari1").attr("disabled",false);
		}
	});

	$("#posnomor").change(function(){
		if($("#kota").attr("value")!="semua" || $("#operator").attr("value")!="semua" || $("#harga").attr("value")!="semua" || $("#posnomor").attr("value")!="semua" || $("#lokasi").attr("value")!="semua" || $("#pulsa").attr("value")!="semua" ){
			$("#combocari1").val("semua");
			$("#combocari1").attr("disabled",true);
		}else{
			$("#combocari1").attr("value","semua");
			$("#combocari1").attr("disabled",false);
		}
	});

	$("#pulsa").change(function(){
		if($("#kota").attr("value")!="semua" || $("#operator").attr("value")!="semua" || $("#harga").attr("value")!="semua" || $("#posnomor").attr("value")!="semua" || $("#lokasi").attr("value")!="semua" || $("#pulsa").attr("value")!="semua" ){
			$("#combocari1").val("semua");
			$("#combocari1").attr("disabled",true);
		}else{
			$("#combocari1").attr("value","semua");
			$("#combocari1").attr("disabled",false);
		}
	});

	$("#lokasi").change(function(){
		if($("#kota").attr("value")!="semua" || $("#operator").attr("value")!="semua" || $("#harga").attr("value")!="semua" || $("#posnomor").attr("value")!="semua" || $("#lokasi").attr("value")!="semua" || $("#pulsa").attr("value")!="semua" ){
			$("#combocari1").val("semua");
			$("#combocari1").attr("disabled",true);
		}else{
			$("#combocari1").attr("value","semua");
			$("#combocari1").attr("disabled",false);
		}
	});

	$("#combocari1").change(function(){
		if($("#combocari1").attr("value")!=""){
			$("#operator").val("semua");
			$("#harga").val("semua");
			$("#kota").val("semua");
			$("#posnomor").val("semua");
			$("#lokasi").val("semua");
			$("#pulsa").val("semua");
			
			$("#operator").attr("disabled",true);
			$("#kota").attr("disabled",true);
			$("#harga").attr("disabled",true);
			$("#posnomor").attr("disabled",true);
			$("#lokasi").attr("disabled",true);
			$("#pulsa").attr("disabled",true);
		}else{
			$("#operator").attr("disabled",false);
			$("#kota").attr("disabled",false);
			$("#harga").attr("disabled",false);
			$("#posnomor").attr("disabled",false);
			$("#lokasi").attr("disabled",false);
			$("#pulsa").attr("disabled",false);
		}
	});

	$("#reset").click(function(){
			$("#posnomor").val("semua");
			$("#operator").val("semua");
			$("#lokasi").val("semua");
			$("#harga").val("semua");
			$("#kota").val("semua");
			$("#pulsa").val("semua");
			$("#combocari1").val("semua");

			$("#posnomor").attr("disabled",false);
			$("#operator").attr("disabled",false);
			$("#lokasi").attr("disabled",false);
			$("#harga").attr("disabled",false);
			$("#kota").attr("disabled",false);
			$("#pulsa").attr("disabled",false);
			$("#combocari1").attr("disabled",false);
	});

				$('#example2').dataTable( {
					"bProcessing": true,
					"bServerSide": true,
					"sAjaxSource": "server_processing.php",
					"fnServerData": function ( sSource, aoData, fnCallback ) {
						aoData.push( { "name": "combocari1", "value": $("#combocari1").val() },
									 { "name": "harga", "value": $("#harga").val()},
									 { "name": "operator", "value": $("#operator").val()},
									 { "name": "posnomor", "value": $("#posnomor").val()},
									 { "name": "lokasi", "value": $("#lokasi").val()},
									 { "name": "pulsa", "value": $("#pulsa").val()},
									 { "name": "kota", "value": $("#kota").val()} );
						$.ajax( {
							"dataType": 'json', 
							"type": "POST", 
							"url": sSource, 
							"data": aoData, 
							"success": fnCallback
						} );
					}
				} );
							   
	$("#csv").click(function(){
		var combocari1 = $("#combocari1").attr("value");
		var posnomor = $("#posnomor").attr("value");
		var operator = $("#operator").attr("value");
		var lokasi	 = $("#lokasi").attr("value");
		var harga	 = $("#harga").attr("value");
		var kota	 = $("#kota").attr("value");
		var pulsa	 = $("#pulsa").attr("value");
		var sSearch	 = $("input:text").attr("value");

		jConfirm('Export ke File CSV ?', 'Confirmation Dialog', function(r) {
				window.location="query/exportcsv.php?posnomor="+posnomor+"&operator="+operator+"&combocari1="+combocari1+"&lokasi="+lokasi+"&kota="+kota+"&harga="+harga+"&pulsa="+pulsa+"&sSearch="+sSearch;
		});

	});
							   
			} );
</script>


<div class="dashboard">
<h4 style="margin-top:20px; margin-bottom:10px;">Maintenance Nomor cantik</h4><!-- ubah sini -->

<div class="grid_6" style="margin-bottom:20px;">


<table width="100%">
<tr>
    <td style="height:30px;">
        <select name="combocari1" id="combocari1" style="width:200px">
        <option value="">Metode Cari</option>
        <option value="nomor1">Nomor</option>
        <option value="lokasi">Lokasi</option>
        <option value="kartu">Operator</option>
        <option value="harga">harga</option>
        <option value="tgl_beli">Tgl. Beli</option>
        <option value="tgl_expired">Tgl. Aktif</option>
        <option value="pulsa">Pulsa</option>
        <option value="status">Status Stok</option>
        </select>
    </td>
    
    <td  style="height:30px;"><input type="submit" name="reset" id="reset" value="Reset" />
      <input type="submit" name="csv" id="csv" value="Export CSV" /></td>
    </tr>
    
<tr>
  <td><span style="height:30px;">
    <select name="posnomor" id="posnomor" style="width:200px">
      <option value="semua">Pilih Posisi Nomor</option>
      <option value="depan">Depan</option>
      <option value="tengah">Tengah</option>
      <option value="buntut">Buntut</option>
    </select>
  </span></td>
  <td  style="height:30px;"><select name="harga" id="harga" style="width:200px">
    <option value="semua">Pilih Kisaran Harga</option>
    <option value="50-100">50.000 - 100.000</option>
    <option value="100-200">100.000 - 200.000</option>
    <option value="200-300">200.000 - 300.000</option>
    <option value="300-500">300.000 - 500.000</option>
    <option value="500-1000">500.000 - 1.000.000</option>
    <option value="1000-5000">1.000.000 - 5.000.000</option>
    <option value="5000">&gt;&gt; 5.000.000</option>
  </select></td>
  </tr>
<tr>
  <td>
    <select name="operator" style="width:200px" id="operator">
      <option value="semua">Pilih Jenis Operator</option>
      <?php 
		$sqlkartu1="select * from tb_kartu where status ='1' order by urut ASC";
		$qrykartu1=mysql_query($sqlkartu1);
		while($rowkartu1=mysql_fetch_array($qrykartu1)){
        echo '<option value="'.$rowkartu1['kartu'].'">'.$rowkartu1['kartu'].'</option>';
		} 
		?>
      </select>
    </td>
  
  <td  style="height:30px;">
    <select name="kota" style="width:200px" id="kota">
      <option value="semua">Pilih Kota</option>
      <option value="medan">Medan</option>
      <option value="jakarta">Jakarta</option>
      <option value="aceh">Aceh</option>
      <option value="papua">Papua</option>
      </select>
  </td>
  </tr>
<tr>
  <td><span style="height:30px;">
    <select name="lokasi" id="lokasi" style="width:200px">
      <option value="semua">Pilih Lokasi</option>
      <option value="S">Vicitel - Sun plaza</option>
      <option value="J">Vicitel - Jumhana</option>
      </select>
    </span></td>
  <td  style="height:30px;"><select name="pulsa" style="width:200px" id="pulsa">
    <option value="semua">Cari Pulsa</option>
    <option value="<=10"><= 10.000</option>
    <option value="10-20">10.000 - 20.000</option>
    <option value="20-50">20.000 - 50.000</option>
    <option value="50-100">50.000 - 100.000</option>
    <option value=">=100">>= 100.000</option>
    </select></td>
</tr>
</table>


</div>
<div class="clear"></div>
	
<table cellpadding="0" cellspacing="0" border="0" class="display" id="example2" style="margin-top:20px;">
	<thead>
		<tr>
            <th align="left" style="width:15%">Nomor</th>
            <th align="left" style="width:10%">Lokasi</th>
            <th align="left" style="width:10%">Operator</th>
            <th align="left" style="width:10%">Harga</th>
            <th align="left" style="width:10%">Tgl.Expired</th>
            <th align="left" style="width:10%">Pulsa</th>
            <th align="left" style="width:10%">+ Pulsa</th>
            <th align="left" style="width:5%">Status</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td colspan="9" class="dataTables_empty">Loading data from server</td>
		</tr>
	</tbody>
</table>
</div>

