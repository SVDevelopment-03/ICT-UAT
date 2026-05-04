<div>

    <form wire:submit.prevent="subscribe" class="flex items-start gap-2 max-w-sm">

        <div class="flex-1 flex flex-col">

            <input type="email"
                wire:model="email"
                placeholder="{{ __('Enter your email') }}"
                required
                class="px-4 py-2.5 rounded-lg border border-gray-300
                text-sm focus:outline-none focus:ring-2
                focus:ring-[#0C2F28]/30 focus:border-[#0C2F28] transition">

            @error('email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror

            @if(session()->has('message'))
            <p class="text-green-600 text-xs mt-1">{{ session('message') }}</p>
            @endif
            <x-captcha id="subscribe-footer-captcha" />
        </div>

        <button type="submit"
            class="p-2.5 rounded-lg bg-[#0C2F28] text-white
            hover:bg-[#0A241F] transition flex items-center justify-center cursor-pointer">

            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">

                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 10l9-6 9 6-9 6-9-6z"></path>

                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 10l9 6 9-6"></path>

            </svg>

        </button>

    </form>

</div>