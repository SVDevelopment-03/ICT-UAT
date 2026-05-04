<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
    dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">



<head>
    <title>{{ $model->seo_title ?? config('app.name') }}</title>

    <meta name="description" content="{{ $model->seo_description ?? '' }}">


    @if(!empty($model->seo_keywords))
    <meta name="keywords" content="{{ $model->seo_keywords }}">
    @endif

    @if(!empty($model->seo_schema))

    {!! $model->seo_schema !!}

    @endif




    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Site Icon -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="{{ asset('images/icon.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@26.4.0/build/css/intlTelInput.css">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- GLightbox -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">

    {!! $settings->header_code !!}
</head>

<body class="antialiased bg-white text-gray-800" id="main-content">
    {!! $settings->body_code !!}


    <!-- <div id="page-loader">
        <div class="loader-row">
            <div class="loader-left">Loading</div>
            <img
                src="/images/logo.svg"
                alt="Logo"
                class="loader-logo" />

            <div class="loader-right" id="loader-percent">0%</div>
        </div>
    </div> -->


    @if (request()->is('/') || request()->is('ar'))
    <div id="page-loader">
        <div class="loader-row">
            <div class="loader-left">Loading</div>

            <img
                src="{{ getMediaUrl($settings->logo) }}"
                alt="Logo"
                class="loader-logo" />

            <div class="loader-right" id="loader-percent">0%</div>
        </div>
    </div>
    @endif








    @include('layouts.header')

    <main>

        @yield('content')
    </main>

    @include('layouts.footer')

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- GSAP -->
    <script src="https://unpkg.com/gsap@3/dist/gsap.min.js"></script>
    <script src="https://unpkg.com/gsap@3/dist/ScrollTrigger.min.js"></script>


    <script>
        function portfolioTabs() {
            return {
                activeTab: 'All',
                currentIndex: 0,
                slideWidth: 85,
                items: [],

                async init() {
                    this.updateSlideWidth();
                    await this.loadItems();

                    window.addEventListener('resize', () => {
                        this.updateSlideWidth();
                        this.currentIndex = 0;
                    });
                },

                async loadItems() {
                    try {
                        const response = await fetch('/api/properties?lang={{ app()->getLocale() }}');
                        this.items = await response.json();
                    } catch (error) {
                        console.error('Properties load failed:', error);
                    }
                },


                get tabs() {
                    const categories = [...new Set(this.items.map(i => i.category))];
                    return ['All', ...categories];
                },

                updateSlideWidth() {
                    this.slideWidth = window.innerWidth >= 1024 ? 33.333 : 85;
                },

                filteredItems() {
                    return this.activeTab === 'All' ?
                        this.items :
                        this.items.filter(i => i.category === this.activeTab);
                },

                next() {
                    if (this.currentIndex < this.filteredItems().length - 1) {
                        this.currentIndex++;
                    }
                },

                prev() {
                    if (this.currentIndex > 0) {
                        this.currentIndex--;
                    }
                }
            }
        }
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const video = document.getElementById("heroVideo");

            if (!video) return;

            video.muted = true; // force mute
            video.setAttribute("muted", "");
            video.setAttribute("playsinline", "");
            video.setAttribute("webkit-playsinline", "");

            const playPromise = video.play();

            if (playPromise !== undefined) {
                playPromise.catch(() => {
                    // iOS fallback: try again on first user interaction
                    document.addEventListener("touchstart", () => {
                        video.play();
                    }, {
                        once: true
                    });
                });
            }
        });
    </script>



    <script>
        if (document.querySelector(".process-right-wrapper")) {

            const buttons = document.querySelectorAll(".step-btn");
            const cards = document.querySelectorAll(".card");

            let currentIndex = 0;
            let autoSlideInterval;

            function activateStep(index) {
                buttons.forEach(b => b.classList.remove("active"));
                cards.forEach(c => c.classList.remove("active"));

                buttons[index].classList.add("active");
                cards[index].classList.add("active");
                currentIndex = index;
            }

            function startAutoSlide() {
                autoSlideInterval = setInterval(() => {
                    currentIndex = (currentIndex + 1) % cards.length;
                    activateStep(currentIndex);
                }, 3000);
            }

            buttons.forEach(btn => {
                btn.addEventListener("click", () => {
                    const index = parseInt(btn.dataset.step);
                    activateStep(index);
                    clearInterval(autoSlideInterval);
                    startAutoSlide();
                });
            });

            startAutoSlide();
        }
    </script>





    <div
        x-data="scrollTopProgress()"
        x-init="init()"
        x-show="visible"
        x-transition
        class="fixed bottom-8 right-4 z-50">
        <button
            @click="scrollToTop"
            class="relative w-10 h-10 rounded-full bg-white shadow-md
           flex items-center justify-center cursor-pointer"
            aria-label="Scroll to top">

            <!-- Progress Ring -->
            <svg class="absolute inset-0 w-full h-full -rotate-90">
                <circle
                    cx="20"
                    cy="20"
                    r="16"
                    stroke="#E5E7EB"
                    stroke-width="3"
                    fill="none" />
                <circle
                    cx="20"
                    cy="20"
                    r="16"
                    stroke="#062623"
                    stroke-width="3"
                    fill="none"
                    stroke-linecap="round"
                    :stroke-dasharray="circumference"
                    :stroke-dashoffset="dashOffset" />
            </svg>

            <!-- Arrow -->
            <svg
                class="w-4 h-4 text-[#062623] relative"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M5 15l7-7 7 7" />
            </svg>

        </button>

    </div>
    <script>
        function scrollTopProgress() {
            return {
                visible: false,
                progress: 0,
                circumference: 2 * Math.PI * 24,

                get dashOffset() {
                    return this.circumference * (1 - this.progress)
                },

                init() {
                    window.addEventListener('scroll', () => {
                        const scrollTop = window.scrollY
                        const docHeight =
                            document.documentElement.scrollHeight - window.innerHeight

                        this.progress = docHeight > 0 ? scrollTop / docHeight : 0
                        this.visible = scrollTop > 200
                    })
                },

                scrollToTop() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    })
                }
            }
        }
    </script>
    <script>
        gsap.utils.toArray(".re-body").forEach(el => {
            gsap.to(el, {
                y: 0,
                opacity: 1,
                duration: 0.8,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: el,
                    start: "top 88%"
                }
            })
        })
    </script>


    <script>
        document.querySelectorAll(".re-split-heading").forEach((heading) => {
            const words = heading.innerText.trim().split(" ");
            heading.innerHTML = "";

            words.forEach(word => {
                const span = document.createElement("span");
                span.className = "re-word";
                span.innerHTML = word + "&nbsp;";
                heading.appendChild(span);
            });

            const observer = new IntersectionObserver(
                ([entry]) => {
                    if (entry.isIntersecting) {
                        heading.querySelectorAll(".re-word").forEach((word, i) => {
                            setTimeout(() => {
                                word.classList.add("is-visible");
                            }, i * 100);
                        });
                        observer.disconnect();
                    }
                }, {
                    threshold: 0.6
                }
            );

            observer.observe(heading);
        });
    </script>





    <script>
        document.addEventListener("DOMContentLoaded", () => {

            const revealElements = document.querySelectorAll(".re-image-wipe");

            function revealOnView() {
                revealElements.forEach(el => {
                    if (el.classList.contains("is-visible")) return;

                    const rect = el.getBoundingClientRect();
                    const windowHeight = window.innerHeight || document.documentElement.clientHeight;

                    // reveal when element enters viewport
                    if (rect.top < windowHeight * 0.85 && rect.bottom > 0) {
                        el.classList.add("is-visible");
                    }
                });
            }

            // run on load
            revealOnView();

            // run on scroll
            window.addEventListener("scroll", revealOnView, {
                passive: true
            });
        });
    </script>




    <!-- STICKY SOCIAL ICONS -->
    <div x-data="{ open: false }"
        class="fixed bottom-8 left-3 z-50 flex flex-col items-start gap-3">

        <!-- TOGGLE BUTTON -->
        <button @click="open = !open"
            class="md:hidden w-10 h-10 rounded-full bg-[#062623] text-white flex items-center justify-center shadow-lg">
            <svg class="w-5 h-5 transition-transform"
                :class="{ 'rotate-45': open }"
                fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 5v14M5 12h14" />
            </svg>
        </button>

        <!-- ICON STACK -->
        <div class="flex flex-col gap-3"
            :class="{ 'hidden md:flex': !open, 'flex': open }">

            @foreach($settings->social_links ?? [] as $social)

            @php
            $name = strtolower($social['name']);
            @endphp

            <a href="{{ $social['url'] }}" target="_blank"
                class="w-10 h-10 rounded-full bg-white shadow-md
                flex items-center justify-center
                transition-all duration-300

                @if($name == 'facebook') hover:bg-[#1877F2] hover:text-white @endif
                @if($name == 'instagram') hover:bg-gradient-to-tr hover:from-pink-500 hover:to-yellow-400 hover:text-white @endif
                @if($name == 'twitter') hover:bg-black hover:text-white @endif
                @if($name == 'youtube') hover:bg-[#FF0000] hover:text-white @endif
                ">

                {{-- ICON SWITCH --}}
                @if($name == 'facebook')
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M22 12.07C22 6.48 17.52 2 11.93 2S2 6.48 2 12.07c0 5.03 3.66 9.2 8.44 9.93v-7.03H7.9v-2.9h2.54V9.85c0-2.5 1.5-3.88 3.8-3.88 1.1 0 2.25.2 2.25.2v2.47h-1.27c-1.25 0-1.64.78-1.64 1.58v1.9h2.79l-.45 2.9h-2.34v7.03C18.34 21.27 22 17.1 22 12.07z" />
                </svg>
                @elseif($name == 'instagram')
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M7.75 2h8.5C19.44 2 22 4.56 22 7.75v8.5C22 19.44 19.44 22 16.25 22h-8.5C4.56 22 2 19.44 2 16.25v-8.5C2 4.56 4.56 2 7.75 2zm0 2A3.75 3.75 0 004 7.75v8.5A3.75 3.75 0 007.75 20h8.5A3.75 3.75 0 0020 16.25v-8.5A3.75 3.75 0 0016.25 4h-8.5z"></path>
                    <path d="M12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"></path>
                    <circle cx="17.5" cy="6.5" r="1.5"></circle>
                </svg>
                @elseif($name == 'twitter')
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18.36 2H21.7l-7.3 8.35L23 22h-6.6l-5.2-6.7L5.4 22H2l7.8-8.9L1 2h6.7l4.7 6.1L18.36 2z" />
                </svg>
                @elseif($name == 'youtube')
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M23.5 6.2s-.2-1.7-.9-2.5c-.8-.9-1.7-.9-2.1-1C17.6 2.4 12 2.4 12 2.4s-5.6 0-8.5.3c-.4.1-1.3.1-2.1 1-.7.8-.9 2.5-.9 2.5S.3 8.2.3 10.3v1.4c0 2.1.2 4.1.2 4.1s.2 1.7.9 2.5c.8.9 1.9.9 2.4 1 1.7.2 7.2.3 7.2.3s5.6 0 8.5-.3c.4-.1 1.3-.1 2.1-1 .7-.8.9-2.5.9-2.5s.2-2 .2-4.1v-1.4c0-2.1-.2-4.1-.2-4.1zM9.8 14.7V7.9l6.3 3.4-6.3 3.4z" />
                </svg>
                @endif

            </a>

            @endforeach

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    <script>
        new Swiper('.interior-gallery-swiper', {
            slidesPerView: '1',
            spaceBetween: 24,
            freeMode: true,
            navigation: {
                nextEl: ".interior-next",
                prevEl: ".interior-prev",
            },
            grabCursor: true,
            mousewheel: {
                forceToAxis: true
            }
        });


        new Swiper('.exterior-gallery-swiper', {
            slidesPerView: '1',
            spaceBetween: 24,
            freeMode: true,
            navigation: {
                nextEl: ".exterior-next",
                prevEl: ".exterior-prev",
            },
            grabCursor: true,
            mousewheel: {
                forceToAxis: true
            }
        });
    </script>
    <script>
        GLightbox({
            selector: '.glightbox-interior',
            touchNavigation: true,
            loop: true
        });
        GLightbox({
            selector: '.glightbox-exterior',
            touchNavigation: true,
            loop: true
        });
    </script>


    <script>
        var swiper = new Swiper(".partial-swiper", {
            slidesPerView: "5",
            spaceBetween: 30,
            navigation: {
                nextEl: '.amenity-next',
                prevEl: '.amenity-prev',
            },
            grabCursor: true,

            /* IMPORTANT */
            centeredSlides: false,

            /* Left aligned start */
            slidesOffsetBefore: 100,

            /* Allows right overflow */
            slidesOffsetAfter: 120,

            breakpoints: {
                0: {
                    spaceBetween: 10,
                    slidesOffsetBefore: 10,
                    slidesPerView: "2",
                },
                768: {
                    slidesOffsetAfter: 80,
                    slidesPerView: "3",
                },
                1280: {
                    slidesOffsetAfter: 160,
                    slidesPerView: "6",
                },
            },
        });
    </script>



    @if (request()->is('/') || request()->is('ar'))
    <script>
        document.body.style.overflow = "hidden";

        const loader = document.getElementById("page-loader");
        const percentEl = document.getElementById("loader-percent");

        let progress = 0;

        const fakeProgress = setInterval(() => {
            if (progress < 90) {
                progress += Math.floor(Math.random() * 3) + 1;
                percentEl.textContent = progress + "%";
            }
        }, 60);

        window.addEventListener("load", function() {
            clearInterval(fakeProgress);
            percentEl.textContent = "100%";

            loader.style.transition = "opacity 0.5s ease";
            loader.style.opacity = "0";

            setTimeout(() => {
                loader.style.display = "none";
                document.body.style.overflow = "auto";
            }, 500);
        });
    </script>
    @endif


    <script>
        const heroBg = document.getElementById("heroBg");

        const swiperBg = new Swiper(".BgSwiper", {
            loop: true,
            navigation: {
                nextEl: ".btn-left",
                prevEl: ".btn-right",
            },
            on: {
                init() {
                    heroBg.style.backgroundImage =
                        `url(${document.querySelector(".BgSwiper .swiper-slide-active").dataset.bg})`;
                },
                slideChangeTransitionStart() {
                    heroBg.style.backgroundImage =
                        `url(${document.querySelector(".BgSwiper .swiper-slide-active").dataset.bg})`;
                }
            }
        });
    </script>

    @livewireScripts



    <script>
        const filterSection = document.querySelector('.sticky-search');

        if (filterSection) {
            const stickyOffset = filterSection.offsetTop;

            window.addEventListener('scroll', () => {
                if (window.scrollY > stickyOffset) {
                    filterSection.classList.add('is-sticky');
                } else {
                    filterSection.classList.remove('is-sticky');
                }
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@26.4.0/build/js/intlTelInput.min.js"></script>

    <script>
        const input = document.querySelector("#phone");

        window.intlTelInput(input, {
            initialCountry: "ae",
            separateDialCode: true,
            preferredCountries: ["ae", "in", "us"],

            loadUtils: () =>
                import("https://cdn.jsdelivr.net/npm/intl-tel-input@26.4.0/build/js/utils.js")
        });
    </script>






    {!! $settings->footer_code !!}

    <script>
        function searchComponent() {
            return {
                openSearch: false,
                query: '',
                results: [],

                fetchSuggestions() {
                    if (this.query.length < 2) {
                        this.results = [];
                        return;
                    }

                    fetch(`/api/search-suggestions?search=${this.query}`)
                        .then(res => res.json())
                        .then(data => {
                            this.results = data;
                        });
                },

                selectSuggestion(item) {
                    this.results = [];

                    // If it's a property → go to property page
                    if (item.link) {
                        window.location.href = item.link;
                    } else {
                        // If it's just keyword → fallback to search page
                        this.query = item.title;
                        this.$el.submit();
                    }
                }
            }
        }
    </script>



</body>


</html>