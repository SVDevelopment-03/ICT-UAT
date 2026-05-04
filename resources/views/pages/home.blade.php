@extends('layouts.app')

@section('content')


@php
$locale = app()->getLocale();
$hero = null;
foreach ($page->content ?? [] as $block) {
if (($block['type'] ?? null) === 'hero') {
$hero = $block['data'];
break;}}
if ($hero) {
$heroTitle = $hero['hero_title'][$locale] ?? '';
$heroSmallText = $hero['hero_small_text'][$locale] ?? '';
$ctaText = $hero['cta_text'][$locale] ?? '';
$ctaLink = $hero['cta_link'][$locale] ?? '#';
$bgVideo =
$hero['hero_background_video']
?? $hero['Hero Background Video']
?? null;
$smallVideoCover = $hero['hero_small_video_cover'] ?? null;
$titleLines = preg_split('/\r\n|\r|\n/', trim($heroTitle));
}
@endphp





<section class="relative h-screen min-h-[700px] overflow-hidden pt-[130px]">

    <video
        id="heroVideo"
        autoplay
        muted
        loop
        playsinline
        preload="auto"
        class="absolute inset-0 w-full h-full object-cover pointer-events-none">
        <source src="{{ asset('storage/' . $bgVideo) }}" type="video/mp4" />
    </video>

    <!-- OVERLAY -->
    <div class="absolute inset-0 bg-[#062623]/70"></div>

    <!-- CONTENT -->
    <div class="relative z-10 container mx-auto px-3 sm:px-6 lg:px-[80px] h-full flex items-center">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-16 w-full">

            <!-- LEFT CONTENT -->
            <div>
                <h1 class="text-white text-5xl md:text-6xl xl:text-6xl font-regular leading-none mb-7">
                    @foreach($titleLines as $index => $line)
                    <div class="re-split-heading line-1
            {{ $index === 1 ? 'font-bold text-[#fff9f1] italic' : '' }}">
                        @if($index === 1)
                        <i>{{ $line }}</i>
                        @else
                        {{ $line }}
                        @endif
                    </div>
                    @endforeach
                </h1>


                <!-- CTA -->
                <a href="{{ $ctaLink }}"
                    class="btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C] re-body">

                    <span>{{ $ctaText }}</span>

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

                <!-- SEARCH -->
                <!-- <div class="mt-12 max-w-lg re-body">
                    <div class="flex items-center gap-3 border-b border-white/40 pb-3">
                        <svg class="w-5 h-5 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="M21 21l-4.3-4.3"></path>
                        </svg>
                        <input
                            type="text"
                            placeholder="Search Properties..."
                            class="w-full bg-transparent text-white placeholder-white/70 focus:outline-none" />
                    </div>
                </div> -->

                <div class="mt-12 max-w-lg re-body">

                    <form
                        action="{{ route(app()->getLocale() === 'ar' ? 'ar.properties.search' : 'properties.search') }}"
                        method="GET">

                        <div class="flex items-center gap-3 border-b border-white/40 pb-3">

                            <svg class="w-5 h-5 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="M21 21l-4.3-4.3"></path>
                            </svg>

                            <input
                                type="text"
                                name="search"
                                placeholder="Search Properties..."
                                value="{{ request('search') }}"
                                class="w-full bg-transparent text-white placeholder-white/70 focus:outline-none"
                                required />

                        </div>

                    </form>

                </div>
            </div>

            <!-- RIGHT FLOATING CARD -->
            <div class="lg:flex items-center justify-end re-body" style="align-items:flex-end;">
                <div class="bg-white/20 gap-4 sm:gap-0 sm:backdrop-blur-md rounded-2xl p-5 sm:p-5 max-w-sm text-white flex flex-col mflex-row bg-box">

                    <p class="text-base text-white/80 sm:mb-3 ">
                        {{$heroSmallText}}
                    </p>

                    <div class="relative rounded-xl overflow-hidden re-image-wrap">
                        <img
                            src="{{ asset('storage/' . $smallVideoCover) }}"
                            alt="Portfolio"
                            class="w-full h-48 object-cover re-image-wipe re-wipe-left" />

                        <!-- Play Button -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <!-- <div class="w-14 h-14 rounded-full flex items-center justify-center text-[#062623] text-xl cursor-pointer">
                                <img src="/images/play-icon.png" />
                            </div> -->
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
    <!-- SCROLL INDICATOR -->
    <a href="#home"
        class="hidden md:block absolute bottom-[120px] left-1/2 -translate-x-1/2
          z-40 animate-bounce opacity-90">
        <img src="/images/bottom.svg"
            class="w-6 mx-auto cursor-pointer" />
    </a>

</section>














<!--Who We Are Section-->
<section class="bg-[#FBF6EE] py-8 md:py-10 lg:py-10 who-we-are" id="home">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <!-- LEFT CONTENT -->
            <div>

                <!-- Small label -->
                <div class="flex items-center gap-4 text-base text-[#838f8a] mb-4 re-body">
                    <svg width="23" height="31" viewBox="0 0 23 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g opacity="0.5">
                            <path d="M17.011 11.6675V30.024H22.6813V14.6724L21.7971 14.2047L17.011 11.6675Z" fill="#062623" />
                            <path d="M11.3471 0L0 6.99663V30.024V30.0304H5.67034V30.024V29.1462V22.4892L11.3407 21.5025V1.04437H11.3471L20.1826 6.49687L21.7972 7.48998L22.6814 8.02818V6.99663L11.3471 0Z" fill="#062623" />
                        </g>
                    </svg>
                    <span>Who We Are</span>
                </div>

                <!-- Heading -->
                <h2 class="re-split-heading text-3xl lg:text-5xl font-medium text-[#062623] leading-none mb-7 sm:mb-10">Prime Space Properties manages ICT's properties in the UAE.</h2>

                <div class="block lg:hidden relative flex justify-end mb-7 re-image-wrap">
                    <img
                        src="/images/building-mob.png"
                        alt="Prime Space Building"
                        class="w-[100%] h-[337px] object-cover rounded-xl shadow-lg re-image-wipe re-wipe-left" />
                </div>
                <!-- Vision & Mission -->
                <div class="grid grid-cols-2 sm:grid-cols-2 gap-4 sm:gap-8 pb-2 sm:pb-0 mb-10">

                    <!-- Vision -->
                    <div class="re-body">
                        <h4 class="text-lg sm:text-2xl font-regular  text-[#062623] mb-3 sm:mb-2 re-split-heading">
                            Vision
                        </h4>
                        <p class="text-m-body text-sm sm:text-base text-[#000000CC] leading-relaxed font-regular w-[90%]">
                            Reshape UAE real estate management by creating sustainable
                            environments where businesses thrive, communities grow,
                            and property values rise.
                        </p>
                    </div>

                    <!-- Mission -->
                    <div class="re-body">
                        <h4 class="text-lg sm:text-2xl font-regular text-[#062623] mb-3 sm:mb-2 re-split-heading">
                            Mission
                        </h4>
                        <p class="text-m-body text-sm sm:text-base text-[#000000CC] leading-relaxed font-regular w-[90%] ">
                            Boost property value and satisfaction with ethical management
                            and service excellence. We ensure owners' confidence and
                            tenants' reliability.
                        </p>
                    </div>

                </div>

                <!-- Button -->

                <a href="/about-us/"
                    class="re-body btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                    <span>Read our story</span>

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
            <!-- RIGHT IMAGE -->
            <div class="relative justify-end hidden lg:flex re-image-wrap">
                <img
                    src="/images/building.png"
                    alt="Prime Space Building"
                    class="w-[70%] h-[600px] lg:h-[620px] object-cover rounded-xl shadow-lg re-image-wipe re-wipe-left" />
            </div>

        </div>
    </div>
</section>
<!--Who We Are Section-->

<!--Stats Section-->
<section class="relative overflow-hidden">

    <!-- Pattern Background -->
    <div class="absolute inset-0 bg-[url('https://srv1208808.hstgr.cloud/images/mob-bg1.png')] sm:bg-[url('https://srv1208808.hstgr.cloud/images/bg2.png')] bg-repeat opacity-80"></div>

    <div class="relative container mx-auto px-3 sm:px-6 lg:px-[80px] py-12 md:py-15 lg:py-15">
        <div class="grid grid-cols-1 lg:grid-cols-[55%_45%] items-center gap-8 sm:gap-14">

            <!-- LEFT CONTENT -->
            <div class="text-center sm:text-left">
                <h2 class="md:w-[80%] re-split-heading text-4xl sm:text-5xl lg:text-[60px] font-regular text-[#0E3B34] mb-6 sm:mb-10" style="line-height: 1;">
                    Explore the Number Behind Our Business Success
                </h2>

                <a href="/contact-us/"
                    class="re-body btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                    <span>Get in touch</span>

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

            <!-- RIGHT STATS CARD -->
            <div class="relative w-full sm:max-w-xl mx-auto lg:mx-0">
                <div class="relative space-y-[-14px]">

                    <!-- Card 1 -->
                    <div
                        class="card-v2 relative z-40 rounded-2xl bg-[#C8B291] px-8 py-6 shadow-lg
transition-all duration-300 ease-out
hover:-translate-y-3 hover:scale-[1.03] hover:shadow-2xl hover:z-[100]">
                        <div class="flex justify-between items-center re-body">
                            <span class="text-3xl font-regular text-white">150+</span>
                            <span class="text-white text-lg">Properties Managed</span>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div
                        class="card-v2 relative z-50 rounded-2xl bg-[#0B2E28] px-8 py-6 shadow-lg
transition-all duration-300 ease-out
hover:-translate-y-3 hover:scale-[1.03] hover:shadow-2xl hover:z-[100]">
                        <div class="flex justify-between items-center re-body">
                            <span class="text-3xl font-regular text-white">50K+</span>
                            <span class="text-white text-lg">Satisfied Tenants</span>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div
                        class="card-v2 relative z-60 rounded-2xl bg-[#C8B291] px-8 py-6 shadow-lg
transition-all duration-300 ease-out
hover:-translate-y-3 hover:scale-[1.03] hover:shadow-2xl hover:z-[100]">
                        <div class="flex justify-between items-center re-body">
                            <span class="text-3xl font-regular text-white">1K+</span>
                            <span class="text-white text-lg">Assets Under Management</span>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div
                        class="card-v2 relative z-70 rounded-2xl bg-[#0B2E28] px-8 py-6 shadow-lg
transition-all duration-300 ease-out
hover:-translate-y-3 hover:scale-[1.03] hover:shadow-2xl hover:z-[100]">
                        <div class="flex justify-between items-center re-body">
                            <span class="text-3xl font-regular text-white">20+</span>
                            <span class="text-white text-lg">Years of Experience</span>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div
                        class="card-v2 relative z-80 rounded-2xl bg-[#C8B291] px-8 py-6 shadow-lg
transition-all duration-300 ease-out
hover:-translate-y-3 hover:scale-[1.03] hover:shadow-2xl hover:z-[100]">
                        <div class="flex justify-between items-center re-body">
                            <span class="text-3xl font-regular text-white">98%</span>
                            <span class="text-white text-lg">Client Retention Rate</span>
                        </div>
                    </div>

                </div>
            </div>


        </div>
    </div>
</section>
<!--Stats Section-->


<!-- Properties Tab -->
<section class="bg-[#3A7266] pt-8 md:pt-12 relative overflow-hidden property-tab">
    <div
        class="container mx-auto px-3 sm:px-6 lg:px-[80px]"
        x-data="portfolioTabs()">

        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10 sm:mb-14">
            <h2 class="re-split-heading text-white text-4xl lg:text-[50px] leading-none font-medium md:w-[60%]">
                Discover Our Featured Portfolio
            </h2>
            <!-- Tabs -->
            <!-- Tabs -->
            <div class="relative w-full overflow-hidden">
                <div
                    class="
re-body
flex
md:flex-wrap
gap-2 sm:gap-4
overflow-x-auto
md:overflow-visible
whitespace-nowrap
snap-x snap-mandatory
scrollbar-hide
w-full
md:justify-end
">
                    <template x-for="tab in tabs" :key="tab">
                        <button
                            @click="
activeTab = tab;
$el.scrollIntoView({
behavior: 'smooth',
inline: 'center'
});
"
                            :class="activeTab === tab
? 'bg-[#D6C2A2] text-[#062623]'
: 'bg-white/10 text-white'"
                            class="
snap-start
shrink-0
px-5 py-2
rounded-lg
text-base sm:text-lg
transition
cursor-pointer
">
                            <span x-text="tab"></span>
                        </button>
                    </template>
                </div>
            </div>

        </div>

        <!-- SLIDER WRAPPER -->
        <div class="relative">

            <!-- SLIDER (OVERFLOW ONLY HERE) -->
            <div
                class="relative overflow-hidden re-body"
                x-data="{
        startX: 0,
        startY: 0,
        deltaX: 0,
        isSwiping: false
    }"
                @touchstart="
        startX = $event.touches[0].clientX;
        startY = $event.touches[0].clientY;
        isSwiping = false;
    "
                @touchmove="
        deltaX = $event.touches[0].clientX - startX;
        const deltaY = $event.touches[0].clientY - startY;

        // Lock horizontal swipe only
        if (Math.abs(deltaX) > Math.abs(deltaY)) {
            isSwiping = true;
            $event.preventDefault();
        }
    "
                @touchend="
        if (!isSwiping) return;

        if (deltaX < -50) next();
        if (deltaX > 50) prev();

        startX = startY = deltaX = 0;
        isSwiping = false;
    ">


                <!-- Animated Tab Content -->
                <div
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 translate-y-6"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-6"
                    :key="activeTab">

                    <!-- Slides Track -->
                    <div
                        class="flex transition-transform duration-700 ease-in-out will-change-transform"
                        :style="`transform: translateX(-${currentIndex * slideWidth}%)`">



                        <template x-for="item in filteredItems()" :key="item.image">
                            <div class="min-w-[85%] sm:min-w-[70%] lg:min-w-[33.333%] px-2 sm:px-3">
                                <div class="relative overflow-hidden group rounded-xl">

                                    <!-- IMAGE -->
                                    <img
                                        :src="item.image"
                                        class="w-full h-[390px] sm:h-[520px] object-cover
transition-transform duration-700
group-hover:scale-105 rounded-xl">

                                    <!-- INFO CARD -->
                                    <div
                                        class="bg-[#fff]
absolute bottom-4 left-4 right-4
rounded-xl px-4 py-5
transition-all duration-500
max-h-[64px]
group-hover:max-h-[240px]
overflow-hidden">

                                        <!-- TITLE + LOCATION (NO GAP BELOW) -->
                                        <div class="flex justify-between items-start gap-2">
                                            <h4
                                                class="text-[#062623] font-medium text-base sm:text-lg leading-tight"
                                                x-text="item.title"></h4>

                                            <span class="text-sm text-[#062623]/70 flex items-center gap-1 shrink-0">
                                                <img src="/images/location.png" class="w-4 h-4" alt="">
                                                <span x-text="item.location"></span>
                                            </span>
                                        </div>

                                        <!-- HOVER DETAILS (FULLY COLLAPSED BY DEFAULT) -->
                                        <div
                                            class="
max-h-0
overflow-hidden
transition-all duration-500
opacity-0 translate-y-2
group-hover:max-h-[160px]
group-hover:opacity-100
group-hover:translate-y-0
mt-0
group-hover:mt-3">

                                            <!-- SINGLE LINE DETAILS -->
                                            <!-- <p class="text-sm text-[#062623]/80 leading-relaxed">
                                                <template x-for="(tag, index) in item.tags" :key="tag">
                                                    <span>
                                                        <span x-text="tag"></span>
                                                        <span x-show="index < item.tags.length - 1"> • </span>
                                                    </span>
                                                </template>
                                                <span> • </span>
                                                <span x-text="item.units + ' Units'"></span>
                                                <span> • </span>
                                                <span x-text="item.sqft.toLocaleString() + ' Sqft'"></span>
                                            </p> -->

                                            <p class="text-sm text-[#062623]/80 leading-relaxed"
                                                x-show="(item.tags && item.tags.length) || item.units || item.sqft">

                                                <!-- TAGS -->
                                                <template x-if="item.tags && item.tags.length">
                                                    <span>
                                                        <template x-for="(tag, index) in item.tags" :key="index">
                                                            <span>
                                                                <span x-text="tag"></span>
                                                                <span x-show="index < item.tags.length - 1"> • </span>
                                                            </span>
                                                        </template>
                                                    </span>
                                                </template>

                                                <!-- Separator after tags -->
                                                <span x-show="item.tags && item.tags.length && (item.units || item.sqft)">
                                                    •
                                                </span>

                                                <!-- UNITS -->
                                                <span x-show="item.units" x-text="item.units + ' Units'"></span>

                                                <!-- Separator between units & sqft -->
                                                <span x-show="item.units && item.sqft"> • </span>

                                                <!-- SQFT -->
                                                <span x-show="item.sqft"
                                                    x-text="item.sqft.toLocaleString() + ' Sqft'"></span>

                                            </p>

                                            <!-- BORDER ABOVE VIEW DETAILS -->
                                            <div class="mt-3 pt-3 border-t border-[#062623]/90">
                                                <a
                                                    :href="item.link"
                                                    class="inline-flex items-center gap-2 font-medium text-[#062623]">
                                                    {{ __('View Details') }}
                                                    <span>
                                                        <img src="/images/arrow2.svg" />
                                                    </span>
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </template>







                    </div>
                </div>
            </div>

            <!-- LEFT ARROW -->
            <button
                @click="prev"
                class="hidden md:flex absolute -left-10 lg:-left-16
top-1/2 -translate-y-1/2
z-20 w-10 h-10 rounded-full
items-center justify-center cursor-pointer
">
                <img src="/images/arrow-left.svg" alt="Previous" class="w-5 h-5">
            </button>

            <!-- RIGHT ARROW -->
            <button
                @click="next"
                class="hidden md:flex absolute -right-10 lg:-right-16
top-1/2 -translate-y-1/2
z-20 w-10 h-10 rounded-full
items-center justify-center cursor-pointer
">
                <img src="/images/arrow-right.svg" alt="Previous" class="w-5 h-5">
            </button>

        </div>



        <!-- CTA -->
        <div class="text-center mt-6 sm:mt-16 mb-8">
            <a
                href="/properties/"
                class="re-body btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]
text-white text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                <span> {{ __('View all') }}</span>

                <span class="flex items-center justify-center
w-9 h-9 rounded-full
bg-white text-[#0E3B34]
transition-transform duration-300 ease-out
group-hover:translate-x-1">
                    <svg width="13" height="20" viewBox="0 0 13 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.6351 9.78278L6.61327 19.5641L1.24963e-05 19.5641L1.53881 16.666L2.59869 14.673L5.19364 9.77829L2.59869 4.89176L1.33514e-05 -5.52299e-07L6.61327 -2.63224e-07L12.6351 9.78278Z" fill="url(#paint0_linear_5026_1319)"></path>
                        <defs>
                            <linearGradient id="paint0_linear_5026_1319" x1="6.31757" y1="-2.76149e-07" x2="6.31757" y2="19.5641" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#062623"></stop>
                                <stop offset="1" stop-color="#BCA78A"></stop>
                            </linearGradient>
                        </defs>
                    </svg>

                </span>
            </a>
        </div>

    </div>

    <div class="relative overflow-hidden w-full">

        <!-- DESKTOP -->
        <div class="hidden sm:block">
            <div class="flex w-max marquee gap-0">
                <img src="/images/bg3.png" class="shrink-0" />
                <img src="/images/bg3.png" class="shrink-0" />
                <img src="/images/bg3.png" class="shrink-0" />
                <img src="/images/bg3.png" class="shrink-0" />
            </div>
        </div>

        <div class="block sm:hidden">
            <div class="flex w-max marquee gap-0">
                <img src="/images/mob-3.png" class="shrink-0" />
                <img src="/images/mob-3.png" class="shrink-0" />
                <img src="/images/mob-3.png" class="shrink-0" />
                <img src="/images/mob-3.png" class="shrink-0" />
            </div>
        </div>

    </div>
</section>
<!-- /Properties Tab -->




<section class="bg-white">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] py-6 md:py-12">

        <p class="re-split-heading text-[#062623] h3-font text-2xl md:text-3xl lg:text-5xl font-medium leading-none max-w-4xl md:w-[60%]">
            End-to-end property and community management designed for operational excellence.
        </p>

    </div>
</section>

<section
    x-data="{ activeImage: '/images/img-1.png' }">
    <div class="grid grid-cols-1 lg:grid-cols-[40%_60%]">

        <!-- LEFT IMAGE (REDUCED HEIGHT) -->
        <div class="relative min-h-[379px] lg:min-h-[380px] re-image-wrap ">
            <img
                :src="activeImage"
                alt="Service Image"
                class="absolute inset-0 w-full h-full object-cover
transition-all duration-500
re-image-wipe re-wipe-left
px-3 md:px-0
" />
        </div>

        <!-- RIGHT CONTENT -->
        <div class="px-3 md:px-6 lg:px-16 py-10 sm:py-20">

            <!-- ITEM 01 -->
            <div
                @mouseenter="activeImage = '/images/img-1.png'"
                class="re-img-scroll group cursor-pointer pb-4 sm:pb-10 border-b"
                style="border-color: #06262380">
                <div class="block sm:grid grid-cols-[60px_2fr_3fr] gap-12 items-start">
                    <span class="re-body text-base text-[#062623B2]">01</span>

                    <h3
                        class="mob-opt re-split-heading mt-2 sm:mt-0 text-xl sm:text-2xl mb-3 sm:mb-0 font-medium text-[#062623B2] group-hover:text-[#062623] transition">
                        Property & Community Management
                    </h3>

                    <div class="flex justify-end">
                        <p class="re-body text-[#062623B2] sm:w-[70%] font-14-1">
                            We oversee daily operations to maintain safe, well-managed,
                            and responsive communities.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ITEM 02 -->
            <div
                @mouseenter="activeImage = '/images/img-3.png'"
                class="re-img-scroll group cursor-pointer py-4 sm:py-10 border-b"
                style="border-color: #06262380">
                <div class="block sm:grid grid-cols-[60px_2fr_3fr] gap-12 items-start">
                    <span class="re-split-heading text-base text-[#062623B2]">02</span>

                    <h3
                        class="mob-opt re-body mt-2 sm:mt-0 mb-3 sm:mb-0 text-xl sm:text-2xl font-medium text-[#062623B2] group-hover:text-[#062623] transition">
                        Leasing & Tenant Support
                    </h3>

                    <div class="flex justify-end">
                        <p class="re-body text-[#062623B2] sm:w-[70%] font-14-1">
                            A streamlined leasing experience with dedicated assistance
                            from enquiry to occupancy.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ITEM 03 -->
            <div
                @mouseenter="activeImage = '/images/img-1.png'"
                class="re-img-scroll group cursor-pointer py-4 sm:py-10 border-b"
                style="border-color: #06262380">
                <div class="block sm:grid grid-cols-[60px_2fr_3fr] gap-12 items-start">
                    <span class="re-body text-base text-[#062623B2]">03</span>

                    <h3
                        class="mob-opt re-split-heading mt-2 sm:mt-0 mb-3 sm:mb-0 text-xl sm:text-2xl font-medium text-[#062623B2] group-hover:text-[#062623] transition">
                        Asset Operations & Maintenance
                    </h3>
                    <div class="flex justify-end">
                        <p class="re-body text-[#062623B2] sm:w-[70%] font-14-1">
                            Proactive care and structured maintenance to preserve
                            asset quality and performance.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ITEM 04 -->
            <div
                @mouseenter="activeImage = '/images/img-3.png'"
                class="re-img-scroll group cursor-pointer pt-4 sm:pt-10">
                <div class="block sm:grid grid-cols-[60px_2fr_3fr] gap-12 items-start">
                    <span class="re-body text-base text-[#062623B2]">04</span>

                    <h3
                        class="mob-opt re-split-heading mb-3 mt-2 sm:mt-0 sm:mb-0 text-xl sm:text-2xl font-medium text-[#062623B2] group-hover:text-[#062623] transition">
                        Governance, Compliance & ESG
                    </h3>
                    <div class="flex justify-end">
                        <p class="re-body text-[#062623B2] sm:w-[70%] font-14-1">
                            Transparent management grounded in regulatory standards,
                            ethical practices, and sustainability values.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- STACK SCROLL SECTION -->

<section id="process-section" class="process-section">
    <div class="process-sticky">
        <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] grid grid-cols-1 lg:grid-cols-[7fr_3fr] gap-6 sm:gap-20">

            <!-- LEFT CONTENT -->
            <div class="process-left ">


                <div class="re-body flex items-center gap-4 text-base text-[#838f8a] mb-4">
                    <img src="/images/build-icon.png" alt="Who we are" />
                    <span>Our Process</span>
                </div>

                <h2 class="re-body mt-4 text-3xl sm:text-4xl lg:text-5xl font-medium text-[#062623] mb-5 sm:mb-10">
                    How We Simplify<br class="hidden sm:block">
                    Property Management
                </h2>

                <p class="re-body font-14 text-[#000000CC] sm:w-[60%] mb-0 sm:mb-10">
                    Prime Space Properties delivers a seamless, confident journey for owners, tenants, and partners from first enquiry to final agreement and beyond.
                </p>


                <img src="/images/bg-5.png" class="hidden sm:block mleft-100" />
            </div>


            <!-- RIGHT STACK -->
            <div class="process-right-wrapper flex gap-4 sm:gap-8">


                <!-- CARDS -->
                <div class="process-right">
                    <div class="card active">
                        <div class="flex justify-between items-start">
                            <span class="text-4xl font-semibold">01</span>
                            <img src="/images/bulb.png" class="h-25">
                        </div>
                        <h3 class="mt-6 text-2xl font-medium">Explore Prime Space</h3>
                        <div class="h-px bg-white/40 w-24 my-4"></div>
                        <p class="text-white/80 max-w-sm">
                            Explore our portfolio of commercial and residential properties.
                            Contact our team to express interest or submit an enquiry.
                        </p>
                    </div>

                    <div class="card">
                        <div class="flex justify-between items-start">
                            <span class="text-4xl font-semibold">02</span>
                            <img src="/images/02.png" class="h-25">
                        </div>
                        <h3 class="mt-6 text-2xl font-medium">Get Tailored Guidance</h3>
                        <div class="h-px bg-white/40 w-24 my-4"></div>
                        <p class="text-white/80 max-w-sm">
                            Connect with a Prime Space consultant. We assess needs and provide
                            expert recommendations for leasing or investing.
                        </p>
                    </div>

                    <div class="card">
                        <div class="flex justify-between items-start">
                            <span class="text-4xl font-semibold">03</span>
                            <img src="/images/03.png" class="h-25">
                        </div>
                        <h3 class="mt-6 text-2xl font-medium">Seamless Documentation</h3>
                        <div class="h-px bg-white/40 w-24 my-4"></div>
                        <p class="text-white/80 max-w-sm">
                            Streamline digital contracts: document submission, review,
                            approvals, and e-signature.
                        </p>
                    </div>

                    <div class="card">
                        <div class="flex justify-between items-start">
                            <span class="text-4xl font-semibold">04</span>
                            <img src="/images/04.png" class="h-25">
                        </div>
                        <h3 class="mt-6 text-2xl font-medium">Ongoing Support & Excellence</h3>
                        <div class="h-px bg-white/40 w-24 my-4"></div>
                        <p class="text-white/80 max-w-sm">
                            Enjoy proactive maintenance, dedicated support, detailed reports,
                            and 24/7 assistance.
                        </p>
                    </div>
                </div>


                <!-- NUMBER NAVIGATION -->
                <div class="process-nav flex flex-col gap-4 justify-center">
                    <button class="step-btn cursor-pointer active" data-step="0">01</button>
                    <button class="step-btn cursor-pointer" data-step="1">02</button>
                    <button class="step-btn cursor-pointer " data-step="2">03</button>
                    <button class="step-btn cursor-pointer" data-step="3">04</button>
                </div>
            </div>


        </div>
    </div>
</section>




<!--CTA Section-->
<section class="bg-[#FBF6EE] overflow-hidden cta-section z-40 relative">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] pb-0 py-8 md:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-16">

            <!-- LEFT CONTENT -->
            <div>
                <h2 class="re-body text-4xl lg:text-5xl xl:text-6xl font-semibold leading-none text-black mb-[30px] sm:mb-[50px]">
                    <div class="re-split-heading">Ready to Shape</div>
                    <div class="re-split-heading">the Future With Us?</div>
                    <div class="italic font-normal re-split-heading"> join Prime Space Properties</div>
                </h2>

                <p class="font-14-1 re-body mt-10 sm:mt-8 max-w-md text-[#000000CC] leading-relaxed mb-4 sm:mb-8">
                    Join a team dedicated to innovation, community impact, and excellence
                    in property management. At Prime Space, we believe our people are the
                    foundation of long-term success
                </p>

                <!-- CTA BUTTON -->
                <a href="/careers/"
                    class="re-body btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                    <span>Explore careers</span>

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
</section>
<!--CTA Section-->

<section class="block sm:hidden bg-[#FBF6EE]">
    <img src="/images/img4.png" class="w-full" />
</section>


<!--Event Section -->
<!-- EVENT SECTION -->
<section class="py-6 md:py-12 bg-[#2F6F60]">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row justify-between items-start gap-4 sm:gap-8 mb-8 sm:mb-10">
            <h2 class="re-split-heading text-white text-3xl lg:text-5xl font-medium md:w-[40%]">
                Events & Community Highlights
            </h2>

            <div class="max-w-md">
                <p class="re-body text-white/80 mb-6 font-regular font-14-1">
                    Stay connected with the latest events, community initiatives, and
                    industry highlights from Prime Space Properties.
                </p>
                <a href="/events/"
                    class="re-body btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                    <span>{{ __('View all Events') }}</span>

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




        <!-- EVENTS GRID / SLIDER -->
        <div
            class="
md:grid md:grid-cols-3 md:gap-8
flex md:flex-none
gap-4
overflow-x-auto
snap-x snap-mandatory
scrollbar-hide
event-grid
px-[8%] md:px-0 re-body
">

            @foreach($event as $item)

            <!-- <div
                x-data="{ hover: false }"
                @mouseenter="hover = true"
                @mouseleave="hover = false"
                class="
relative rounded-2xl overflow-hidden bg-cover bg-center
transition-all duration-500
min-w-[85%] sm:min-w-[70%] md:min-w-0
snap-start
"
                :style="hover 
? 'background-image: url({{ $item->featuredImage?->url ?? asset('images/placeholder.jpg') }})' 
: 'background-color: #FBF6EE'">

           
                <div
                    class="absolute inset-0 transition duration-300"
                    :class="hover ? 'bg-black/50' : 'bg-transparent'">
                </div>


                <div class="relative p-4 sm:p-8">

      
                    <span class="re-body text-sm"
                        :class="hover ? 'text-white' : 'text-gray-500'">
                        {{ $item->created_at->translatedFormat('F d, Y') }}
                    </span>

                    <h3 class="re-body mt-3 text-xl sm:text-2xl font-medium sm:w-[70%]"
                        :class="hover ? 'text-white' : 'text-black'">
                        {{ $item->title[app()->getLocale()] ?? $item->title['en'] }}
                    </h3>

                    <div class="h-px mt-6 mb-6 sm:mb-30"
                        :class="hover ? 'bg-white/40' : 'bg-gray-300'">
                    </div>

            
                    <p class="font-14-1 re-body leading-relaxed"
                        :class="hover ? 'text-white/90' : 'text-gray-600'">
                        {{ \Illuminate\Support\Str::limit(strip_tags($item->content[app()->getLocale()] ?? ''), 120) }}
                    </p>

           
                    <a href="{{ app()->getLocale() === 'ar' 
        ? route('ar.events.show', $item->slug) 
        : route('events.show', $item->slug) }}"
                        class="re-body mt-6 inline-flex items-center gap-3 font-medium"
                        :class="hover ? 'text-white' : 'text-[#2F6F60]'">

                        {{ __('Read more') }}

                        <img src="/images/a.png" class="h-8" />
                    </a>

                </div>
            </div> -->

            <a href="{{ app()->getLocale() === 'ar' 
        ? route('ar.events.show', $item->slug) 
        : route('events.show', $item->slug) }}"
                class="block">

                <div
                    x-data="{ hover: false }"
                    @mouseenter="hover = true"
                    @mouseleave="hover = false"
                    class="
relative rounded-2xl overflow-hidden bg-cover bg-center
transition-all duration-500
min-w-[85%] sm:min-w-[70%] md:min-w-0
snap-start cursor-pointer
"
                    :style="hover 
? 'background-image: url({{ $item->featuredImage?->url ?? asset('images/placeholder.jpg') }})' 
: 'background-color: #FBF6EE'">

                    <!-- Overlay -->
                    <div
                        class="absolute inset-0 transition duration-300"
                        :class="hover ? 'bg-black/50' : 'bg-transparent'">
                    </div>

                    <!-- Content -->
                    <div class="relative p-4 sm:p-8">

                        <!-- DATE -->
                        <span class="re-body text-sm"
                            :class="hover ? 'text-white' : 'text-gray-500'">
                            {{ $item->created_at->translatedFormat('F d, Y') }}
                        </span>

                        <!-- TITLE -->
                        <h3 class="re-body mt-3 text-xl sm:text-2xl font-medium sm:w-[70%]"
                            :class="hover ? 'text-white' : 'text-black'">
                            {{ $item->title[app()->getLocale()] ?? $item->title['en'] }}
                        </h3>

                        <div class="h-px mt-6 mb-6 sm:mb-30"
                            :class="hover ? 'bg-white/40' : 'bg-gray-300'">
                        </div>

                        <!-- DESCRIPTION -->
                        <p class="font-14-1 re-body leading-relaxed"
                            :class="hover ? 'text-white/90' : 'text-gray-600'">
                            {{ \Illuminate\Support\Str::limit(strip_tags($item->content[app()->getLocale()] ?? ''), 120) }}
                        </p>

                        <!-- FAKE BUTTON (no <a> inside) -->
                        <div class="re-body mt-6 inline-flex items-center gap-3 font-medium"
                            :class="hover ? 'text-white' : 'text-[#2F6F60]'">

                            {{ __('Read more') }}

                            <img src="/images/a.png" class="h-8" />
                        </div>

                    </div>
                </div>
            </a>

            @endforeach

        </div>

    </div>
</section>
<!-- Event Section -->




<!--News-->
<section class="py-7 md:py-14 bg-white">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-16 items-start">

            <!-- LEFT COLUMN -->
            <div class="space-y-10">

                <h2 class="re-split-heading mb-0-v1 text-3xl lg:text-5xl font-medium text-[#0C2F28] leading-none">
                    News & Innovations From Across Our Portfolio
                </h2>

                @if(isset($news[0]))
                <!-- NEWS CARD 1 -->
                <div class="relative rounded-2xl overflow-hidden">
                    <div class="re-image-wrap">
                        <img
                            src="{{ $news[0]->featuredImage?->url ?? asset('images/news-1.png') }}"
                            class="re-image-wipe re-wipe-left w-full h-[316px] sm:h-[520px] object-cover" />
                    </div>

                    <div class="absolute bottom-3 left-3 right-3 sm:bottom-6 sm:left-6 sm:right-6 
                    bg-white rounded-xl p-3 sm:p-5 flex items-center justify-between shadow-md">

                        <div>
                            <span class="re-body text-xs text-gray-500">
                                {{ $news[0]->created_at->translatedFormat('F d, Y') }}
                            </span>

                            <h3 class="re-split-heading mt-1 sm:w-[80%] text-base sm:text-2xl font-medium text-black leading-none">
                                {{ $news[0]->title[app()->getLocale()] ?? $news[0]->title['en'] }}
                            </h3>
                        </div>

                        <a href="{{ app()->getLocale() === 'ar' 
                                ? route('ar.news.show', $news[0]->slug) 
                                : route('news.show', $news[0]->slug) }}"
                            class="flex items-center justify-center" style="flex: 0 0 35px;">
                            <img src="/images/a.png" />
                        </a>
                    </div>
                </div>
                @endif

            </div>

            <!-- RIGHT COLUMN -->
            <div class="space-y-10 lg:pl-16">

                @if(isset($news[1]))
                <!-- NEWS CARD 2 -->
                <div class="relative rounded-2xl overflow-hidden">
                    <div class="re-image-wrap">
                        <img
                            src="{{ $news[1]->featuredImage?->url ?? asset('images/news-2.png') }}"
                            class="w-full h-[316px] sm:h-[520px] object-cover re-image-wipe re-wipe-left" />
                    </div>

                    <div class="absolute bottom-3 left-3 right-3 sm:bottom-6 sm:left-6 sm:right-6 
                    bg-white rounded-xl p-3 sm:p-5 flex items-center justify-between shadow-md">

                        <div>
                            <span class="re-body text-xs text-gray-500">
                                {{ $news[1]->created_at->translatedFormat('F d, Y') }}
                            </span>

                            <h3 class="text-base re-split-heading w-[80%] mt-1 sm:text-2xl font-medium text-black leading-none">
                                {{ $news[1]->title[app()->getLocale()] ?? $news[1]->title['en'] }}
                            </h3>
                        </div>

                        <a href="{{ app()->getLocale() === 'ar' 
                                ? route('ar.news.show', $news[1]->slug) 
                                : route('news.show', $news[1]->slug) }}"
                            class="flex items-center justify-center" style="flex: 0 0 35px;">
                            <img src="/images/a.png" />
                        </a>
                    </div>
                </div>
                @endif

                <!-- DESCRIPTION + CTA (UNCHANGED) -->
                <div class="max-w-md">
                    <p class="re-body text-gray-600 leading-relaxed mb-5 sm:mb-8 font-14-1">
                        Insights, trends, and updates from across our portfolio—explore how
                        innovation, service excellence, and community building come together
                        at Prime Space Properties.
                    </p>

                    <a href="{{ app()->getLocale() === 'ar' ? route('ar.news.index') : route('news.index') }}"
                        class="re-body btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]
text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                        <span>{{ __('View all News') }}</span>

                        <span class="flex items-center justify-center w-9 h-9 rounded-full bg-white text-[#0E3B34]">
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
                        </span>
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>
<!--News-->

<!--Footer Top -->
<section class="relative bg-[#072B27] overflow-hidden">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] pt-8 sm:pt-16 pb-6 sm:pb-25">

        <!-- TOP CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-16 items-start">

            <!-- LEFT HEADING -->
            <h2 class="re-split-heading text-white text-3xl lg:text-5xl xl:text-5xl font-medium leading-none">
                Contact Our Team for Property & Community Engagement
            </h2>

            <!-- RIGHT CONTENT -->
            <div class="max-w-md lg:ml-auto">
                <p class="font-14-1 re-body text-white/80 mb-5 sm:mb-8 leading-relaxed">
                    For property inquiries, partnerships, or community engagement,
                    reach out—our team is here to help
                </p>

                <!-- CTA BUTTON -->
                <a href="/contact-us/"
                    class="re-body btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                    <span>Enquire now</span>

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