


				<div class="col-lg-4 col-md-12">
					<div class="sidebar sidebar-right">
						<div class="widget">
							<h3 class="block-title"><span>Follow Us</span></h3>

							<ul class="social-icon">
								<li><a href="#" target="_blank"><i class="fa fa-rss"></i></a></li>
								<li><a href="#" target="_blank"><i class="fa fa-facebook"></i></a></li>
								<li><a href="#" target="_blank"><i class="fa fa-twitter"></i></a></li>
								<li><a href="#" target="_blank"><i class="fa fa-google-plus"></i></a></li>
								<li><a href="#" target="_blank"><i class="fa fa-vimeo-square"></i></a></li>
								<li><a href="#" target="_blank"><i class="fa fa-youtube"></i></a></li>
							</ul>
						</div><!-- Widget Social end -->

						<div class="widget color-default">
							<h3 class="block-title"><span>Berita Populer</span></h3>

							<div class="post-overaly-style clearfix">
								<div class="post-thumb">
									<a href="#">
										<img class="img-fluid" src="image/berita/b3.jpg" alt="" />
									</a>
								</div>
								
								
								<div class="post-content">
						 			<a class="post-cat" href="#">Palu</a>
						 			<h2 class="post-title">
						 				<a href="#">Polri Bersama BNPT dan LPSK Beri Santunan 4 Keluarga Korban Teroris di Poso</a>
						 			</h2>
						 			<div class="post-meta">
						 				<span class="post-date">2021-06-03</span>
						 			</div>
					 			</div><!-- Post content end -->
							</div><!-- Post Overaly Article end -->

						
							<div class="list-post-block">
								<ul class="list-post">
								<?php foreach ($detail1 as $d1) :?>
									<li class="clearfix">
									
										<div class="post-block-style post-float clearfix">
											<div class="post-thumb">
												<a href="#">
													<img class="img-fluid" src="image/berita/<?= $d1['gambar']; ?>"  alt="gambar"/>
												</a>
												<a class="post-cat" href="#"><?= $d1['alamat']; ?></a>
											</div><!-- Post thumb end -->

											<div class="post-content">
									 			<h2 class="post-title title-small">
									 				<a href="#"><?= $d1['judul']; ?></a>
									 			</h2>
									 			<div class="post-meta">
									 				<span class="post-date"><?= $d1['tanggal']; ?></span>
									 			</div>
								 			</div><!-- Post content end -->
										</div><!-- Post block style end -->
									</li><!-- Li 1 end -->
									<?php endforeach ;?>	
									

									

								

								</ul><!-- List post end -->
							</div><!-- List post block end -->

						</div><!-- Popular news widget end -->

							</div><!-- Post slide carousel end -->

						</div><!-- Trending news end -->

					</div><!-- Sidebar right end -->
				</div><!-- Sidebar Col end -->
</div>