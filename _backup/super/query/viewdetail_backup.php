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

$sql="select A.id, A.nofak, B.tanggal,C.name as namabarang, B.email, A.qty, A.barang, C.name, C.price from tb_detailtrans A left join tb_headtrans B ON A.nofak = B.nofak left join tb_products C ON A.barang=C.id where A.nofak='".$_GET['nofak']."'";
$qry=mysql_query($sql);

$sql1="SELECT A.id, A.atas_nama,  B.nama AS nm, A.nofak, B.hp, A.email AS mail, A.tanggal
FROM tb_headtrans A
LEFT JOIN tb_customer B ON A.email = B.email  where A.nofak ='".$_GET['nofak']."'";
$qry1=mysql_query($sql1);
$row1=mysql_fetch_array($qry1);

?>

<div class="fancy_insdata">
<h1>View Transaction</h1>
<div class="wrapper">
<table id="viewdata" width="100%" cellpadding="5" class="m-bottom10">
<tr>
<td><strong>No. Faktur</strong></td>
<td> <strong>:</strong> <?php echo $row1['nofak']; ?>  </td>
<td><strong>Customer</strong> </td>
<td><strong>:</strong> <?php echo $row1['atas_nama']; ?></td>
</tr>
<tr>
<td><strong>Tanggal.</strong> </td>
<td> <strong>:</strong> <?php echo $row1['tanggal']; ?></td>
<td><strong>Email</strong></td>
<td> <strong>:</strong> <?php echo $row1['mail']; ?></td>
</tr>
</table>

<table id="viewdata" width="100%" cellpadding="10" cellspacing="0" border="1" style="border-collapse:collapse;">
<tr class="header" height=20>
<td style="background-color:grey; color:white; height:30px;">Qty</td>
<td style="background-color:grey; color:white; height:30px;">Nama Barang</td>
<td style="background-color:grey; color:white; height:30px;">Harga</td></tr>

<?php
$total=0;
while($row=mysql_fetch_array($qry)){
?>
<tr>
<td height="22"><?php echo $row['qty']; ?></td>
<td height="22"><?php echo $row['namabarang']; ?></td>
<td height="22"><?php echo "Rp. ". rupiah($row['price']); ?></td></tr>
<?php
$total = $total + ($row['qty'] * $row['price']);
}
?>
</table>
<h2>Total : <?php echo "Rp. ". rupiah($total); ?></h2>
</div>
</div>
