<header
    x-data="{
        open: false,
        isTop: true
    }"
    x-init="
        isTop = window.scrollY === 0;
        window.addEventListener('scroll', () => {
            isTop = window.scrollY === 0;
        });
    "
    class="fixed top-0 left-0 w-full z-50 transition-all duration-300"
    :class="{
        'bg-transparent': isTop && !open,
        'bg-white shadow-md': !isTop || open
    }">

    <div class="container mx-auto px-4 sm:px-6 lg:px-[80px]">
        <div class="flex items-center justify-between h-20">

            <!-- LOGO -->
            <div class="flex items-center gap-3">
                <a href="{{ app()->getLocale() === 'ar' ? '/ar/' : '/' }}" class="flex items-center gap-2">
                    <img
                        :src="isTop && !open
        ? '/images/logo-white.svg'
        : '{{ getMediaUrl($settings->logo) }}'"
                        class="h-[66px] transition-all duration-300"
                        alt="Prime Space" /> </a>
            </div>

            <!-- DESKTOP NAV -->
            <nav
                class="hidden lg:flex items-center gap-12 font-medium relative transition-colors duration-300"
                :class="isTop ? 'text-white' : 'text-gray-800'">


                @php
                $prefix = app()->getLocale() === 'ar' ? '/ar' : '';
                @endphp
                <div class="relative group">
                    <a href="{{ $prefix }}/about-us/"
                        class="hover-underline-animation left inline-flex items-center gap-1 hover:text-primary"
                        :class="isTop ? 'hover:text-white/80' : 'hover:text-primary'">
                        {{ __('About') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>

                    <!-- Dropdown -->
                    <div
                        class="font-medium absolute top-[36px] left-0 mt-4 w-44
        bg-[#f8f6f2] text-gray-800 shadow-lg
        opacity-0 invisible
        translate-y-2
        group-hover:opacity-100 group-hover:visible
        group-hover:translate-y-0
        transition-all duration-300 z-50 p-3 rounded-md">

                        <a href="{{ $prefix }}/about-us/#who-we-are"
                            class="block text-sm px-4 py-3 hover:text-primary">
                            {{ __('Who We Are') }}
                        </a>

                        <a href="{{ $prefix }}/about-us/#vision-mission"
                            class="block px-4 py-3 text-sm hover:text-primary">
                            {{ __('Vision & Mission') }}
                        </a>

                        <a href="{{ $prefix }}/about-us/#strategy"
                            class="block px-4 py-3 text-sm hover:text-primary">
                            {{ __('Strategy & Pillars') }}
                        </a>

                        <a href="{{ $prefix }}/about-us/#sustainability"
                            class="block px-4 py-3 text-sm hover:text-primary">
                            {{ __('Sustainability') }}
                        </a>

                        <a href="{{ $prefix }}/about-us/#downloads"
                            class="block px-4 py-3 text-sm hover:text-primary">
                            {{ __('Corporate Downloads') }}
                        </a>
                    </div>
                </div>

                <!-- PORTFOLIO MEGA MENU -->
                <div class="relative group">
                    <a href="{{ $prefix }}/properties/"
                        class="hover-underline-animation left inline-flex items-center gap-1 hover:text-primary" :class="isTop ? 'hover:text-white/80' : 'hover:text-primary'">
                        {{ __('Properties') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>

                    <!-- Mega Menu -->
                    <!-- <div
                        class="absolute left-1/2 top-[36px] mt-4 w-[850px] -translate-x-1/2
           bg-[#f8f6f2] text-gray-800 shadow-lg
           opacity-0 invisible group-hover:opacity-100 group-hover:visible
           transition-all duration-300 z-50 translate-y-2  group-hover:translate-y-0 p-3 rounded-md">





                        <div class="grid grid-cols-4 gap-6 text-sm">

                            <div>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Al Bateen Gardens</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Nation Towers</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Luluat Al Raha</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Dhabi</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Tourist Club Complex B</a>
                            </div>

            
                            <div>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Al Falah</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Khalifa Park</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Cubes Park</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Salam Drive</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">United Square</a>
                            </div>

             
                            <div>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Al Aryam Tower</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Danah Tower</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Marasy</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Silver Wave Tower</a>
                            </div>

        
                            <div>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Al Bateen Terrace</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Khalidya Village</a>
                                <a href="/properties/project-details/" class="block px-4 py-2  hover:text-primary">Star Village</a>
                                <a href="/properties/project-details/" class="block px-4 py-2 hover:text-primary">Tourist Club Complex A</a>
                            </div>

                        </div>
                    </div> -->


                    @php
                    $properties = \App\Models\Property::whereHas('approval', function ($q) {
                    $q->where('status', 'approved');
                    })
                    ->orderBy('name_en')
                    ->get();

                    $columns = $properties->chunk(ceil($properties->count() / 4));
                    @endphp


                    <div
                        class="absolute left-1/2 top-[36px] mt-4 w-[850px] -translate-x-1/2
bg-[#f8f6f2] text-gray-800 shadow-lg
opacity-0 invisible group-hover:opacity-100 group-hover:visible
transition-all duration-300 z-50 translate-y-2 group-hover:translate-y-0 p-3 rounded-md">

                        <div class="grid grid-cols-4 gap-6 text-sm">

                            @foreach($columns as $column)
                            <div>
                                @foreach($column as $property)
                                <a href="{{ $property->url }}"
                                    class="block px-4 py-2 hover:text-primary">
                                    {{ $property->name }}
                                </a>
                                @endforeach
                            </div>
                            @endforeach

                        </div>

                    </div>
                </div>

                <!-- OTHER LINKS -->
                <a href="{{ $prefix }}/careers/"
                    class="hover-underline-animation hover:text-primary"
                    :class="isTop ? 'hover:text-white/80' : 'hover:text-primary'">
                    {{ __('Careers') }}
                </a>
                <!-- ABOUT DROPDOWN -->
                <div class="relative group">
                    <a href="{{ $prefix }}/contact-us/"
                        class="hover-underline-animation left inline-flex items-center gap-1 hover:text-primary"
                        :class="isTop ? 'hover:text-white/80' : 'hover:text-primary'">
                        {{ __('Contact Us') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>

                    <!-- Dropdown -->
                    <div
                        class="font-medium absolute top-[36px] left-0 mt-4 w-44
           bg-[#f8f6f2] text-gray-800 shadow-lg
           opacity-0 invisible
           translate-y-2
           group-hover:opacity-100 group-hover:visible
           group-hover:translate-y-0
           transition-all duration-300 z-50 p-3 rounded-md">

                        <a href="{{ $prefix }}/contact-us/#get-in-touch"
                            class="block px-4 py-3 text-sm hover:text-primary">
                            {{ __('Get in Touch') }}
                        </a>

                        <a href="{{ $prefix }}/contact-us/#faq"
                            class="block px-4 py-3 text-sm hover:text-primary">
                            {{ __("FAQ's") }}
                        </a>


                        <a href="{{ $prefix }}/whistleblowing/"
                            class="block px-4 py-3 text-sm hover:text-primary">
                            {{ __('Whistleblowing') }}
                        </a>

                    </div>
                </div>

            </nav>


            <!-- RIGHT ACTIONS -->
            <div class="flex items-center gap-4">

                <!-- SEARCH -->
                <!-- <button
                    class="w-10 h-10 rounded-full flex items-center justify-center transition cursor-pointer"
                    :class="isTop
        ? 'border border-white/40 text-white hover:bg-white/10'
        : 'border border-gray-300 text-gray-700 hover:bg-gray-100'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15
                            7.5 7.5 0 0 1 0 15z" />
                    </svg>
                </button> -->
                <div
                    x-data="{ openSearch:false }"
                    class="relative flex items-center">

                    <!-- <form
                        action="{{ route(app()->getLocale() === 'ar' ? 'ar.properties.search' : 'properties.search') }}"
                        method="GET"
                        class="flex items-center relative">

           
                        <div
                            class="flex items-center overflow-hidden transition-all duration-300 ease-in-out
        rounded-full border"
                            :class="[
            openSearch 
            ? 'w-[260px] px-3 border-gray-300 bg-white shadow-md' 
            : 'w-10 border-transparent'
        ]">

                     
                            <input
                                type="text"
                                name="search"
                                placeholder="Search Property..."
                                x-ref="searchInput"
                                x-show="openSearch"
                                x-transition
                                @click.outside="openSearch=false"
                                class="w-full bg-transparent outline-none text-sm text-black placeholder-gray-400">

       
                            <button
                                type="button"
                                @click="
                openSearch = !openSearch; 
                $nextTick(()=> $refs.searchInput.focus())
            "
                                class="min-w-[40px] h-10 flex items-center justify-center transition"
                                :class="isTop
            ? 'text-white'
            : 'text-gray-700'">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15
                    7.5 7.5 0 0 1 0 15z" />
                                </svg>

                            </button>

                        </div>

                    </form> -->


                    <form
                        action="{{ route(app()->getLocale() === 'ar' ? 'ar.properties.search' : 'properties.search') }}"
                        method="GET"
                        x-data="searchComponent()"
                        class="flex items-center relative">

                        <!-- SEARCH WRAPPER -->
                        <div
                            class="flex items-center overflow-hidden transition-all duration-300 ease-in-out rounded-full border"
                            :class="openSearch 
            ? 'w-[260px] px-3 border-gray-300 bg-white shadow-md' 
            : 'w-10 border-transparent'">

                            <!-- INPUT -->
                            <input
                                type="text"
                                name="search"
                                x-model="query"
                                placeholder="{{ __('Search Properties...') }}"
                                x-ref="searchInput"
                                x-show="openSearch"
                                x-transition
                                @input.debounce.400ms="fetchSuggestions"
                                @focus="fetchSuggestions"
                                @click.outside="openSearch=false; results=[]"
                                class="w-full bg-transparent outline-none text-sm text-black placeholder-gray-400">

                            <!-- ICON -->
                            <button
                                type="button"
                                @click="
                openSearch = !openSearch; 
                $nextTick(()=> $refs.searchInput.focus())
            "
                                class="min-w-[40px] h-10 flex items-center justify-center transition"
                                :class="isTop ? 'text-white' : 'text-gray-700'">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15
                    7.5 7.5 0 0 1 0 15z" />
                                </svg>

                            </button>
                        </div>


                        <div x-show="results.length > 0"
                            x-transition
                            class="absolute left-0 w-full max-w-[260px]
            bg-white shadow-xl rounded-xl overflow-hidden z-50 border border-gray-200" style="top:50px;">

                            <template x-for="item in results" :key="item.id">
                                <div
                                    @click="selectSuggestion(item)"
                                    class="px-4 py-3 hover:bg-gray-100 cursor-pointer">

                                    <p class="text-sm font-medium text-gray-800" x-text="item.title"></p>
                                    <p class="text-xs text-gray-500" x-text="item.meta"></p>
                                </div>
                            </template>

                        </div>

                    </form>

                </div>

                <!-- DESKTOP MENU BUTTON -->
                <a href="#"
                    class="hidden items-center gap-2 px-5 py-2 rounded-full
                    bg-gradient-to-r from-[#3C6E5C] to-[#A6A48C]
                    text-white font-medium hover:opacity-90 transition">
                    Menu
                    <span>
                        <img src="/images/menu-toggle.svg" />
                    </span>
                </a>

                <!-- MOBILE TOGGLE -->
                <button
                    @click="open = !open"
                    class="lg:hidden w-10 h-10 rounded-full flex items-center justify-center cursor-pointer">
                    <img src="/images/menu-toggle.svg" />
                </button>

                <!-- LANGUAGE (DESKTOP) -->
                <div class="relative group hidden lg:block">
                    <button
                        class="cursor-pointer flex items-center gap-2 text-sm font-medium px-3 py-2 rounded-full transition"
                        :class="isTop
        ? 'text-white hover:bg-white/10'
        : 'text-gray-800 hover:bg-gray-100'">
                        <img src="/images/flag.png" alt="English">
                        <span>EN</span>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div
                        class="top-[36px] absolute right-0 mt-4 w-36 bg-white shadow-lg
                        opacity-0 invisible group-hover:opacity-100 group-hover:visible
                        transition-all duration-200 z-50">
                        <a href="{{ \App\Support\Locale::switchUrl('/') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">English</a>
                        <a href="{{ \App\Support\Locale::switchUrl('ar') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">العربية</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- MOBILE OVERLAY -->
    <div
        x-show="open"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 bg-black/40 z-40 lg:hidden"
        @click="open = false">
    </div>

    <!-- MOBILE SIDEBAR -->
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transform transition ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transform transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed top-0 right-0 h-full w-[85%] max-w-sm bg-white z-50 lg:hidden overflow-y-auto">

        <!-- HEADER -->
        <div class="flex items-center justify-between px-6 h-20 border-b">
            <span class="font-semibold text-lg">Menu</span>
            <button @click="open = false" class="text-2xl leading-none">&times;</button>
        </div>

        <!-- MENU CONTENT -->
        <nav class="px-6 py-6 space-y-6">

            <!-- ABOUT (ACCORDION) -->
            <div x-data="{ openAbout: false }">
                <button
                    @click="openAbout = !openAbout"
                    class="w-full flex items-center justify-between text-left">
                    <span>About</span>
                    <svg class="w-4 h-4 transition-transform"
                        :class="{ 'rotate-180': openAbout }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="openAbout" x-collapse class="mt-3 space-y-3 text-sm">


                    <a href="/about-us/#who-we-are"
                        class="block hover:text-primary">
                        Who We Are
                    </a>
                    <a href="/about-us/#vision-mission"
                        class="block hover:text-primary">
                        Vision & Mission
                    </a>
                    <a href="/about-us/#strategy"
                        class="block hover:text-primary">
                        Strategy & Pillars
                    </a>
                    <a href="/about-us/#sustainability"
                        class="block hover:text-primary">
                        Sustainability
                    </a>
                    <a href="/about-us/#downloads"
                        class="block hover:text-primary">
                        Corporate Downloads
                    </a>
                </div>
            </div>

            <!-- PORTFOLIO (ACCORDION) -->
            <div x-data="{ openPortfolio: false }">
                <button
                    @click="openPortfolio = !openPortfolio"
                    class="w-full flex items-center justify-between text-left">
                    <span>Portfolio</span>
                    <svg class="w-4 h-4 transition-transform"
                        :class="{ 'rotate-180': openPortfolio }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="openPortfolio" x-collapse class="mt-3 space-y-2 text-sm">
                    <a href="#" class="block hover:text-primary">Al Bateen Gardens</a>
                    <a href="#" class="block hover:text-primary">Nation Towers</a>
                    <a href="#" class="block hover:text-primary">Luluat Al Raha</a>
                    <a href="#" class="block hover:text-primary">Dhabi</a>
                    <a href="#" class="block hover:text-primary">Tourist Club Complex B</a>
                    <a href="#" class="block hover:text-primary">Al Falah</a>
                    <a href="#" class="block hover:text-primary">Khalifa Park</a>
                    <a href="#" class="block hover:text-primary">Cubes Park</a>
                    <a href="#" class="block hover:text-primary">Salam Drive</a>
                    <a href="#" class="block hover:text-primary">United Square</a>
                    <a href="#" class="block hover:text-primary">Al Aryam Tower</a>
                    <a href="#" class="block hover:text-primary">Danah Tower</a>
                    <a href="#" class="block hover:text-primary">Marasy</a>
                    <a href="#" class="block hover:text-primary">Silver Wave Tower</a>
                    <a href="#" class="block hover:text-primary">Al Bateen Terrace</a>
                    <a href="#" class="block hover:text-primary">Khalidya Village</a>
                    <a href="#" class="block hover:text-primary">Star Village</a>
                    <a href="#" class="block hover:text-primary">Tourist Club Complex A</a>
                </div>
            </div>

            <!-- CAREERS -->
            <a href="#" class="block hover:text-primary">Careers</a>

            <!-- CONTACT (ACCORDION) -->
            <div x-data="{ openContact: false }">
                <button
                    @click="openContact = !openContact"
                    class="w-full flex items-center justify-between text-left">
                    <span>Contact Us</span>
                    <svg class="w-4 h-4 transition-transform"
                        :class="{ 'rotate-180': openContact }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="openContact" x-collapse class="mt-3 space-y-3 text-sm">
                    <a href="/whistleblowing/" class="block hover:text-primary">Whistleblowing</a>
                </div>
            </div>

            <!-- LANGUAGE -->
            <div class="pt-6 border-t space-y-3 text-sm">
                <a href="#" class="block">English</a>
                <a href="#" class="block">العربية</a>
            </div>

        </nav>
    </div>

</header>