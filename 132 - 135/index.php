<?php include('include/header.php'); ?>


<!-- Carousel - Page 127 -->
<div class="bd-example">

    <div id="carouselExampleCaptions"
        class="carousel slide"
        data-ride="carousel">

        <div class="carousel-inner">

            <!-- First Slide -->

            <div class="carousel-item active">

                <img src="images/1.jpg"
                    class="d-block w-100"
                    alt="...">

                <div class="carousel-caption d-none d-md-block">

                    <h5>First slide label</h5>

                    <p>
                        Nulla vitae elit libero, a pharetra augue mollis interdum.
                    </p>

                </div>

            </div>

            <!-- Second Slide -->

            <div class="carousel-item">

                <img src="images/2.jpg"
                    class="d-block w-100"
                    alt="...">

                <div class="carousel-caption d-none d-md-block">

                    <h5>Second slide label</h5>

                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                    </p>

                </div>

            </div>

        </div>

        <!-- Previous Button -->

        <a class="carousel-control-prev"
            href="#carouselExampleCaptions"
            role="button"
            data-slide="prev">

            <span class="carousel-control-prev-icon"
                aria-hidden="true"></span>

            <span class="sr-only">Previous</span>

        </a>

        <!-- Next Button -->

        <a class="carousel-control-next"
            href="#carouselExampleCaptions"
            role="button"
            data-slide="next">

            <span class="carousel-control-next-icon"
                aria-hidden="true"></span>

            <span class="sr-only">Next</span>

        </a>

    </div>

</div>

<!-- Departments Title - Page 128 -->

<div class="row mr-0 w-100 ml-3 tit">

    <h2 class="col-9" style="text-align:right">
        <b>أقسام ICTL</b>
    </h2>

    <a href="addstudent.php" class="mt-1 col-3">

        <button class="btn btn-info">
            تسجيل طالب جديد
        </button>

    </a>

</div>

<!-- Departments Cards - Pages 129 - 130 -->
<div class="row">

    <!-- Web Applications -->

    <div class="col-sm-4 col-md-4 mb-0">

        <div class="card" style="width:18rem; height:auto">

            <img src="images/1.jpg"
                height="100px"
                width="225px"
                class="img-thumbnail m-auto">

            <div class="card-body text-center">

                <h5 class="card-title">
                    تطبيقات الويب
                </h5>

                <p class="card-text">
                    نظراً للتقدم المتسارع في استخدام الحاسوب
                    كوسيلة رئيسية لتداول المعلومات في العالم
                </p>

                <a href="dep.php" class="btn btn-primary">
                    اقرأ المزيد
                </a>

            </div>

        </div>

    </div>

    <!-- Graphic Design -->

    <div class="col-sm-4 col-md-4 mb-0">

        <div class="card" style="width:18rem; height:auto">

            <img src="images/1.jpg"
                height="100px"
                width="225px"
                class="img-thumbnail m-auto">

            <div class="card-body text-center">

                <h5 class="card-title">
                    التصميم الجرافيكي
                </h5>

                <p class="card-text">
                    يتميز تخصص التصميم الجرافيكي Graphic Design
                    بارتباطه الوثيق بتكنولوجيا المعلومات الحديثة
                </p>

                <a href="dep.php" class="btn btn-primary">
                    اقرأ المزيد
                </a>

            </div>

        </div>

    </div>

    <!-- Mobile Applications -->

    <div class="col-sm-4 col-md-4 mb-0">

        <div class="card" style="width:18rem; height:auto">

            <img src="images/1.jpg"
                height="100px"
                width="225px"
                class="img-thumbnail m-auto">

            <div class="card-body text-center">

                <h5 class="card-title">
                    تطبيقات الموبايل
                </h5>

                <p class="card-text">
                    تعتبر الهواتف الذكية في الوقت الحالي
                    من الحاجات الأساسية والضرورية اليومية
                </p>

                <a href="dep.php" class="btn btn-primary">
                    اقرأ المزيد
                </a>

            </div>

        </div>

    </div>

</div>
<div class="copyright row" style="margin-top:20px;">

    <div class="col-sm-6 text-right" id="footertext">

        المركز الفلسطيني للتعليم التقني

    </div>

    <div class="col-sm-6 text-left">

        <a href="#" target="_blank">
            <div class="twitter-hover social-slide"></div>
        </a>

        <a href="#" target="_blank">
            <div class="facebook-hover social-slide"></div>
        </a>

        <a href="#" target="_blank">
            <div class="google-hover social-slide"></div>
        </a>

        <a href="#" target="_blank">
            <div class="instagram-hover social-slide"></div>
        </a>

    </div>

</div>

<?php include('include/footer.php'); ?>