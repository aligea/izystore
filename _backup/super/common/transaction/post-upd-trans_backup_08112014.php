<?php 
$id = $_GET['id'];
$sql = "SELECT * FROM tb_headtrans WHERE id ='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());
$row = $row_headtrans = mysql_fetch_array($qry);

?>
<link rel="stylesheet" href="css/view.css" type="text/css" />
<script type="text/javascript" >
$(document).ready(function() {


if($("#status").attr('value')!="pending"){
	$("#statuskurir").show();
}else{
	$("#statuskurir").hide();
}

$("#status").change(function(){
	if($("#status").attr('value')!="pending"){
		$("#statuskurir").show();
	}else{
		$("#statuskurir").hide();
	}
});

jQuery.validator.addMethod("validateDate", function(strValue, element) 
    {       
        
  var objRegExp = /^\d{1,2}(\-|\/|\.)\d{1,2}\1\d{4}$/
 
  //check to see if in correct format
  if(!objRegExp.test(strValue))
    return false; //doesn't match pattern, bad date
  else{
    var strSeparator = strValue.substring(2,3) 
    var arrayDate = strValue.split(strSeparator); 
    //create a lookup for months not equal to Feb.
    var arrayLookup = { '01' : 31,'03' : 31, 
                        '04' : 30,'05' : 31,
                        '06' : 30,'07' : 31,
                        '08' : 31,'09' : 30,
                        '10' : 31,'11' : 30,'12' : 31}
    var intDay = parseInt(arrayDate[1],10); 

    //check if month value and day value agree
    if(arrayLookup[arrayDate[0]] != null) {
      if(intDay <= arrayLookup[arrayDate[0]] && intDay != 0)
        return true; //found in lookup table, good date
    }
    
    //check for February (bugfix 20050322)
    //bugfix  for parseInt kevin
    //bugfix  biss year  O.Jp Voutat
    var intMonth = parseInt(arrayDate[0],10);
    if (intMonth == 2) { 
       var intYear = parseInt(arrayDate[2]);
       if (intDay > 0 && intDay < 29) {
           return true;
       }
       else if (intDay == 29) {
         if ((intYear % 4 == 0) && (intYear % 100 != 0) || 
             (intYear % 400 == 0)) {
              // year div by 4 and ((not div by 100) or div by 400) ->ok
             return true;
         }   
       }
    }
  }  
  return false; //any other values, bad date
});    

// Jika berhasil divalidasi, Eksekusi
SubmittingForm = function() { 
    // 1. Buat Validasi 
	var id		    	= <?php echo $_GET['id'];?>;
	var nofak	    	= $('#nofak').attr('value');
	var email	    	= $('#email').attr('value');
	var status   	 	= $('#status').attr('value');
	var tracking   	 	= $('#tracking').attr('value');
	var kulirservice   	= $('#kulirservice').attr('value');
	var gambar_shipping	= $('#image').attr('value');
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/updateTrans.php",
				data: "id="+ id+"& nofak="+encodeURIComponent(nofak)+"& email="+encodeURIComponent(email)+"& status="+encodeURIComponent(status)+"& tracking="+encodeURIComponent(tracking)+"& kulirservice="+encodeURIComponent(kulirservice)+"&gambar_shipping=" + gambar_shipping,
				success: function(data){
					//$('form#simpan').hide(function(){$('div.success').fadeIn();});
					jAlert('Data sudah berhasil disimpan', 'Pesan');
					//$(':text, :password, :file', '#simpan').val('');  
					that.busy('hide');
				}
			});
		}
		});
	return false;
}

$("#simpan").validate({
		submitHandler:function(form) {
		SubmittingForm();
		},
        rules: {
            nofak: {
                required: true,
                rangelength: [2, 120]
            },
            email: {
                required: true,
				email: true,
                rangelength: [2, 120]
            },
            
},
        messages: {
            nofak: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            email: {
                required: "Perlu diisi",
                rangelength: "Panjang Nama harus diisi dari 2 - 120 huruf"
            },
            
		}
});
});


function finishAjax(id, response) {
  $('#wait_1').hide();
  $('#'+id).html(unescape(response));
  $('#'+id).fadeIn();
}

function ganti_gambar(gambar){
	$("#thumb").attr("src", gambar);
}
</script>

<div class="dashboard">
<form id="simpan" name="simpan" method="post" action="#">
<input type="hidden" id="id" name="id" value="<?php echo $id; ?>" />
<div class="grid_14 alpha m-left10">
<h3>Update Data Method Transaction</h3><!-- ubah sini -->
</div>

<div class="grid_2">
<p align="right">
<button class="izy_submit south" type="submit" name="submit" title="Simpan / Save" id="izy_submit"></button>
<button class="izy_view south" title="Tampil / View" onclick="window.location='?mod=viewtrans'; return false;"></button><!-- ubah sini -->
</p>
</div>
<div class="clear"></div>
<?php 
    /* NOW WE ARE GOING TO SHOW THE INVOICE */
    $sql_invoice        = "SELECT 
                            A.nofak AS 'nofak', A.atas_nama, A.email, A.tanggal, A.alamat, A.gambar_shipping, 
                            CASE
                            WHEN E.nama IS NULL THEN '-'
                            ELSE E.nama
                            END AS 'bank', 
                            CASE
                            WHEN E.rekening IS NULL THEN '-'
                            ELSE E.rekening
                            END AS 'rekening',
                            A.kota, B.qty, C.name, C.price AS 'hargaSatuan', (C.price * B.qty) AS 'hargaTotal', A.total AS 'totalTransaksi'
                        FROM 
                            ((tb_headtrans A INNER JOIN tb_detailtrans B ON A.nofak = B.nofak)
                            INNER JOIN tb_products C ON B.barang = C.id) INNER JOIN tb_customer D ON A.email = D.email
                            LEFT JOIN tb_bank E ON A.bank = E.id
                        WHERE A.id = " . $_GET["id"];
    $res_invoice_head   = mysql_query($sql_invoice);
    $res_invoice_detail = mysql_query($sql_invoice);
    
    $ds_invoice_head    = mysql_fetch_array($res_invoice_head);
    $no_invoice         = $ds_invoice_head["nofak"];
    $nama               = $ds_invoice_head["atas_nama"];
    $email              = $ds_invoice_head["email"];
    $tanggal            = $ds_invoice_head["tanggal"];
    $alamat             = $ds_invoice_head["alamat"];
    $kota               = $ds_invoice_head["kota"];
    $totalTransaksi     = rupiah($ds_invoice_head["totalTransaksi"]);
    $bank               = $ds_invoice_head["bank"];
    $rekening_bayar     = $ds_invoice_head["rekening"];
    $gambar_shipping    = $ds_invoice_head["gambar_shipping"];
    /****************************************/
?>

<fieldset class="formcss1" style="padding:0;">
<table class="csstable" width="95%" border="1" cellpadding="0" align="center">
<tr>
    <td width="11%" style="padding-left:20px; padding-top:18px;">No. Invoice</td>
    <td width="1%"> : </td>
    <td width="44%"><strong><?php echo($no_invoice); ?></strong></td>
    <td width="44%" rowspan="8">
        <p><label>
            Gambar
            <span name="viewgambar" id="viewgambar" onclick="mcImageManager.open('simpan','image','','',{relative_urls : true}); return false;" style="cursor:pointer; position:relative; top:5px"><img src="images/but_view_img2.gif" width="21" height="20" /></span>
            <input type="hidden" class="text" name="image" id="image" size="50" value="<?php echo($gambar_shipping); ?>" onchange="ganti_gambar(this.value);" />
            <input type="hidden" class="text" name="ori" id="ori" size="50" value="" />
            <script type="text/javascript" src="common/mcimage/js/mcimagemanager.js"></script>
        </label></p>
        <p><span id="frame">
            <img style="border:10px solid #ccc" id="thumb" width="180" height="202" src="<?php if($gambar_shipping == "")echo("images/blank.jpg"); else echo($gambar_shipping); ?>" />
        </span></p>
    </td>
    </tr>

<tr>
    <td style="padding-left:20px;">Atas Nama</td>
    <td> : </td>
    <td><?php echo($nama); ?></td>
    </tr>

<tr>
    <td style="padding-left:20px;">Alamat</td>
    <td> : </td>
    <td><?php echo($alamat); ?></td>
    </tr>

<tr>
    <td style="padding-left:20px;">Kota</td>
    <td> : </td>
    <td><?php echo($kota); ?></td>
    </tr>

<tr>
    <td style="padding-left:20px;">Email</td>
    <td> : </td>
    <td><?php echo $row['email']; ?></td>
    </tr>
<tr>
    <td style="padding-left:20px;">Pembayaran</td>
    <td> : </td>
    <td><?php echo($bank); ?></td>
    </tr>
<tr>
    <td style="padding-left:20px;">Rekening Pembayaran</td>
    <td> : </td>
    <td><?php echo($rekening_bayar); ?></td>
    </tr>

<tr>
    <td width="11%" style="padding-left:20px;">Tanggal</td>
    <td width="1%"> : </td>
    <td width="44%"><?php echo($tanggal); ?></td>
    </tr>

<tr>
    <td style="padding-left:20px;">Status</td>
    <td> : </td>
    <td>
        <select name="status" id="status" class="status">
          <option value="pending" <?php if($row['status']=='pending') { ?> selected="selected" <?php } ?>>Pending</option>
          <option value="prosessing" <?php if($row['status']=='prosessing') { ?> selected="selected" <?php } ?>>Processing</option>
          <option value="prosessing" <?php if($row['status']=='confirm') { ?> selected="selected" <?php } ?>>Confirm</option>
          <option value="done" <?php if($row['status']	=='done') { ?> selected="selected" <?php } ?>>Done</option>
          <option value="rejected" <?php if($row['status']	=='rejected') { ?> selected="selected" <?php } ?>>Dibatalkan</option>
        </select>            
    </td>
    </tr>

<tr id="statuskurir">
    <td style="padding-left:20px;">
        <p>No. Tracking</p>
        <p style="padding-top:10px;">Kurir Service</p>
        <p style="padding-top:20px;">Biaya ongkir</p>
        <p style="padding-top:30px;">Catatan</p>
    </td>    
    <td> 
        <p>: </p>
        <p style="padding-top:10px;">: </p>
        <p style="padding-top:20px;">: </p>
        <p style="padding-top:30px;">: </p>            
    </td>
    <td>
        <p><input name="tracking" type="text" class="text" id="tracking" value="<?php echo $row['tracking']; ?>" placeholder="Kode transaksi dari jasa pengiriman barang" /></p>
        <p><input name="kulirservice" type="text" class="text" id="kulirservice" value="<?php echo $row['kulirservice']; ?>" placeholder="Nama jasa pengiriman barang" /></p>            
        <p><input name="ongkir" type="text" class="text" id="ongkir" value="<?php echo $row['ongkir']; ?>" placeholder="Biaya pengiriman barang" /></p>            
		<p><textarea name="catatan" id="catatan" placeholder="Boleh diisi deskripsi informasi pengiriman barang, seperti satuan berat barang, estimasi pengiriman barang, dll."><?php echo $row_headtrans['catatan']; ?></textarea></p>
    </td>
    </tr>

<tr>
    <td colspan="6" style="padding-bottom:13px;">
    <!-- This way is the detail of the invoice -->
    <table class="csstable csszebra1" border="1">
    <thead class="csstable">
    <tr>
        <th style="padding:10px;">Product</th>
        <th style="padding:10px;">QTY</th>
        <th style="padding:10px;">Price (@)</th>
        <th style="padding:10px;">Total Price</th>
    </tr>
    </thead>
<?php
    while($ds_invoice_detail = mysql_fetch_array($res_invoice_detail)){
        echo("<tr>");	
            echo("<td style='padding:10px;'>" . $ds_invoice_detail["name"] . "</td>");
            echo("<td style='padding:10px;'>" . $ds_invoice_detail["qty"] . "</td>");
            echo("<td style='padding:10px;'>Rp. " . number_format((int)$ds_invoice_detail["hargaSatuan"] . "</td>"));
            echo("<td style='padding:10px;'>Rp. " . number_format((int)$ds_invoice_detail["hargaTotal"] . "</td>"));
        echo("</tr>");
    }
    ?>
    <tfoot>
    <tr>
        <td colspan="3" align="right" style="padding:10px;">
        	Total : <br />
            Ongkos Kirim : <br />
            <strong>Grand Total</strong> : 
        </td>
        <td style="padding:10px;">
        	Rp. <?php echo number_format($row_headtrans['total']); ?> <br />
            Rp. <?php echo number_format($row_headtrans['ongkir']); ?> <br />
            <strong>Rp. <?php echo number_format($row_headtrans['grandtotal']); ?></strong>
		</td>
    </tr>
    </tfoot>
    </table>
    <!-- ************************************* -->    </td>
</tr>
</table>
</fieldset>
</form>

Last Update by : <?php echo $row_headtrans['update_by']; ?> <br />
Last Update on : <?php echo date('D, d-m-Y G:i:s', strtotime($row_headtrans['update_on'])); ?>
</div>
