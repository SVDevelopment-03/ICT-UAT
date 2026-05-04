<div>

    <form wire:submit.prevent="submit" class="space-y-3">
        @if($successMessage)
        <div class="mt-4 flex items-start gap-3 p-4 rounded-lg border border-green-300 bg-green-50 text-green-800 shadow-sm">

            <!-- Icon -->
            <div>
                ✅
            </div>

            <!-- Message -->
            <div class="text-sm font-medium">
                {{ $successMessage }}
            </div>

        </div>
        @endif


        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Full Name</label>
                <input required type="text" wire:model="name"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3" />
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Email Address</label>
                <input required type="email" wire:model="email"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3" />
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Phone Number</label>
            <input type="tel" required wire:model="phone"
                inputmode="numeric"
                pattern="^\+?[0-9]{10,15}$"
                title="Enter a valid phone number (e.g., +971501234567)"
                class="w-full rounded-lg border border-gray-300 px-4 py-3"
                oninput="this.value = this.value.replace(/[^0-9+]/g, '')" />
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Detailed Message</label>
            <textarea wire:model="message" rows="3"
                class="w-full rounded-lg border border-gray-300 px-4 py-3"></textarea>
            @error('message') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <x-captcha id="contact-form" />


        <button
            wire:loading.attr="disabled"
            class="btn-v1 group inline-flex items-center gap-4
    px-7 py-2 rounded-full
    bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]
    text-white font-regular text-base
    transition-all duration-300 ease-out
    hover:from-[#062623] hover:to-[#7F8F7C] cursor-pointer
    disabled:opacity-60 disabled:cursor-not-allowed">

            <!-- Default -->
            <span wire:loading.remove>
                Submit Enquiry
            </span>

            <!-- Loading -->
            <span wire:loading>
                Sending...
            </span>

            <!-- Icon -->
            <span class="flex items-center justify-center
        w-9 h-9 rounded-full
        bg-white text-[#0E3B34]
        transition-transform duration-300 ease-out
        group-hover:translate-x-1">

                <svg width="13" height="20" viewBox="0 0 13 20" fill="none">
                    <path d="M12.6351 9.78278L6.61327 19.5641L1.24963e-05 19.5641L1.53881 16.666L2.59869 14.673L5.19364 9.77829L2.59869 4.89176L1.33514e-05 -5.52299e-07L6.61327 -2.63224e-07L12.6351 9.78278Z"
                        fill="url(#paint0_linear_5026_1319)"></path>
                </svg>

            </span>
        </button>



    </form>
</div>