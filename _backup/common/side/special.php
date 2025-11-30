<?php
$sqlspecial="SELECT A.id, A.name as judul,A.tanggal,A.images,A.simple,A.price,A.description as keterangan,A.spesial, C.name as kategori FROM tb_products A INNER JOIN tb_products_catproducts B ON A.id=B.product_id inner join tb_catproducts C ON B.category_id=C.id WHERE A.spesial=1 order by A.tanggal DESC LIMIT 0,1";
$qryspecial=mysql_query($sqlspecial) or die(mysql_error());
$jlh = mysql_num_rows($qryspecial);

while($rowspecial=mysql_fetch_array($qryspecial)){

$tahun = pisahstring($rowspecial['tanggal'],"-",0); 
$bulan = pisahstring($rowspecial['tanggal'],"-",1);
$hari  = pisahstring($rowspecial['tanggal'],"-",2);
$namahari= hari($hari,$bulan,$tahun);

$special['id'] = $rowspecial["id"];
$special['simple'] =  $rowspecial["simple"];
$special['judul'] =  $rowspecial["judul"];
$special['tanggal'] =  $rowspecial["tanggal"];
$special['price'] =  $rowspecial["price"];
$special['keterangan'] =  $rowspecial["keterangan"];
$special['special'] =  $rowspecial["spesial"];
$special['namahari'] =  $namahari;
$special['kategori'] =  $rowspecial["kategori"];
$special['images'] =  ganti_kata(array("../"),"",$rowspecial["images"]);
}



?>

