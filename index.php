<?php
$currentPage = 'home';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include 'includes/styles.php'; ?>
    <title>Barnes | Best Boarding & Day School</title>
</head>

<body>
    <!-- <?php include 'includes/loader.php'; ?> -->
    <?php include 'includes/header.php'; ?>
    <main>
        <section class="hero noPadding">
            <div id="heroCarousel" class="carousel slide carousel-fade">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"
                        aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/media/slider/slider1.jpg" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/media/slider/slider2.jpg" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/media/slider/slider3.jpg" class="d-block w-100" alt="...">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </section>
        <section class="about">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-lg-4 col-xl-4 col-xxl-4 mb-4">
                        <div class="pgHeader">
                            <div class="pgTitle">
                                <div class="pageSection"> About Us </div>
                                <h2>Who We Are</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-8 col-xl-8 col-xxl-8">
                        <div class="flagAnimation">
                            <img src="assets/media/flag.jpg" alt="India Flag">
                        </div>
                        <div class="aboutContent">
                            <p class="lead">
                                Barnes School, founded on 29th January 1925 in memory of Archdeacon George Barnes,
                                began as a private Anglican co-ed school for Anglo-Indian children under the
                                Bombay Education Society. It is twinned with Christ Church School, Mumbai.
                            </p>
                            <p>
                                Both schools follow the ICSE curriculum and use the same shield as a badge or logo,
                                Barnes is in blue and Christ Church is in green. It is still a Church School where
                                Christian ideals are practiced and imparted.
                            </p>
                            <a href="#" class="btn btn-primary">
                                Read More <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="row text-center mt-5 g-4">
                    <div class="col-6 col-md-4 col-lg">
                        <div class="counterCard">
                            <img src="assets/media/icons/calendar.svg" alt="Legacy">
                            <div class="counterContent">
                                <h4>100+</h4>
                                <p>Years of Legacy</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg">
                        <div class="counterCard">
                            <img src="assets/media/icons/graduation-cap.svg" alt="Students">
                            <div class="counterContent">
                                <h4>50k+</h4>
                                <p>Students Nurtured</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg">
                        <div class="counterCard">
                            <img src="assets/media/icons/medal.svg" alt="Nationalities">
                            <div class="counterContent">
                                <h4>30+</h4>
                                <p>Nations Represented</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg">
                        <div class="counterCard">
                            <img src="assets/media/icons/trophy.svg" alt="Awards">
                            <div class="counterContent">
                                <h4>700+</h4>
                                <p>Academic Awards</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg">
                        <div class="counterCard">
                            <img src="assets/media/icons/book.svg" alt="ICSE">
                            <div class="counterContent">
                                <h4>50+</h4>
                                <p>Years with ICSE</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="videoSection" style="background-image: url('assets/media/video-bg.jpg');">
            <div class="container">
                <div class="row">
                    <div class="videoContent">
                        <button class="videoBtn" data-bs-toggle="modal" data-bs-target="#aboutVideo">
                            <i class="ph-duotone ph-play"></i>
                        </button>
                        <div class="videoTitle">
                            <h2>Barnes: A Virtual Walk</h2>
                            <p>Take an immersive virtual tour of Barnes, exploring its historic architecture, scenic
                                campus & vibrant student life from the comfort of your screen.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="principalDesk">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 mb-4 mb-lg-0">
                        <div class="principalMsg">
                            <div class="pgHeader">
                                <div class="pgTitle">
                                    <div class="pageSection"> Some Inspiring Words </div>
                                    <h2>Message from the <span>Principal</span></h2>
                                </div>
                                <div class="leadContent">
                                    <p>On January 29th, we proudly marked 100 years of Barnes.
                                        For a century, we've nurtured minds, built character, and inspired lives.
                                        At Barnes, we go beyond academics—shaping confident, compassionate
                                        individuals ready for the world.
                                    </p>
                                </div>
                                <p>
                                    Our students, whether boarders or day scholars, thrive in a balanced,
                                    disciplined environment. Our alumni’s success across fields reflects the
                                    values we stand for.
                                </p>
                                <a href="#" class="btn btn-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                    <!-- Right Image -->
                    <div class="col-lg-5 col-xl-5 col-xxl-5">
                        <img src="assets/media/principal.jpg" alt="Principal">
                    </div>
                </div>
            </div>
        </section>
        <section class="departments noPadding">
            <div class="container-fluid">
                <div class="row">
                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="departmentCard">
                                    <figure>
                                        <img src="assets/media/departments/pre-primary.jpg" alt="Pre Primary">
                                    </figure>
                                    <div class="departmentContent">
                                        <h3>Pre Primary</h3>
                                        <p>Because we care</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="departmentCard">
                                    <figure>
                                        <img src="assets/media/departments/primary.jpg" alt="Primary">
                                    </figure>
                                    <div class="departmentContent">
                                        <h3>Primary</h3>
                                        <p>Where learning is fun</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="departmentCard">
                                    <figure>
                                        <img src="assets/media/departments/middle-school.jpg" alt="Middle School">
                                    </figure>
                                    <div class="departmentContent">
                                        <h3>Middle School</h3>
                                        <p>Great Place To Learn</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="departmentCard">
                                    <figure>
                                        <img src="assets/media/departments/jr-college.jpg" alt="Junior College">
                                    </figure>
                                    <div class="departmentContent">
                                        <h3>Junior College</h3>
                                        <p>The Future Begins Here</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </section>
        <section class="legacy">
            <div class="container">
                <div class="row">
                    <div class="pgHeader">
                        <div class="pgTitle">
                            <div class="pageSection">Defining Barnes</div>
                            <h2>Legacy & Purpose</h2>
                        </div>
                    </div>
                    <div class="accordionContainer">
                        <div class="accordionCard active"
                            style="background-image: url('assets/media/legacy/ethos.jpg');">
                            <div class="accordionContent">
                                <h3>The Ethos</h3>
                                <p>Since 1925, Barnes has offered top Indian education in a historic boarding school,
                                    welcoming all with the motto: “the best for every child.”</p>
                            </div>
                        </div>
                        <div class="accordionCard collapsed"
                            style="background-image: url('assets/media/legacy/mission.jpg');">
                            <div class="accordionContent">
                                <h3>Our Mission</h3>
                                <p>Barnes fosters learning in a safe, secular space that builds intellect, values, &
                                    creativity—promoting awareness, tolerance, & global readiness.</p>
                            </div>
                        </div>
                        <div class="accordionCard collapsed"
                            style="background-image: url('assets/media/legacy/vision.jpg');">
                            <div class="accordionContent">
                                <h3>Our Vision</h3>
                                <p>We build lasting bonds with students, empowering them to embody excellence, humility,
                                    & inclusion while contributing as leaders, achievers, & change makers.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="news">
            <div class="container">
                <div class="row">
                    <div class="pgHeader">
                        <div class="pgTitle">
                            <div class="pageSection">What's Happening</div>
                            <h2>Latest News</h2>
                            <p>
                                Stay informed with the latest updates, achievements & upcoming happenings that shape
                                life at
                                Barnes.
                            </p>
                        </div>
                        <p class=" d-none d-lg-block">
                            <a href="#" class="btn btn-primary">
                                View All <i class="ph-duotone ph-arrow-up-right"></i>
                            </a>
                        </p>
                    </div>
                    <div class="newsListContainer">
                        <div class="newsCard">
                            <div class="newsDetails">
                                <figure class="newsThumb">
                                    <img src="assets/media/news/thumb1.png" alt="News 1">
                                </figure>
                                <div class="newsContent">
                                    <h6>New Supplier Partnerships Mean More Product Variety</h6>
                                    <small>Be curious to innovate & learn.</small>
                                </div>
                            </div>
                            <div class="newsDate">
                                <small><i class="ph-duotone ph-calendar-dots"></i> 21 July,
                                    2025</small>
                                <a href="#" class="circleBtn">
                                    <i class="ph-duotone ph-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="newsCard">
                            <div class="newsDetails">
                                <figure class="newsThumb">
                                    <img src="assets/media/news/thumb2.png" alt="News 1">
                                </figure>
                                <div class="newsContent">
                                    <h6>Platform Update: Smarter Search, Better Recommendations</h6>
                                    <small>Be curious to innovate & learn.</small>
                                </div>
                            </div>
                            <div class="newsDate">
                                <small><i class="ph-duotone ph-calendar-dots"></i> 21 July,
                                    2025</small>
                                <a href="#" class="circleBtn">
                                    <i class="ph-duotone ph-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="newsCard">
                            <div class="newsDetails">
                                <figure class="newsThumb">
                                    <img src="assets/media/news/thumb3.png" alt="News 1">
                                </figure>
                                <div class="newsContent">
                                    <h6>Introducing Our New Bulk Order Management Tools</h6>
                                    <small>Be curious to innovate & learn.</small>
                                </div>
                            </div>
                            <div class="newsDate">
                                <small><i class="ph-duotone ph-calendar-dots"></i> 21 July,
                                    2025</small>
                                <a href="#" class="circleBtn">
                                    <i class="ph-duotone ph-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="newsCard">
                            <div class="newsDetails">
                                <figure class="newsThumb">
                                    <img src="assets/media/news/thumb4.png" alt="News 1">
                                </figure>
                                <div class="newsContent">
                                    <h6>We’re Now Integrated with [ERP/CRM] – Simplify Your Workflow</h6>
                                    <small>Be curious to innovate & learn.</small>
                                </div>
                            </div>
                            <div class="newsDate">
                                <small><i class="ph-duotone ph-calendar-dots"></i> 21 July,
                                    2025</small>
                                <a href="#" class="circleBtn">
                                    <i class="ph-duotone ph-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <p class=" d-block d-lg-none text-center mt-4 mb-0">
                        <a href="products" class="btn btn-primary" data-aos="fade-up" data-aos-duration="700"
                            data-aos-delay="300">View All <i class="ri-arrow-right-up-fill"></i></a>
                    </p>
                </div>
            </div>
        </section>
        <section class="events">
            <div class="container">
                <div class="row">
                    <div class="pgHeader">
                        <div class="pgTitle">
                            <div class="pageSection">What's Happening</div>
                            <h2>Latest Events</h2>
                            <p>
                                Stay informed with the latest updates, achievements & upcoming happenings that shape
                                life at
                                Barnes.
                            </p>
                        </div>
                        <p class=" d-none d-lg-block">
                            <a href="#" class="btn btn-primary">
                                View All <i class="ph-duotone ph-arrow-up-right"></i>
                            </a>
                        </p>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 col-xl-4 col-xxl-4 mb-3">
                        <div class="eventCard">
                            <figure>
                                <img src="assets/media/events/event1.png" alt="TechBox">
                            </figure>
                            <div class="eventBody">
                                <h3>TechBox</h3>
                                <p><a href="maps.google.com" target="_blank"><i class="ph-duotone ph-map-pin"></i>
                                        Barnes School, Deolali</a></p>
                                <div class="eventContent">
                                    <span><i class="ph-duotone ph-calendar-dots"></i>21 July, 2025</span>
                                    <span><i class="ph-duotone ph-clock"></i>2:30pm - 02:30pm</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 col-xl-4 col-xxl-4 mb-3">
                        <div class="eventCard">
                            <figure>
                                <img src="assets/media/events/event2.png" alt="Sundowner">
                            </figure>
                            <div class="eventBody">
                                <h3>Sundowner</h3>
                                <p><a href="maps.google.com" target="_blank"><i class="ph-duotone ph-map-pin"></i>
                                        Barnes School, Deolali</a></p>
                                <div class="eventContent">
                                    <span><i class="ph-duotone ph-calendar-dots"></i>21 July, 2025</span>
                                    <span><i class="ph-duotone ph-clock"></i>2:30pm - 02:30pm</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 col-xl-4 col-xxl-4 mb-3">
                        <div class="eventCard">
                            <figure>
                                <img src="assets/media/events/event3.png" alt="The Dark Void">
                            </figure>
                            <div class="eventBody">
                                <h3>The Dark Void</h3>
                                <p><a href="maps.google.com" target="_blank"><i class="ph-duotone ph-map-pin"></i>
                                        Barnes School, Deolali</a></p>
                                <div class="eventContent">
                                    <span><i class="ph-duotone ph-calendar-dots"></i>21 July, 2025</span>
                                    <span><i class="ph-duotone ph-clock"></i>2:30pm - 02:30pm</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="magazines">
            <div class="container">
                <div class="row">
                    <div class="pgHeader">
                        <div class="pgTitle">
                            <div class="pageSection">E-Magazine</div>
                            <h2>Campus Buzz</h2>
                            <p>
                                Explore our digital magazines showcasing creativity, achievements & campus highlights.
                            </p>
                        </div>
                        <p class=" d-none d-lg-block">
                            <a href="#" class="btn btn-primary">
                                View All <i class="ph-duotone ph-arrow-up-right"></i>
                            </a>
                        </p>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-3">
                        <div class="magazineCard">
                            <img src="assets/media/magazines/magazine1.png" alt="Campus Buzz V1">
                            <div class="card-body">
                                <h5>Campus Buzz V1</h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-3">
                        <div class="magazineCard">
                            <img src="assets/media/magazines/magazine2.png" alt="Campus Buzz V2">
                            <div class="card-body">
                                <h5>Campus Buzz V2</h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-3">
                        <div class="magazineCard">
                            <img src="assets/media/magazines/magazine3.png" alt="Campus Buzz V3">
                            <div class="card-body">
                                <h5>Campus Buzz V3</h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-3">
                        <div class="magazineCard">
                            <img src="assets/media/magazines/magazine4.png" alt="Campus Buzz V4">
                            <div class="card-body">
                                <h5>Campus Buzz V4</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="topStudents">
            <div class="container">
                <div class="row">
                    <div class="pgHeader darkSection">
                        <div class="pgTitle">
                            <div class="pageSection">Brilliant Minds</div>
                            <h2>Students of the year</h2>
                            <p>
                                Explore our digital magazines showcasing creativity, achievements & campus highlights.
                            </p>
                        </div>
                        <p class=" d-none d-lg-block">
                            <a href="#" class="btn btn-primary">
                                View All <i class="ph-duotone ph-arrow-up-right"></i>
                            </a>
                        </p>
                    </div>

                    <div class="swiper studentSwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="studentCard">
                                    <figure><img src="assets/media/students/student1.jpg" alt="Priti Gurav">
                                        <span class="percentage">99.84%</span>
                                    </figure>
                                    <div class="studentInfo">
                                        <h5>Priti Gurav</h5>
                                        <p>Class 12</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="studentCard">
                                    <figure><img src="assets/media/students/student2.jpg" alt="Mitali Aher">
                                        <span class="percentage">99.84%</span>
                                    </figure>
                                    <div class="studentInfo">
                                        <h5>Mitali Aher</h5>
                                        <p>Class 12</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="studentCard">
                                    <figure><img src="assets/media/students/student3.jpg" alt="Sadia Shaikh">
                                        <span class="percentage">99.83%</span>
                                    </figure>
                                    <div class="studentInfo">
                                        <h5>Sadia Shaikh</h5>
                                        <p>Class 12</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="studentCard">
                                    <figure><img src="assets/media/students/student4.jpg" alt="Avinash Barke">
                                        <span class="percentage">99.75%</span>
                                    </figure>
                                    <div class="studentInfo">
                                        <h5>Avinash Barke</h5>
                                        <p>Class 12</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="studentCard">
                                    <figure><img src="assets/media/students/student5.jpg" alt="Sarvesh Patil">
                                        <span class="percentage">99.55%</span>
                                    </figure>
                                    <div class="studentInfo">
                                        <h5>Sarvesh Patil</h5>
                                        <p>Class 12</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="studentCard">
                                    <figure><img src="assets/media/students/student6.jpg" alt="Chintan Parmar">
                                        <span class="percentage">99.52%</span>
                                    </figure>
                                    <div class="studentInfo">
                                        <h5>Chintan Parmar</h5>
                                        <p>Class 12</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="gallery">
            <div class="container">
                <div class="row">
                    <div class="pgHeader">
                        <div class="pgTitle">
                            <div class="pageSection">Gallery Showcase</div>
                            <h2>Precious Moments at Barnes</h2>
                        </div>
                    </div>
                    <div id="postList" class="gridGallery popupGallery">
                        <div class="item">
                            <figure>
                                <a href="assets/media/gallery/gallery1.jpg" data-lightbox="gallery-set">
                                    <img src="assets/media/gallery/gallery1.jpg" alt="Gallery Img 1" loading="lazy">
                                    <div class="projectCaption">
                                        <h3>Gallery Img 1</h3>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <div class="item">
                            <figure>
                                <a href="assets/media/gallery/gallery2.jpg" data-lightbox="gallery-set">
                                    <img src="assets/media/gallery/gallery2.jpg" alt="Gallery Img 2" loading="lazy">
                                    <div class="projectCaption">
                                        <h3>Gallery Img 2</h3>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <div class="item">
                            <figure>
                                <a href="assets/media/gallery/gallery3.jpg" data-lightbox="gallery-set">
                                    <img src="assets/media/gallery/gallery3.jpg" alt="Gallery Img 3" loading="lazy">
                                    <div class="projectCaption">
                                        <h3>Gallery Img 3</h3>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <div class="item">
                            <figure>
                                <a href="assets/media/gallery/gallery4.jpg" data-lightbox="gallery-set">
                                    <img src="assets/media/gallery/gallery4.jpg" alt="Gallery Img 4" loading="lazy">
                                    <div class="projectCaption">
                                        <h3>Gallery Img 4</h3>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <div class="item">
                            <figure>
                                <a href="assets/media/gallery/gallery5.jpg" data-lightbox="gallery-set">
                                    <img src="assets/media/gallery/gallery5.jpg" alt="Gallery Img 5" loading="lazy">
                                    <div class="projectCaption">
                                        <h3>Gallery Img 5</h3>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <div class="item">
                            <figure>
                                <a href="assets/media/gallery/gallery6.jpg" data-lightbox="gallery-set">
                                    <img src="assets/media/gallery/gallery6.jpg" alt="Gallery Img 6" loading="lazy">
                                    <div class="projectCaption">
                                        <h3>Gallery Img 6</h3>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <div class="item">
                            <figure>
                                <a href="assets/media/gallery/gallery7.jpg" data-lightbox="gallery-set">
                                    <img src="assets/media/gallery/gallery7.jpg" alt="Gallery Img 7" loading="lazy">
                                    <div class="projectCaption">
                                        <h3>Gallery Img 7</h3>
                                    </div>
                                </a>
                            </figure>
                        </div>
                        <div class="item">
                            <figure>
                                <a href="assets/media/gallery/gallery8.jpg" data-lightbox="gallery-set">
                                    <img src="assets/media/gallery/gallery8.jpg" alt="Gallery Img 8" loading="lazy">
                                    <div class="projectCaption">
                                        <h3>Gallery Img 8</h3>
                                    </div>
                                </a>
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="collaborations">
            <div class="container">
                <div class="row">
                    <div class="pgHeader darkSection">
                        <div class="pgTitle">
                            <div class="pageSection">Team Up</div>
                            <h2>International & National Collaborations</h2>
                        </div>
                    </div>
                    <div class="swiper collaborationSwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <figure class="collaborationCard"> <img src="assets/media/collaborations/client1.jpg"
                                        alt=""></figure>
                            </div>
                            <div class="swiper-slide">
                                <figure class="collaborationCard"> <img src="assets/media/collaborations/client2.jpg"
                                        alt=""></figure>
                            </div>
                            <div class="swiper-slide">
                                <figure class="collaborationCard"> <img src="assets/media/collaborations/client3.jpg"
                                        alt=""></figure>
                            </div>
                            <div class="swiper-slide">
                                <figure class="collaborationCard"> <img src="assets/media/collaborations/client4.jpg"
                                        alt=""></figure>
                            </div>
                            <div class="swiper-slide">
                                <figure class="collaborationCard"> <img src="assets/media/collaborations/client5.jpg"
                                        alt=""></figure>
                            </div>
                            <div class="swiper-slide">
                                <figure class="collaborationCard"> <img src="assets/media/collaborations/client6.jpg"
                                        alt=""></figure>
                            </div>
                            <div class="swiper-slide">
                                <figure class="collaborationCard"> <img src="assets/media/collaborations/client7.jpg"
                                        alt=""></figure>
                            </div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </section>
        <section class="blogs">
            <div class="container">
                <div class="row">
                    <div class="pgHeader">
                        <div class="pgTitle">
                            <div class="pageSection">Barnes Writes</div>
                            <h2>Our Blogs</h2>
                            <p> A collection of articles capturing the spirit, ideas & expressions of Barnes. </p>
                        </div>
                        <p class=" d-none d-lg-block">
                            <a href="#" class="btn btn-primary">
                                View All <i class="ph-duotone ph-arrow-up-right"></i>
                            </a>
                        </p>
                    </div>
                    <div class="col-12 col-lg-5 col-xl-5 col-xxl-5 mb-3">
                        <div class="blogsContainer">
                            <div class="blogCard latest">
                                <figure><img src="assets/media/blogs/blog1.jpg"
                                        alt="Reflections, Stories & Insights from the Barnes Community"
                                        title="Reflections, Stories & Insights from the Barnes Community">
                                </figure>
                                <div class="blogContent cardContent">
                                    <div class="blogBody">
                                        <h3>Reflections, Stories & Insights from the Barnes Community
                                        </h3>
                                        <p>Explore experiences, thoughts & creative voices that reflect the vibrant
                                            life, learning & legacy at Barnes.</p>
                                        <a href="blog-details" class="btn btn-link">Read More <i
                                                class="ri-arrow-right-up-fill"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-7 col-xl-7 col-xxl-7 mb-3">
                        <div class="blogsContainer">
                            <div class="blogCard">
                                <figure><img src="assets/media/blogs/blog2.jpg"
                                        alt="Thoughtful Writings & Perspectives Beyond the Classroom Walls"
                                        title="Thoughtful Writings & Perspectives Beyond the Classroom Walls">
                                </figure>
                                <div class="blogContent cardContent">
                                    <div class="blogBody">
                                        <h3>Thoughtful Writings & Perspectives Beyond the Classroom Walls</h3>
                                        <p>A collection of blogs that dive into ideas, opinions & moments shaping our
                                            learners beyond academics.</p>
                                        <a href="blog-details" class="btn btn-link">Read More <i
                                                class="ri-arrow-right-up-fill"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="blogCard">
                                <figure><img src="assets/media/blogs/blog3.jpg"
                                        alt="Chronicles of Learning, Growth & Everyday Inspiration"
                                        title="Chronicles of Learning, Growth & Everyday Inspiration"></figure>
                                <div class="blogContent cardContent">
                                    <div class="blogBody">
                                        <h3>Chronicles of Learning, Growth & Everyday Inspiration</h3>
                                        <p>Journey through stories, reflections & achievements that capture the spirit
                                            of curiosity & creativity at Barnes.</p>
                                        <a href="blog-details" class="btn btn-link">Read More <i
                                                class="ri-arrow-right-up-fill"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class=" d-block d-lg-none text-center mt-4 mb-0">
                        <a href="blogs" class="btn btn-primary" data-aos="fade-up" data-aos-duration="700"
                            data-aos-delay="300">View
                            All <i class="ri-arrow-right-up-fill"></i></a>
                    </p>
                </div>

            </div>
        </section>
        <section class="alumni">
            <div class="container">
                <div class="row">
                    <div class="pgHeader">
                        <div class="pgTitle">
                            <div class="pageSection">Barnes Alumni</div>
                            <h2>Forever a Part of Barnes</h2>
                            <p> Celebrating the journeys, milestones, and lasting connections of those who once
                                walked the halls of Barnes. </p>
                        </div>
                        <p class=" d-none d-lg-block">
                            <a href="#" class="btn btn-primary">
                                View All <i class="ph-duotone ph-arrow-up-right"></i>
                            </a>
                        </p>
                    </div>
                    <div class="row">
                        <div class="col-lg-7 mb-4">
                            <div class="card rounded-4 shadow-sm h-100 position-relative">
                                <img src="https://example.com/fighter_jet.jpg"
                                    class="card-img-top rounded-4 h-100 object-fit-cover"
                                    alt="Fighter jet flying in the sky">
                                <button type="button"
                                    class="btn btn-primary btn-lg rounded-circle position-absolute top-50 start-50 translate-middle"
                                    data-bs-toggle="modal" data-bs-target="#videoModal" aria-label="Play video">
                                    <i class="bi bi-play-fill"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="d-grid gap-3">
                                <div class="card p-3 rounded-4 shadow-sm">
                                    <div class="d-flex align-items-center">
                                        <img src="https://example.com/anil_tipnis.jpg" class="rounded-circle me-3"
                                            alt="Anil Yashwant Tipnis" style="width: 60px; height: 60px;">
                                        <div>
                                            <h6 class="fw-bold mb-0">Anil Yashwant Tipnis</h6>
                                            <p class="text-primary mb-1">Air Chief Marshal</p>
                                            <p class="small text-muted mb-0">Barnes alumnus who led the Indian Air Force
                                                with distinction & dedication.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card p-3 rounded-4 shadow-sm">
                                    <div class="d-flex align-items-center">
                                        <img src="https://example.com/karambir_singh.jpg" class="rounded-circle me-3"
                                            alt="Admiral Karambir Singh" style="width: 60px; height: 60px;">
                                        <div>
                                            <h6 class="fw-bold mb-0">Admiral Karambir Singh</h6>
                                            <p class="text-primary mb-1">Chief of Naval staff</p>
                                            <p class="small text-muted mb-0">A proud Barnes graduate who served as Chief
                                                of
                                                Naval Staff with excellence.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card p-3 rounded-4 shadow-sm">
                                    <div class="d-flex align-items-center">
                                        <img src="https://example.com/almira_patel.jpg" class="rounded-circle me-3"
                                            alt="Almira Patel" style="width: 60px; height: 60px;">
                                        <div>
                                            <h6 class="fw-bold mb-0">Almira Patel</h6>
                                            <p class="text-primary mb-1">First Indian woman Engineer</p>
                                            <p class="small text-muted mb-0">Barnes alumna & India's first woman
                                                engineer,
                                                MIT graduate & environmental pioneer.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card p-3 rounded-4 shadow-sm">
                                    <div class="d-flex align-items-center">
                                        <img src="https://example.com/vinod_khanna.jpg" class="rounded-circle me-3"
                                            alt="Vinod Khanna" style="width: 60px; height: 60px;">
                                        <div>
                                            <h6 class="fw-bold mb-0">Vinod Khanna</h6>
                                            <p class="text-primary mb-1">Bollywood Actor</p>
                                            <p class="small text-muted mb-0">Renowned Bollywood actor who began his
                                                journey
                                                at Barnes.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </section>
        <section class="testimonials">
            <div class="container text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h1 class="display-1 text-danger opacity-50 mb-4">“</h1>
                        <div class="swiper swiper-testimonials">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide px-5">
                                    <blockquote class="blockquote">
                                        <p class="mb-4 lead fw-normal">Barnes nurtured my confidence & curiosity. The
                                            friendships, values & discipline I gained here continue to guide my
                                            professional journey.</p>
                                        <footer class="blockquote-footer">
                                            <span class="d-block fw-bold text-dark">Rhea D'Souza</span>
                                            <span class="d-block text-primary">Environmental Consultant</span>
                                        </footer>
                                    </blockquote>
                                </div>
                                <div class="swiper-slide px-5">
                                    <blockquote class="blockquote">
                                        <p class="mb-4 lead fw-normal">Another testimonial example to show the slide
                                            functionality.</p>
                                        <footer class="blockquote-footer">
                                            <span class="d-block fw-bold text-dark">John Doe</span>
                                            <span class="d-block text-primary">Web Developer</span>
                                        </footer>
                                    </blockquote>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4 align-items-center justify-content-center">
                    <div class="col-auto">
                        <div class="swiper-button-prev"></div>
                    </div>
                    <div class="col-auto">
                        <div class="swiper swiper-thumbs">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide rounded-circle overflow-hidden">
                                    <img src="https://example.com/rhea_dsouza.jpg" alt="Rhea D'Souza" class="img-fluid">
                                </div>
                                <div class="swiper-slide rounded-circle overflow-hidden">
                                    <img src="https://example.com/john_doe.jpg" alt="John Doe" class="img-fluid">
                                </div>
                                <div class="swiper-slide rounded-circle overflow-hidden">
                                    <img src="https://example.com/jane_smith.jpg" alt="Jane Smith" class="img-fluid">
                                </div>
                                <div class="swiper-slide rounded-circle overflow-hidden">
                                    <img src="https://example.com/david_jones.jpg" alt="David Jones" class="img-fluid">
                                </div>
                                <div class="swiper-slide rounded-circle overflow-hidden">
                                    <img src="https://example.com/sarah_wilson.jpg" alt="Sarah Wilson"
                                        class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="swiper-button-next"></div>
                    </div>
                </div>
            </div>
        </section>
        <section class="newsletter">
            <div class="container py-4">
                <div class="card bg-primary p-4 rounded-4 shadow-lg">
                    <div class="row">
                        <div class="col-lg-8">
                            <span class="badge bg-danger mb-2">Stay Notified!</span>
                            <h2 class="display-5 fw-bold text-white">Subscribe to Newsletter</h2>
                            <p class="lead text-muted">Your Information Will Be Kept Confidential At All Times.</p>
                            <form class="d-flex mt-4">
                                <input type="email" class="form-control form-control-lg me-2"
                                    placeholder="Enter Email Address" aria-label="Enter Email Address">
                                <button class="btn btn-danger btn-lg" type="submit">SUBSCRIBE</button>
                            </form>
                        </div>
                        <div class="col-lg-4 text-center mt-4 mt-lg-0">
                            <img src="https://googleusercontent.com/file_content/0" class="img-fluid"
                                alt="Mailbox with a paper plane and envelope">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="videoModalLabel">Video Title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe id="youtube-video" src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="highlightPopupModal" tabindex="-1" aria-labelledby="highlightPopupModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="highlightPopupModalLabel">Title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="assets/media/gallery/gallery.jpg" alt="Img Title" title="Img Title">
                </div>
            </div>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/scripts.php'; ?>
</body>

</html>