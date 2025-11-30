{if empty($id)}
  <div class="blog-post-area">
    <h2 class="title text-center">News List</h2>
  {foreach from=$articlelist key=myId item=data}
    <div class="single-blog-post">
      <h3>{$data.judul}</h3>
      <div class="post-meta">
        <ul>
          <li><i class="fa fa-calendar"></i> {$data.tanggal}</li>
        </ul> 
      </div>
      <a href="news/{$data.id}"> <img src="{$data.images}" alt="{$data.judul}"> </a>
      <p>{$data.simple}</p>
      <a  class="btn btn-primary"  href="news/{$data.id}">Read More</a> 
    </div>
  {/foreach}
    <!-- {include file = "template/{$path_user}/common/pagination.tpl"} -->
  </div>
{else}
<div class="blog-post-area">
  <!-- isi konten page -->
  <div class="single-blog-post">
    <h3>{$articlelist.judul}</h3>
    <div class="post-meta">
      <ul>
        <li><i class="fa fa-calendar"></i> {$articlelist.tanggal}</li>
      </ul>
    </div>
    {if !empty($articlelist.images)}
    <p align="center"><img src="../{$articlelist.images}" alt="{$articlelist.judul}" ></p>
    {/if}
    {$articlelist.keterangan}
  </div>
</div>
{/if}