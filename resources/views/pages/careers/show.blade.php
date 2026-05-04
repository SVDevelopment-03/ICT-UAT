@extends('layouts.app')
@section('content')

<x-page-title
    :title="$career->title[app()->getLocale()] ?? ''"
    background="{{ asset('images/e5.png') }}">
    <a href="{{ url('/') }}"> {{ __('Home') }}</a>
    <span>></span>
    <span>{{ $career->title[app()->getLocale()] ?? '' }}</span>
</x-page-title>



<section class="bg-white py-12">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            <!-- LEFT CONTENT -->
            <div class="lg:col-span-2 space-y-8">

                <!-- About the Role -->
                <div class="w-full md:w-[80%]">
                    <h2 class="text-3xl font-medium text-black mb-4 re-split-heading">
                        {{ __('About the Role') }}
                    </h2>

                    <div class="text-gray-600 leading-relaxed mb-4 re-body space-y-3">
                        {!! $career->description[app()->getLocale()] ?? '' !!}</div>
                </div>


                <div>
                    <h2 class="text-3xl font-medium text-black mb-6 re-split-heading">
                        {{ __('Key Responsibilities') }}
                    </h2>

                    @php
                    $responsibilities = $career->responsibilities[app()->getLocale()] ?? null;
                    @endphp

                    @if (!empty($responsibilities))
                    <div class="custom-check-list prose max-w-none text-gray-600 re-body
            {{ app()->getLocale() === 'ar' ? 'text-right rtl' : '' }}">

                        {!! $responsibilities !!}

                    </div>
                    @endif
                </div>

                <!-- Requirements -->
                <div>
                    <h2 class="text-3xl font-medium text-black mb-6 re-split-heading">
                        {{ __('Requirements') }}
                    </h2>

                    @php
                    $req = $career->requirements[app()->getLocale()] ?? null;
                    @endphp

                    @if (!empty($req))
                    <div class="prose custom-check-list max-w-none text-gray-600 re-body
            {{ app()->getLocale() === 'ar' ? 'text-right rtl' : '' }}">

                        {!! $req !!}

                    </div>
                    @endif






                </div>

            </div>

            <!-- RIGHT SIDEBAR -->
            <div class="lg:sticky lg:top-24 h-fit re-body">
                <div class="rounded-xl bg-[#FFF7EC] p-6 space-y-5">

                    <h3 class="text-xl font-medium text-black">
                        {{ __('Job Summary') }}
                    </h3>








                    <div class="space-y-6">

                        <!-- Department -->
                        @if ($career->department)
                        <div class="flex gap-3">
                            <span class="mt-1">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.3327 16.6667V3.33335C13.3327 2.89133 13.1571 2.4674 12.8445 2.15484C12.532 1.84228 12.108 1.66669 11.666 1.66669H8.33268C7.89065 1.66669 7.46673 1.84228 7.15417 2.15484C6.84161 2.4674 6.66602 2.89133 6.66602 3.33335V16.6667" stroke="#00A63E" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M16.666 5H3.33268C2.41221 5 1.66602 5.74619 1.66602 6.66667V15C1.66602 15.9205 2.41221 16.6667 3.33268 16.6667H16.666C17.5865 16.6667 18.3327 15.9205 18.3327 15V6.66667C18.3327 5.74619 17.5865 5 16.666 5Z" stroke="#00A63E" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-base text-gray-500">{{ __('Department') }}</p>
                                <p class="font-medium">
                                    {{ $career->department->name[app()->getLocale()] ?? '' }}
                                </p>
                            </div>
                        </div>
                        @endif

                        <!-- Location -->
                        @if ($career->location)
                        <div class="flex gap-3">
                            <span class="mt-1">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16.6673 8.33335C16.6673 12.4942 12.0515 16.8275 10.5015 18.1659C10.3571 18.2744 10.1813 18.3331 10.0007 18.3331C9.81999 18.3331 9.64421 18.2744 9.49982 18.1659C7.94982 16.8275 3.33398 12.4942 3.33398 8.33335C3.33398 6.56524 4.03636 4.86955 5.28661 3.61931C6.53685 2.36907 8.23254 1.66669 10.0007 1.66669C11.7688 1.66669 13.4645 2.36907 14.7147 3.61931C15.9649 4.86955 16.6673 6.56524 16.6673 8.33335Z" stroke="#00A63E" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M10 10.8333C11.3807 10.8333 12.5 9.71402 12.5 8.33331C12.5 6.9526 11.3807 5.83331 10 5.83331C8.61929 5.83331 7.5 6.9526 7.5 8.33331C7.5 9.71402 8.61929 10.8333 10 10.8333Z" stroke="#00A63E" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-base text-gray-500">{{ __('Location') }}</p>
                                <p class="font-medium">
                                    {{ $career->location->name[app()->getLocale()] ?? '' }}
                                </p>
                            </div>
                        </div>
                        @endif

                        <!-- Employment Type -->
                        @if ($career->type)
                        <div class="flex gap-3">
                            <span class="mt-1">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.99935 18.3334C14.6017 18.3334 18.3327 14.6024 18.3327 10C18.3327 5.39765 14.6017 1.66669 9.99935 1.66669C5.39698 1.66669 1.66602 5.39765 1.66602 10C1.66602 14.6024 5.39698 18.3334 9.99935 18.3334Z" stroke="#00A63E" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M10 5V10L13.3333 11.6667" stroke="#00A63E" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-base text-gray-500">{{ __('Employment Type') }}</p>
                                <p class="font-medium">
                                    {{ $career->type->name[app()->getLocale()] ?? '' }}
                                </p>
                            </div>
                        </div>
                        @endif

                        <!-- Experience -->
                        @if ($career->experience)
                        <div class="flex gap-3">
                            <span class="mt-1">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10 1.66669V18.3334" stroke="#00A63E" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M14.1667 4.16669H7.91667C7.14312 4.16669 6.40125 4.47398 5.85427 5.02096C5.30729 5.56794 5 6.30981 5 7.08335C5 7.8569 5.30729 8.59877 5.85427 9.14575C6.40125 9.69273 7.14312 10 7.91667 10H12.0833C12.8569 10 13.5987 10.3073 14.1457 10.8543C14.6927 11.4013 15 12.1431 15 12.9167C15 13.6902 14.6927 14.4321 14.1457 14.9791C13.5987 15.5261 12.8569 15.8334 12.0833 15.8334H5" stroke="#00A63E" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-base text-gray-500">{{ __('Experience') }}</p>
                                <p class="font-medium">
                                    {{ $career->experience }}
                                </p>
                            </div>
                        </div>
                        @endif

                    </div>








                    <!-- CTA -->
                    <a href="javascript:void(0);" x-data
                        @click="$dispatch('open-apply-job')" class="btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                        <span> {{ __('Apply Now') }}</span>

                        <span class="flex items-center justify-center
w-6 h-6 rounded-full
bg-white text-[#0E3B34]
transition-transform duration-300 ease-out
group-hover:translate-x-1">
                            <svg width="8" height="20" viewBox="0 0 13 20" fill="none" xmlns="http://www.w3.org/2000/svg">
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

        </div>
    </div>
</section>


<section class="bg-white pt-5">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">
        <h2 class="text-3xl font-medium text-black mb-6 re-split-heading">
            {{ __('What We Offer') }}
        </h2>
    </div>
</section>
<section class="bg-white mb-12">
    <!-- Swiper -->
    @if ($career->benefits && $career->benefits->count())
    <div class="swiper partial-swiper re-body">
        <div class="swiper-wrapper">

            @foreach ($career->benefits as $benefit)
            <div class="swiper-slide">
                <div
                    class="group bg-white rounded-xl px-4 py-6 min-h-[150px]
                        border border-gray-200
                        transition-all duration-500
                        hover:bg-gradient-to-br hover:from-[#5E8F7A] hover:to-[#E7D9B8]">

                    <!-- ICON + TITLE -->
                    <div class="flex items-center gap-3 mb-3">
                        <!-- Icon -->
                        <div
                            class="w-6 h-6 rounded-full bg-[#2F5D50] flex items-center justify-center
                                transition group-hover:bg-white">
                            <svg
                                class="w-4 h-4 text-white group-hover:text-[#2F5D50]"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>

                        <!-- Title -->
                        <h4
                            class="text-base md:text-[18px] font-medium text-black
                                group-hover:text-white transition">
                            {{ $benefit->title[app()->getLocale()] ?? '' }}
                        </h4>
                    </div>

                    <!-- Description -->
                    <p
                        class="text-base text-gray-600
                            group-hover:text-white/90 transition mt-5">
                        {{ $benefit->description[app()->getLocale()] ?? '' }}
                    </p>

                </div>
            </div>
            @endforeach

        </div>
    </div>
    @endif

</section>


<!--Footer Top -->
<section class="relative bg-[#072B27] overflow-hidden">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] pt-8 sm:pt-16 pb-6 sm:pb-25">

        <!-- TOP CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-16 items-start">

            <!-- LEFT HEADING -->
            <h2 class="re-split-heading text-white text-3xl lg:text-5xl xl:text-5xl font-medium leading-none ">
                Don't See a Suitable Position?
            </h2>

            <!-- RIGHT CONTENT -->
            <div class="max-w-md lg:ml-auto">
                <p class="font-14-1 re-body text-white/80 mb-5 sm:mb-8 leading-relaxed">
                    We're always looking for talented individuals. Send us your CV and we'll keep you in mind for future opportunities.</p>


                <a href="javascript:void(0);" x-data
                    @click="$dispatch('open-apply-job')" class="btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                    <span> {{ __('Submit Your CV') }}</span>

                    <span class="flex items-center justify-center
w-6 h-6 rounded-full
bg-white text-[#0E3B34]
transition-transform duration-300 ease-out
group-hover:translate-x-1">
                        <svg width="8" height="20" viewBox="0 0 13 20" fill="none" xmlns="http://www.w3.org/2000/svg">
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

@livewire('apply-job', ['careerId' => $career->id])


@endsection