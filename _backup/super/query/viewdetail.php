<style type="text/css">
body {
	color: #333;
	padding: 0 0 40px;
}

body, table {
	font-size: 12px;
	font-family:arial;
}


.fancy_insdata h1 {
font-family:arial;
margin:0; padding:0 10px;
font-size:18px;
line-height:32px;
color:#3c3c3c;
background:url(../images/hdg_ins_kategori.png) repeat-x top;
background-color:#c7c7c7;
}

.fancy_insdata div {
border:1px solid #ccc;
padding:10px;
background:#f5f5f5;
}

.fancy_insdata div.wrapper {
border:1px solid #ccc;
}
</style>

<?php
require("../koneksi/koneksi.php");
require("../class/module.php");

//-- ambil data headtrans
$nofak = cegahInject($_GET['nofak']);
$sql = "SELECT * FROM tb_headtrans WHERE  nofak = '$nofak' ";
$qry = mysql_query($sql) or die(mysql_error());
$headtrans = mysql_fetch_array($qry);
mysql_free_result($qry);

//-- ambil data detailtrans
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
?>

<div class="fancy_insdata">

<div class="row">
    <h1>View Transaction</h1>
</div>

<div class="row">
    <table class="table">
        <tr>
            <td>Username/email.</td>
            <td>: <?php echo $headtrans['email']; ?></td>
        </tr>
        <tr>
            <td>Faktur.</td>
            <td>: <?php echo $headtrans['nofak']; ?></td>
        </tr>
        <tr>
            <td>DELIVERY.</td>
            <td>: <?php echo $headtrans['kulirservice']; ?></td>
        </tr>                
        <tr>
            <td>LOCATION.</td>
            <td>: <?php echo $headtrans['kota']; ?></td>
        </tr>
        <tr>
            <td>NAME.</td>
            <td>: <?php echo $headtrans['atas_nama']; ?></td>
        </tr>
        <tr>
            <td>SHIPPING ADDRESS.</td>
            <td>: <?php echo $headtrans['alamat'];?></td>
        </tr>
        <tr>
            <td>POSTAL CODE.</td>
            <td>: <?php echo $headtrans['kodepos']; ?></td>
        </tr>
        <tr>
            <td>TELEPHONE.</td>
            <td>: <?php echo $headtrans['telepon']; ?></td>
        </tr>
    </table>
</div>

<div class="row">
  <table cellpadding="2" cellspacing="2" border="1" class="table table-hover" width="100%">
  <thead>
  	<tr class="">
        <th>PRODUCT.</th>
        <th>QTY.</th>
        <th style="text-align:right;">@PRICE.</th>
        <th>SIZE.</th>
        <th>COLOR.</th>
        <th style="text-align:right">TOTAL PRICE.</th>
    </tr>
  </thead>
  
  <tbody>
<?php  
foreach ($detailtrans as $key => $data) {
    echo "    
	<tr>
    	<td>".$data['product_name']."</td>
        <td>".$data['qty']."</td>
        <td style=\"text-align:right;\">Rp. ".number_format($data['harga'])."</td>
        <td>".$data['info']['size']."</td>
        <td>".$data['info']['color']."</td>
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
</div>

</div>
