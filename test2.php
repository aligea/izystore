<?php
session_start();

require 'config.php';
require 'libraries/class/izyredbean.php';
require 'libraries/class/classimage.php';

$product = izy::load('tb_products', 96);
$atribut_product = json_decode($product->atribut, true);
//print_r($atribut_product);



/*
izy::begin();
    try {
        $row1 = izy::getRow("SELECT count(id) as jumlah from tb_album");
        print_r($row1);

        echo '<hr>';

       $album = izy::dispense('tb_album') ;
       $album->nama = 'asd';
       $album->tanggal = date('Y-m-d');
       $album->user = session_id();
       $album->status = 1;

       izy::store($album);

       $row2 = izy::getRow("SELECT count(id) as jumlah from tb_album");
       print_r($row2);

       $obj = new StdClass;
       izy::store($obj);


                    
        izy::commit();
        $result = 'berhasil';
    } catch(Exception $e) {
        izy::rollback();
        $result = $e->getMessage();
    }
    echo $result;
    */
?>

<script type="text/javascript">

</script>