<div class="left-sidebar">
	<h2>Category</h2>
	<div id="accordian" class="panel-group category-products"><!--category-productsr-->
	{foreach from=$kategory item=data}
	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title"><a href="product-list.php?cat={$data.id}">{$data['name']}</a></h4>
		</div>
	</div>
	{/foreach}
</div>
</div>