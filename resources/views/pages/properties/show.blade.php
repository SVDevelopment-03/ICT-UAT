@extends('layouts.app')
@section('content')

<!-- <x-page-title
    title="Marina Heights Residences"
    background="{{ asset('images/marina.png') }}">
    <a href="{{ url('/') }}">Home</a>
    <span>></span>
    <span>Marina Heights Residences</span>
</x-page-title> -->



<!-- <x-page-title
    :title="$property->translated_name"
    :background="asset('storage/' . $property->featured_image)">

    <a href="{{ url('/') }}"> {{ __('Home') }}</a>
    <span>></span>
    <span>{{ $property->translated_name }}</span>

</x-page-title> -->

<x-page-title
    :title="$property->name"
    :background="$property->featuredImage?->url ?? asset('images/placeholder.jpg')">

    <a href="{{ url('/') }}"> {{ __('Home') }}</a>
    <span>></span>
    <span>{{ $property->name }}</span>

</x-page-title>



<section class="bg-white py-12">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            <!-- LEFT CONTENT -->
            <div class="lg:col-span-2 space-y-8">

                <!-- About the Role -->
                <div class="w-full md:w-[90%]">
                    <h2 class="text-3xl font-medium text-black mb-4">
                        {{ __('Overview') }}
                    </h2>

                    <div class="text-gray-600 leading-relaxed mb-4 re-body space-y-3">
                        {!! sanitize_html($property->content) !!}</div>



                    <div class="flex items-center gap-6 mt-8">
                        @if(!empty($property->brochure))
                        <a href="{{ asset('storage/'.$property->brochure) }}"
                            target="_blank"
                            class="re-body btn-v1 group inline-flex items-center gap-4
              px-7 py-2 rounded-full
              bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]
              text-white font-regular text-base transition-all duration-300 ease-out
              hover:from-[#062623] hover:to-[#7F8F7C]">

                            <span>{{ __('Download Brochure') }}</span>

                            <span class="flex items-center justify-center w-9 h-9 rounded-full bg-white text-[#0E3B34]
                     transition-transform duration-300 ease-out
                     group-hover:translate-x-1">
                                <!-- SVG -->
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
                        @endif

                        @if(!empty($property->map_url))
                        <a href="{{ $property->map_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="re-body btn-v1 group inline-flex items-center gap-4
              px-7 py-2 rounded-full
              bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]
              text-white font-regular text-base transition-all duration-300 ease-out
              hover:from-[#062623] hover:to-[#7F8F7C]">

                            <span>{{ __('See Location') }}</span>

                            <span class="flex items-center justify-center w-9 h-9 rounded-full bg-white text-[#0E3B34]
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
                        @endif

                    </div>

                </div>




            </div>

            <!-- RIGHT SIDEBAR -->
            <div class="lg:sticky lg:top-24 h-fit re-body">
                <div class="rounded-2xl bg-[#FFF7EC] px-6 py-6">

                    <h3 class="text-lg font-medium text-black mb-4">
                        {{ __('Key Facts') }}
                    </h3>

                    <div class="divide-y divide-[#EDE5D8]">

                        {{-- Property Type --}}
                        @if($property->property_type_name)
                        <div class="flex justify-between py-3">
                            <span class="text-[#6B7280]">{{ __('Property Type') }}</span>
                            <span class="font-medium text-black">
                                {{ $property->property_type_name}}
                            </span>
                        </div>
                        @endif

                        <!-- {{-- Status --}}
                        @if($property->status)
                        <div class="flex justify-between py-3">
                            <span class="text-[#6B7280]">{{ __('Status') }}</span>
                            <span class="font-medium text-black">
                                {{ ucfirst($property->status) }}
                            </span>
                        </div>
                        @endif -->

                        {{-- Total Units --}}
                        @if($property->total_units)
                        <div class="flex justify-between py-3">
                            <span class="text-[#6B7280]">{{ __('Total Units') }}</span>
                            <span class="font-medium text-black">
                                {{ number_format($property->total_units) }}
                            </span>
                        </div>
                        @endif

                        {{-- Towers --}}
                        @if($property->towers)
                        <div class="flex justify-between py-3">
                            <span class="text-[#6B7280]">{{ __('Towers') }}</span>
                            <span class="font-medium text-black">
                                {{ $property->towers }}
                            </span>
                        </div>
                        @endif

                        {{-- Floors --}}
                        @if($property->floors)
                        <div class="flex justify-between py-3">
                            <span class="text-[#6B7280]">{{ __('Floors') }}</span>
                            <span class="font-medium text-black">
                                {{ $property->floors }}
                            </span>
                        </div>
                        @endif

                        {{-- Developer --}}
                        @if($property->developer_name)
                        <div class="flex justify-between py-3">
                            <span class="text-[#6B7280]">{{ __('Developer') }}</span>
                            <span class="font-medium text-black">
                                {{ $property->developer_name }}
                            </span>
                        </div>
                        @endif

                        {{-- Managed By --}}
                        @if($property->manager_name)
                        <div class="flex justify-between py-3">
                            <span class="text-[#6B7280]">{{ __('Managed by') }}</span>
                            <span class="font-medium text-black">
                                {{ $property->manager_name }}
                            </span>
                        </div>
                        @endif
                        {{-- Location --}}
                        @if($property->location_name)
                        <div class="flex justify-between py-3">
                            <span class="text-[#6B7280]">{{ __('Location') }}</span>
                            <span class="font-medium text-black">
                                {{ $property->location_name }}
                            </span>
                        </div>
                        @endif


                        {{-- Handover --}}
                        @if($property->handover_date)
                        <div class="flex justify-between py-3">
                            <span class="text-[#6B7280]">{{ __('Handover') }}</span>
                            <span class="font-medium text-black">
                                {{ $property->handover_date->format('Y') }}
                            </span>
                        </div>
                        @endif



                    </div>

                </div>
            </div>


        </div>
    </div>
</section>


@if($property->amenities->count())

<section class="bg-white">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">
        <h2 class="re-split-heading text-3xl font-medium text-black mb-6">
            {{ __('Amenities') }}
        </h2>
    </div>
</section>

<section class="bg-white mb-12">
    <div class="relative">

        <!-- Swiper -->
        <div class="swiper partial-swiper re-body">
            <div class="swiper-wrapper">

                @foreach($property->amenities as $amenity)
                <div class="swiper-slide">
                    <div class="h-[180px] bg-white rounded-2xl border border-gray-200 p-6 flex flex-col justify-between">

                        <div class="w-12 h-12 bg-[#3A7D6B] rounded-full flex items-center justify-center">
                            <img
                                src="{{ asset('storage/'.$amenity->icon) }}"
                                alt="{{ $amenity->name }}" />
                        </div>

                        <div class="text-lg font-medium text-[#062623]">
                            {{ $amenity->name }}
                        </div>

                    </div>
                </div>
                @endforeach

            </div>
        </div>

        <!-- Bottom Navigation -->
        <div class="flex justify-center gap-4 mt-6 re-body">

            <button class="amenity-prev cursor-pointer w-9 h-9 flex items-center justify-center border border-gray-300 rounded-full hover:bg-gray-100 transition">
                <svg width="16" height="16" viewBox="0 0 41 40" fill="none" class="rotate-180">
                    <path d="M40.9922 19.5443L28.7894 39.0857L26.3748 39.0857L38.5746 19.5443L26.3748 0L28.7894 0L40.9922 19.5443Z" fill="#062623" />
                    <path d="M25.4219 19.5446L13.306 39.0859L0.0003 39.0859L10.4498 19.5356L0.0003 0.00024L13.306 0.00024L25.4219 19.5446Z" fill="#062623" />
                </svg>
            </button>

            <button class="amenity-next cursor-pointer w-9 h-9 flex items-center justify-center border border-gray-300 rounded-full hover:bg-gray-100 transition">
                <svg width="16" height="16" viewBox="0 0 41 40" fill="none">
                    <path d="M40.9922 19.5443L28.7894 39.0857L26.3748 39.0857L38.5746 19.5443L26.3748 0L28.7894 0L40.9922 19.5443Z" fill="#062623" />
                    <path d="M25.4219 19.5446L13.306 39.0859L0.0003 39.0859L10.4498 19.5356L0.0003 0.00024L13.306 0.00024L25.4219 19.5446Z" fill="#062623" />
                </svg>
            </button>

        </div>

    </div>
</section>

@endif




<!-- @php
$hasInterior = !empty($property->interior_gallery) && count($property->interior_gallery);
$hasExterior = !empty($property->exterior_gallery) && count($property->exterior_gallery);
@endphp -->

@php
// Check if the relationships have any records
$hasInterior = $property->interiorGallery && $property->interiorGallery->count() > 0;
$hasExterior = $property->exteriorGallery && $property->exteriorGallery->count() > 0;
@endphp

@if($hasInterior || $hasExterior)

<section class="bg-white py-12 gallery-bg slider">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <h2 class="text-3xl font-medium text-black mb-6 re-split-heading">
            {{ __('Gallery') }}
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 re-body">

            {{-- ================= INTERIOR ================= --}}
            @if($hasInterior)
            <div>
                <div class="swiper interior-gallery-swiper">
                    <div class="swiper-wrapper">


                        @foreach($property->interiorGallery as $media)
                        <div class="swiper-slide">
                            <a href="{{ $media->url }}"
                                class="glightbox-interior"
                                data-gallery="interior">

                                <img
                                    src="{{ $media->url }}"
                                    alt="{{ $property->name }}"
                                    class="rounded-lg md:h-[413px] object-cover w-full"
                                    loading="lazy" />
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Navigation -->
                <div class="flex items-center justify-between mt-4">
                    <button class="cursor-pointer interior-prev nav-svg rotate-180">
                        <svg width="41" height="40" viewBox="0 0 41 40" fill="none">
                            <path d="M40.9922 19.5443L28.7894 39.0857L26.3748 39.0857L38.5746 19.5443L26.3748 0L28.7894 0L40.9922 19.5443Z" fill="#062623" />
                            <path d="M25.4219 19.5446L13.306 39.0859L0.0003 39.0859L10.4498 19.5356L0.0003 0.00024L13.306 0.00024L25.4219 19.5446Z" fill="#062623" />
                        </svg>
                    </button>

                    <span class="text-2xl font-medium text-[#0E3A2F]">
                        {{ __('Interiors') }}
                    </span>

                    <button class="cursor-pointer interior-next nav-svg">
                        <svg width="41" height="40" viewBox="0 0 41 40" fill="none">
                            <path d="M40.9922 19.5443L28.7894 39.0857L26.3748 39.0857L38.5746 19.5443L26.3748 0L28.7894 0L40.9922 19.5443Z" fill="#062623" />
                            <path d="M25.4219 19.5446L13.306 39.0859L0.0003 39.0859L10.4498 19.5356L0.0003 0.00024L13.306 0.00024L25.4219 19.5446Z" fill="#062623" />
                        </svg>
                    </button>
                </div>
            </div>
            @endif


            {{-- ================= EXTERIOR ================= --}}
            @if($hasExterior)
            <div>
                <div class="swiper exterior-gallery-swiper">
                    <div class="swiper-wrapper">
                        @foreach($property->exteriorGallery as $media)
                        <div class="swiper-slide">
                            <a href="{{ $media->url }}"
                                class="glightbox-interior"
                                data-gallery="interior">

                                <img
                                    src="{{ $media->url }}"
                                    alt="{{ $property->name }}"
                                    class="rounded-lg md:h-[413px] object-cover w-full"
                                    loading="lazy" />
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Navigation -->
                <div class="flex items-center justify-between mt-4">
                    <button class="cursor-pointer exterior-prev nav-svg rotate-180">
                        <svg width="41" height="40" viewBox="0 0 41 40" fill="none">
                            <path d="M40.9922 19.5443L28.7894 39.0857L26.3748 39.0857L38.5746 19.5443L26.3748 0L28.7894 0L40.9922 19.5443Z" fill="#062623" />
                            <path d="M25.4219 19.5446L13.306 39.0859L0.0003 39.0859L10.4498 19.5356L0.0003 0.00024L13.306 0.00024L25.4219 19.5446Z" fill="#062623" />
                        </svg>
                    </button>

                    <span class="text-2xl font-medium text-[#0E3A2F]">
                        {{ __('Exteriors') }}
                    </span>

                    <button class="cursor-pointer exterior-next nav-svg">
                        <svg width="41" height="40" viewBox="0 0 41 40" fill="none">
                            <path d="M40.9922 19.5443L28.7894 39.0857L26.3748 39.0857L38.5746 19.5443L26.3748 0L28.7894 0L40.9922 19.5443Z" fill="#062623" />
                            <path d="M25.4219 19.5446L13.306 39.0859L0.0003 39.0859L10.4498 19.5356L0.0003 0.00024L13.306 0.00024L25.4219 19.5446Z" fill="#062623" />
                        </svg>
                    </button>
                </div>
            </div>
            @endif

        </div>
    </div>
</section>

@endif

<section style="display: none;">
    <img src="/images/vr-tour.png" class="w-full re-image-wipe re-wipe-left" />
</section>



@if($relatedProperties->count())
<section class="bg-white py-12 mb-5">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">
        <h2 class="text-3xl font-medium text-black mb-6 re-split-heading">
            {{ __('More Projects') }}
        </h2>
    </div>

    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($relatedProperties as $related)

            <div class="overflow-hidden">

                <!-- Image -->
                <div class="relative">
                    <a href="{{ $related->url }}">
                        <img
                            src="{{ $related->featuredImage?->url ?? asset('images/default-property.jpg') }}"
                            class="w-full h-[460px] object-cover rounded-[6px]">
                    </a>

                    @if($related->property_type_name)
                    <span class="absolute top-4 right-4 text-white text-xs px-3 py-1
                        bg-black/30 backdrop-blur-[10px] rounded-[8px]">
                        {{ $related->property_type_name }}
                    </span>
                    @endif
                </div>

                <!-- Content -->
                <div>
                    <h3 class="text-2xl font-medium text-[#062623] mb-2 mt-3">
                        <a href="{{ $related->url }}">
                            {{ $related->name }}
                        </a>
                    </h3>

                    @if($related->location_name)
                    <div class="flex items-center text-[#000000CC] mb-4 text-base">
                        <span class="mr-2"><svg width="12" height="21" viewBox="0 0 16 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.262 20.134C7.262 20.134 0 14.018 0 8C0 5.87827 0.842855 3.84344 2.34315 2.34315C3.84344 0.842855 5.87827 0 8 0C10.1217 0 12.1566 0.842855 13.6569 2.34315C15.1571 3.84344 16 5.87827 16 8C16 14.018 8.738 20.134 8.738 20.134C8.334 20.506 7.669 20.502 7.262 20.134ZM8 11.5C8.45963 11.5 8.91475 11.4095 9.33939 11.2336C9.76403 11.0577 10.1499 10.7999 10.4749 10.4749C10.7999 10.1499 11.0577 9.76403 11.2336 9.33939C11.4095 8.91475 11.5 8.45963 11.5 8C11.5 7.54037 11.4095 7.08525 11.2336 6.66061C11.0577 6.23597 10.7999 5.85013 10.4749 5.52513C10.1499 5.20012 9.76403 4.94231 9.33939 4.76642C8.91475 4.59053 8.45963 4.5 8 4.5C7.07174 4.5 6.1815 4.86875 5.52513 5.52513C4.86875 6.1815 4.5 7.07174 4.5 8C4.5 8.92826 4.86875 9.8185 5.52513 10.4749C6.1815 11.1313 7.07174 11.5 8 11.5Z" fill="black" fill-opacity="0.8"></path>
                            </svg>
                        </span>
                        {{ $related->location_name }}
                    </div>
                    @endif

                    <hr class="mb-4 border-[#CCCCCC]">

                    <div class="flex items-center gap-4 text-sm text-gray-600">

                        {{-- Units --}}
                        @if($related->total_units)
                        <div class="flex items-center gap-2">
                            <img src="/images/icons/units.png" class="w-4 h-4">
                            <span class="text-base">
                                {{ $related->total_units }} {{ __('Units') }}
                            </span>
                        </div>
                        @endif

                        {{-- Divider --}}
                        @if($related->total_units && $related->amenities->count())
                        <span>|</span>
                        @endif

                        {{-- Amenities Count --}}
                        @if($related->amenities->count())
                        <div class="flex items-center gap-2">
                            <img src="/images/icons/amen-icon.png" class="w-4 h-4">
                            <span class="text-base">
                                {{ $related->amenities->count() }}+ {{ __('Amenities') }}
                            </span>
                        </div>
                        @endif

                    </div>

                </div>
            </div>

            @endforeach

        </div>
    </div>
</section>
@endif





<section class="bg-[#3A7266] relative overflow-hidden py-15 enquiry-block">

    <div class="container mx-auto px-6 lg:px-20 grid grid-cols-1 lg:grid-cols-2 gap-12">

        <!-- LEFT CONTENT -->
        <div class="text-white max-w-xl">
            <h2 class="re-split-heading text-3xl md:text-4xl lg:text-[42px] font-medium leading-none mb-6">
                Explore Our Properties
            </h2>

            <p class="text-white text-base leading-relaxed mb-6 re-body md:w-[80%]">
                Ready to find your next investment or lease opportunity?
                Connect with our team today for personalized property consultation and market insights tailored to your needs
            </p>

        </div>


        <!-- LEFT : FORM -->
        <div class="bg-[#FFF9EF] rounded-xl p-3 lg:p-5 md:ml-15">
            <h2 class="text-3xl font-medium mb-5 w-[60%] re-split-heading">
                Enquire for Leasing
            </h2>

            <livewire:property-enquiry-form :propertyId="$property->id" />
        </div>

    </div>




    @endsection