<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"
    integrity="sha512-Eak/29OTpb36LLo2r47IpVzPBLXnAMPAVypbSZiZ4Qkf8p/7S/XRG5xp7OKWPPYfJT6metI+IORkR5G8F900+g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/parallax/3.1.0/parallax.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.2.0/jquery.magnific-popup.min.js"></script>
<script src="https://unpkg.com/imagesloaded@5/imagesloaded.pkgd.min.js"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<!-- Loader -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var progressBar = document.querySelector(".progress-bar");
        var progress = 0;
        var interval = setInterval(function () {
            if (progress >= 100) {
                clearInterval(interval);
                setTimeout(function () {
                    document.querySelector(".progressLoader").style.display = "none";
                }, 500); 
            } else {
                progress++;
                progressBar.style.width = progress + "%";
                progressBar.parentElement.setAttribute("aria-valuenow", progress);
            }
        }, 20);
    });
</script>

<!-- Popup Gallery -->
<script>
    $(document).ready(function () {
        $('.popupGallery').magnificPopup({
            delegate: 'a',
            type: 'image',
            gallery: {
                enabled: true,
                navigateByImgClick: true,
                preload: [0, 1] // Preload 1 image before and after the current one
            },
            keyboard: {
                enabled: true,
                left: true,
                right: true,
                escKey: true,
                up: false,
                down: false
            },
            navigation: {
                arrowEl: true
            },
            mainClass: 'mfp-fade', // Add a smooth fade transition between slides
            removalDelay: 300, // Delay removal to allow the fade-out effect
        });
    });
</script>

<!-- Statistics -->
<script>
    const counters = document.querySelectorAll('.statisticsValue');
    let hasAnimated = false;

    function formatNumber(value) {
        if (value >= 1000) {
            let formatted = (value / 1000).toFixed(2);
            // Clean trailing zeros: 1.00k → 1k, 1.50k → 1.5k
            formatted = formatted.replace(/\.00$/, '').replace(/(\.\d)0$/, '$1');
            return `${formatted}k`;
        }
        return value.toString();
    }

    function animateCounter(el) {
        const target = +el.getAttribute('data-count');
        const speed = +el.getAttribute('data-speed') || 3000;
        const startTime = performance.now();

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / speed, 1);
            const current = Math.floor(progress * target);
            el.textContent = formatNumber(current);

            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                el.textContent = formatNumber(target);
            }
        }

        requestAnimationFrame(update);
    }

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !hasAnimated) {
                counters.forEach(animateCounter);
                hasAnimated = true;
            }
        });
    }, { threshold: 0.5 });

    const statsSection = document.querySelector('.statisticsSection');
    if (statsSection) {
        observer.observe(statsSection);
    }

</script>
<!-- Video -->
<script>
    var swiper = new Swiper(".videoSwiper", {
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>
<script>
    var swiper = new Swiper(".testimonial", {
        slidesPerView: 1,
        loop: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },
        spaceBetween: 20,
        breakpoints: {
            640: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            1024: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
        },
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var thumbsContainer = document.querySelector('.thumbs .swiper-wrapper');
        var thumbsSlides = thumbsContainer ? thumbsContainer.children.length : 0;

        if (thumbsSlides <= 1) {
            // Hide thumbs if only 1 image
            var thumbsElement = document.querySelector('.thumbs');
            if (thumbsElement) {
                thumbsElement.style.display = 'none';
            }
        } else {
            var swiper = new Swiper(".thumbs", {
                loop: true,
                slidesPerView: 3,
                spaceBetween: 10,
                breakpoints: {
                    640: {
                        slidesPerView: 3,
                        spaceBetween: 10,
                    },
                    768: {
                        slidesPerView: 4,
                        spaceBetween: 10,
                    },
                    1024: {
                        slidesPerView: 6,
                        spaceBetween: 10,
                    },
                },
                freeMode: true,
                watchSlidesProgress: true,
            });
            var swiper2 = new Swiper(".productPreview", {
                loop: true,
                spaceBetween: 10,
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                thumbs: {
                    swiper: swiper,
                },
            });
        }
    });
</script>

<script>
    var swiper = new Swiper(".customerSwiper", {
        slidesPerView: 1,
        loop: true,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },
        spaceBetween: 20,
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 2.1,
                spaceBetween: 20,
            },
            1024: {
                slidesPerView: 3.5,
                spaceBetween: 0,
            },
            1440: {
                slidesPerView: 3.5,
                spaceBetween: 0,
            },
        },
    });
</script>

<script>
    var swiper = new Swiper(".customer", {
        direction: "horizontal",
        slidesPerView: 1,
        spaceBetween: 0,
        breakpoints: {
            640: {
                slidesPerView: 1,
                spaceBetween: 0,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 0,
            },
            1024: {
                slidesPerView: 4,
                spaceBetween: 0,
            },
        },
        mousewheel: {
            forceToAxis: true,
            sensitivity: 1,
            releaseOnEdges: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
    });

    // Scroll handling only for last slide
    document.querySelector('.customer').addEventListener('wheel', function (e) {
        const isAtEnd = swiper.isEnd;    // True when last slide is fully visible
        const isScrollingDown = e.deltaY > 0;

        // Only intervene when at the end and scrolling down
        if (isAtEnd && isScrollingDown) {
            e.preventDefault(); // Prevent Swiper from handling this scroll
            swiper.mousewheel.disable(); // Temporarily disable Swiper's mousewheel

            // Re-enable after page has a chance to scroll
            setTimeout(() => {
                swiper.mousewheel.enable();
            }, 100);
        }
        // Do nothing otherwise - let Swiper handle its default behavior
    }, { passive: false }); // Changed to false since we're using preventDefault
</script>
<script>
    var swiper = new Swiper(".relatedProduct", {
        slidesPerView: 1,
        spaceBetween: 20,
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 20,
            },
            1024: {
                slidesPerView: 4,
                spaceBetween: 20,
            },
        },
    });
</script>
<script>
    document.getElementById('mainButton').addEventListener('click', function () {
        const actionButtons = document.querySelector('.actionButtons');
        const mainButton = document.getElementById('mainButton');

        actionButtons.classList.toggle('show');
        mainButton.classList.toggle('rotate');
    });

    // Close when clicking outside
    document.addEventListener('click', function (event) {
        const actionButtons = document.querySelector('.actionButtons');
        const mainButton = document.getElementById('mainButton');

        // Check if the click is outside both the mainButton and actionButtons
        if (!mainButton.contains(event.target) && !actionButtons.contains(event.target)) {
            // If actionButtons is visible, hide it and reset the button
            if (actionButtons.classList.contains('show')) {
                actionButtons.classList.remove('show');
                mainButton.classList.remove('rotate');
            }
        }
    });
</script>

<script>
    function resizeGridItem(item) {
        grid = document.getElementsByClassName("gridGallery")[0];
        rowHeight = parseInt(window.getComputedStyle(grid).getPropertyValue('grid-auto-rows'));
        rowGap = parseInt(window.getComputedStyle(grid).getPropertyValue('grid-row-gap'));
        rowSpan = Math.ceil((item.querySelector('figure').getBoundingClientRect().height + rowGap) / (rowHeight +
            rowGap));
        item.style.gridRowEnd = "span " + rowSpan;
    }

    function resizeAllGridItems() {
        allItems = document.getElementsByClassName("item");
        for (x = 0; x < allItems.length; x++) {
            resizeGridItem(allItems[x]);
        }
    }

    function resizeInstance(instance) {
        item = instance.elements[0];
        resizeGridItem(item);
    }

    window.onload = resizeAllGridItems();
    window.addEventListener("resize", resizeAllGridItems);

    allItems = document.getElementsByClassName("item");
    for (x = 0; x < allItems.length; x++) {
        imagesLoaded(allItems[x], resizeInstance);
    }
</script>

<script>
    (function () {
        var elements = document.querySelectorAll('img[data-src]');
        var index = 0;
        var lazyLoad = function () {
            if (index >= elements.length) return;
            var item = elements[index];
            if ((this.scrollY + this.innerHeight) > item.offsetTop) {
                var src = item.getAttribute("data-src");
                item.src = src;
                item.addEventListener('load', function () {
                    item.removeAttribute('data-src');
                });
                index++;
                lazyLoad();
            }
        };
        var init = function () {
            window.addEventListener('scroll', lazyLoad);
            lazyLoad();
        };
        return init();
    })();
</script>


<!-- Got o Top -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Get the button
        var mybutton = document.getElementById("goToTopBtn");

        // When the user scrolls down 20px from the top of the document, show the button
        window.onscroll = function () {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                mybutton.style.display = "block";
            } else {
                mybutton.style.display = "none";
            }
        };

        // When the user clicks on the button, scroll to the top of the document
        window.goToTop = function () {
            document.body.scrollTop = 0; // For Safari
            document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE, and Opera
        };
    });

</script>

<!-- Table Effects -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll("table").forEach(function (table) {
            table.classList.add("table", "table-striped", "table-hover"); // add whatever you want
        });
    });
</script>

<!-- Pause YT Video On Modal Close -->
<script>
    document.getElementById('statisticsVideo').addEventListener('hidden.bs.modal', function () {
        const iframe = document.getElementById('statisticsVdo');
        iframe.src = ''; // Stop the video
        iframe.src = iframe.dataset.src; // Reset src from data-src
    });
</script>

<!-- Print Current Year -->
<script>
    var currentYear = new Date().getFullYear();
    document.getElementById("year").textContent = currentYear;
</script>

<!-- Show Highlight Popup -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!localStorage.getItem('highlightPopupShown')) {
            setTimeout(function () {
                var modal = new bootstrap.Modal(document.getElementById('highlightPopupModal'));
                modal.show();
                // localStorage.setItem('highlightPopupShown', 'true');
            }, 10000);
        }
    });
</script>
<script>
    function generatePioneerHeadings(containerSelector, count) {
        const container = document.querySelector(containerSelector);
        if (container) {
            let html = '';
            for (let i = 0; i < count; i++) {
                html += '<h2>Pioneer</h2>';
            }
            container.innerHTML = html;
        }
    }
    generatePioneerHeadings('.linearText1', 10);
    generatePioneerHeadings('.linearText2', 10);
</script>