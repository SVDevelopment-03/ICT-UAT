@extends('layouts.app')
@section('content')


<x-page-title
    :title="$event->title[app()->getLocale()] ?? ''"
    :background="$event->featuredImage?->url ?? asset('images/placeholder.jpg')">
    <a href="{{ url('/') }}"> {{ __('Home') }}</a>
    <span>></span>
    <span>{{ $event->title[app()->getLocale()] ?? '' }}</span>
</x-page-title>



<section class="bg-white py-12">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            <!-- LEFT CONTENT -->
            <div class="lg:col-span-2 space-y-8">

                <!-- About the Role -->
                <div class="w-full md:w-[90%]">
                    <h2 class="text-3xl font-medium text-black mb-4 re-split-heading">
                        {{ __('Overview') }}
                    </h2>


                    <div class="text-gray-600 leading-relaxed mb-4 re-body space-y-3">
                        {!! $event->event_details[app()->getLocale()] ?? '' !!}</div>
                </div>

                @if($event->html_code)
                <div class="w-full md:w-[90%]">
                    {!! $event->html_code !!}
                </div>
                @endif





                @php
                $agendaItems = $event->agenda ?? [];
                $locale = app()->getLocale();
                @endphp

                @if(is_array($agendaItems) && count($agendaItems))
                <div class="agenda">

                    <h2 class="text-3xl font-medium text-black mb-6 re-split-heading">
                        {{ __('Agenda') }}
                    </h2>

                    <div class="space-y-6 md:w-[80%]">

                        @foreach($agendaItems as $item)
                        @php
                        $time = $item['time'] ?? null;
                        $title = $item[$locale]['title'] ?? null;
                        $description = $item[$locale]['description'] ?? null;
                        @endphp

                        @if($time || $title || $description)
                        <div
                            class="bg-[#FAFAFA] hover:bg-[#FFF9F1] transition-colors duration-300
                rounded-xl px-6 py-5 flex gap-6 items-start re-body">

                            <!-- Time -->
                            @if($time)
                            <div class="min-w-[90px] text-sm font-medium text-black">
                                {{ $time }}
                            </div>
                            @endif

                            <!-- Content -->
                            <div>
                                @if($title)
                                <h4 class="text-lg font-medium text-black">
                                    {{ $title }}
                                </h4>
                                @endif

                                @if($description)
                                <p class="text-sm text-gray-600 mt-1">
                                    {{ $description }}
                                </p>
                                @endif
                            </div>

                        </div>
                        @endif
                        @endforeach

                    </div>
                </div>
                @endif



            </div>

            <!-- RIGHT SIDEBAR -->
            <div class="lg:sticky lg:top-24 h-fit re-body">
                <div class="rounded-xl bg-[#FFF7EC] p-6 space-y-5">

                    <h3 class="text-xl font-medium text-black">
                        {{ __('Event Details') }}
                    </h3>

                    <!-- Item -->
                    @if(!empty($event->event_date))
                    <div class="flex gap-3">
                        <span class="mt-1">
                            <!-- Calendar Icon -->
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M6.66699 1.66669V5.00002" stroke="#062623" stroke-width="1.66667" stroke-linecap="round" />
                                <path d="M13.333 1.66669V5.00002" stroke="#062623" stroke-width="1.66667" stroke-linecap="round" />
                                <path d="M15.8333 3.33331H4.16667C3.24619 3.33331 2.5 4.07951 2.5 4.99998V16.6666C2.5 17.5871 3.24619 18.3333 4.16667 18.3333H15.8333C16.7538 18.3333 17.5 17.5871 17.5 16.6666V4.99998Z" stroke="#062623" stroke-width="1.66667" />
                                <path d="M2.5 8.33331H17.5" stroke="#062623" stroke-width="1.66667" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-base text-gray-500">{{ __('Date') }}</p>
                            <p class="font-medium">
                                {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }}
                            </p>
                        </div>
                    </div>
                    @endif

                    @if(!empty($event->start_time) || !empty($event->end_time))
                    <div class="flex gap-3">
                        <span class="mt-1">
                            <!-- Clock Icon -->
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M10 18.3334C14.6027 18.3334 18.3337 14.6025 18.3337 10.0001C18.3337 5.39771 14.6027 1.66675 10 1.66675C5.39795 1.66675 1.66699 5.39771 1.66699 10.0001C1.66699 14.6025 5.39795 18.3334 10 18.3334Z" stroke="#062623" stroke-width="1.66667" />
                                <path d="M10 5V10L13.3333 11.6667" stroke="#062623" stroke-width="1.66667" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-base text-gray-500">{{ __('Time') }}</p>
                            <p class="font-medium">
                                {{ $event->start_time ?? '' }}
                                @if($event->start_time && $event->end_time) - @endif
                                {{ $event->end_time ?? '' }}
                            </p>
                        </div>
                    </div>
                    @endif

                    @if(!empty($event->location))
                    <div class="flex gap-3">
                        <span class="mt-1">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16.6663 8.33329C16.6663 12.4941 12.0505 16.8275 10.5005 18.1658C10.3561 18.2744 10.1803 18.3331 9.99967 18.3331C9.81901 18.3331 9.64324 18.2744 9.49884 18.1658C7.94884 16.8275 3.33301 12.4941 3.33301 8.33329C3.33301 6.56518 4.03539 4.86949 5.28563 3.61925C6.53587 2.36901 8.23156 1.66663 9.99967 1.66663C11.7678 1.66663 13.4635 2.36901 14.7137 3.61925C15.964 4.86949 16.6663 6.56518 16.6663 8.33329Z" stroke="#062623" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M10 10.8334C11.3807 10.8334 12.5 9.71409 12.5 8.33337C12.5 6.95266 11.3807 5.83337 10 5.83337C8.61929 5.83337 7.5 6.95266 7.5 8.33337C7.5 9.71409 8.61929 10.8334 10 10.8334Z" stroke="#062623" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-base text-gray-500">{{ __('Location') }}</p>
                            <p class="font-medium">{{ $event->location[app()->getLocale()] ?? '' }}</p>

                            @if($event->map_url)
                            <a href="{{ $event->map_url }}"
                                target="_blank"
                                class="text-sm underline"
                                style="color: #4b7c6c;">
                                View Location on Map
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif
                    @if(!empty($event->capacity))
                    <div class="flex gap-3">
                        <span class="mt-1">
                            <!-- Users Icon -->
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M13.3337 17.5V15.8333C13.3337 14.9493 12.9825 14.1014 12.3573 13.4763C11.7322 12.8512 10.8844 12.5 10.0003 12.5H5.00033C4.11627 12.5 3.26842 12.8512 2.6433 13.4763C2.01818 14.1014 1.66699 14.9493 1.66699 15.8333V17.5Z" stroke="#062623" stroke-width="1.66667" />
                                <path d="M7.50033 9.16667C9.34127 9.16667 10.8337 7.67428 10.8337 5.83333C10.8337 3.99238 9.34127 2.5 7.50033 2.5C5.65938 2.5 4.16699 3.99238 4.16699 5.83333C4.16699 7.67428 5.65938 9.16667 7.50033 9.16667Z" stroke="#062623" stroke-width="1.66667" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-base text-gray-500">{{ __('Capacity') }}</p>
                            <p class="font-medium">{{ $event->capacity }} {{ __('attendees') }}</p>
                        </div>
                    </div>
                    @endif
                    <!-- @php
                    $isExpired = \Carbon\Carbon::parse($event->event_date)->isPast();
                    @endphp -->


                    @php
                    $isExpired = \Carbon\Carbon::parse($event->event_date)->isPast();

                    $totalBooked = $event->registrations->sum('attendees_count');
                    $isFull = $event->capacity && $totalBooked >= $event->capacity;

                    $isClosed = $isExpired || $isFull;
                    @endphp
                    <!-- 
                
                    <a href="javascript:void(0);"
                        x-data
                        @click="{{ $isExpired ? '' : '$dispatch(\'open-event-register\')' }}"
                        class="btn-v1 group inline-flex items-center gap-4
    px-7 py-2 rounded-full
    bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]
    text-white font-regular text-base
    transition-all duration-300 ease-out
    hover:from-[#062623] hover:to-[#7F8F7C]
    {{ $isExpired ? 'opacity-50 cursor-not-allowed' : '' }}">

                 
                        <span>
                            {{ $isExpired ? __('Registration Closed') : __('Register Now') }}
                        </span>


                    </a> -->



                    <a href="javascript:void(0);"
                        x-data
                        @click="{{ $isClosed ? '' : '$dispatch(\'open-event-register\')' }}"
                        class="btn-v1 group inline-flex items-center gap-4
    px-7 py-2 rounded-full
    bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]
    text-white font-regular text-base
    transition-all duration-300 ease-out
    hover:from-[#062623] hover:to-[#7F8F7C]
    {{ $isClosed ? 'opacity-50 cursor-not-allowed' : '' }}">

                        <span>
                            {{ $isClosed ? __('Registration Closed') : __('Register Now') }}
                        </span>

                        <!-- Icon -->
                        <span class="flex items-center justify-center
        w-9 h-9 rounded-full
        bg-white text-[#0E3B34]
        transition-transform duration-300 ease-out
        group-hover:translate-x-1">

                            <svg width="13" height="20" viewBox="0 0 13 20" fill="none">
                                <path d="M12.6351 9.78278L6.61327 19.5641L1.24963e-05 19.5641L1.53881 16.666L2.59869 14.673L5.19364 9.77829L2.59869 4.89176L1.33514e-05 -5.52299e-07L6.61327 -2.63224e-07L12.6351 9.78278Z" fill="url(#paint0_linear_5026_1319)" />
                                <defs>
                                    <linearGradient id="paint0_linear_5026_1319" x1="6.31757" y1="0" x2="6.31757" y2="19.5641" gradientUnits="userSpaceOnUse">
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
    </div>
</section>




@php
$attendees = $event->who_should_attend[app()->getLocale()] ?? [];
@endphp

@if(is_array($attendees) && count($attendees))
<section class="bg-white pt-5">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">
        <h2 class="text-3xl font-medium text-black mb-6">
            {{ __('Who Should Attend') }}
        </h2>
    </div>
</section>

<section class="bg-white mb-12">
    <div class="swiper partial-swiper">
        <div class="swiper-wrapper">

            @foreach($attendees as $item)
            @php
            $text = $item['value'] ?? null;
            @endphp

            @if(is_string($text) && $text !== '')
            <div class="swiper-slide">
                <div
                    class="group bg-white rounded-2xl px-4 py-8 min-h-[150px]
                        border border-gray-200 transition-all duration-500
                        hover:bg-gradient-to-br hover:from-[#5E8F7A] hover:to-[#E7D9B8]">

                    <!-- Icon -->
                    <div
                        class="w-6 h-6 rounded-full bg-[#2F5D50]
                            flex items-center justify-center mb-6
                            transition group-hover:bg-white">
                        <svg
                            class="w-4 h-4 text-white group-hover:text-[#2F5D50]"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <!-- Text -->
                    <p
                        class="text-base md:text-[18px] font-medium
                            text-black group-hover:text-white transition leading-none">
                        {{ $text }}
                    </p>

                </div>
            </div>
            @endif
            @endforeach

        </div>
    </div>
</section>
@endif



<!--Footer Top -->
<section class="relative bg-[#072B27] overflow-hidden">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] pt-8 sm:pt-16 pb-6 sm:pb-25">

        <!-- TOP CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-16 items-start">

            <!-- LEFT HEADING -->
            <h2 class="re-split-heading text-white text-3xl lg:text-5xl xl:text-5xl font-medium leading-none ">
                Stay Connected
            </h2>

            <!-- RIGHT CONTENT -->
            <div class="max-w-md lg:ml-auto">
                <p class="font-14-1 re-body text-white/80 mb-5 sm:mb-8 leading-relaxed">
                    Get in touch to learn more about our work, upcoming events, and community initiatives.</p>
                <!-- CTA BUTTON -->
                <a href="/contact-us"
                    class="re-body btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                    <span>Get in Touch</span>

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

    @livewire('event-register', ['eventId' => $event->id])

</section>
<!--Footer Top -->





@endsection