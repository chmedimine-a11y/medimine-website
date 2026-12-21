<?php
if (isset($banner_images) && !empty($banner_images)) {
    ?>
    <div class="container pt10">
        <div class="row">
            <div class="col-md-8 col-sm-8">
                <div id="bootstrap-touch-slider" class="carousel bs-slider slide  control-round" data-ride="carousel" data-interval="8000">
                    <div class="carousel-inner">
                        <?php
                        $banner_first = TRUE;
                        foreach ($banner_images as $banner_img_key => $banner_img_value) {
                            ?>
                            <div class="item <?php if ($banner_first) echo 'active'; ?>">
                                <img src="<?php echo $this->media_storage->getImageURL($banner_img_value->dir_path . $banner_img_value->img_name) ?>" alt="" />
                            </div>
                            <?php
                            $banner_first = FALSE;
                        }
                        ?>
                    </div><!--./carousel-inner-->
                    <a class="left carousel-control" href="#bootstrap-touch-slider"  data-slide="prev">
                        <span class="fa fa-angle-left"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <!-- Right Control-->
                    <a class="right carousel-control" href="#bootstrap-touch-slider" data-slide="next">
                        <span class="fa fa-angle-right"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div> <!--./bootstrap-touch-slider-->
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="sidebar newsmain">
                    <div class="catetab">Latest News</div>

        <div class="newscontent">
            <div class="tickercontainer">
                <div class="mask">
                    <ul id="ticker01" class="newsticker">

                        <div class="slider-news-box">
                           

                       <ul class="news-list">
    <li style="margin-left: -70px;">We offer emergency doctor service for only 100 BDT — from 7 AM to 10 PM</li>
    <li style="margin-left: -70px;">Home nursing services provided by professional and trained staff</li>
    <li style="margin-left: -70px;">Home visit consultation services by experienced doctors</li>
    <li style="margin-left: -70px;">Quick telemedicine and online doctor consultations from anywhere</li>
    <li style="margin-left: -70px;">Up to 27% discount on lab tests</li>
    <li style="margin-left: -70px;">We provide fully digital and modern lab test facilities</li>
</ul>




                        </div>

                    </ul>
                </div>
            </div>
        </div>

    </div><!-- ./sidebar -->
</div><!-- ./col-md-4 -->

                        <?php
                    }
                    ?>

                </div><!--./sidebar-->  
            </div><!--./col-md-12-->
        </div></div>
    <?php

?>