<div class="blog-post-area">
  <h2 class="title text-center">INVOICE</h2>

<!-- isi konten page -->
<div class="single-blog-post">
{if $is_login == true}
  <table class="table table-hover" cellpadding="0" cellspacing="0">
    <thead>
    	<tr class="">
        	<th>INVOICE NO.</th>
            <th>DATE.</th>
            <th>TOTAL PRICE.</th>
            <th>STATUS.</th>
            <th>NO.TRACKING.</th>
            <th>PAYMENT.</th>
        </tr>
    </thead>
    <tbody>
    {foreach from=$datafaktur item=data}
    	<tr>
        	<td><a href="detinvoice.php?nofak={$data.nofak}">{$data.nofak}</a></td>
            <td>{$data.tanggal}</td>
            <td align="right">IDR <span class="angka">{number_format({$data.grandtotal})}</span></td>
            <td>{ucfirst($data.status)}</td>
            <td>{$data.tracking}</td>
            <td>Bank Transfer <br /> [<a href="confirm.php?nofak={$data.nofak}">Confirm Payment</a>]</td>
        </tr>
    {/foreach}
    </tbody>
  </table>
{else} 
	<p>You must <a href="signin.php">signin</a> to continue. If you're not registered, please signup first.</p>
{/if} 
</div>

</div>
