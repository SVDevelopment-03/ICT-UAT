@extends('layouts.app')

@section('content')


<x-page-title
    title="{{ __('Search Results') }}"
    :background="asset('images/properties-main-page.webp')">

    <a href="{{ url('/') }}"> {{ __('Home') }}</a>
    <span>></span>
    <span>{{ __('Search Results') }}</span>

</x-page-title>


<section class="py-8 md:py-10 lg:py-10 bg-[#FFF9F1]">
    <div class="container mx-auto px-3 sm:px-6 lg:px-[80px]">

        <h2 class="text-3xl font-bold mb-10">
            {{ __('Search Results') }} ({{ $properties->total() }})
        </h2>

        @if($suggested)
        <div class="mb-6 text-sm text-gray-600 bg-yellow-50 border border-yellow-200 px-4 py-3 rounded-lg">
            Did you mean:
            <a href="?search={{ $suggested }}" class="text-blue-600 font-semibold underline">
                {{ $suggested }}
            </a> ?
        </div>
        @endif

        @if($properties->count())

        <div class="bg-white rounded-2xl p-6 sm:p-8 lg:p-10 re-body">
            <div id="propertyGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                @foreach($properties as $property)

                <a href="{{ $property->url }}" class="overflow-hidden group block">

                    <!-- Image -->
                    <div class="relative overflow-hidden">

                        <img
                            src="{{ $property->featuredImage?->url ?? asset('images/placeholder.jpg') }}"
                            class="w-full h-[460px] object-cover rounded-[6px] transition duration-500 group-hover:scale-105">

                        <!-- Property Type -->
                        <span class="absolute top-4 right-4 text-white text-xs px-3 py-1
        bg-black/30 backdrop-blur-[10px] rounded-[8px]">

                            {{ $property->property_type_name }}

                        </span>

                    </div>

                    <!-- Content -->
                    <div>

                        <h3 class="text-2xl font-medium text-[#062623] mb-2 mt-3">
                            {{ $property->name }}
                        </h3>

                        <!-- Location -->
                        <div class="flex items-center text-[#000000CC] mb-4 text-base">

                            <span class="mr-2">

                                <svg width="12" height="21" viewBox="0 0 16 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.262 20.134C7.262 20.134 0 14.018 0 8C0 5.87827 0.842855 3.84344 2.34315 2.34315C3.84344 0.842855 5.87827 0 8 0C10.1217 0 12.1566 0.842855 13.6569 2.34315C15.1571 3.84344 16 5.87827 16 8C16 14.018 8.738 20.134 8.738 20.134C8.334 20.506 7.669 20.502 7.262 20.134ZM8 11.5C8.45963 11.5 8.91475 11.4095 9.33939 11.2336C9.76403 11.0577 10.1499 10.7999 10.4749 10.4749C10.7999 10.1499 11.0577 9.76403 11.2336 9.33939C11.4095 8.91475 11.5 8.45963 11.5 8C11.5 7.54037 11.4095 7.08525 11.2336 6.66061C11.0577 6.23597 10.7999 5.85013 10.4749 5.52513C10.1499 5.20012 9.76403 4.94231 9.33939 4.76642C8.91475 4.59053 8.45963 4.5 8 4.5C7.07174 4.5 6.1815 4.86875 5.52513 5.52513C4.86875 6.1815 4.5 7.07174 4.5 8C4.5 8.92826 4.86875 9.8185 5.52513 10.4749C6.1815 11.1313 7.07174 11.5 8 11.5Z" fill="black" fill-opacity="0.8"></path>
                                </svg>

                            </span>

                            {{ $property->location_name }}

                        </div>

                        <hr class="mb-4 border-[#CCCCCC]">

                        <div class="flex items-center gap-4 text-sm text-gray-600">

                            <!-- Units -->
                            <div class="flex items-center gap-2">
                                <img
                                    src="/images/icons/units.png"
                                    alt="Units"
                                    class="w-4 h-4 object-contain">
                                <span class="text-[#000000CC] text-base">
                                    {{ $property->total_units ?? 'N/A' }} {{ __('Units') }}
                                </span>
                            </div>

                            <span class="text-[#000000CC]">|</span>

                            <!-- Amenities -->
                            <div class="flex items-center gap-2">
                                <img
                                    src="/images/icons/amen-icon.png"
                                    alt="Amenities"
                                    class="w-4 h-4 object-contain">
                                <span class="text-[#000000CC] text-base">
                                    {{ $property->amenities->count() }}+ {{ __('Amenities') }}
                                </span>
                            </div>

                        </div>

                    </div>

                </a>

                @endforeach

            </div>
        </div>
        <div class="mt-10">
            {{ $properties->links() }}
        </div>

        @else

        <p>No Properties Found</p>

        @endif

    </div>

    @endsection

</section>