@extends('layouts.app')
@section('content')

<x-page-title
    title="{{ __('Careers') }}"
    background="{{ asset('images/careers.png') }}">
    <a href="{{ url('/') }}">{{ __('Home') }}</a>
    <span>></span>
    <span>{{ __('Careers') }}</span>
</x-page-title>




<section class="bg-white text-center">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] py-6 md:py-12">

        <h2 class="re-split-heading text-[#062623] h3-font text-xl md:text-3xl lg:text-5xl font-medium leading-none mb-3">
            Open Positions
        </h2>

        <p class="re-body font-14 text-[#000000CC] mb-0 sm:mb-10">
            Find your next opportunity and join our growing team.</p>
    </div>
</section>




<section class="bg-white text-center re-body md:pb-14">

    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <!-- ✅ INIT ALPINE -->
        <div x-data="careerFilter(
    {{ Js::from($careers) }},
    {{ Js::from($departments) }},
    {{ Js::from($locations) }},
    {{ Js::from($types) }}
)">

            <!-- ================= FILTERS ================= -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-10">

                <!-- Department -->
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <!-- Building SVG -->
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_424_657)">
                                <path d="M20.6667 5.33331H14.6667V22H22.0001V6.66665C22.0001 6.31302 21.8596 5.97389 21.6096 5.72384C21.3595 5.47379 21.0204 5.33331 20.6667 5.33331ZM17.3334 16.6666H16.0001V15.3333H17.3334V16.6666ZM17.3334 13.3333H16.0001V12H17.3334V13.3333ZM17.3334 9.99998H16.0001V8.66665H17.3334V9.99998ZM20.0001 16.6666H18.6667V15.3333H20.0001V16.6666ZM20.0001 13.3333H18.6667V12H20.0001V13.3333ZM20.0001 9.99998H18.6667V8.66665H20.0001V9.99998Z" fill="black"></path>
                                <path d="M11.9201 2H4.08008C3.70524 2 3.34576 2.1489 3.0807 2.41396C2.81565 2.67901 2.66675 3.03849 2.66675 3.41333V22H6.00008V20H10.0001V22H13.3334V3.41333C13.3334 3.03849 13.1845 2.67901 12.9195 2.41396C12.6544 2.1489 12.2949 2 11.9201 2ZM6.00008 16.6667H4.66675V15.3333H6.00008V16.6667ZM6.00008 13.3333H4.66675V12H6.00008V13.3333ZM6.00008 10H4.66675V8.66667H6.00008V10ZM6.00008 6.66667H4.66675V5.33333H6.00008V6.66667ZM8.66675 16.6667H7.33342V15.3333H8.66675V16.6667ZM8.66675 13.3333H7.33342V12H8.66675V13.3333ZM8.66675 10H7.33342V8.66667H8.66675V10ZM8.66675 6.66667H7.33342V5.33333H8.66675V6.66667ZM11.3334 16.6667H10.0001V15.3333H11.3334V16.6667ZM11.3334 13.3333H10.0001V12H11.3334V13.3333ZM11.3334 10H10.0001V8.66667H11.3334V10ZM11.3334 6.66667H10.0001V5.33333H11.3334V6.66667Z" fill="black"></path>
                            </g>
                            <defs>
                                <clipPath id="clip0_424_657">
                                    <rect width="24" height="24" fill="white"></rect>
                                </clipPath>
                            </defs>
                        </svg>

                    </span>
                    <select x-model="filters.department"
                        class="w-full bg-white pl-12 pr-10 py-4 rounded-xl shadow-sm focus:outline-none appearance-none">

                        <option value="">{{ __('Departments') }}</option>

                        <template x-for="dept in departments" :key="dept">
                            <option :value="dept" x-text="dept"></option>
                        </template>
                    </select>
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                        <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="black"></path>
                        </svg>

                    </span>
                </div>

                <!-- Location -->
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <!-- Location SVG -->
                        <svg width="16" height="21" viewBox="0 0 16 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.262 20.134C7.262 20.134 0 14.018 0 8C0 5.87827 0.842855 3.84344 2.34315 2.34315C3.84344 0.842855 5.87827 0 8 0C10.1217 0 12.1566 0.842855 13.6569 2.34315C15.1571 3.84344 16 5.87827 16 8C16 14.018 8.738 20.134 8.738 20.134C8.334 20.506 7.669 20.502 7.262 20.134ZM8 11.5C8.45963 11.5 8.91475 11.4095 9.33939 11.2336C9.76403 11.0577 10.1499 10.7999 10.4749 10.4749C10.7999 10.1499 11.0577 9.76403 11.2336 9.33939C11.4095 8.91475 11.5 8.45963 11.5 8C11.5 7.54037 11.4095 7.08525 11.2336 6.66061C11.0577 6.23597 10.7999 5.85013 10.4749 5.52513C10.1499 5.20012 9.76403 4.94231 9.33939 4.76642C8.91475 4.59053 8.45963 4.5 8 4.5C7.07174 4.5 6.1815 4.86875 5.52513 5.52513C4.86875 6.1815 4.5 7.07174 4.5 8C4.5 8.92826 4.86875 9.8185 5.52513 10.4749C6.1815 11.1313 7.07174 11.5 8 11.5Z" fill="black"></path>
                        </svg>

                    </span>
                    <select x-model="filters.location"
                        class="w-full bg-white pl-12 pr-10 py-4 rounded-xl shadow-sm focus:outline-none appearance-none">

                        <option value="">{{ __('Location') }}</option>

                        <template x-for="loc in locations" :key="loc">
                            <option :value="loc" x-text="loc"></option>
                        </template>
                    </select>
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                        <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="black"></path>
                        </svg>

                    </span>
                </div>

                <!-- Type -->
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <!-- Filter SVG -->
                        <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.052 0H1.05198C-0.0480177 0 -0.348018 0.6 0.451982 1.4L4.65198 5.6C5.45198 6.4 6.05198 7.9 6.05198 9V14L10.052 12V8.5C10.052 7.7 10.652 6.4 11.452 5.6L15.652 1.4C16.452 0.6 16.152 0 15.052 0Z" fill="black"></path>
                        </svg>

                    </span>
                    <select x-model="filters.type"
                        class="w-full bg-white pl-12 pr-10 py-4 rounded-xl shadow-sm focus:outline-none appearance-none">

                        <option value="">{{ __('Employment Types') }}</option>

                        <template x-for="t in types" :key="t">
                            <option :value="t" x-text="t"></option>
                        </template>
                    </select> <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                        <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="black"></path>
                        </svg>

                    </span>
                </div>

            </div>

            <!-- ================= RESULT COUNT ================= -->
            <div class="flex justify-between items-center mb-6">
                <p class="text-sm text-gray-600">
                    Showing
                    <span class="font-semibold" x-text="visibleCareers.length"></span>
                    of
                    <span class="font-semibold" x-text="filteredCareers.length"></span>
                    jobs
                </p>

                <button
                    x-show="filters.department || filters.location || filters.type"
                    @click="resetFilters()"
                    class="text-sm underline text-[#2F6F60]">
                    Reset
                </button>
            </div>

            <!-- ================= JOB LIST ================= -->
            <template x-for="job in visibleCareers" :key="job.id">
                <div
                    class="group flex flex-col md:flex-row md:items-center justify-between
        bg-[#FAFAFA] rounded-xl px-6 py-5 transition-all duration-300 mb-4">

                    <!-- LEFT SECTION -->
                    <div class="flex flex-col gap-2">

                        <!-- Badge -->
                        <span
                            class="inline-block w-fit rounded-full bg-gray-100
                px-3 py-1 text-xs font-medium text-gray-600"
                            x-text="job.experience">
                        </span>

                        <!-- Title -->
                        <h2 class="text-xl font-medium text-gray-900"
                            x-text="job.title">
                        </h2>

                        <!-- Department -->
                        <div class="flex items-center gap-2 text-gray-500 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 6v-.75A2.25 2.25 0 0014.25 3h-4.5A2.25 2.25 0 007.5 5.25V6m-3 0h15a1.5 1.5 0 011.5 1.5v9A1.5 1.5 0 0119.5 18h-15A1.5 1.5 0 013 16.5v-9A1.5 1.5 0 014.5 6z" />
                            </svg>

                            <span x-text="job.department"></span>
                        </div>
                    </div>

                    <!-- CENTER SECTION -->
                    <div class="mt-4 md:mt-0 flex flex-col gap-3">

                        <div class="text-[#000000CC] text-base max-w-md 
    {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}"
                            x-html="job.description">
                        </div>

                        <div class="flex items-center gap-2 text-gray-500 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z" />
                            </svg>

                            <span x-text="job.location"></span>
                        </div>

                    </div>

                    <!-- RIGHT SECTION -->
                    <div class="mt-4 md:mt-0 flex justify-center md:justify-end">

                        <!-- ✅ CLEAN LINK (NO :href ISSUE) -->
                        <a :href="job.url"
                            class="btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C] cursor-pointer">

                            <span>{{ __('View Details') }}</span>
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
            </template>
            <!-- EMPTY -->
            <div x-show="visibleCareers.length === 0"
                class="py-10 text-gray-500">
                No jobs found
            </div>

            <!-- LOAD MORE -->
            <div class="flex justify-center mt-10"
                x-show="filteredCareers.length > visibleCount">

                <button @click="loadMore()"
                    class="btn-v1 px-7 py-2 rounded-full text-white bg-gradient-to-r from-[#347366] to-[#BCA78A]">
                    Load More
                </button>

            </div>

        </div>
    </div>
</section>


<script>
    function careerFilter(careers = [], departments = [], locations = [], types = []) {
        return {
            careers,
            departments,
            locations,
            types,

            filters: {
                department: '',
                location: '',
                type: '',
            },

            visibleCount: 6,

            get filteredCareers() {
                return this.careers.filter(job =>
                    (!this.filters.department || job.department === this.filters.department) &&
                    (!this.filters.location || job.location === this.filters.location) &&
                    (!this.filters.type || job.type === this.filters.type)
                );
            },

            get visibleCareers() {
                return this.filteredCareers.slice(0, this.visibleCount);
            },

            loadMore() {
                this.visibleCount += 3;
            },

            resetFilters() {
                this.filters.department = '';
                this.filters.location = '';
                this.filters.type = '';
                this.visibleCount = 6;
            }
        }
    }
</script>














<section class="bg-[#3A7266] relative overflow-hidden career-tab py-15">

    <div class="container mx-auto px-6 lg:px-20 grid grid-cols-1 lg:grid-cols-1 gap-12 items-center">

        <!-- LEFT CONTENT -->
        <div class="text-white max-w-xl">
            <h2 class="re-split-heading text-3xl md:text-4xl lg:text-[42px] font-medium leading-none mb-15">
                Experience modern living in Abu Dhabi's most sought-after developments
            </h2>

            <p class="text-white text-base leading-relaxed mb-4 re-body">
                Our workplace culture is built on collaboration, respect, and continuous learning.
                We celebrate diversity, encourage innovation, and support work-life balance.
            </p>

            <p class="text-white text-base leading-relaxed mb-8 re-body">
                From team-building activities to professional development programs, we invest
                in creating an environment where our people can thrive both personally and professionally.
            </p>

        </div>

    </div>
















    <!-- <div class="relative overflow-hidden w-full">

  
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

    </div> -->
</section>




<section class="py-16">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <!-- Header -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start mb-16">
            <div>
                <div class="flex items-center gap-4 text-base text-[#838f8a] mb-4 re-body">
                    <img src="/images/build-icon.png" alt="Who we are">
                    <span>Who We Are</span>
                </div>

                <h2 class="re-split-heading text-3xl lg:text-5xl font-medium text-[#062623] leading-none mb-7 sm:mb-10">
                    Why Work With Us
                </h2>

                <p class="re-body font-14 text-[#000000CC] sm:w-[70%] mb-0 sm:mb-10">
                    As ICT's dedicated real estate platform in the UAE, we transform market opportunities into thriving communities and high-performing assets. Our approach merges investment discipline with human-centered design—delivering properties that work harder for investors, residents, and tenants alike </p>
            </div>

            <!-- Image -->
            <div class="rounded-xl overflow-hidden">
                <img
                    src="/images/work.png"
                    alt="Why Work With Us"
                    class="w-full h-full object-cover re-image-wipe re-wipe-left" />
            </div>
        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 re-body">

            <div class="group rounded-xl p-4 sm:p-8 bg-[#FFF9EF] transition-colors duration-300 hover:bg-gradient-to-br hover:from-[#2F6F64] hover:to-[#A9B38E]
">
                <span class="text-[30px] sm:text-[35px] font-semibold text-black transition-colors duration-300 group-hover:text-white/80">
                    01
                </span>


                <h3 class="mt-8 text-xl font-medium text-black transition-colors duration-300 group-hover:text-white">
                    Collaborative Culture</h3>

                <p class="mt-2 text-base text-black transition-colors duration-300 group-hover:text-white/90">
                    Work in an inclusive environment that values diverse perspectives and teamwork.</p>
            </div>


            <div class="group rounded-xl p-4 sm:p-8 bg-[#FFF9EF] transition-colors duration-300 hover:bg-gradient-to-br hover:from-[#2F6F64] hover:to-[#A9B38E]
">
                <span class="text-[30px] sm:text-[35px] font-semibold text-black transition-colors duration-300 group-hover:text-white/80">
                    02
                </span>


                <h3 class="mt-8 text-xl font-medium text-black transition-colors duration-300 group-hover:text-white">
                    Learning & Growth</h3>

                <p class="mt-2 text-base text-black transition-colors duration-300 group-hover:text-white/90">
                    Access training programs and career development opportunities tailored to your goals.
                </p>
            </div>

            <div class="group rounded-xl p-4 sm:p-8 bg-[#FFF9EF] transition-colors duration-300 hover:bg-gradient-to-br hover:from-[#2F6F64] hover:to-[#A9B38E]
">
                <span class="text-[30px] sm:text-[35px] font-semibold text-black transition-colors duration-300 group-hover:text-white/80">
                    03
                </span>


                <h3 class="mt-8 text-xl font-medium text-black transition-colors duration-300 group-hover:text-white">
                    Diverse Projects
                </h3>

                <p class="mt-2 text-base text-black transition-colors duration-300 group-hover:text-white/90">
                    Gain exposure to various property types and cutting-edge management practices.
                </p>
            </div>

            <div class="group rounded-xl p-4 sm:p-8 bg-[#FFF9EF] transition-colors duration-300 hover:bg-gradient-to-br hover:from-[#2F6F64] hover:to-[#A9B38E]
">
                <span class="text-[30px] sm:text-[35px] font-semibold text-black transition-colors duration-300 group-hover:text-white/80">
                    04
                </span>


                <h3 class="mt-8 text-xl font-medium text-black transition-colors duration-300 group-hover:text-white">
                    Competitive Benefits
                </h3>

                <p class="mt-2 text-base text-black transition-colors duration-300 group-hover:text-white/90">
                    Enjoy comprehensive compensation packages and employee benefits.
                </p>
            </div>

            <div class="group rounded-xl p-4 sm:p-8 bg-[#FFF9EF] transition-colors duration-300 hover:bg-gradient-to-br hover:from-[#2F6F64] hover:to-[#A9B38E]
">
                <span class="text-[30px] sm:text-[35px] font-semibold text-black transition-colors duration-300 group-hover:text-white/80">
                    05
                </span>


                <h3 class="mt-8 text-xl font-medium text-black transition-colors duration-300 group-hover:text-white">
                    Purpose-Driven Work
                </h3>

                <p class="mt-2 text-base text-black transition-colors duration-300 group-hover:text-white/90">
                    Make a meaningful impact on communities and contribute to sustainable development. </p>
            </div>
            <div class="group rounded-xl p-4 sm:p-8 bg-[#FFF9EF] transition-colors duration-300 hover:bg-gradient-to-br hover:from-[#2F6F64] hover:to-[#A9B38E]
">
                <span class="text-[30px] sm:text-[35px] font-semibold text-black transition-colors duration-300 group-hover:text-white/80">
                    06
                </span>


                <h3 class="mt-8 text-xl font-medium text-black transition-colors duration-300 group-hover:text-white">
                    Regional Presence
                </h3>

                <p class="mt-2 text-base text-black transition-colors duration-300 group-hover:text-white/90">
                    Work across key markets in the UAE with opportunities for mobility. </p>
            </div>
        </div>
    </div>
</section>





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


@endsection