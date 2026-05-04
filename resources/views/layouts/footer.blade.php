@php
$prefix = app()->getLocale() === 'ar' ? '/ar' : '';
@endphp

<footer class="bg-[#FFF9F1] hidden sm:block">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] py-10 sm:py-10">

        <!-- GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr] gap-8">

            <!-- BRAND / ABOUT (40%) -->
            <div class=" space-y-6">

                <!-- LOGO -->
                <a href="{{ $prefix }}/" class="flex items-center gap-2">
                    <img src="{{ getMediaUrl($settings->logo) }}" alt="Prime Space" class="h-14">
                </a>

                <!-- DESCRIPTION -->
                <p class="text-gray-600 leading-relaxed max-w-md">
                    {{ app()->getLocale() == 'ar' 
    ? $settings->footer_about_ar 
    : $settings->footer_about_en }}
                </p>


            </div>


            <!-- QUICK LINKS (20%) -->
            <div>
                <h4 class="text-xl font-medium text-black mb-6"> {{ __('Quick links') }}</h4>
                <ul class="space-y-3 text-gray-600">
                    <li><a href="{{ $prefix }}/about-us/" class="hover-underline-animation left hover:text-[#0C2F28]">{{ __('About') }}</a></li>
                    <li><a href="{{ $prefix }}/properties/" class="hover-underline-animation left hover:text-[#0C2F28]"> {{ __('Properties') }}</a></li>
                    <li><a href="{{ $prefix }}/careers/" class="hover-underline-animation left hover:text-[#0C2F28]">{{ __('Careers') }}</a></li>
                    <li><a href="{{ $prefix }}/news/" class="hover-underline-animation left hover:text-[#0C2F28]"> {{ __('News') }}</a></li>
                    <li><a href="{{ $prefix }}/events/" class="hover-underline-animation left hover:text-[#0C2F28]"> {{ __('Events') }}</a></li>
                    <li><a href="{{ $prefix }}/contact-us/" class="hover-underline-animation left hover:text-[#0C2F28]">{{ __('Contact Us') }}</a></li>
                </ul>
            </div>

            <!-- SOCIAL (20%) -->
            <div>
                <h4 class="text-xl font-medium text-black mb-6">{{ __('Social') }}</h4>
                @php
                function socialNameAr($name) {
                return match(strtolower($name)) {
                'facebook' => 'فيسبوك',
                'instagram' => 'إنستغرام',
                'twitter' => 'تويتر',
                'youtube' => 'يوتيوب',
                'linkedin' => 'لينكد إن',
                default => $name,
                };
                }
                @endphp

                <ul class="space-y-3 text-gray-600">

                    @foreach($settings->social_links ?? [] as $social)

                    <li>
                        <a
                            target="_blank"
                            href="{{ $social['url'] }}"
                            class="hover-underline-animation left hover:text-[#0C2F28]">
                            {{ app()->getLocale() == 'ar' 
                ? socialNameAr($social['name']) 
                : $social['name'] }}
                        </a>
                    </li>

                    @endforeach

                </ul>
            </div>

            <!-- CONTACT (20%) -->
            <div class="w-[320px]">
                <h4 class="text-xl font-medium text-black mb-6">{{ __('Contact') }}</h4>
                <ul class="space-y-3 text-gray-600">
                    <li><a href=" tel:{!! $settings->phone !!}"> {!! $settings->phone !!}</a></li>
                    <li><a href="mailto:{!! $settings->email !!}"> {!! $settings->email !!}</a></li>
                    <li class="leading-relaxed">
                        {{ app()->getLocale() == 'ar' 
    ? $settings->contact_address_ar 
    : $settings->contact_address_en }}
                    </li>
                </ul>



                <!-- NEWSLETTER -->
                <div class="pt-2">

                    <livewire:subscribe-form />

                </div>
            </div>

        </div>

        <!-- FOOTER BOTTOM -->
        <div class="mt-10 border-t pt-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">

                <!-- LEFT -->
                <div class="text-base text-gray-500 text-center md:text-left">
                    © {{ now()->year }} {{ app()->getLocale() == 'ar' 
    ? $settings->copyright_ar 
    : $settings->copyright_en }}
                </div>

                <!-- RIGHT -->
                <ul class="flex flex-col sm:flex-row gap-4 sm:gap-8 text-gray-600 text-base text-center">
                    <li>
                        <a href="{{ $prefix }}/privacy-policy/" class="hover-underline-animation left hover:text-[#0C2F28]">
                            {{ __('Privacy Policy') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ $prefix }}/terms-and-conditions/" class="hover-underline-animation left hover:text-[#0C2F28]">
                            {{ __('Terms & Conditions') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ $prefix }}/disclaimer/" class="hover-underline-animation left hover:text-[#0C2F28]">
                            {{ __('Disclaimer') }}
                        </a>
                    </li>
                </ul>

            </div>
        </div>


    </div>
</footer>



<footer class="bg-[#FFF9F1] block sm:hidden">
    <div class="container mx-auto px-3 sm:px-6 py-10 sm:py-10">
        <!-- BRAND / ABOUT (40%) -->
        <div class="space-y-6">
            <a href="/" class="flex items-center gap-2">
                <img src="{{ getMediaUrl($settings->logo) }}" alt="Prime Space" class="h-14">
            </a>

            <p class="text-gray-600 leading-relaxed max-w-md mb-4 font-14-1">
                {{ app()->getLocale() == 'ar' 
    ? $settings->footer_about_ar 
    : $settings->footer_about_en }}
            </p>


        </div>
        <!-- GRID -->
        <div class="grid grid-cols-3 md:grid-cols-2 gap-4 mb-5">



            <!-- QUICK LINKS (20%) -->
            <div>
                <h4 class="text-lg font-medium text-black mb-3 sm:mb-6"> {{ __('Quick links') }}</h4>
                <ul class="space-y-1 sm:space-y-2 text-gray-600 footer-link">
                    <li><a href="/about-us/" class="hover-underline-animation left hover:text-[#0C2F28]">About us</a></li>
                    <li><a href="/properties/" class="hover-underline-animation left hover:text-[#0C2F28]">Properties</a></li>
                    <li><a href="/careers/" class="hover-underline-animation left hover:text-[#0C2F28]">Careers</a></li>
                    <li><a href="/news/" class="hover-underline-animation left hover:text-[#0C2F28]">News</a></li>
                    <li><a href="/events/" class="hover-underline-animation left hover:text-[#0C2F28]">Events</a></li>
                    <li><a href="/contact-us/" class="hover-underline-animation left hover:text-[#0C2F28]">Contact us</a></li>
                </ul>
            </div>

            <!-- SOCIAL (20%) -->
            <div>
                <h4 class="text-lg font-medium text-black mb-3 sm:mb-6"> {{ __('Social') }} </h4>
                @php
                function socialNameArm($name1) {
                return match(strtolower($name1)) {
                'facebook' => 'فيسبوك',
                'instagram' => 'إنستغرام',
                'twitter' => 'تويتر',
                'youtube' => 'يوتيوب',
                'linkedin' => 'لينكد إن',
                default => $name,
                };
                }
                @endphp

                <ul class="space-y-3 text-gray-600">

                    @foreach($settings->social_links ?? [] as $social)

                    <li>
                        <a
                            target="_blank"
                            href="{{ $social['url'] }}"
                            class="hover-underline-animation left hover:text-[#0C2F28]">
                            {{ app()->getLocale() == 'ar' 
                ? socialNameArm($social['name']) 
                : $social['name'] }}
                        </a>
                    </li>

                    @endforeach

                </ul>
            </div>

            <!-- CONTACT (20%) -->
            <div>
                <ul class="space-y-1 sm:space-y-2 text-gray-600 text-base pt-6 footer-link">
                    <li><a href="/privacy-policy" class="hover-underline-animation left hover:text-[#0C2F28]">Privacy Policy</a></li>
                    <li><a href="/terms-and-conditions" class="hover-underline-animation left hover:text-[#0C2F28]">Terms & Conditions</a></li>
                    <li><a href="/disclaimer" class="hover-underline-animation left hover:text-[#0C2F28]">Disclaimer</a></li>
                </ul>


            </div>


        </div>

        <div>
            <h4 class="text-lg font-medium text-black mt-3 mb-3 sm:mb-6">{{ __('Contact') }}</h4>
            <ul class="space-y-1 sm:space-y-2 text-gray-600 footer-link">
                <li><a href=" tel:{!! $settings->phone !!}"> {!! $settings->phone !!}</a></li>
                <li><a href="mailto:{!! $settings->email !!}"> {!! $settings->email !!}</a></li>
                <li class="leading-relaxed">
                    {{ app()->getLocale() == 'ar' 
    ? $settings->contact_address_ar 
    : $settings->contact_address_en }}
                </li>
            </ul>


            <div class="pt-2">

                <livewire:subscribe-form />

            </div>
        </div>
        <!-- BOTTOM -->
        <div class="mt-5 pt-5 text-sm text-gray-500" style="border-top:1px solid #ACACAC;font-size:12px;">
            © {{ now()->year }} {{ app()->getLocale() == 'ar' 
    ? $settings->copyright_ar 
    : $settings->copyright_en }}
        </div>

    </div>
</footer>