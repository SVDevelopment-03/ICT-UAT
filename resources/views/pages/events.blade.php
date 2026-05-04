@extends('layouts.app')
@section('content')

<x-page-title
    title="Events"
    background="{{ asset('images/events.png') }}">
    <a href="{{ url('/') }}">Home</a>
    <span>></span>
    <span>Events</span>
</x-page-title>






<section class="bg-white">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] pt-6 md:pt-12 text-center">

        <p class="re-split-heading text-[#062623] h3-font text-2xl md:text-3xl lg:text-3xl mx-auto font-medium leading-none max-w-4xl md:w-[60%]">
            Discover our upcoming and past events, from community engagements to industry forums and corporate initiatives.
        </p>

    </div>
</section>


<section class="py-6 lg:py-15 bg-white">
    <div class="container mx-auto px-6 lg:px-20">

        <!-- FILTER + EVENTS -->
        <div x-data="eventFilter()">

            <!-- FILTER BAR -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"><svg width="16" height="21" viewBox="0 0 16 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.262 20.134C7.262 20.134 0 14.018 0 8C0 5.87827 0.842855 3.84344 2.34315 2.34315C3.84344 0.842855 5.87827 0 8 0C10.1217 0 12.1566 0.842855 13.6569 2.34315C15.1571 3.84344 16 5.87827 16 8C16 14.018 8.738 20.134 8.738 20.134C8.334 20.506 7.669 20.502 7.262 20.134ZM8 11.5C8.45963 11.5 8.91475 11.4095 9.33939 11.2336C9.76403 11.0577 10.1499 10.7999 10.4749 10.4749C10.7999 10.1499 11.0577 9.76403 11.2336 9.33939C11.4095 8.91475 11.5 8.45963 11.5 8C11.5 7.54037 11.4095 7.08525 11.2336 6.66061C11.0577 6.23597 10.7999 5.85013 10.4749 5.52513C10.1499 5.20012 9.76403 4.94231 9.33939 4.76642C8.91475 4.59053 8.45963 4.5 8 4.5C7.07174 4.5 6.1815 4.86875 5.52513 5.52513C4.86875 6.1815 4.5 7.07174 4.5 8C4.5 8.92826 4.86875 9.8185 5.52513 10.4749C6.1815 11.1313 7.07174 11.5 8 11.5Z" fill="black"></path>
                        </svg></span>
                    <select x-model="filters.type"
                        class="w-full bg-white pl-12 pr-10 py-4 rounded-xl shadow-sm focus:outline-none appearance-none">
                        <option value="">All Event Types</option>
                        <option value="festival">Festival</option>
                        <option value="launch">Launch</option>
                        <option value="seminar">Seminar</option>
                    </select>

                </div>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"><svg width="16" height="21" viewBox="0 0 16 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.262 20.134C7.262 20.134 0 14.018 0 8C0 5.87827 0.842855 3.84344 2.34315 2.34315C3.84344 0.842855 5.87827 0 8 0C10.1217 0 12.1566 0.842855 13.6569 2.34315C15.1571 3.84344 16 5.87827 16 8C16 14.018 8.738 20.134 8.738 20.134C8.334 20.506 7.669 20.502 7.262 20.134ZM8 11.5C8.45963 11.5 8.91475 11.4095 9.33939 11.2336C9.76403 11.0577 10.1499 10.7999 10.4749 10.4749C10.7999 10.1499 11.0577 9.76403 11.2336 9.33939C11.4095 8.91475 11.5 8.45963 11.5 8C11.5 7.54037 11.4095 7.08525 11.2336 6.66061C11.0577 6.23597 10.7999 5.85013 10.4749 5.52513C10.1499 5.20012 9.76403 4.94231 9.33939 4.76642C8.91475 4.59053 8.45963 4.5 8 4.5C7.07174 4.5 6.1815 4.86875 5.52513 5.52513C4.86875 6.1815 4.5 7.07174 4.5 8C4.5 8.92826 4.86875 9.8185 5.52513 10.4749C6.1815 11.1313 7.07174 11.5 8 11.5Z" fill="black"></path>
                        </svg></span>
                    <select x-model="filters.month"
                        class="w-full bg-white pl-12 pr-10 py-4 rounded-xl shadow-sm focus:outline-none appearance-none">
                        <option value="">All Months</option>
                        <option value="01">January</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                    </select>
                </div>

                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"><svg width="16" height="21" viewBox="0 0 16 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.262 20.134C7.262 20.134 0 14.018 0 8C0 5.87827 0.842855 3.84344 2.34315 2.34315C3.84344 0.842855 5.87827 0 8 0C10.1217 0 12.1566 0.842855 13.6569 2.34315C15.1571 3.84344 16 5.87827 16 8C16 14.018 8.738 20.134 8.738 20.134C8.334 20.506 7.669 20.502 7.262 20.134ZM8 11.5C8.45963 11.5 8.91475 11.4095 9.33939 11.2336C9.76403 11.0577 10.1499 10.7999 10.4749 10.4749C10.7999 10.1499 11.0577 9.76403 11.2336 9.33939C11.4095 8.91475 11.5 8.45963 11.5 8C11.5 7.54037 11.4095 7.08525 11.2336 6.66061C11.0577 6.23597 10.7999 5.85013 10.4749 5.52513C10.1499 5.20012 9.76403 4.94231 9.33939 4.76642C8.91475 4.59053 8.45963 4.5 8 4.5C7.07174 4.5 6.1815 4.86875 5.52513 5.52513C4.86875 6.1815 4.5 7.07174 4.5 8C4.5 8.92826 4.86875 9.8185 5.52513 10.4749C6.1815 11.1313 7.07174 11.5 8 11.5Z" fill="black"></path>
                        </svg></span>
                    <select x-model="filters.location"
                        class="w-full bg-white pl-12 pr-10 py-4 rounded-xl shadow-sm focus:outline-none appearance-none">
                        <option value="">All Locations</option>
                        <option value="abu-dhabi">Abu Dhabi</option>
                        <option value="dubai">Dubai</option>
                    </select>
                </div>
            </div>

            <!-- RESULT HEADER -->
            <div class="flex items-center justify-between mb-6">
                <p class="text-sm text-gray-600">
                    Showing
                    <span class="font-semibold text-black"
                        x-text="visibleEvents.length"></span>
                    of
                    <span class="font-semibold text-black"
                        x-text="filteredEvents.length"></span>
                    events
                </p>

                <button
                    x-show="filters.type || filters.month || filters.location"
                    @click="resetFilters()"
                    class="text-sm underline text-[#2F6F60]">
                    Reset Filter
                </button>
            </div>

            <!-- EVENTS GRID / SLIDER -->
            <div
                class="
md:grid md:grid-cols-3 md:gap-8
flex gap-4 overflow-x-auto snap-x snap-mandatory
scrollbar-hide
px-[8%] md:px-0
">

                <!-- EVENT CARD -->
                <template x-for="event in visibleEvents" :key="event.id">
                    <div
                        x-data="{ hover:false }"
                        @mouseenter="hover=true"
                        @mouseleave="hover=false"
                        class="
relative rounded-2xl overflow-hidden
transition-all duration-500
min-w-[85%] sm:min-w-[70%] md:min-w-0
snap-start
"
                        :style="hover
? `background-image:url(${event.image}); background-size:cover`
: 'background-color:#FBF6EE'">

                        <!-- Overlay -->
                        <div class="absolute inset-0"
                            :class="hover ? 'bg-black/50' : 'bg-transparent'"></div>

                        <!-- Content -->
                        <div class="relative p-4 sm:p-8">
                            <span class="text-sm"
                                :class="hover ? 'text-white' : 'text-gray-500'"
                                x-text="event.date">
                            </span>

                            <h3 class="mt-3 text-xl sm:text-2xl font-medium sm:w-[80%]"
                                :class="hover ? 'text-white' : 'text-black'"
                                x-text="event.title">
                            </h3>

                            <!-- LOCATION -->
                            <p class="mt-1 text-sm"
                                :class="hover ? 'text-white/80' : 'text-gray-500'"
                                x-text="event.locationLabel">
                            </p>

                            <div class="h-px mt-6 mb-6 sm:mb-30 bg-gray-300" :class="hover ? 'bg-white/40' : 'bg-gray-300'">
                            </div>

                            <p class="leading-relaxed text-sm"
                                :class="hover ? 'text-white/90' : 'text-gray-600'"
                                x-text="event.description">
                            </p>

                            <a href="#"
                                class="mt-6 inline-flex items-center gap-3 font-medium"
                                :class="hover ? 'text-white' : 'text-[#2F6F60]'">
                                Read more
                                <img src="/images/a.png" class="h-8" />
                            </a>
                        </div>
                    </div>
                </template>

                <!-- EMPTY STATE -->
                <div x-show="visibleEvents.length === 0"
                    class="w-full py-16 text-center text-gray-500">
                    No events available
                </div>
            </div>

            <!-- LOAD MORE -->
            <div class="flex justify-center mt-12"
                x-show="filteredEvents.length > visibleCount">
                <button
                    @click="loadMore()"
                    class="
btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C] cursor-pointer">
                    Load more<span class="flex items-center justify-center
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
    function eventFilter() {
        return {
            filters: {
                type: '',
                month: '',
                location: '',
            },

            visibleCount: 6,

            events: [{
                    id: 1,
                    title: 'Winter Festival at Nation Towers Mall',
                    date: 'December 15, 2025',
                    month: '12',
                    type: 'festival',
                    location: 'abu-dhabi',
                    locationLabel: 'Abu Dhabi',
                    image: '/images/event-1.png',
                    description: 'Join our annual winter celebration with live music, kids’ activities, artisan food stalls, and a spectacular tree-lighting, bringing together tenants and the broader community'
                },
                {
                    id: 2,
                    title: 'Grand Opening: Al Manara Residences',
                    date: 'January 08, 2026',
                    month: '01',
                    type: 'launch',
                    location: 'dubai',
                    locationLabel: 'Dubai',
                    image: '/images/event-1.png',
                    description: 'Join our annual winter celebration with live music, kids’ activities, artisan food stalls, and a spectacular tree-lighting, bringing together tenants and the broader community'
                },
                {
                    id: 3,
                    title: 'Sustainability Seminar: Greener UAE Living',
                    date: 'November 27, 2025',
                    month: '11',
                    type: 'seminar',
                    location: 'abu-dhabi',
                    locationLabel: 'Abu Dhabi',
                    image: '/images/event-1.png',
                    description: 'Join our annual winter celebration with live music, kids’ activities, artisan food stalls, and a spectacular tree-lighting, bringing together tenants and the broader community'
                },
                {
                    id: 4,
                    title: 'Community Meetup & Networking',
                    date: 'December 05, 2025',
                    month: '12',
                    type: 'festival',
                    location: 'dubai',
                    locationLabel: 'Dubai',
                    image: '/images/event-1.png',
                    description: 'Join our annual winter celebration with live music, kids’ activities, artisan food stalls, and a spectacular tree-lighting, bringing together tenants and the broader community'
                }, {
                    id: 5,
                    title: 'Community Meetup & Networking',
                    date: 'December 05, 2025',
                    month: '12',
                    type: 'festival',
                    location: 'dubai',
                    locationLabel: 'Dubai',
                    image: '/images/event-1.png',
                    description: 'Join our annual winter celebration with live music, kids’ activities, artisan food stalls, and a spectacular tree-lighting, bringing together tenants and the broader community'
                }, {
                    id: 6,
                    title: 'Community Meetup & Networking',
                    date: 'December 05, 2025',
                    month: '12',
                    type: 'festival',
                    location: 'dubai',
                    locationLabel: 'Dubai',
                    image: '/images/event-1.png',
                    description: 'Join our annual winter celebration with live music, kids’ activities, artisan food stalls, and a spectacular tree-lighting, bringing together tenants and the broader community'
                }, {
                    id: 7,
                    title: 'Community Meetup & Networking',
                    date: 'December 05, 2025',
                    month: '12',
                    type: 'festival',
                    location: 'dubai',
                    locationLabel: 'Dubai',
                    image: '/images/event-1.png',
                    description: 'Join our annual winter celebration with live music, kids’ activities, artisan food stalls, and a spectacular tree-lighting, bringing together tenants and the broader community'
                }, {
                    id: 8,
                    title: 'Community Meetup & Networking',
                    date: 'December 05, 2025',
                    month: '12',
                    type: 'festival',
                    location: 'dubai',
                    locationLabel: 'Dubai',
                    image: '/images/event-1.png',
                    description: 'Join our annual winter celebration with live music, kids’ activities, artisan food stalls, and a spectacular tree-lighting, bringing together tenants and the broader community'
                }, {
                    id: 9,
                    title: 'Community Meetup & Networking',
                    date: 'December 05, 2025',
                    month: '12',
                    type: 'festival',
                    location: 'dubai',
                    locationLabel: 'Dubai',
                    image: '/images/event-1.png',
                    description: 'Join our annual winter celebration with live music, kids’ activities, artisan food stalls, and a spectacular tree-lighting, bringing together tenants and the broader community'
                }
            ],

            get filteredEvents() {
                return this.events.filter(event =>
                    (!this.filters.type || event.type === this.filters.type) &&
                    (!this.filters.month || event.month === this.filters.month) &&
                    (!this.filters.location || event.location === this.filters.location)
                );
            },

            get visibleEvents() {
                return this.filteredEvents.slice(0, this.visibleCount);
            },

            loadMore() {
                this.visibleCount += 3;
            },

            resetFilters() {
                this.filters.type = '';
                this.filters.month = '';
                this.filters.location = '';
                this.visibleCount = 3;
            }
        }
    }
</script>





















<!--Footer Top -->
<section class="relative bg-[#072B27] overflow-hidden">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] pt-8 sm:pt-16 pb-6 sm:pb-25">

        <!-- TOP CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-16 items-start">

            <!-- LEFT HEADING -->
            <h2 class="re-split-heading text-white text-3xl lg:text-5xl xl:text-5xl font-medium leading-none w-[70%]">
                Stay<br /> Connected
            </h2>

            <!-- RIGHT CONTENT -->
            <div class="max-w-md lg:ml-auto">
                <p class="font-14-1 re-body text-white/80 mb-5 sm:mb-8 leading-relaxed">
                    Subscribe to our newsletter to receive updates on upcoming events and community initiatives.
                </p>

                <!-- CTA BUTTON -->
                <a href="#"
                    class="re-body btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C]">

                    <span>Subscribe Now</span>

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