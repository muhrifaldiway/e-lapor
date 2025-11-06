

	

	<footer id="footer" class="footer">
		<div class="footer-main">
			<div class="container text">
				<div class="row text-center">
					<div class="col-lg-5 col-sm-12 footer-widget">
						<h3 class="widget-title">Sekarang</h3>
						<div class="list-post-block">
							<ul class="list-post">	
							<?php foreach ($detail as $d) :?>
								<li class="clearfix">
							
									<div class="post-block-style post-float clearfix">
										<div class="post-thumb">
											<a href="#">
												<img class="img-fluid" src="image/berita/<?= $d['gambar']; ?>"  alt="gambar"/>
											</a>
										</div><!-- Post thumb end -->

										<div class="post-content">
								 			<h2 class="post-title title-small">
								 				<a href="#"><?= $d['judul']; ?></a>
								 			</h2>
								 			<div class="post-meta">
								 				<span class="post-date"><?= $d['tanggal']; ?></span>
								 			</div>
							 			</div><!-- Post content end -->
									</div><!-- Post block style end -->		
									<?php endforeach ;?>	
								</li><!-- Li 1 end -->
								
							

							</ul><!-- List post end -->
						</div><!-- List post block end -->
				
					</div><!-- Col end -->

				

					

					<div class="col-lg-5 col-sm-12 footer-widget">
						<h3 class="widget-title">Post Gallery</h3>	
					
					
						<div class="gallery-widget">
						<?php foreach ($Gallery as $g) :?>
							<a href=""><img class="img-fluid" src="image/berita/<?= $g['gambar']; ?>"  alt="gambar"/></a>
							<?php endforeach ;?>
						</div>	
						
					</div><!-- Col end -->	
				</div><!-- Row end -->
			</div><!-- Container end -->
		</div><!-- Footer main end -->	
	
		<div class="footer-info text-center">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<div class="footer-info-content">
							<div class="footer-logo">
								<img class="img-fluid" src="assets/beranda/images/logos/B.png" alt="" />
							</div>
							<p class="text-center">Ditlantas Adalah Portal Berita Online dan Sumber Konten yang Menyelenggarakan Tugas Pokok Polri 
							dalam Pemeliharaan Keamanan Ketertiban Masyarakat, Penegakkan Hukum dan memberi Perlindungan, 
							Pengayoman, dan Pelayanan Masyarakat serta tugas lain sesuai ketentuan hukum 
							dan peraturan serta kebijakan yang telah ditetapkan<p> Anda dapat menghubungi kami melalui email atau telepon</p>
							<p class="footer-info-phone"><i class="fa fa-phone"></i> +(0451) 456834</p>
							<p class="footer-info-email"><i class="fa fa-envelope-o"></i> binkar.sulteng@gmail.com</p>
							<ul class="unstyled footer-social">
								<li>
									<a title="Rss" href="#">
										<span class="social-icon"><i class="fa fa-rss"></i></span>
									</a>
									<a title="Facebook" href="#">
										<span class="social-icon"><i class="fa fa-facebook"></i></span>
									</a>
									<a title="Twitter" href="#">
										<span class="social-icon"><i class="fa fa-twitter"></i></span>
									</a>
									<a title="Google+" href="#">
										<span class="social-icon"><i class="fa fa-google-plus"></i></span>
									</a>
									<a title="Linkdin" href="#">
										<span class="social-icon"><i class="fa fa-linkedin"></i></span>
									</a>
									<a title="Skype" href="#">
										<span class="social-icon"><i class="fa fa-skype"></i></span>
									</a>
									<a title="Skype" href="#">
										<span class="social-icon"><i class="fa fa-dribbble"></i></span>
									</a>
									<a title="Skype" href="#">
										<span class="social-icon"><i class="fa fa-pinterest"></i></span>
									</a>
									<a title="Skype" href="#">
										<span class="social-icon"><i class="fa fa-instagram"></i></span>
									</a>
								</li>
							</ul>
						</div><!-- Footer info content end -->
					</div><!-- Col end -->
				</div><!-- Row end -->
			</div><!-- Container end -->
		</div><!-- Footer info end -->

	</footer><!-- Footer end -->

	<div class="copyright">
			<div class="container">
				<div class="row">
					<div class="col-sm-12 col-md-6">
						<div class="copyright-info">
							<span>Copyright © 2018 News247 All Rights Reserved. Designed By Tripples</span>
						</div>
					</div>

					<div class="col-sm-12 col-md-6">
						<div class="footer-menu">
							<ul class="nav unstyled">
								<li><a href="#">Site Terms</a></li>
								<li><a href="#">Privacy</a></li>
								<li><a href="#">Advertisement</a></li>
								<li><a href="#">Cookies Policy</a></li>
								<li><a href="#">Contact Us</a></li>
							</ul>
						</div>
					</div>
				</div><!-- Row end -->

				<div id="back-to-top" class="back-to-top">
					<button class="btn btn-primary" title="Back to Top">
						<i class="fa fa-angle-up"></i>
					</button>
				</div>

			</div><!-- Container end -->
   </div><!-- Copyright end -->


	<!-- Javascript Files
	================================================== -->

	<!-- initialize jQuery Library -->
	<script type="text/javascript" src="assets/beranda/js/jquery.js"></script>
	<!-- Popper Jquery -->
	<script type="text/javascript" src="assets/beranda/js/popper.min.js"></script>
	<!-- Bootstrap jQuery -->
	<script type="text/javascript" src="assets/beranda/js/bootstrap.min.js"></script>
	<!-- Owl Carousel -->
	<script type="text/javascript" src="assets/beranda/js/owl.carousel.min.js"></script>
	<!-- Color box -->
	<script type="text/javascript" src="assets/beranda/js/jquery.colorbox.js"></script>
	<!-- Smoothscroll -->
	<script type="text/javascript" src="assets/beranda/js/smoothscroll.js"></script>


	<!-- Template custom -->
	<script type="text/javascript" src="assets/beranda/js/custom.js"></script>
	
	</div><!-- Body inner end -->
</body>

<!-- Mirrored from demo.themewinter.com/html/news247-bs4/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 14 May 2021 02:09:03 GMT -->
</html>