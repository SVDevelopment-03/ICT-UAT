@extends('layouts.app')
@section('content')

<x-page-title
    title="Contact us "
    background="{{ asset('images/contact-us.png') }}">
    <a href="{{ url('/') }}">Home</a>
    <span>></span>
    <span>Contact us </span>
</x-page-title>


<section class="py-12" id="get-in-touch">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- LEFT : FORM -->
        <div class="bg-[#FFF9EF] rounded-xl p-3 lg:p-5">
            <h2 class="text-3xl font-medium mb-5 w-[60%] re-split-heading">
                Get in Touch with Prime Space Properties
            </h2>


            <livewire:contact-form />





        </div>

        <div class="relative py-5 bg-gray-100 re-body">
            <!-- Background image (optional) -->
            <div class="absolute inset-0">
                <img
                    src="/images/contact.png"
                    class="w-full h-full object-cover rounded-xl"
                    alt="" />

            </div>

            <!-- Content -->
            <div class="relative max-w-6xl mx-auto px-3">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                    <!-- Card -->
                    <div class="rounded-xl bg-[rgba(188,168,138,0.6)] backdrop-blur-[10px] p-4 text-white">
                        <div class="mb-15 text-2xl"><img src="/images/icons/map.png" /></div>
                        <h3 class="text-lg font-medium mb-2"> {{ __('Address') }}</h3>
                        <p class="text-base leading-relaxed">
                            {{ app()->getLocale() == 'ar' 
    ? $settings->contact_address_ar 
    : $settings->contact_address_en }}
                        </p>
                    </div>

                    <!-- Card -->
                    <div class="rounded-xl bg-[rgba(188,168,138,0.6)] backdrop-blur-[10px] p-4 text-white">
                        <div class="mb-15 text-2xl"><img src="/images/icons/email.png" /></div>
                        <h3 class="text-lg font-medium mb-2">{{ __('Email') }}</h3>
                        <p class="text-base"><a href="mailto:{!! $settings->email !!}"> {!! $settings->email !!}</a></p>
                    </div>

                    <!-- Card -->
                    <div class="rounded-xl bg-[rgba(188,168,138,0.6)] backdrop-blur-[10px] p-4 text-white">
                        <div class="mb-15 text-2xl"><img src="/images/icons/phone.png" /></div>
                        <h3 class="text-lg font-medium mb-2">{{ __('Phone') }}</h3>
                        <p class="text-base"><a href=" tel:{!! $settings->phone !!}"> {!! $settings->phone !!}</a></p>
                    </div>

                    <!-- Card -->
                    <div class="rounded-xl bg-[rgba(188,168,138,0.6)] backdrop-blur-[10px] p-4 text-white">
                        <div class=" mb-15 text-2xl"><img src="/images/icons/time.png" /></div>
                        <h3 class="text-lg font-medium mb-2">{{ __('Hours') }}</h3>
                        <p class="text-base">


                            {!! $settings->working_hours !!}
                        </p>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>


<section class="py-12 faq-top" id="faq">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-start">

            <!-- LEFT CONTENT -->
            <div>
                <h2 class="re-body text-3xl sm:text-4xl lg:text-5xl font-medium text-[#062623] mb-5 sm:mb-7">
                    Frequently Asked <br /> Questions
                </h2>
                <p class="re-body text-base leading-relaxed max-w-md">
                    Everything you need to know about our properties, investment options, and services at Prime Space Properties.
                </p>
            </div>

            <!-- RIGHT FAQ -->
            <div class="space-y-5 re-body">

                <!-- FAQ ITEM -->
                <div class="faq-item rounded-2xl bg-[#B8A589] overflow-hidden">
                    <button class="faq-btn w-full flex items-center justify-between px-6 py-5 cursor-pointer">
                        <span class="text-white text-base md:text-lg font-medium text-left">
                            What types of properties does Prime Space Properties offer?
                        </span>
                        <span class="faq-icon flex h-9 w-9 items-center justify-center rounded-full bg-white text-black transition-transform duration-300">
                            <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="#062623" />
                            </svg>

                        </span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <p class="px-6 pb-6 text-white/90 text-base leading-relaxed">
                            We offer residential, commercial, and off-plan properties in
                            high-growth locations across the UAE.
                        </p>
                    </div>
                </div>

                <!-- Repeat -->
                <div class="faq-item rounded-2xl bg-[#B8A589] overflow-hidden">
                    <button class="faq-btn w-full flex items-center justify-between px-6 py-5 cursor-pointer">
                        <span class="text-white text-base md:text-lg font-medium text-left">
                            Do I need prior investment experience to invest with Prime Space?
                        </span>
                        <span class="faq-icon flex h-9 w-9 items-center justify-center rounded-full bg-white text-black transition-transform duration-300">
                            <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="#062623" />
                            </svg>

                        </span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <p class="px-6 pb-6 text-white/90 text-base">
                            No prior experience is required. Our team guides you through every step.
                        </p>
                    </div>
                </div>

                <div class="faq-item rounded-2xl bg-[#B8A589] overflow-hidden">
                    <button class="faq-btn w-full flex items-center justify-between px-6 py-5 cursor-pointer">
                        <span class="text-white text-base md:text-lg font-medium text-left">
                            How do I schedule a property viewing or site visit?
                        </span>
                        <span class="faq-icon flex h-9 w-9 items-center justify-center rounded-full bg-white text-black transition-transform duration-300">
                            <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="#062623" />
                            </svg>

                        </span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <p class="px-6 pb-6 text-white/90 text-base">
                            Contact us via phone, email, or enquiry form to schedule a visit.
                        </p>
                    </div>
                </div>

                <div class="faq-item rounded-2xl bg-[#B8A589] overflow-hidden">
                    <button class="faq-btn w-full flex items-center justify-between px-6 py-5 cursor-pointer">
                        <span class="text-white text-base md:text-lg font-medium text-left">
                            What financing or payment options are available? </span>
                        <span class="faq-icon flex h-9 w-9 items-center justify-center rounded-full bg-white text-black transition-transform duration-300">
                            <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="#062623" />
                            </svg>

                        </span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <p class="px-6 pb-6 text-white/90 text-base">
                            Contact us via phone, email, or enquiry form to schedule a visit.
                        </p>
                    </div>
                </div>

                <div class="faq-item rounded-2xl bg-[#B8A589] overflow-hidden">
                    <button class="faq-btn w-full flex items-center justify-between px-6 py-5 cursor-pointer">
                        <span class="text-white text-base md:text-lg font-medium text-left">
                            Are properties located in prime areas with good ROI potential? </span>
                        <span class="faq-icon flex h-9 w-9 items-center justify-center rounded-full bg-white text-black transition-transform duration-300">
                            <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="#062623" />
                            </svg>

                        </span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <p class="px-6 pb-6 text-white/90 text-base">
                            Contact us via phone, email, or enquiry form to schedule a visit.
                        </p>
                    </div>
                </div>

                <div class="faq-item rounded-2xl bg-[#B8A589] overflow-hidden">
                    <button class="faq-btn w-full flex items-center justify-between px-6 py-5 cursor-pointer">
                        <span class="text-white text-base md:text-lg font-medium text-left">
                            How often are new projects launched or announced? </span>
                        <span class="faq-icon flex h-9 w-9 items-center justify-center rounded-full bg-white text-black transition-transform duration-300">
                            <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.37629 7.37629C7.18876 7.56376 6.93445 7.66907 6.66929 7.66907C6.40412 7.66907 6.14982 7.56376 5.96229 7.37629L0.305288 1.71929C0.209778 1.62704 0.133596 1.5167 0.0811869 1.39469C0.0287779 1.27269 0.00119157 1.14147 3.77564e-05 1.00869C-0.00111606 0.87591 0.0241859 0.744231 0.0744668 0.621335C0.124748 0.498438 0.199001 0.386786 0.292893 0.292893C0.386786 0.199 0.498438 0.124747 0.621334 0.0744663C0.744231 0.0241854 0.87591 -0.00111606 1.00869 3.77571e-05C1.14147 0.00119157 1.27269 0.0287779 1.39469 0.0811869C1.5167 0.133596 1.62704 0.209778 1.71929 0.305288L6.66929 5.25529L11.6193 0.305288C11.8079 0.12313 12.0605 0.0223355 12.3227 0.0246139C12.5849 0.0268924 12.8357 0.132061 13.0211 0.317469C13.2065 0.502877 13.3117 0.75369 13.314 1.01589C13.3162 1.27808 13.2154 1.53069 13.0333 1.71929L7.37629 7.37629Z" fill="#062623" />
                            </svg>

                        </span>
                    </button>
                    <div class="faq-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <p class="px-6 pb-6 text-white/90 text-base">
                            Contact us via phone, email, or enquiry form to schedule a visit.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>






<!--Footer Top -->
<section class="relative bg-[#072B27] overflow-hidden">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px] pt-8 sm:pt-16 pb-6 sm:pb-25">

        <!-- TOP CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-16 items-start">

            <!-- LEFT HEADING -->
            <h2 class="re-split-heading text-white text-3xl lg:text-5xl xl:text-5xl font-medium leading-none ">
                Contact Our Team for Property & Community Engagement
            </h2>

            <!-- RIGHT CONTENT -->
            <div class="max-w-md lg:ml-auto">
                <p class="font-14-1 re-body text-white/80 mb-5 sm:mb-8 leading-relaxed">
                    For property inquiries, partnerships, or community engagement, reach out—our team is here to help </p>

                <!-- CTA BUTTON -->
                <a href="#"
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










<script>
    document.querySelectorAll('.faq-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const content = btn.nextElementSibling;
            const icon = btn.querySelector('.faq-icon');

            if (content.style.maxHeight) {
                content.style.maxHeight = null;
                icon.classList.remove('rotate-180');
            } else {
                content.style.maxHeight = content.scrollHeight + 'px';
                icon.classList.add('rotate-180');
            }
        });
    });
</script>


@endsection