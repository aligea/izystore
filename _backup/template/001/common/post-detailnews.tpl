<div class="blog-post-area">
  <!-- isi konten page -->
  <div class="single-blog-post">
    <h3>{$data.judul}</h3>
    <div class="post-meta">
      <ul>
        <li><i class="fa fa-calendar"></i> {$tanggal}</li>
      </ul>
    </div>
    {if $detnews.adaimage > 0}
    <p align="center"><img src="{$images}" /></p>
    {/if}
    {$keterangan}
  </div>
</div>