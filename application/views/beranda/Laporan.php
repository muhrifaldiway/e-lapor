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