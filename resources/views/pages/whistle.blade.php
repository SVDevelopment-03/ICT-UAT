@extends('layouts.app')
@section('content')

<x-page-title
    title="Whistleblowing"
    background="{{ asset('images/contact-us.png') }}">
    <a href="{{ url('/') }}">Home</a>
    <span>></span>
    <span>Whistleblowing </span>
</x-page-title>






<section class="py-12">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">
        <div class="bg-[#FFF9EF] rounded-xl p-4 lg:p-6">
            <form method="POST"
                action="{{ route('report.store') }}"
                enctype="multipart/form-data"
                class="space-y-6">

                @csrf

                <!-- ================== Anonymous ================== -->
                <div>
                    <label class="block text-sm font-medium mb-3">
                        I wish to remain Anonymous
                    </label>

                    <div class="flex gap-6">
                        <label class="flex items-center gap-2">
                            <input type="radio" name="anonymous" value="yes"
                                class="accent-[#347366]" checked>
                            Yes
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="radio" name="anonymous" value="no"
                                class="accent-[#347366]">
                            No
                        </label>
                    </div>
                </div>

                <!-- ================== Personal Details ================== -->
                <div id="personalFields" class="hidden space-y-6 border-t pt-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2">First Name (required)</label>
                            <input type="text" name="first_name"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Last Name (required)</label>
                            <input type="text" name="last_name"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2">Phone Number (required)</label>
                            <input type="tel" id="phone" name="phone"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Email Address (required)</label>
                            <input type="email" name="email"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- ================== Alleged Violators ================== -->
                <div>
                    <label class="block text-sm font-medium mb-3">
                        Alleged Violator(s) (Select all that apply)
                    </label>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="violator_types[]"
                                value="ICT employee" class="accent-[#347366]">
                            ICT employee
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="violator_types[]"
                                value="ICT contractor" class="accent-[#347366]">
                            ICT contractor / subcontractor
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="violator_types[]"
                                value="ICT consultant" class="accent-[#347366]">
                            ICT consultant
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="violator_types[]"
                                value="ICT supplier" class="accent-[#347366]">
                            ICT service provider or supplier
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="violator_types[]"
                                value="Other" class="accent-[#347366]">
                            Other (Please specify below)
                        </label>

                    </div>
                </div>

                <!-- Violator Name -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Name(s) of the Alleged Violator(s)
                    </label>
                    <input type="text" name="violator_names"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none">
                </div>

                <!-- ================== Nature of Allegation ================== -->
                <div>
                    <label class="block text-sm font-medium mb-3">
                        Nature of Allegation
                    </label>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="allegation_types[]"
                                value="Theft of property or services"
                                class="accent-[#347366]">
                            Theft of property or services
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="allegation_types[]"
                                value="Fraud or inaccurate reports"
                                class="accent-[#347366]">
                            Fraud or inaccurate reports
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="allegation_types[]"
                                value="Bribes / corruption"
                                class="accent-[#347366]">
                            Bribes / corruption
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="allegation_types[]"
                                value="Mismanagement"
                                class="accent-[#347366]">
                            Mismanagement
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="allegation_types[]"
                                value="Conflict of interest"
                                class="accent-[#347366]">
                            Conflict of interest
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="allegation_types[]"
                                value="Other"
                                class="accent-[#347366]">
                            Other
                        </label>

                    </div>
                </div>

                <!-- Date -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        When did the irregularity first happen?
                    </label>
                    <input type="date" name="incident_date"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none">
                </div>

                <!-- How Found -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        How did you find out about the incident?
                    </label>
                    <input type="text" name="how_found"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none">
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Allegation Description
                    </label>
                    <textarea rows="4" name="description"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none"
                        required></textarea>
                </div>

                <!-- Attachment -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Add attachment (if any)
                    </label>
                    <input type="file" name="attachment"
                        accept=".png,.jpeg,.jpg,application/pdf"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white">
                </div>

                <!-- Submit -->
                <div class="pt-4">

                    <button class="btn-v1 group inline-flex items-center gap-4
px-7 py-2 rounded-full
bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]

text-white font-regular text-base
transition-all duration-300 ease-out
hover:from-[#062623] hover:to-[#7F8F7C] cursor-pointer">

                        <span>Submit</span>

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

                        </span></button>







                </div>

            </form>

            @if(session('success'))
            <div id="successModal"
                class="fixed inset-0 flex items-center justify-center z-50"
                style="background-color:#0b2e2891;">

                <div class="bg-white rounded-xl p-8 max-w-md w-full relative shadow-2xl" style="padding:50px 20px;">

                    <!-- Close Icon -->
                    <button onclick="document.getElementById('successModal').remove()"
                        class="cursor-pointer absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl leading-none">
                        &times;
                    </button>

                    <!-- Content -->
                    <div class="text-center">

                        <h2 class="text-xl font-bold mb-4 text-green-600">
                            Submission Successful
                        </h2>

                        <p class="text-gray-600 mb-0">
                            {{ session('success') }}
                        </p>


                    </div>
                </div>
            </div>
            @endif



        </div>
    </div>
</section>

<script>
    const radios = document.querySelectorAll('input[name="anonymous"]');
    const personalFields = document.getElementById('personalFields');

    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'no') {
                personalFields.classList.remove('hidden');
            } else {
                personalFields.classList.add('hidden');
            }
        });
    });
</script>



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
                <a href="/contact-us/"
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