<?php 
//-- ambil data headtrans
$id = $_GET['id'];
$sql = "SELECT * FROM tb_headtrans WHERE id ='".$id."'";
$qry = mysql_query($sql) or die(mysql_error());
$row = $row_headtrans = $headtrans =  mysql_fetch_array($qry);

//-- ambil data detailtrans
$nofak = $row_headtrans['nofak'];
$sql = "SELECT A.*, B.name as product_name, B.images 
FROM tb_detailtrans A INNER JOIN tb_products B ON A.barang = B.id
WHERE A.nofak = '$nofak'
ORDER BY B.name ASC
";
$qry = mysql_query($sql) or die(mysql_error());
$detailtrans = array();
$i=0;
while ($row_detailtrans = mysql_fetch_array($qry)) {
	$detailtrans[$i]['id'] = $row_detailtrans['id'];
	$detailtrans[$i]['product_name'] = $row_detailtrans['product_name'];
	$detailtrans[$i]['harga'] = $row_detailtrans['harga'];
	$detailtrans[$i]['qty'] = $row_detailtrans['qty'];
	$detailtrans[$i]['info'] = json_decode($row_detailtrans['info'], true);
	$detailtrans[$i]['images'] = str_replace("../", "", $row_detailtrans['images']);
	$i++;
}


//-- ambil data tb_consfirm
$inv_no = $row_headtrans['nofak'];
$sql = "SELECT * FROM tb_confirm WHERE inv_no = '$inv_no' ORDER BY id DESC LIMIT 1";
$qry = mysql_query($sql) or die(mysql_error());
$count_confirm = mysql_num_rows($qry);
$row_confirm = mysql_fetch_array($qry);
mysql_free_result($qry);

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
		jConfirm('Anda yakin sudan benar?', 'Confirmation Dialog', function(r) {
		if(r){			
			var that = $("#izy_submit").busy(); 
			$.ajax({
				type: "POST",
				url: "query/updateTrans.php",
				data: $('#simpan').serialize(),
				success: function(data){
					var result = $.trim(data);
					if(result == 'berhasil'){
						jAlert('Data sudah berhasil disimpan', 'Pesan');
						that.busy('hide');
						window.location.reload();
					}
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
<input type="hidden" id="total" name="total" value="<?php echo $row_headtrans['total']; ?>" />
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
          <option value="confirm" <?php if($row['status']=='confirm') { ?> selected="selected" <?php } ?>>Confirm</option>
          <option value="done" <?php if($row['status']	=='done') { ?> selected="selected" <?php } ?>>Done</option>
          <option value="rejected" <?php if($row['status']	=='rejected') { ?> selected="selected" <?php } ?>>Rejected</option>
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
  
  <table cellpadding="2" cellspacing="2" border="1" class="table table-hover" width="100%" style="border:1px solid;">
  <thead>
  	<tr class="">
        <th style="text-align:left;">PRODUCT.</th>
        <th style="text-align:right;">QTY.</th>
        <th style="text-align:right;">@PRICE.</th>
        <th style="text-align:left;">SIZE.</th>
        <th style="text-align:left;">COLOR.</th>
        <th style="text-align:right">TOTAL PRICE.</th>
    </tr>
  </thead>
  
  <tbody>
<?php  
foreach ($detailtrans as $key => $data) {
    echo "    
	<tr>
    	<td style=\"text-align:left;\">".$data['product_name']."</td>
        <td style=\"text-align:right;\">".$data['qty']."</td>
        <td style=\"text-align:right;\">Rp. ".number_format($data['harga'])."</td>
        <td style=\"text-align:left;\">".$data['info']['size']."</td>
        <td style=\"text-align:left;\">".$data['info']['color']."</td>
        <td style=\"text-align:right;\">Rp. ".number_format($data['harga'] * $data['qty'])."</td>
    </tr>
    ";    
}
?>
  </tbody>
  
  <tfoot>
  	<tr>
    	<td colspan="5">Subtotal.</td>
        <td style="text-align:right;">Rp. <?php echo number_format($headtrans['total']); ?></td>
    </tr>
  	<tr>
    	<td colspan="5">Total Shipping Fee. (<?php echo $headtrans['totalberat']; ?> Kg)</td>
        <td style="text-align:right;">Rp. <?php echo number_format($headtrans['ongkir']); ?></td>
    </tr>
  	<tr>
    	<td colspan="5">Grandtotal.</td>
        <td style="text-align:right;">Rp. <?php echo number_format($headtrans['grandtotal']); ?></td>
    </tr>
  </tfoot>

  </table>
    
    
    <!-- ************************************* -->    </td>
</tr>
</table>

<table class="csstable" width="95%" border="1" cellpadding="0" align="center">
	<tr>
    	<td>
        	<h3>Data Pembayaran</h3>
            <table>
            	<tr>
                	<td>Tgl.Bayar/transfer</td>
                    <td>: <?php echo $row_confirm['tanggal']; ?></td>
                </tr>
            	<tr>
                	<td>Nama Bank</td>
                    <td>: <?php echo $row_confirm['bank']; ?></td>
                </tr>
            	<tr>
                	<td>No.Rekening</td>
                    <td>: <?php echo $row_confirm['no_rekening']; ?></td>
                </tr>
            	<tr>
                	<td>Pemilik Rekening</td>
                    <td>: <?php echo $row_confirm['name']; ?></td>
                </tr>
                <tr>
                	<td>Jumlah bayar/transfer</td>
                    <td>: Rp. <?php echo number_format($row_confirm['total']); ?></td>
                </tr>
                <tr>
                	<td>Keterangan</td>
                    <td>: <?php echo $row_confirm['keterangan']; ?></td>
                </tr>
            </table>
        </td>
        <td>
        	<h3>Data Kedatangan Barang</h3>
            <table>
            	<tr>
                	<td>Sudah sampai ke customer ?</td>
                    <td>: <input type="checkbox" name="is_delivered" id="is_delivered" value="1" <?php if($row_headtrans['is_delivered']) echo 'checked="checked"';?> /><label for="is_delivered">Sudah</label></td>
                </tr>
            	<tr>
                	<td>Tanggal</td>
                    <td>: <input type="text" class=" datepicker" name="delivered_date" id="delivered_date" placeholder="Format : yyyy-mm-dd" value="<?php if($row_headtrans['is_delivered']) echo $row_headtrans['delivered_date'];?>" /></td>
                </tr>
                <tr>
                	<td>&nbsp;</td>
                	<td><button type="submit">Simpan</button></td>
                </tr>
            </table>        
        </td>
    </tr>
</table>
Last Update by : <?php echo $row_headtrans['update_by']; ?> <br />
Last Update on : <?php echo date('D, d-m-Y G:i:s', strtotime($row_headtrans['update_on'])); ?>
</fieldset>
</form>
</div>
