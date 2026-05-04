@extends('layouts.app')
@section('content')

<x-page-title
    title="{{ __('Properties') }}"
    background="{{ asset('images/properties-main-page.webp') }}">
    <a href="{{ url('/') }}">{{ __('Home') }}</a>
    <span>></span>
    <span>{{ __('Properties') }}</span>
</x-page-title>


@php
$locations = \App\Models\Locations::orderBy('name_en')->get();
$types = \App\Models\PropertyType::orderBy('name_en')->get();
@endphp










<section class="py-8 md:py-10 lg:py-10 bg-[#FFF9F1]">

    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <!-- TITLE -->
        <h2 class="re-split-heading text-3xl lg:text-5xl font-medium text-[#062623] leading-none mb-7 sm:mb-7">
            {{ __('Find your Perfect Property') }}
        </h2>


        <div class="sticky-search">
            <!-- SEARCH -->
            <div class="relative mb-4 re-body">
                <!-- Search Icon -->
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                    <!-- Search SVG -->
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19.0002 19.0002L14.6572 14.6572M14.6572 14.6572C15.4001 13.9143 15.9894 13.0324 16.3914 12.0618C16.7935 11.0911 17.0004 10.0508 17.0004 9.00021C17.0004 7.9496 16.7935 6.90929 16.3914 5.93866C15.9894 4.96803 15.4001 4.08609 14.6572 3.34321C13.9143 2.60032 13.0324 2.01103 12.0618 1.60898C11.0911 1.20693 10.0508 1 9.00021 1C7.9496 1 6.90929 1.20693 5.93866 1.60898C4.96803 2.01103 4.08609 2.60032 3.34321 3.34321C1.84288 4.84354 1 6.87842 1 9.00021C1 11.122 1.84288 13.1569 3.34321 14.6572C4.84354 16.1575 6.87842 17.0004 9.00021 17.0004C11.122 17.0004 13.1569 16.1575 14.6572 14.6572Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                </span>

                <input
                    id="searchInput"
                    type="text"
                    placeholder="{{ __('Search by property name') }}"
                    class="w-full bg-white pl-12 pr-4 py-4 rounded-xl shadow-sm focus:outline-none" />
            </div>

            <!-- FILTERS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-10 re-body">

                <!-- Location -->
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <!-- Location SVG -->
                        <svg width="16" height="21" viewBox="0 0 16 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.262 20.134C7.262 20.134 0 14.018 0 8C0 5.87827 0.842855 3.84344 2.34315 2.34315C3.84344 0.842855 5.87827 0 8 0C10.1217 0 12.1566 0.842855 13.6569 2.34315C15.1571 3.84344 16 5.87827 16 8C16 14.018 8.738 20.134 8.738 20.134C8.334 20.506 7.669 20.502 7.262 20.134ZM8 11.5C8.45963 11.5 8.91475 11.4095 9.33939 11.2336C9.76403 11.0577 10.1499 10.7999 10.4749 10.4749C10.7999 10.1499 11.0577 9.76403 11.2336 9.33939C11.4095 8.91475 11.5 8.45963 11.5 8C11.5 7.54037 11.4095 7.08525 11.2336 6.66061C11.0577 6.23597 10.7999 5.85013 10.4749 5.52513C10.1499 5.20012 9.76403 4.94231 9.33939 4.76642C8.91475 4.59053 8.45963 4.5 8 4.5C7.07174 4.5 6.1815 4.86875 5.52513 5.52513C4.86875 6.1815 4.5 7.07174 4.5 8C4.5 8.92826 4.86875 9.8185 5.52513 10.4749C6.1815 11.1313 7.07174 11.5 8 11.5Z" fill="black" />
                        </svg>

                    </span>

                    <select
                        id="locationFilter"
                        class="w-full bg-white pl-12 pr-10 py-4 rounded-xl shadow-sm focus:outline-none appearance-none">
                        <!-- <option value="">Location</option>
                        <option value="Dubai">Dubai</option>
                        <option value="Abu Dhabi">Abu Dhabi</option> -->
                        <option value="">{{ __('Location') }}</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->name_en }}">
                            {{ app()->getLocale() == 'ar' ? $loc->name_ar : $loc->name_en }}
                        </option>
                        @endforeach


                    </select>

                    <!-- Chevron -->
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                        <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="black" />
                        </svg>

                    </span>
                </div>

                <!-- Property Type -->
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <!-- Building SVG -->
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_424_657)">
                                <path d="M20.6667 5.33331H14.6667V22H22.0001V6.66665C22.0001 6.31302 21.8596 5.97389 21.6096 5.72384C21.3595 5.47379 21.0204 5.33331 20.6667 5.33331ZM17.3334 16.6666H16.0001V15.3333H17.3334V16.6666ZM17.3334 13.3333H16.0001V12H17.3334V13.3333ZM17.3334 9.99998H16.0001V8.66665H17.3334V9.99998ZM20.0001 16.6666H18.6667V15.3333H20.0001V16.6666ZM20.0001 13.3333H18.6667V12H20.0001V13.3333ZM20.0001 9.99998H18.6667V8.66665H20.0001V9.99998Z" fill="black" />
                                <path d="M11.9201 2H4.08008C3.70524 2 3.34576 2.1489 3.0807 2.41396C2.81565 2.67901 2.66675 3.03849 2.66675 3.41333V22H6.00008V20H10.0001V22H13.3334V3.41333C13.3334 3.03849 13.1845 2.67901 12.9195 2.41396C12.6544 2.1489 12.2949 2 11.9201 2ZM6.00008 16.6667H4.66675V15.3333H6.00008V16.6667ZM6.00008 13.3333H4.66675V12H6.00008V13.3333ZM6.00008 10H4.66675V8.66667H6.00008V10ZM6.00008 6.66667H4.66675V5.33333H6.00008V6.66667ZM8.66675 16.6667H7.33342V15.3333H8.66675V16.6667ZM8.66675 13.3333H7.33342V12H8.66675V13.3333ZM8.66675 10H7.33342V8.66667H8.66675V10ZM8.66675 6.66667H7.33342V5.33333H8.66675V6.66667ZM11.3334 16.6667H10.0001V15.3333H11.3334V16.6667ZM11.3334 13.3333H10.0001V12H11.3334V13.3333ZM11.3334 10H10.0001V8.66667H11.3334V10ZM11.3334 6.66667H10.0001V5.33333H11.3334V6.66667Z" fill="black" />
                            </g>
                            <defs>
                                <clipPath id="clip0_424_657">
                                    <rect width="24" height="24" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>

                    </span>

                    <select
                        id="typeFilter"
                        class="w-full bg-white pl-12 pr-10 py-4 rounded-xl shadow-sm focus:outline-none appearance-none">
                        <!-- <option value="">Property Type</option>
                        <option value="Residential">Residential</option>
                        <option value="Commercial">Commercial</option> -->

                        <option value="">{{ __('Property Type') }}</option>
                        @foreach($types as $type)
                        <option value="{{ $type->name_en }}">
                            {{ app()->getLocale() == 'ar' ? $type->name_ar : $type->name_en }}
                        </option>
                        @endforeach
                    </select>

                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                        <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="black" />
                        </svg>

                    </span>
                </div>

                <!-- Availability -->
                <!-- <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                 
                        <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.052 0H1.05198C-0.0480177 0 -0.348018 0.6 0.451982 1.4L4.65198 5.6C5.45198 6.4 6.05198 7.9 6.05198 9V14L10.052 12V8.5C10.052 7.7 10.652 6.4 11.452 5.6L15.652 1.4C16.452 0.6 16.152 0 15.052 0Z" fill="black" />
                        </svg>

                    </span>

                    <select
                        id="availabilityFilter"
                        class="w-full bg-white pl-12 pr-10 py-4 rounded-xl shadow-sm focus:outline-none appearance-none">
                        <option value="">Availability</option>
                        <option value="Available">Available</option>
                        <option value="Sold">Sold</option>
                    </select>

                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                        <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="black" />
                        </svg>

                    </span>
                </div> -->

            </div>
        </div>


        <!-- RESULT HEADER -->
        <div class="flex justify-between items-center mb-6 re-body">
            <span class="font-semibold" id="resultCount">Showing 1–6</span>
            <button onclick="resetFilters()" class="text-sm underline cursor-pointer">
                Reset Filter
            </button>
        </div>

        <div class="bg-white rounded-2xl p-6 sm:p-8 lg:p-10 re-body">
            <!-- PROPERTY GRID -->
            <div id="propertyGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8"></div>

            <!-- LOAD MORE -->
            <div class="flex justify-center mt-12">
                <button
                    id="loadMoreBtn"
                    onclick="loadMore()"
                    class="btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C] cursor-pointer">


                    <span>{{ __('Load more') }}</span><span class="flex items-center justify-center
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
                </button>
            </div>
        </div>
    </div>

</section>

<script>
    let nextPageUrl = null;
    let properties = [];

    async function fetchProperties(reset = true) {

        const params = new URLSearchParams({
            search: searchInput.value,
            location: locationFilter.value,
            type: typeFilter.value,
            lang: "{{ app()->getLocale() }}"
        });

        const url = reset ?
            `/api/property-search?${params}` :
            nextPageUrl;

        if (!url) return;

        const response = await fetch(url);
        const data = await response.json();

        if (reset) {
            properties = data.data;
        } else {
            properties = [...properties, ...data.data];
        }

        nextPageUrl = data.next_page;
        render();
    }

    function render() {
        const grid = document.getElementById("propertyGrid");
        const countEl = document.getElementById("resultCount");

        grid.innerHTML = "";

        // ❌ NO DATA STATE
        if (properties.length === 0) {
            countEl.innerText = "No properties available";

            grid.innerHTML = `
                 <div class="col-span-1 sm:col-span-2 lg:col-span-3 flex flex-col items-center justify-center min-h-[300px]">
        <h3 class="text-lg font-medium text-gray-600 text-center">
            No properties available
        </h3>
        <p class="text-sm text-gray-400 mt-2 text-center">
            Try adjusting your search or filters
        </p>
    </div>
            `;

            document.getElementById("loadMoreBtn").style.display = "none";
            return;
        }

        // ✅ COUNT TEXT
        countEl.innerText = `Showing 1–${properties.length}`;

        // ✅ RENDER CARDS
        properties.forEach(p => {
            grid.innerHTML += `
<a href="${p.link ?? '#'}" class="block overflow-hidden group">
    <div class="relative overflow-hidden">
        <img src="${p.image}" 
             class="w-full h-[460px] object-cover rounded-[6px] 
             transition-transform duration-700 ease-out 
             group-hover:scale-110">
        <span class="absolute top-4 right-4 text-white text-xs px-3 py-1 bg-black/30 backdrop-blur-[10px] rounded-[8px]">
            ${p.type ?? ''}
        </span>
    </div>

    <div>
        <h3 class="text-2xl font-medium text-[#062623] mb-2 mt-3">${p.name}</h3>

        <div class="flex items-center text-[#000000CC] mb-4 text-base">
            <span class="{{ app()->getLocale() === 'ar' ? 'ml-2' : 'mr-2' }}">
                <svg width="12" height="21" viewBox="0 0 16 21" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M7.262 20.134C7.262 20.134 0 14.018 0 8C0 5.87827 0.842855 3.84344 2.34315 2.34315C3.84344 0.842855 5.87827 0 8 0C10.1217 0 12.1566 0.842855 13.6569 2.34315C15.1571 3.84344 16 5.87827 16 8C16 14.018 8.738 20.134 8.738 20.134C8.334 20.506 7.669 20.502 7.262 20.134ZM8 11.5C8.45963 11.5 8.91475 11.4095 9.33939 11.2336C9.76403 11.0577 10.1499 10.7999 10.4749 10.4749C10.7999 10.1499 11.0577 9.76403 11.2336 9.33939C11.4095 8.91475 11.5 8.45963 11.5 8C11.5 7.54037 11.4095 7.08525 11.2336 6.66061C11.0577 6.23597 10.7999 5.85013 10.4749 5.52513C10.1499 5.20012 9.76403 4.94231 9.33939 4.76642C8.91475 4.59053 8.45963 4.5 8 4.5C7.07174 4.5 6.1815 4.86875 5.52513 5.52513C4.86875 6.1815 4.5 7.07174 4.5 8C4.5 8.92826 4.86875 9.8185 5.52513 10.4749C6.1815 11.1313 7.07174 11.5 8 11.5Z"
                        fill="black" fill-opacity="0.8"/>
                </svg>
            </span>
            ${p.location ?? ''}
        </div>

        <hr class="mb-4 border-[#CCCCCC]">

        <div class="flex items-center gap-4 text-sm text-gray-600">
            ${p.units ? `<div>${p.units} {{ __('Units') }}</div>` : ''}
            ${p.units && p.amenities ? '<span>|</span>' : ''}
            ${p.amenities ? `<div>${p.amenities}+ {{ __('Amenities') }}</div>` : ''}
        </div>
    </div>
</a>`;
        });

        // ✅ LOAD MORE BUTTON
        document.getElementById("loadMoreBtn").style.display =
            nextPageUrl ? "flex" : "none";
    }

    function applyFilters() {
        fetchProperties(true);
    }

    function loadMore() {
        fetchProperties(false);
    }

    function resetFilters() {
        searchInput.value = "";
        locationFilter.value = "";
        typeFilter.value = "";
        fetchProperties(true);
    }

    // EVENTS
    searchInput.oninput = applyFilters;
    locationFilter.onchange = applyFilters;
    typeFilter.onchange = applyFilters;

    // INITIAL LOAD
    fetchProperties();
</script>



<section class="bg-white text-center">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] py-6 md:py-12">

        <h2 class="re-split-heading text-[#062623] h3-font text-2xl md:text-3xl lg:text-5xl font-medium leading-none mb-3">
            Portfolio Highlights
        </h2>

        <p class="re-body font-14 text-[#000000CC] mb-0 sm:mb-10">
            A selection of our flagship properties across key locations. </p>
    </div>
</section>

<section class="hero-section">
    <div class="hero-bg" id="heroBg"></div>
    <div class="hero-overlay"></div>

    <!-- LEFT ARROW -->
    <div class="swiper-button swiper-button-prev btn-left">
        <!-- SVG (flipped via CSS) -->
        <svg width="41" height="40" viewBox="0 0 41 40" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M40.9921 19.5443L28.7893 39.0857L26.3747 39.0857L38.5745 19.5443L26.3747 1.15288e-06L28.7893 1.25842e-06L40.9921 19.5443Z" fill="#062623" />
            <path d="M25.4218 19.5446L13.306 39.0859L0.000244141 39.0859L3.09627 33.296L5.22872 29.3145L10.4497 19.5356L5.22872 9.77315L0.000245849 0.000244821L13.306 0.000245403L25.4218 19.5446Z" fill="#062623" />
        </svg>
    </div>

    <!-- RIGHT ARROW -->
    <div class="swiper-button swiper-button-next btn-right">
        <svg width="41" height="40" viewBox="0 0 41 40" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M40.9921 19.5443L28.7893 39.0857L26.3747 39.0857L38.5745 19.5443L26.3747 1.15288e-06L28.7893 1.25842e-06L40.9921 19.5443Z" fill="#062623" />
            <path d="M25.4218 19.5446L13.306 39.0859L0.000244141 39.0859L3.09627 33.296L5.22872 29.3145L10.4497 19.5356L5.22872 9.77315L0.000245849 0.000244821L13.306 0.000245403L25.4218 19.5446Z" fill="#062623" />
        </svg>
    </div>

    <!-- SWIPER -->
    <div class="swiper BgSwiper">
        <div class="swiper-wrapper">

            <a href="https://srv1208808.hstgr.cloud/properties/star-village" class="swiper-slide" data-bg="https://srv1208808.hstgr.cloud/storage/properties/featured/pegufmqcgrie8qixtl6m.jpg">
                <div class="card-image">
                    <img src="https://srv1208808.hstgr.cloud/storage/properties/featured/pegufmqcgrie8qixtl6m.jpg">
                </div>
                <div>
                    <h3 class="text-2xl font-medium text-[#062623] mb-2 mt-3">
                        Star Village
                    </h3>

                    <div class="flex items-center text-[#000000CC] mb-4 text-base">
                        <span class="mr-2"><svg width="12" height="21" viewBox="0 0 16 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.262 20.134C7.262 20.134 0 14.018 0 8C0 5.87827 0.842855 3.84344 2.34315 2.34315C3.84344 0.842855 5.87827 0 8 0C10.1217 0 12.1566 0.842855 13.6569 2.34315C15.1571 3.84344 16 5.87827 16 8C16 14.018 8.738 20.134 8.738 20.134C8.334 20.506 7.669 20.502 7.262 20.134ZM8 11.5C8.45963 11.5 8.91475 11.4095 9.33939 11.2336C9.76403 11.0577 10.1499 10.7999 10.4749 10.4749C10.7999 10.1499 11.0577 9.76403 11.2336 9.33939C11.4095 8.91475 11.5 8.45963 11.5 8C11.5 7.54037 11.4095 7.08525 11.2336 6.66061C11.0577 6.23597 10.7999 5.85013 10.4749 5.52513C10.1499 5.20012 9.76403 4.94231 9.33939 4.76642C8.91475 4.59053 8.45963 4.5 8 4.5C7.07174 4.5 6.1815 4.86875 5.52513 5.52513C4.86875 6.1815 4.5 7.07174 4.5 8C4.5 8.92826 4.86875 9.8185 5.52513 10.4749C6.1815 11.1313 7.07174 11.5 8 11.5Z" fill="black" fill-opacity="0.8"></path>
                            </svg>
                        </span>
                        Abu Dhabi
                    </div>

                    <hr class="mb-4 border-[#CCCCCC]">

                    <!-- <div class="flex items-center gap-4 text-sm text-gray-600">


                        <div class="flex items-center gap-2">
                            <img src="https://srv1208808.hstgr.cloud/images/icons/units.png" alt=" Units" class="w-4 h-4 object-contain">
                            <span class="text-[#000000CC] text-base">380 Units</span>
                        </div>


                        <span class="text-[#000000CC]">|</span>


                        <div class="flex items-center gap-2">
                            <img src="https://srv1208808.hstgr.cloud/images/icons/amen-icon.png" alt="Amenities" class="w-4 h-4 object-contain">
                            <span class="text-[#000000CC] text-base">6+ Amenities</span>
                        </div>

                    </div> -->

                </div>
            </a>

            <a href="https://srv1208808.hstgr.cloud/properties/khalidya-village" class="swiper-slide" data-bg="https://srv1208808.hstgr.cloud/storage/properties/featured/v11caejhwznzertmeru8.jpg">
                <div class="card-image">
                    <img src="https://srv1208808.hstgr.cloud/storage/properties/featured/v11caejhwznzertmeru8.jpg">
                </div>
                <div>
                    <h3 class="text-2xl font-medium text-[#062623] mb-2 mt-3">
                        Khalidya Village
                    </h3>

                    <div class="flex items-center text-[#000000CC] mb-4 text-base">
                        <span class="mr-2"><svg width="12" height="21" viewBox="0 0 16 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.262 20.134C7.262 20.134 0 14.018 0 8C0 5.87827 0.842855 3.84344 2.34315 2.34315C3.84344 0.842855 5.87827 0 8 0C10.1217 0 12.1566 0.842855 13.6569 2.34315C15.1571 3.84344 16 5.87827 16 8C16 14.018 8.738 20.134 8.738 20.134C8.334 20.506 7.669 20.502 7.262 20.134ZM8 11.5C8.45963 11.5 8.91475 11.4095 9.33939 11.2336C9.76403 11.0577 10.1499 10.7999 10.4749 10.4749C10.7999 10.1499 11.0577 9.76403 11.2336 9.33939C11.4095 8.91475 11.5 8.45963 11.5 8C11.5 7.54037 11.4095 7.08525 11.2336 6.66061C11.0577 6.23597 10.7999 5.85013 10.4749 5.52513C10.1499 5.20012 9.76403 4.94231 9.33939 4.76642C8.91475 4.59053 8.45963 4.5 8 4.5C7.07174 4.5 6.1815 4.86875 5.52513 5.52513C4.86875 6.1815 4.5 7.07174 4.5 8C4.5 8.92826 4.86875 9.8185 5.52513 10.4749C6.1815 11.1313 7.07174 11.5 8 11.5Z" fill="black" fill-opacity="0.8"></path>
                            </svg>
                        </span>
                        Abu Dhabi
                    </div>

                    <hr class="mb-4 border-[#CCCCCC]">

                    <!-- <div class="flex items-center gap-4 text-sm text-gray-600">


                        <div class="flex items-center gap-2">
                            <img src="https://srv1208808.hstgr.cloud/images/icons/units.png" alt=" Units" class="w-4 h-4 object-contain">
                            <span class="text-[#000000CC] text-base">380 Units</span>
                        </div>


                        <span class="text-[#000000CC]">|</span>

                        <div class="flex items-center gap-2">
                            <img src="https://srv1208808.hstgr.cloud/images/icons/amen-icon.png" alt="Amenities" class="w-4 h-4 object-contain">
                            <span class="text-[#000000CC] text-base">6+ Amenities</span>
                        </div>

                    </div> -->

                </div>
            </a>

        </div>




    </div>
</section>





<!--Footer Top -->
<section class="relative bg-[#072B27] overflow-hidden">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] pt-8 sm:pt-16 pb-6 sm:pb-25">

        <!-- TOP CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-16 items-start">

            <!-- LEFT HEADING -->
            <h2 class="re-split-heading text-white text-3xl lg:text-5xl xl:text-5xl font-medium leading-none">
                Looking for the Right Property or Management Partner?
            </h2>

            <!-- RIGHT CONTENT -->
            <div class="max-w-md lg:ml-auto">
                <p class="font-14-1 re-body text-white/80 mb-5 sm:mb-8 leading-relaxed">
                    Our experts can guide you across our portfolio and services. Let's discuss how we can support your property needs.
                </p>

                <!-- CTA BUTTON -->
                <a href="/contact-us"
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