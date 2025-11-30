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
			        	<h3 align="center" class="heading1">Detail Transaksi</h3>
                        
                    </td>
                </tr>
            </table>
  <div class="table-responsive">
  <table class="" width="100%" cellpadding="4" cellspacing="4">
    <tr valign="top">
      <td width="50%"><table width="100%" cellpadding="2" cellspacing="1">
          <tr>
            <td width="150">Tanggal</td>
            <td width="1">:</td>
            <td>{$transaksi.header.tanggal}</td>
          </tr>
          <tr>
            <td>No.Faktur</td>
            <td>:</td>
            <td>{$transaksi.header.nofak}</td>
          </tr>
          <tr>
            <td>Total</td>
            <td>:</td>
            <td>Rp. {number_format($transaksi.header.grandtotal)}</td>
          </tr>
          <tr>
            <td>Pengiriman</td>
            <td>:</td>
            <td>{$transaksi.header.kulirservice} - {$transaksi.header.totalberat} Kg.</td>
          </tr>
          
        </table></td>
      <td align="right"><table cellpadding="2" cellspacing="1">
          <tr>
            <td width="150">Username</td>
            <td width="1">:</td>
            <td>{$transaksi.header.username}</td>
          </tr>
          <tr>
            <td>Nama</td>
            <td>:</td>
            <td>{$transaksi.header.atas_nama}</td>
          </tr>
          <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{$transaksi.header.alamat}</td>
          </tr>
          <tr>
            <td>Telp</td>
            <td>:</td>
            <td>{$transaksi.header.telepon}</td>
          </tr>
        </table></td>
    </tr>
  </table>
    <table class="table table-bordered table-striped table-detail" width="100%">
      <thead>
        <tr>
          <th width="10">No.</th>
          <th>Nama Barang</th>
          <th>Qty</th>
          <th>@Harga</th>
          <th>Disc</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
      
      {$no = 1}
      {foreach from=$transaksi.detail item=detail}
      <tr>
        <td>{$no}.</td>
        <td>{$detail.nama_barang}</td>
        <td style="text-align:right;">{number_format($detail.qty)}</td>
        <td style="text-align:right;">{number_format($detail.harga)}</td>
        <td style="text-align:right;">{number_format($detail.disc)}</td>
        <td style="text-align:right;">{number_format($detail.totalharga)}</td>
      </tr>
      {$no = $no + 1}
      {/foreach}
      </tbody>
      
      <tfoot>
        <tr>
          <td colspan="5">Subtotal :</td>
          <td style="text-align:right;">{number_format($transaksi.header.total)}</td>
        </tr>
        <tr>
          <td colspan="5">Ongkos kirim ({$transaksi.header.kulirservice} - {$transaksi.header.totalberat} Kg.) :</td>
          <td style="text-align:right;">{number_format($transaksi.header.ongkir)}</td>
        </tr>
        <tr>
          <td colspan="5">Grand total :</td>
          <td style="text-align:right;">{number_format($transaksi.header.grandtotal)}</td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
<style>
.table-responsive{
overflow-y:auto;
}
</style>
</body>
</html>
