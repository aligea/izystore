<script type="text/javascript" src="common/laporan/js/jquery-1.10.2.min.js"></script>

<!-- bootstrap -->
<script type="text/javascript" src="common/laporan/bootstrap/js/bootstrap.min.js"></script>
<link rel="stylesheet" type="text/css" href="common/laporan/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="common/laporan/bootstrap/css/dark.css">

<!-- jquery UI -->
<script type="text/javascript" src="common/laporan/js/jquery-ui-1.10.4.custom/js/jquery-ui-1.10.4.custom.min.js"></script>
<link rel="stylesheet" href="common/laporan/js/jquery-ui-1.10.4.custom/css/ui-lightness/jquery-ui-1.10.4.custom.min.css" />

<div class="dashboard container">
  <div class="row-fluid">
    <h3 class="page-header"> Laporan Penjualan Barang<img id="izyloader" title="Please wait..." alt="Please wait..." src="images/loader4.gif" style="display:none;"> </h3>
  </div>
       
<form name="formdata" id="formdata"  method="post" action="#" class="form" onsubmit="izydata(0)">

  <div class="row-fluid form-inline">
  	<div class="span3">
    	<select name="status" id="status">
        	<option value="">--Pilih status transaksi--</option>
            <option value="pending">Pending</option>
            <option value="prosessing">Processing</option>
            <option value="confirm">Confirm</option>
            <option value="done">Done</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>
    <div class="span9" align="right">
      <input type="text" name="dari_tanggal" id="dari_tanggal" class="validate[required] datepicker tanggal" placeholder="Dari tanggal (dd-mm-yyyy)" />
      <input type="text" name="sampai_tanggal" id="sampai_tanggal" class="validate[required] datepicker tanggal" placeholder="Sampai tanggal (dd-mm-yyyy)" />
      <a class="btn btn-primary" title="Search" onclick="izydata(1); return false">Go!</a>
      <a class="btn tombolreset" title="Refresh" onclick="$('#pilihfilter').val(''); $('#cari').val(''); izydata(1); return false" > <i class="icon icon-refresh"></i></a>
      <!--<a class="btn" href="#" title="Print this"><i class="icon icon-print"></i></a>-->
    </div>
  </div>

<div class="row-fluid">
  <table id="tabeldata" class="table table-striped table-bordered table-hover">
    <thead>
      <tr>
      	<th width="1%">No.</th>
        <th>Tgl.</th>
        <th>Faktur</th>
        <th>Nama Produk</th>
        <th>Warna</th>
        <th>Ukuran</th>
        <th>@Harga</th>        
        <th>Qty</th>
        <th>Total</th>
      </tr>
    </thead>
    
    <tbody id="databody">
    <!--
    	<tr>
        	<td>1</td>
            <td>01-10-2014</td>
            <td>FKT-001</td>
            <td>MD-481</td>
            <td>Rp. 17.000,-</td>
            <td>2</td>
            <td>Rp. 34.000,-</td>
        </tr>
    	<tr>
        	<td>2</td>
            <td>02-10-2014</td>
            <td>FKT-001</td>
            <td>SQ-Z5W</td>
            <td>Rp. 17.000,-</td>
            <td>1</td>
            <td>Rp. 17.000,-</td>
        </tr>
    -->
    </tbody>
  
  	<tfoot>
    	<tr>
        	<td colspan="7">Total</td>
            <td id="total_qty" style="text-align:right;">0</td>
            <td id="grandtotal" style="text-align:right;">0</td>
        </tr>
    </tfoot>
  </table>
</div>


 
 
 </form> 
</div>

<div class="clear"></div>

<div id="popup" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
        <h3 id="judulpopup">Modal header</h3>
    </div>
    
    <div class="modal-body" id="isipopup">
        <p>One fine body…</p>
    </div>
</div>

<script>
$(document).ready(function(){
	$('.tanggal').datepicker({dateFormat : 'dd-mm-yy'});
});

	function izydata(id) {
		var myData = $('#formdata').serialize();
		$("#izyloader").fadeIn("fast");
		$.ajax({
			type : "POST",
			url : "common/laporan/json-lappenjualan.php",
			data : myData,
			datatype : "json",
			success : function(r) {
				$("#izyloader").fadeOut("fast");
				
				var json = jQuery.parseJSON(r);
				// Heading
				td = "";
				var tr1 = "<tr>";
				$.each(json.datahead, function(k, item) {
					td = td + "<th>" + item + "&nbsp;</th>";
				});
				var tr2 = "</tr>";

				if (id == 0) {
					//$("#tabeldata thead").append(tr1 + td + tr2);
				}
				
				// Data
				$("#tabeldata tbody").html("");
				no = 1;
				$.each(json.databody, function(m, item) {
					var tr1 = "<tr id='baris_" + item.id_produk + "'>";
					var tr2 = '</tr>';
					var field = "";
					
					field += '<td>'+no+'.</td>';	
					field += '<td>'+item.tanggal+'</td>';
					field += '<td>'+item.nofak+'</td>';
					field += '<td>'+item.nama_produk+'</td>';
					field += '<td>'+item.warna+'</td>';
					field += '<td>'+item.ukuran+'</td>';
					field += '<td style="text-align:right;">'+item.price+'</td>';
					field += '<td style="text-align:right;">'+item.qty+'</td>';
					field += '<td style="text-align:right;">'+item.total+'</td>';					
					$("#tabeldata tbody").append(tr1 + field + tr2);
					no++;
				});
				
				$('#grandtotal').html(json.datasetting.grandtotal);
				$('#total_qty').html(json.datasetting.total_qty);

				

			}
		});
		
		return false;
	}
</script>
