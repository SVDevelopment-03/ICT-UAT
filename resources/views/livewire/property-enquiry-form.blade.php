<div>

    @if (session()->has('success'))
    <div class="mt-4 flex items-start gap-3 p-4 rounded-lg border border-green-300 bg-green-50 text-green-800 shadow-sm">

        <!-- Icon -->
        <div>
            ✅
        </div>

        <!-- Message -->
        <div class="text-sm font-medium">
            {{ session('success') }}
        </div>

    </div>
    @endif

    <form wire:submit.prevent="submit" class="space-y-3 ">




        <input type="hidden" wire:model="propertyId">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm font-medium mb-2">{{ __('Full Name') }}</label>

                <input required
                    type="text"
                    wire:model.defer="requester_name"
                    placeholder="{{ __('Enter your full name') }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none">

                @error('requester_name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror

            </div>

            <div>
                <label class="block text-sm font-medium mb-2">{{ __('Email Address') }}</label>

                <input required
                    type="email"
                    wire:model.defer="email"
                    placeholder=" {{ __('Enter your email address') }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none">

                @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror

            </div>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm font-medium mb-2"> {{ __('Phone Number') }}</label>


                <input
                    required
                    type="tel"
                    wire:model.defer="phone"
                    inputmode="numeric"
                    pattern="^\+?[0-9]{8,20}$"
                    title="Enter a valid phone number (e.g., +971501234567)"
                    placeholder="Enter your phone number"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none"
                    oninput="this.value = this.value.replace(/[^0-9+]/g, '')" />

            </div>


            <div>
                <label class="block text-sm font-medium mb-2"> {{ __('Submission Category') }}</label>

                <select
                    wire:model.defer="enquiry_type"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none">

                    <option value="">{{ __('Select option') }}</option>
                    <option value="Buy Property"> {{ __('Buy Property') }}</option>
                    <option value="Rent Property"> {{ __('Rent Property') }}</option>
                    <option value="Property Valuation"> {{ __('Property Valuation') }}</option>
                    <option value="Schedule a Viewing"> {{ __('Schedule a Viewing') }}</option>
                    <option value="General Enquiry"> {{ __('General Enquiry') }}</option>

                </select>

                @error('enquiry_type')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror

            </div>

        </div>


        <div>
            <label class="block text-sm font-medium mb-2"> {{ __('Subject / Organization') }}</label>

            <input required
                type="text"
                wire:model.defer="subject"
                placeholder=" {{ __('Enter subject or organization') }}"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none">

            @error('subject')
            <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror

        </div>


        <div>
            <label class="block text-sm font-medium mb-2"> {{ __('Detailed Message') }}</label>

            <textarea
                wire:model.defer="description"
                rows="3"
                placeholder="{{ __('Tell us about your requirements') }}"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none"></textarea>

            @error('description')
            <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror

        </div>

        <x-captcha id="prop-enquiry-captcha" />



        <button type="submit" wire:loading.attr="disabled" class="btn-v1 group inline-flex items-center gap-4
        px-7 py-2 rounded-full
        bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]
        text-white font-regular text-base
        transition-all duration-300 ease-out
        hover:from-[#062623] hover:to-[#7F8F7C] cursor-pointer">

            <span wire:loading.remove> {{ __('Submit Enquiry') }}</span>
            <span wire:loading>{{ __('Sending') }} ...</span>

            <span class="flex items-center justify-center
        w-9 h-9 rounded-full
        bg-white text-[#0E3B34]
        transition-transform duration-300 ease-out
        group-hover:translate-x-1">

                <svg width="13" height="20" viewBox="0 0 13 20" fill="none">
                    <path d="M12.6351 9.78278L6.61327 19.5641L0 19.5641L1.53881 16.666L2.59869 14.673L5.19364 9.77829L2.59869 4.89176L0 0L6.61327 0L12.6351 9.78278Z" fill="url(#paint0_linear)"></path>
                    <defs>
                        <linearGradient id="paint0_linear" x1="6.3" y1="0" x2="6.3" y2="19.5">
                            <stop stop-color="#062623"></stop>
                            <stop offset="1" stop-color="#BCA78A"></stop>
                        </linearGradient>
                    </defs>
                </svg>

            </span>
        </button>

    </form>

</div>