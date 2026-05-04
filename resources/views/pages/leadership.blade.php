@extends('layouts.app')
@section('content')

<x-page-title
    title="Leadership"
    background="{{ asset('images/leadership.png') }}">
    <a href="{{ url('/') }}">Home</a>
    <span>></span>
    <span>Leadership</span>
</x-page-title>


<section class="bg-[#2F6F63] pt-6 lg:pt-6 leader-section">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <!-- CEO IMAGE -->
            <div class="flex justify-center lg:justify-start re-body">
                <img
                    src="/images/ceo.png"
                    alt="CEO"
                    class="max-w-sm w-full object-cover" />
            </div>

            <!-- CONTENT -->
            <div class="text-white relative">

                <!-- Quote Icon -->
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 flex items-center justify-center rounded-full bg-white text-[#2F6F63] re-body">
                        <svg width="30" height="30" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M29 5.4375C28.0386 5.4375 27.1166 5.81942 26.4367 6.49924C25.7569 7.17906 25.375 8.10109 25.375 9.0625V19.9375C25.375 20.8989 25.7569 21.8209 26.4367 22.5008C27.1166 23.1806 28.0386 23.5625 29 23.5625C29.4807 23.5625 29.9417 23.7535 30.2816 24.0934C30.6215 24.4333 30.8125 24.8943 30.8125 25.375V27.1875C30.8125 28.1489 30.4306 29.0709 29.7508 29.7508C29.0709 30.4306 28.1489 30.8125 27.1875 30.8125C26.7068 30.8125 26.2458 31.0035 25.9059 31.3434C25.566 31.6833 25.375 32.1443 25.375 32.625V36.25C25.375 36.7307 25.566 37.1917 25.9059 37.5316C26.2458 37.8715 26.7068 38.0625 27.1875 38.0625C30.0717 38.0625 32.8378 36.9167 34.8773 34.8773C36.9167 32.8378 38.0625 30.0717 38.0625 27.1875V9.0625C38.0625 8.10109 37.6806 7.17906 37.0008 6.49924C36.3209 5.81942 35.3989 5.4375 34.4375 5.4375H29Z" stroke="#347366" stroke-width="3.625" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9.0625 5.4375C8.10109 5.4375 7.17906 5.81942 6.49924 6.49924C5.81942 7.17906 5.4375 8.10109 5.4375 9.0625V19.9375C5.4375 20.8989 5.81942 21.8209 6.49924 22.5008C7.17906 23.1806 8.10109 23.5625 9.0625 23.5625C9.5432 23.5625 10.0042 23.7535 10.3441 24.0934C10.684 24.4333 10.875 24.8943 10.875 25.375V27.1875C10.875 28.1489 10.4931 29.0709 9.81326 29.7508C9.13344 30.4306 8.21141 30.8125 7.25 30.8125C6.7693 30.8125 6.30828 31.0035 5.96837 31.3434C5.62846 31.6833 5.4375 32.1443 5.4375 32.625V36.25C5.4375 36.7307 5.62846 37.1917 5.96837 37.5316C6.30828 37.8715 6.7693 38.0625 7.25 38.0625C10.1342 38.0625 12.9003 36.9167 14.9398 34.8773C16.9792 32.8378 18.125 30.0717 18.125 27.1875V9.0625C18.125 8.10109 17.7431 7.17906 17.0633 6.49924C16.3834 5.81942 15.4614 5.4375 14.5 5.4375H9.0625Z" stroke="#347366" stroke-width="3.625" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </div>

                    <h3 class="text-2xl md:text-3xl font-medium re-split-heading">
                        Message from the CEO
                    </h3>
                </div>

                <!-- MESSAGE -->
                <p class="text-base md:text-lg leading-relaxed text-white/90 max-w-xl re-body">
                    "At Prime Space, our focus has always been on building trust through
                    operational excellence and transparent partnerships. We believe
                    that well-managed communities are the foundation of sustainable
                    cities. As we grow, our commitment remains to deliver value to our
                    clients, enhance living experiences, and contribute positively to
                    the communities we serve. Together with our dedicated team, we are
                    shaping the future of property management in the region".
                </p>

                <!-- SIGNATURE -->
                <div class="mt-8 re-body">
                    <p class="font-semibold text-lg">— Ahmed Al Noor</p>
                    <p class="text-sm text-white/70">CEO</p>
                </div>


            </div>
        </div>
    </div>
</section>



<section class="bg-white text-center">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] py-6 md:py-12 text-center">
        <div class="re-body flex items-center justify-center gap-4 text-base text-[#838f8a] mb-4">
            <img src="/images/build-icon.png" alt="Who we are" />
            <span>Our Process</span>
        </div>
        <h2 class="w-[50%] mx-auto re-split-heading text-[#062623] h3-font text-2xl md:text-3xl lg:text-5xl font-medium leading-none mb-3">
            Expert visionaries driving
            real estate excellence
        </h2>
    </div>
</section>


<section class="pt-0 pb-20">
    <div class="container mx-auto px-6 lg:px-20">

        <!-- GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- CARD -->
            <div class="bg-[#FFF9F1] rounded-xl p-6 text-center re-body">
                <div class="bg-white rounded-xl p-6 mb-5">
                    <img
                        src="{{ asset('images/ceo.png') }}"
                        alt="Salman Ullah Baig"
                        class="mx-auto w-full max-w-[220px] object-contain" />
                </div>

                <h3 class="text-xl font-medium text-[#062623]">
                    Salman Ullah Baig
                </h3>
                <p class="text-base text-[#000000CC] mt-1">
                    CEO & Managing Director
                </p>
            </div>

            <!-- DUPLICATE CARD -->
            <div class="bg-[#FFF9F1] rounded-xl p-6 text-center re-body">
                <div class="bg-white rounded-xl p-6 mb-5">
                    <img
                        src="{{ asset('images/ceo.png') }}"
                        alt="Salman Ullah Baig"
                        class="mx-auto w-full max-w-[220px] object-contain" />
                </div>

                <h3 class="text-xl font-medium text-[#062623]">
                    Salman Ullah Baig
                </h3>
                <p class="text-base text-[#000000CC] mt-1">
                    CEO & Managing Director
                </p>
            </div>

            <div class="bg-[#FFF9F1] rounded-xl p-6 text-center re-body">
                <div class="bg-white rounded-xl p-6 mb-5">
                    <img
                        src="{{ asset('images/ceo.png') }}"
                        alt="Salman Ullah Baig"
                        class="mx-auto w-full max-w-[220px] object-contain" />
                </div>

                <h3 class="text-xl font-medium text-[#000000CC]">
                    Salman Ullah Baig
                </h3>
                <p class="text-base text-gray-600 mt-1">
                    CEO & Managing Director
                </p>
            </div>

            <div class="bg-[#FFF9F1] rounded-xl p-6 text-center re-body">
                <div class="bg-white rounded-xl p-6 mb-5">
                    <img
                        src="{{ asset('images/ceo.png') }}"
                        alt="Salman Ullah Baig"
                        class="mx-auto w-full max-w-[220px] object-contain" />
                </div>

                <h3 class="text-xl font-medium text-[#000000CC]">
                    Salman Ullah Baig
                </h3>
                <p class="text-base text-gray-600 mt-1">
                    CEO & Managing Director
                </p>
            </div>

            <div class="bg-[#FFF9F1] rounded-xl p-6 text-center re-body">
                <div class="bg-white rounded-xl p-6 mb-5">
                    <img
                        src="{{ asset('images/ceo.png') }}"
                        alt="Salman Ullah Baig"
                        class="mx-auto w-full max-w-[220px] object-contain" />
                </div>

                <h3 class="text-xl font-medium text-[#000000CC]">
                    Salman Ullah Baig
                </h3>
                <p class="text-base text-gray-600 mt-1">
                    CEO & Managing Director
                </p>
            </div>

            <div class="bg-[#FFF9F1] rounded-xl p-6 text-center re-body">
                <div class="bg-white rounded-xl p-6 mb-5">
                    <img
                        src="{{ asset('images/ceo.png') }}"
                        alt="Salman Ullah Baig"
                        class="mx-auto w-full max-w-[220px] object-contain" />
                </div>

                <h3 class="text-xl font-medium text-[#000000CC]">
                    Salman Ullah Baig
                </h3>
                <p class="text-base text-gray-600 mt-1">
                    CEO & Managing Director
                </p>
            </div>

        </div>
    </div>
</section>


<!--Footer Top -->
<section class="relative bg-[#072B27] overflow-hidden">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] pt-8 sm:pt-16 pb-6 sm:pb-25">

        <!-- TOP CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-16 items-start">

            <!-- LEFT HEADING -->
            <h2 class="re-split-heading text-white text-3xl lg:text-5xl xl:text-5xl font-medium leading-none w-[70%]">
                Join Our Leadership Journey
            </h2>

            <!-- RIGHT CONTENT -->
            <div class="max-w-md lg:ml-auto">
                <p class="font-14-1 re-body text-white/80 mb-5 sm:mb-8 leading-relaxed">
                    Explore career opportunities to work alongside our leadership team and shape the future of Prime Space.
                </p>

                <!-- CTA BUTTON -->
                <a href="#"
                    class="re-body btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                    <span>View Career Opportunities</span>

                    <span
                        class="flex items-center justify-center
w-9 h-9 rounded-full
bg-white text-[#0E3B34]
transition-transform duration-300 ease-out
group-hover:translate-x-1">
                        <svg width="13" height="20" viewBox="0 0 13 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.6351 9.78278L6.61327 19.5641L1.24963e-05 19.5641L1.53881 16.666L2.59869 14.673L5.19364 9.77829L2.59869 4.89176L1.33514e-05 -5.52299e-07L6.61327 -2.63224e-07L12.6351 9.78278Z" fill="url(#paint0_linear_5026_1319)" />
                            <defs>
                                <linearGradient id="paint0_linear_5026_1319" x1="6.31757" y1="-2.76149e-07" x2="6.31757" y2="19.5641" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#062623" />
                                    <stop offset="1" stop-color="#BCA78A" />
                                </linearGradient>
                            </defs>
                        </svg>

                    </span>
                </a>
            </div>

        </div>
    </div>

    <div class="relative overflow-hidden w-full">

        <!-- DESKTOP -->
        <div class="hidden sm:block">
            <div class="flex w-max marquee gap-0">
                <img src="/images/cta-bg.png" class="shrink-0" />
                <img src="/images/cta-bg.png" class="shrink-0" />
                <img src="/images/cta-bg.png" class="shrink-0" />
                <img src="/images/cta-bg.png" class="shrink-0" />
            </div>
        </div>

        <!-- MOBILE -->
        <div class="block sm:hidden">
            <div class="flex w-max marquee gap-0">
                <img src="/images/mob-1.png" class="shrink-0" />
                <img src="/images/mob-1.png" class="shrink-0" />
                <img src="/images/mob-1.png" class="shrink-0" />
                <img src="/images/mob-1.png" class="shrink-0" />
            </div>
        </div>

    </div>


</section>
<!--Footer Top -->



@endsection