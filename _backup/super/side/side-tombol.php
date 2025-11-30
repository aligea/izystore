                <div class="box">
					<h2>
						<a href="#" id="toggle-search">Option</a>
					</h2>
					<div class="block" id="search">
							<p>
							<?php 
                            if(isset($_GET['gid'])) {
                            ?>
                            <button onclick="window.location = '?mod=insuser&amp;id=<?php echo $_GET['gid']; ?>'"> ADD</button>
                            <?php }else{ ?>
                            <button onclick="window.location = '?mod=insuser'"> ADD</button>
                            <?php } ?>
							</p>
					</div>
				</div>