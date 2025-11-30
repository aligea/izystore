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
    <a href="detailnews.php?id={$data.id}"> <img src="{$data.images}" alt="{$data.judul}"> </a>
    <p>{$data.simple}</p>
    <a  class="btn btn-primary"  href="detailnews.php?id={$data.id}">Read More</a> 
  </div>
{/foreach}
  
  {include file = "template/{$path_user}/common/pagination.tpl"}
</div>
