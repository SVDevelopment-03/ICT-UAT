@extends('layouts.app')
@section('content')

<x-page-title
    title="{{ __('News') }}"
    background="{{ asset('images/news.png') }}">
    <a href="{{ url('/') }}">{{ __('News') }}</a>
    <span>></span>
    <span>{{ __('News') }}</span>
</x-page-title>





<section>

    <!-- Header + Filters -->
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] py-6 md:py-12 grid grid-cols-1 lg:grid-cols-2 gap-8 items-start justify-between">

        <!-- Left Content -->
        <div>
            <h2 class="re-split-heading text-[#062623] h3-font text-2xl md:text-3xl lg:text-[40px] font-medium leading-none mb-3">
                Explore company announcements, industry insights, project updates, and publications.
            </h2>
        </div>

        <!-- Filters -->
        <div class="flex flex-col gap-4 w-[70%] items-end lg:justify-self-end re-body">
            <div class="relative w-[90%]">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                    <!-- Search SVG -->
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19.0002 19.0002L14.6572 14.6572M14.6572 14.6572C15.4001 13.9143 15.9894 13.0324 16.3914 12.0618C16.7935 11.0911 17.0004 10.0508 17.0004 9.00021C17.0004 7.9496 16.7935 6.90929 16.3914 5.93866C15.9894 4.96803 15.4001 4.08609 14.6572 3.34321C13.9143 2.60032 13.0324 2.01103 12.0618 1.60898C11.0911 1.20693 10.0508 1 9.00021 1C7.9496 1 6.90929 1.20693 5.93866 1.60898C4.96803 2.01103 4.08609 2.60032 3.34321 3.34321C1.84288 4.84354 1 6.87842 1 9.00021C1 11.122 1.84288 13.1569 3.34321 14.6572C4.84354 16.1575 6.87842 17.0004 9.00021 17.0004C11.122 17.0004 13.1569 16.1575 14.6572 14.6572Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>

                </span>



                <select id="yearFilter"
                    class="w-full bg-white pl-12 pr-10 py-4 rounded-xl shadow-sm focus:outline-none appearance-none">

                    <option value="all">All Years</option>

                    @foreach($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach

                </select>
                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="black"></path>
                    </svg>

                </span>
            </div>

            <div class="relative w-[90%]">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                    <!-- Search SVG -->
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19.0002 19.0002L14.6572 14.6572M14.6572 14.6572C15.4001 13.9143 15.9894 13.0324 16.3914 12.0618C16.7935 11.0911 17.0004 10.0508 17.0004 9.00021C17.0004 7.9496 16.7935 6.90929 16.3914 5.93866C15.9894 4.96803 15.4001 4.08609 14.6572 3.34321C13.9143 2.60032 13.0324 2.01103 12.0618 1.60898C11.0911 1.20693 10.0508 1 9.00021 1C7.9496 1 6.90929 1.20693 5.93866 1.60898C4.96803 2.01103 4.08609 2.60032 3.34321 3.34321C1.84288 4.84354 1 6.87842 1 9.00021C1 11.122 1.84288 13.1569 3.34321 14.6572C4.84354 16.1575 6.87842 17.0004 9.00021 17.0004C11.122 17.0004 13.1569 16.1575 14.6572 14.6572Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>

                </span>
                <select id="categoryFilter"
                    class="w-full bg-white pl-12 pr-10 py-4 rounded-xl shadow-sm focus:outline-none appearance-none">

                    <option value="all">
                        {{ app()->getLocale() == 'ar' ? 'كل الفئات' : 'All Category' }}
                    </option>

                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">
                        {{ $cat->name[app()->getLocale()] ?? '' }}
                    </option>
                    @endforeach

                </select>
                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="black"></path>
                    </svg>

                </span>

            </div>
        </div>
    </div>

    <div id="newsGrid" class="container mx-auto px-3 sm:px-6 lg:px-[80px] grid grid-cols-1 md:grid-cols-2 gap-8">

        @foreach($news as $item)
        <div class="news-item relative rounded-2xl overflow-hidden"
            data-year="{{ $item->published_at?->format('Y') }}"
            data-category="{{ $item->category->id }}">

            <div class="re-image-wrap">
                <img src="{{ $item->featuredImage?->url ?? asset('images/placeholder.jpg') }}"
                    class="w-full h-[316px] sm:h-[520px] object-cover">
            </div>

            <div class="absolute bottom-3 left-3 right-3 sm:bottom-6 sm:left-6 sm:right-6
            bg-white rounded-xl p-3 sm:p-5 flex items-center justify-between shadow-md">

                <div>
                    <span class="text-xs text-gray-500">
                        {{ $item->published_at?->format('F d, Y') }}
                    </span>

                    <h3 class="text-base sm:text-2xl font-medium text-black mt-1 leading-tight w-[80%]">
                        {{ $item->title[app()->getLocale()] ?? '' }}
                    </h3>
                </div>

                @php
                $slug = is_array($item->slug)
                ? ($item->slug[app()->getLocale()] ?? $item->slug['en'] ?? '')
                : $item->slug;
                @endphp

                <a href="{{ app()->getLocale() == 'ar' 
        ? url('/ar/news/'.$slug) 
        : url('/news/'.$slug) }}"
                    class="flex items-center justify-center shrink-0 w-[35px] h-[35px]">
                    <img src="/images/a.png" />
                </a>
            </div>
        </div>
        @endforeach

    </div>
    <!-- Load More -->
    <div class="flex items-center justify-center mt-14 pb-20">
        <button id="loadMore"
            class="btn-v1 group inline-flex items-center gap-4 px-7 py-2 rounded-full bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)] text-white font-regular text-base transition-all duration-300 ease-out hover:from-[#062623] hover:to-[#7F8F7C] cursor-pointer">
            <span> Load more</span>

            <span class="flex items-center justify-center w-9 h-9 rounded-full bg-white text-[#0E3B34] transition-transform duration-300 ease-out group-hover:translate-x-1"> <svg width="13" height="20" viewBox="0 0 13 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.6351 9.78278L6.61327 19.5641L1.24963e-05 19.5641L1.53881 16.666L2.59869 14.673L5.19364 9.77829L2.59869 4.89176L1.33514e-05 -5.52299e-07L6.61327 -2.63224e-07L12.6351 9.78278Z" fill="url(#paint0_linear_5026_1319)"></path>
                    <defs>
                        <linearGradient id="paint0_linear_5026_1319" x1="6.31757" y1="-2.76149e-07" x2="6.31757" y2="19.5641" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#062623"></stop>
                            <stop offset="1" stop-color="#BCA78A"></stop>
                        </linearGradient>
                    </defs>
                </svg> </span>
        </button>
    </div>

</section>





<script>
    document.addEventListener('DOMContentLoaded', function() {

        const yearFilter = document.getElementById('yearFilter');
        const categoryFilter = document.getElementById('categoryFilter');
        const loadMoreBtn = document.getElementById('loadMore');
        const newsGrid = document.getElementById('newsGrid');

        let visibleCount = 2;

        function getNewsItems() {
            return document.querySelectorAll('.news-item');
        }

        function filterNews() {
            const year = yearFilter.value;
            const category = categoryFilter.value;

            const allItems = Array.from(getNewsItems());

            const filtered = allItems.filter(item => {
                const itemYear = item.dataset.year;
                const itemCategory = item.dataset.category;

                return (year === 'all' || itemYear === year) &&
                    (category === 'all' || itemCategory === category);
            });

            allItems.forEach(item => item.style.display = 'none');

            // remove old message
            const oldMsg = document.getElementById('noResultsMsg');
            if (oldMsg) oldMsg.remove();

            if (filtered.length === 0) {
                const msg = document.createElement('p');
                msg.id = 'noResultsMsg';
                msg.className = 'text-center col-span-2 text-gray-500 text-lg mt-10';

                msg.innerText = "{{ app()->getLocale() == 'ar' ? 'لا توجد أخبار' : 'No news found' }}";

                newsGrid.appendChild(msg);
                loadMoreBtn.style.display = 'none';
                return;
            }

            filtered.slice(0, visibleCount).forEach(item => {
                item.style.display = 'block';
            });

            loadMoreBtn.style.display =
                filtered.length > visibleCount ? 'flex' : 'none';
        }

        yearFilter.addEventListener('change', () => {
            visibleCount = 2;
            filterNews();
        });

        categoryFilter.addEventListener('change', () => {
            visibleCount = 2;
            filterNews();
        });

        loadMoreBtn.addEventListener('click', () => {
            visibleCount += 2;
            filterNews();
        });

        filterNews();
    });
</script>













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