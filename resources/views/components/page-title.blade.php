@props([
'title' => '',
'background' => null,
])
<section
    class="relative flex items-end min-h-[500px] sm:min-h-[500px] md:min-h-[500px] bg-cover bg-center text-white"
    style="background-image: url('{{ $background ?? asset('images/default-banner.jpg') }}');">
    {{-- Gradient Overlay --}}
    <div
        class="absolute inset-0 z-[1]"
        style="background: linear-gradient(
            360deg,
            rgba(6, 38, 35, 0.8) 0%,
            rgba(52, 115, 102, 0.24) 100%
        );"></div>

    {{-- Image Overlay --}}
    <img
        src="{{ asset('images/banner-overlay.png') }}"
        alt=""
        class="absolute inset-0 z-[2] pointer-events-none top-15 md:left-40 md:w-[70%]" />

    {{-- Content --}}
    <div class="relative z-10 pb-6 sm:pb-10 lg:pb-14 container mx-auto px-3 sm:px-6 lg:px-[80px]">
        <h1 class="re-split-heading text-3xl sm:text-4xl lg:text-5xl font-medium tracking-wide uppercase mb-2">
            {{ $title }}
        </h1>

        <div class="re-body text-sm sm:text-base text-white/90 flex items-center flex-wrap gap-1">
            {{ $slot }}
        </div>
    </div>
</section>