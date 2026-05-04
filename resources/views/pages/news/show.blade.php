@extends('layouts.app')
@section('content')

<x-page-title
    :title="$news->title[app()->getLocale()] ?? ''"
    :background="$news->featuredImage?->url ?? asset('images/placeholder.jpg')">
    <a href="{{ url('/') }}"> {{ __('Home') }}</a>
    <span>></span>
    <span>{{ $news->title[app()->getLocale()] ?? '' }}</span>
</x-page-title>



<section class="bg-white pt-10 pb-0">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            <!-- LEFT CONTENT -->
            <div class="lg:col-span-2 space-y-8">

                <!-- About the Role -->
                <div class="w-full md:w-[85%]">
                    <div class="text-gray-600 leading-relaxed mb-4 re-body space-y-3">
                        {!! sanitize_html($news->content[app()->getLocale()] ?? '') !!}</div>

                </div>

                <!-- Key Responsibilities -->
                <div>
                    <h2 class="text-3xl font-medium text-black mb-6 re-split-heading">
                        {{ __('Key Highlights') }}
                    </h2>

                    @if(!empty($news->key_highlights))
                    <ul class="space-y-3 text-gray-600 re-body">
                        @foreach($news->key_highlights as $highlight)
                        <li class="flex items-start gap-3">
                            <span
                                class="flex h-5 w-5 items-center justify-center rounded-full bg-black text-white text-sm">
                                ✓
                            </span>

                            <span class="w-full">
                                {{ $highlight[app()->getLocale()] ?? $highlight['en'] }}
                            </span>
                        </li>
                        @endforeach
                    </ul>
                    @endif

                </div>


            </div>

        </div>
    </div>
</section>




<!-- 
<div class="container mx-auto px-3 sm:px-6 lg:px-[80px] mt-12">

    <h2 class="re-split-heading text-3xl lg:text-[35px] font-medium  leading-none mb-1 sm:mb-1">Looking Ahead</h2>
    <p class="text-gray-600 leading-relaxed mb-6 re-body">
        Download related documents and resources. </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:w-[70%] re-body">


        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 flex flex-col justify-between ">

   
            <div>
                <div class="flex items-center gap-3 mb-4">
       
                    <div class="w-10 h-10 flex items-center justify-center">
                        <svg width="47" height="47" viewBox="0 0 47 47" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M29.3332 3.91113H11.7334C10.6961 3.91113 9.70127 4.32319 8.9678 5.05666C8.23432 5.79013 7.82227 6.78493 7.82227 7.82222V39.1109C7.82227 40.1482 8.23432 41.143 8.9678 41.8764C9.70127 42.6099 10.6961 43.022 11.7334 43.022H35.1999C36.2371 43.022 37.2319 42.6099 37.9654 41.8764C38.6989 41.143 39.1109 40.1482 39.1109 39.1109V13.6888L29.3332 3.91113Z" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M27.377 3.91113V11.7333C27.377 12.7706 27.789 13.7654 28.5225 14.4989C29.256 15.2323 30.2508 15.6444 31.288 15.6444H39.1102" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M19.5556 17.6002H15.6445" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M31.2889 25.4219H15.6445" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M31.2889 33.2448H15.6445" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </div>

                    <span class="text-sm text-gray-500 font-medium">PDF</span>
                </div>

                <h3 class="text-lg font-medium text-[#0E3A2F] leading-snug mb-8">
                    Press Release – Portfolio Expansion 2025.pdf
                </h3>
            </div>

     
            <a href="#" class="btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C] md:w-[65%]">

                <span>Download</span>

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

   
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 flex items-center justify-center">
                        <svg width="47" height="47" viewBox="0 0 47 47" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M29.3332 3.91113H11.7334C10.6961 3.91113 9.70127 4.32319 8.9678 5.05666C8.23432 5.79013 7.82227 6.78493 7.82227 7.82222V39.1109C7.82227 40.1482 8.23432 41.143 8.9678 41.8764C9.70127 42.6099 10.6961 43.022 11.7334 43.022H35.1999C36.2371 43.022 37.2319 42.6099 37.9654 41.8764C38.6989 41.143 39.1109 40.1482 39.1109 39.1109V13.6888L29.3332 3.91113Z" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M27.377 3.91113V11.7333C27.377 12.7706 27.789 13.7654 28.5225 14.4989C29.256 15.2323 30.2508 15.6444 31.288 15.6444H39.1102" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M19.5556 17.6002H15.6445" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M31.2889 25.4219H15.6445" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M31.2889 33.2448H15.6445" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </div>
                    <span class="text-sm text-gray-500 font-medium">PDF</span>
                </div>

                <h3 class="text-lg font-medium text-[#0E3A2F] mb-8">
                    New Properties Factsheet.pdf
                </h3>
            </div>
      
            <a href="#" class="btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C] md:w-[65%]">

                <span>Download</span>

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

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 flex items-center justify-center">
                        <svg width="47" height="47" viewBox="0 0 47 47" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M29.3332 3.91113H11.7334C10.6961 3.91113 9.70127 4.32319 8.9678 5.05666C8.23432 5.79013 7.82227 6.78493 7.82227 7.82222V39.1109C7.82227 40.1482 8.23432 41.143 8.9678 41.8764C9.70127 42.6099 10.6961 43.022 11.7334 43.022H35.1999C36.2371 43.022 37.2319 42.6099 37.9654 41.8764C38.6989 41.143 39.1109 40.1482 39.1109 39.1109V13.6888L29.3332 3.91113Z" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M27.377 3.91113V11.7333C27.377 12.7706 27.789 13.7654 28.5225 14.4989C29.256 15.2323 30.2508 15.6444 31.288 15.6444H39.1102" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M19.5556 17.6002H15.6445" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M31.2889 25.4219H15.6445" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M31.2889 33.2448H15.6445" stroke="#062623" stroke-width="3.91108" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </div>
                    <span class="text-sm text-gray-500 font-medium">PDF</span>
                </div>

                <h3 class="text-lg font-medium text-[#0E3A2F] mb-8">
                    Q4 2025 Portfolio Overview.pdf
                </h3>
            </div>
        
            <a href="#" class="btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C] md:w-[65%]">

                <span>Download</span>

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
</div> -->





<section class="py-8 md:py-20 lg:py-20">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">
        <h2 class="re-split-heading text-3xl lg:text-[35px] font-medium  leading-none mb-7 sm:mb-10"> {{ __('Related News') }}</h2>
    </div>


    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] grid grid-cols-1 md:grid-cols-2 gap-8">

        @foreach($relatedNews as $item)

        <div class="news-item relative rounded-2xl overflow-hidden group">

            <!-- IMAGE -->
            <div class="re-image-wrap">
                <img
                    src="{{ $item->featuredImage?->url ?? asset('images/placeholder.jpg') }}"
                    class="w-full h-[316px] sm:h-[520px] object-cover transition duration-500 group-hover:scale-105">
            </div>

            <!-- CONTENT -->
            <div class="absolute bottom-3 left-3 right-3 sm:bottom-6 sm:left-6 sm:right-6
                bg-white rounded-xl p-3 sm:p-5 flex items-center justify-between shadow-md">

                <div>
                    <span class="text-xs text-gray-500">
                        {{ $item->created_at->format('F d, Y') }}
                    </span>

                    <h3 class="text-base sm:text-2xl font-medium text-black mt-1 leading-tight w-[80%]">
                        {{ $item->title[app()->getLocale()] ?? $item->title['en'] }}
                    </h3>
                </div>

                <a href="{{ route('news.show', $item->slug) }}"
                    class="flex items-center justify-center shrink-0 w-[35px] h-[35px]">

                    <img src="/images/a.png" />
                </a>
            </div>

        </div>

        @endforeach

    </div>
</section>













<!--Footer Top -->
<section class="relative bg-[#072B27] overflow-hidden">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] pt-8 sm:pt-16 pb-6 sm:pb-25">

        <!-- TOP CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-16 items-start">

            <!-- LEFT HEADING -->
            <h2 class="re-split-heading text-white text-3xl lg:text-5xl xl:text-5xl font-medium leading-none w-[70%]">
                Stay Connected
            </h2>

            <!-- RIGHT CONTENT -->
            <div class="max-w-md lg:ml-auto">
                <p class="font-14-1 re-body text-white/80 mb-5 sm:mb-8 leading-relaxed">
                    Get in touch to learn more about our work, upcoming events, and community initiatives.</p>

                <!-- CTA BUTTON -->
                <a href="/contact-us"
                    class="re-body btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]
text-white font-regular text-base transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]"><span>Get in Touch</span>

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