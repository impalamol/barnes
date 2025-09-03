<section class="topbar">
    <div class="container">
        <div class="row">
            <div class="topbarContent">
                <div class="quickLinks">
                    <a href="mailto:administrator@barnesschool.in"><i class="ph-duotone ph-envelope"></i>
                        administrator@barnesschool.in</a>
                    <div class="vr"></div>
                    <a href="tel:02534034261"><i class="ph-duotone ph-phone-call"></i> 0253 4034261</a>
                </div>

                <div class="social">
                    <a href="#" class="socialIcon"><i class="ph-duotone ph-linkedin-logo"></i></a>
                    <a href="#" class="socialIcon"><i class="ph-duotone ph-facebook-logo"></i></a>
                    <a href="#" class="socialIcon"><i class="ph-duotone ph-instagram-logo"></i></a>
                    <a href="#" class="socialIcon"><i class="ph-duotone ph-twitter-logo"></i></a>
                    <a href="#" class="socialIcon"><i class="ph-duotone ph-youtube-logo"></i></a>
                </div>

            </div>
        </div>
    </div>
</section>
<header>
    <div class="container d-none d-xl-block">
        <div class="row">
            <div class="headerContent">
                <div class="logo">
                    <img src="assets/media/barnes-logo2.png" alt="Barnes School & Junior College">
                </div>
                <div class="headerMenu">
                    <div class="headerLinks">
                        <a href="admissions"
                            class="headerLink <?php echo ($currentPage === 'admissions') ? 'active' : ''; ?>">Admissions</a>
                        <a href="latest-news"
                            class="headerLink <?php echo ($currentPage === 'latest-news') ? 'active' : ''; ?>">Latest
                            News</a>
                        <a href="school-calendar"
                            class="headerLink <?php echo ($currentPage === 'school-calendar') ? 'active' : ''; ?>">School
                            Calendar</a>
                    </div>
                    <a href="#" class="menuBtn" data-bs-toggle="modal" data-bs-target="#menuModal"><i
                            class="ph-duotone ph-list"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg d-block d-xl-none">
        <div class="container">
            <a class="navbar-brand d-block d-xl-none" href="#"><img src="assets/media/barnes-logo2.png"
                    alt="Barnes School & Junior College"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor01"
                aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarColor01">
                <ul class="navbar-nav gap-3 me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage === 'admissions') ? 'active' : ''; ?>"" href="
                            index">Admissions
                            <span class="visually-hidden">(current)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage === 'latest-news') ? 'active' : ''; ?>"
                            href="latest-news">Latest News</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage === 'school-calendar') ? 'active' : ''; ?>"
                            href="school-calendar">School Calendar</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="#" class="menuBtn" data-bs-toggle="modal" data-bs-target="#menuModal"><i
                                class="ph-duotone ph-list"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<div class="modal fade" id="menuModal" tabindex="-1" aria-labelledby="menuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="menuModalLabel">Modal title</h1>
                <button type="button" class="btn-close d-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="menu">
                    <a class="close-btn" data-bs-dismiss="modal" aria-label="Close"><i class="ph-duotone ph-x-circle"></i></a>
                    <div class="mainMenu">
                        <ul>
                            <li><a href="index">Home</a></li>
                            <li><a href="about">About</a></li>
                            <li> <a href="services">Services</a></li>
                            <li>
                                <a href="projects">Projects</a>
                            </li>
                            <!-- <li>
                <a href="our-work">Our Work</a>
              </li> -->
                            <li>
                                <a href="contact">Contact</a>
                            </li>
                        </ul>
                    </div>
                    <div class="menuContact">
                        <div class="contactDetail">
                            <span><i class="ri-map-pin-2-fill"></i> Visit Us</span>
                            <address>
                                Inficon Group, Prabhavati Hospital, New Renapur Naka, Latur, Maharashtra, India.
                            </address>
                        </div>
                        <div class="contactDetail">
                            <span><i class="ri-mail-fill"></i> Write Us</span>
                            <a href="mailto:inficongroup@gmail.com" title="Write Us Mail Now">
                                inficongroup@gmail.com
                            </a>
                        </div>
                        <div class="contactDetail">
                            <span><i class="ri-phone-fill"></i> Contact Us</span>
                            <div class="contactNumbers">
                                <a href="tel:+919765777766" title="Call Us Now">
                                    +91 97657 77766
                                </a>
                                <span>|</span>
                                <a href="tel:+911234567890" title="Call Us Now">
                                    +91 1234567890
                                </a>
                            </div>
                        </div>
                        <div class="contactDetail">
                            <span><i class="ri-user-heart-fill"></i> Follow Us</span>
                            <div class="social">
                                <a href="linkedin.com" title="Follow Us On LinkedIn">
                                    <i class="ri-linkedin-fill"></i>
                                </a>
                                <a href="facebook.com" title="Follow Us On Facebook">
                                    <i class="ri-facebook-fill"></i>
                                </a>
                                <a href="twitter.com" title="Follow Us On Twitter">
                                    <i class="ri-twitter-fill"></i>
                                </a>
                                <a href="instagram.com" title="Follow Us On Instagram">
                                    <i class="ri-instagram-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>