<table class="table table-bordered table-detail" id="table-data" width="100%">
<thead>
  <tr>
    <th width="10">No.</th>
    <th>Nama Produk</th>
    <th>Total Qty</th>
    <th>Total Harga</th>
  </tr>
</thead>
<tbody>
  {counter start=0 print=false}
  {$grand_total = 0}{$jumlah_barang = 0}
  {foreach from = $datalaporan item=data}
    <tr>
      <td>{counter}.</td>
      <td>{$data['name']}</td>
      <td style="text-align:right;">{$data['jumlah']|number_format:0}</td>
      <td style="text-align:right;">{$data['total']|number_format:0}</td>
    </tr>
    {$grand_total = $grand_total + $data['total']}{$jumlah_barang = $jumlah_barang + $data['jumlah']}
  {/foreach}

</tbody>
<tfoot>
  <tr>
    <td colspan="2">Total</td>
    <td style="text-align:right;">{$jumlah_barang|number_format:0} produk</td>
    <td style="text-align:right;">Rp. <strong>{$grand_total|number_format:0}</strong></td>
  </tr>
</tfoot>
</table>

