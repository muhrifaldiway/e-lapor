<div class="item">
							<ul class="list-post">
									<li class="clearfix">
										<div class="post-block-style clearfix">
                                         <?php foreach ($berita as $b) :?>
                                        <div class="col-md-12">	
                                            <div class="post float-xl-right">
                                                <img class="img" src="<?= base_url('image/berita');?>/<?= $b['gambar']; ?>" width="220" heigth="100" alt=""/>
                                            </div>
                                        </div>
											
                                            <div class="col-md-12">
											<div class="post-content">
									 			<h2 class="post-title title-medium">
									 				<a class="block-title"><?= $b['judul']; ?></a>
									 			</h2>
                                                
                                                 <p class="justify"><?= $b['isi']; ?></p>
												 
												 <input type="button" value="Kembali" onClick="history.back();return true;">
                                                 
                                                 </div>
										</div><!-- Post Block style end -->
										   <?php endforeach ;?>    
									</li><!-- Li end -->
</div>
	
</div>