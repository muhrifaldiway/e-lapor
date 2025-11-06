<section class="block-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-12">		
					<div class="latest-news block color-red">
						<h3 class="block-title"><span>Daftar Kendaraan Hilang</span></h3>
						<div id="latest-news-slide" class="owl-carousel owl-theme latest-news-slide">
						<?php foreach($laporan as $lp) :?>
							<div class="item">
							<ul class="list-post">
									<li class="clearfix">
										<div class="post-block-style clearfix">
											<div class="post-thumb">
												<a href="#"><img class="img-fluid" src="" alt="" /></a>
											</div>
											<a class="post-cat" href="#"></a>
											<div class="post-content">
									 			<h2 class="post-title title-medium">
									 				<a href="#"></a>
									 			</h2>
								 			</div><!-- Post content end -->
										</div><!-- Post Block style end -->
									</li><!-- Li end -->

									<div class="gap-30"></div>
								
								<li class="clearfix">
							
	<div class="post-block-style clearfix">	
		<div class="post-thumb">
			<a href="#"><img class="img-fluid" src="image/<?= $lp['foto']; ?>"  alt="foto" /></a>
		</div>
		<a class="post-cat" href="#"><?= $lp['merek']; ?></a>
		<div class="post-content">
			 <h2 class="post-title title-medium">
				 <a href="#"><?= $lp['no_mesin']; ?></a>
			 </h2>
			 <div class="post-meta">
				 <span class="post-author"><a href="#"><?= $lp['no_rangka']; ?></a></span>
				 <span class="post-date"><?= $lp['tahun']; ?></span>
			 </div>
		 </div><!-- Post content end -->
	</div><!-- Post Block style end -->
</li><!-- Li end -->
</ul><!-- List post 1 end -->

</div><!-- Item 1 end -->

					      
					     


									<?php endforeach ;?>
							
</div>
</div>
				
					<div class="gap-50"></div>

					<!--- Featured Tab startet -->
					<div class="featured-tab color-blue">
						<h3 class="block-title"><span>Berita Terkini</span></h3>
						

						<div class="tab-content">
					      <div class="tab-pane active animated fadeInRight" id="tab_a">
					      	<div class="row">
						      	<div class="col-lg-6 col-md-6">
						      		<div class="post-block-style clearfix">
									 
											<div class="post-thumb">
												<a>
													<img class="img-fluid" src="image/berita/b13.jpeg" alt="" />
												</a>
											</div>
											<a class="post-cat">Palu</a>
											<div class="post-content">
									 			<h2 class="post-title">
									 				<a>Dalam Rangka HUT Bhayangkara Ke-75, Polri Gelar Berbagai Lomba Milenial</a>
									 			</h2>
									 			<div class="post-meta">
									 				<span class="post-author"><a>Polda Sulteng</a></span>
									 				<span class="post-date">Juni 21, 2021</span>
									 			</div>
									 			<p>Dalam rangka menyambut HUT Bhayangkara Polri Ke-75 yang jatuh pada 1 Juli mendatang, Polri mengadakan kompetisi yang berjudul “LOMBA VLOG, TIKTOK, INFOGRAFIS DAN BLOG POLRI 2021 HUT BHAYANGKARA KE-75”. </p>
								 			</div><!-- Post content end -->
										</div><!-- Post Block style end -->
						      	</div><!-- Col end -->

						      	<div class="col-lg-6 col-md-6">
						      		<div class="list-post-block"><?php foreach ($detail as $d) :?>
											<ul class="list-post">	
											
												<li class="clearfix">

											
													<div class="post-block-style post-float clearfix">
													
														<div class="post-thumb">
															<a href="#">
																<img class="img-fluid" src="image/berita/<?= $d['gambar']; ?>"  alt="gambar" />
															</a>
														</div><!-- Post thumb end -->

														<div class="post-content">
												 			<h2 class="post-title title-small">
												 				<a href="<?= base_url(); ?>Beranda/detail_berita">
																 
																 <?= $d['judul']; ?></a>
												 			</h2>
												 			<div class="post-meta">
												 				<span class="post-date"><?= $d['tanggal']; ?></span>
												 			</div>
											 			</div><!-- Post content end -->
													</div><!-- Post block style end -->
												</li><!-- Li 1 end -->
												
													
												<?php endforeach ;?>	
												
											
											</ul><!-- List post end -->
										</div><!-- List post block end -->
						      	</div><!-- List post Col end -->
					      	</div><!-- Tab pane Row 1 end -->
					      </div><!-- Tab pane 1 end -->

				        	<div class="tab-pane animated fadeInRight" id="tab_b">
					        	<div class="row">
						      	<div class="col-lg-6 col-md-6">
						      		<div class="post-block-style clearfix">
											
										
											<div class="post-content">
									 			
									 			
								 			</div><!-- Post content end -->
										</div><!-- Post Block style end -->
						      	</div><!-- Col end -->

						      	<div class="col-lg-6 col-md-6">
						      		<div class="list-post-block">
											<ul class="list-post">
												<li class="clearfix">
													<div class="post-block-style post-float clearfix">
														<div class="post-thumb">
														
														</div><!-- Post thumb end -->

														<div class="post-content">
												 			
												 			<div class="post-meta">
												 			
												 			</div>
											 			</div><!-- Post content end -->
													</div><!-- Post block style end -->
												</li><!-- Li 1 end -->

												<li class="clearfix">
													<div class="post-block-style post-float clearfix">
														<div class="post-thumb">
															
														</div><!-- Post thumb end -->

														<div class="post-content">
												 			
												 			<div class="post-meta">
												 				
												 			</div>
											 			</div><!-- Post content end -->
													</div><!-- Post block style end -->
												</li><!-- Li 2 end -->

												<li class="clearfix">
													<div class="post-block-style post-float clearfix">
														<div class="post-thumb">
														
														</div><!-- Post thumb end -->

														<div class="post-content">
												 		
												 			
											 			</div><!-- Post content end -->
													</div><!-- Post block style end -->
												</li><!-- Li 3 end -->

												<li class="clearfix">
													<div class="post-block-style post-float clearfix">
														<div class="post-thumb">
															
														</div><!-- Post thumb end -->

														<div class="post-content">
												 			
												 			<div class="post-meta"> 	
												 			
												 			</div>
											 			</div><!-- Post content end -->
													</div><!-- Post block style end -->
												</li><!-- Li 4 end -->
											</ul><!-- List post end -->
										</div><!-- List post block end -->
						      	</div><!-- List post Col end -->
					      	</div><!-- Tab pane Row 2 end -->
				       	</div><!-- Tab pane 2 end -->

				        	<div class="tab-pane animated fadeInLeft" id="tab_c">

								<div class="row">
						      	<div class="col-lg-6 col-md-6">
						      		<div class="post-block-style clearfix">
											<div class="post-thumb">
											
											</div>
											
											<div class="post-content">
									 		
									 			<div class="post-meta">
									 				
									 			</div>
									 			
								 			</div><!-- Post content end -->
										</div><!-- Post Block style end -->
						      	</div><!-- Col end -->

						      	<div class="col-lg-6 col-md-6">
						      		<div class="list-post-block">
											<ul class="list-post">
												<li class="clearfix">
													<div class="post-block-style post-float clearfix">
														<div class="post-thumb">
															
														</div><!-- Post thumb end -->

														<div class="post-content">
												 			
												 			<div class="post-meta">
												 				
												 			</div>
											 			</div><!-- Post content end -->
													</div><!-- Post block style end -->
												</li><!-- Li 1 end -->

												<li class="clearfix">
													<div class="post-block-style post-float clearfix">
														<div class="post-thumb">
															
														</div><!-- Post thumb end -->

														<div class="post-content">
												 		
												 			<div class="post-meta">
												 			
												 			</div>
											 			</div><!-- Post content end -->
													</div><!-- Post block style end -->
												</li><!-- Li 2 end -->

												<li class="clearfix">
													<div class="post-block-style post-float clearfix">
														<div class="post-thumb">
															
														</div><!-- Post thumb end -->

														<div class="post-content">
												 			
												 			<div class="post-meta">
												 				
												 			</div>
											 			</div><!-- Post content end -->
													</div><!-- Post block style end -->
												</li><!-- Li 3 end -->

												<li class="clearfix">
													<div class="post-block-style post-float clearfix">
														<div class="post-thumb">
															
														</div><!-- Post thumb end -->

														<div class="post-content">
												 			
												 			<div class="post-meta">
												 			
												 			</div>
											 			</div><!-- Post content end -->
													</div><!-- Post block style end -->
												</li><!-- Li 4 end -->
											</ul><!-- List post end -->

										</div><!-- List post block end -->
						      	</div><!-- List post Col end -->
					      	</div><!-- Tab pane Row 3 end -->
				        	</div><!-- Tab pane 3 end -->	
						</div><!-- tab content -->
					</div><!-- Technology Tab end -->

				
				</div><!-- Content Col end -->


	


<!-- SIDE INI LEA -->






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

			</div><!-- Row end -->
		</div><!-- Container end -->
	</section><!-- First block end -->

				</div><!-- Col end -->
			</div><!-- Row end -->
		</div><!-- Container end -->
	</section><!-- Ad content top end -->
