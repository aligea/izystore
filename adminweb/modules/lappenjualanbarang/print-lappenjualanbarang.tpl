<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" />
<link rel="stylesheet" href="{$baseurl}/assets/css/print.css" media="print" />
<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=PT+Sans" />
<!-- Favicon -->
<link rel="shortcut icon" href="{$baseurl}/assets/favicon.ico" />
</head>
<body>
<div class="container">

<table width="100%">
            	<tr valign="top">
                	<td width="60%">
                    	<img src="{str_replace('[baseurlroot]', $baseurlroot, $allsettings.logo)}" width="250px" />
                        <div><strong>{$allsettings.nama}</strong></div>
                        <div><em>{$allsettings.alamat}</em></div>
                        <div><em>Telp. {$allsettings.telpon}</em></div>
                        <div><em>Email. {$allsettings.email}</em></div>
                    </td>
                    <td valign="top">
			        	<h3 align="center" class="heading2">Lap. Penjualan Barang</h3>
                        <table class="table">
                            <tr>
                                <td>Periode</td>
                                <td>:</td>
                                <td>{$tglmulai} / {$tglakhir}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
  
  <div class="table-responsive">
  {include file= "modules/lappenjualanbarang/post-lappenjualanbarang.tpl"}
  </div>
</div>
<style>
.table-responsive{
overflow-y:auto;
}
</style>
</body>
</html>
