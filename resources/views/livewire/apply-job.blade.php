<div>


    <!-- MODAL -->
    @if ($showModal)
    <div class="fixed inset-0  bg-black/50 flex items-center justify-center " style="z-index: 99;">
        <div class="bg-[#FFF7EC] w-full max-w-4xl rounded-xl p-6 md:p-8 relative">

            <!-- Close -->
            <button
                type="button"
                wire:click="closeModal"
                class="absolute top-3 right-3 text-gray-500 hover:text-black cursor-pointer">
                ✕
            </button>

            @if ($submitted)
            <!-- SUCCESS -->
            <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
                <h3 class="text-2xl font-medium mb-3 text-green-800">
                    🎉 {{ __('Job Application Submitted') }}
                </h3>
                <p class="text-green-700">
                    {{ __('Thank you for applying. Our HR team will contact you soon.') }}
                </p>

                <button
                    type="button"
                    wire:click="closeModal"
                    class="mt-5 px-6 py-2 rounded-full bg-green-600 text-white">
                    {{ __('Close') }}
                </button>
            </div>
            @else
            <!-- FORM -->
            <h3 class="text-xl font-semibold mb-4">
                {{ __('Apply for this Job') }}
            </h3>

            <form wire:submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <input type="hidden" wire:model="careerId">

                {{-- NAME --}}
                <div>
                    <label class="text-sm font-medium">Full Name *</label>
                    <input type="text"
                        wire:model.defer="name"
                        class="w-full border rounded p-2 mt-1 @error('name') border-red-500 @enderror">

                    @error('name')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div>
                    <label class="text-sm font-medium">Email *</label>
                    <input type="email"
                        wire:model.defer="email"
                        class="w-full border rounded p-2 mt-1 @error('email') border-red-500 @enderror">

                    @error('email')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                {{-- PHONE --}}
                <div>
                    <label class="text-sm font-medium">Phone Number *</label>

                    <input type="tel"
                        wire:model.defer="phone"
                        inputmode="numeric"
                        pattern="^\+?[0-9]{10,15}$"
                        title="Enter a valid phone number (e.g., +971501234567)"
                        class="w-full border rounded p-2 mt-1 @error('phone') border-red-500 @enderror"
                        oninput="this.value = this.value.replace(/[^0-9+]/g, '')">

                    @error('phone')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                {{-- CURRENT LOCATION --}}
                <div>
                    <label class="text-sm font-medium">Current Location *</label>
                    <input type="text"
                        wire:model.defer="current_location"
                        class="w-full border rounded p-2 mt-1 @error('current_location') border-red-500 @enderror">

                    @error('current_location')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                {{-- EXPERIENCE --}}
                <div>
                    <label class="text-sm font-medium">Years of Experience</label>
                    <input
                        type="number"
                        wire:model.defer="experience"
                        min="0"
                        step="1"
                        inputmode="numeric"
                        class="w-full border rounded p-2 mt-1 @error('experience') border-red-500 @enderror" />

                    @error('experience')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                {{-- JOB TITLE --}}
                <div>
                    <label class="text-sm font-medium">Current Job Title *</label>
                    <input type="text"
                        wire:model.defer="current_job_title"
                        class="w-full border rounded p-2 mt-1 @error('current_job_title') border-red-500 @enderror">

                    @error('current_job_title')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                {{-- COMPANY --}}
                <div>
                    <label class="text-sm font-medium">Current Company</label>
                    <input type="text"
                        wire:model.defer="current_company"
                        class="w-full border rounded p-2 mt-1 @error('current_company') border-red-500 @enderror">

                    @error('current_company')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                {{-- LINKEDIN --}}
                <div>
                    <label class="text-sm font-medium">LinkedIn Profile *</label>
                    <input type="url"
                        wire:model.defer="linkedin"

                        class="w-full border rounded p-2 mt-1 @error('linkedin') border-red-500 @enderror">

                    @error('linkedin')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                {{-- NOTICE PERIOD --}}
                <div>
                    <label class="text-sm font-medium">Notice Period (in days) *</label>
                    <input
                        type="number"
                        wire:model.defer="notice_period"

                        min="0"
                        step="1"
                        inputmode="numeric"
                        class="w-full border rounded p-2 mt-1 @error('notice_period') border-red-500 @enderror" />

                    @error('notice_period')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                {{-- RESUME --}}
                <div>
                    <label class="text-sm font-medium">Upload Resume *</label>
                    <input type="file"
                        wire:model="resume"
                        class="w-full border rounded p-2 mt-1 @error('resume') border-red-500 @enderror">

                    @error('resume')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror

                    {{-- Loading --}}
                    <div wire:loading wire:target="resume" class="text-sm text-gray-500 mt-1">
                        Uploading...
                    </div>
                </div>

                {{-- CONSENT --}}
                <div>
                    <label class="flex items-start gap-2">
                        <input type="checkbox" wire:model="consent" class="mt-1">
                        <span class="text-sm">
                            I agree to the processing of my personal data *
                        </span>
                    </label>

                    @error('consent')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                {{-- SUBMIT --}}
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full btn-v1 group inline-flex items-center justify-center
        px-7 py-2 rounded-full
        bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]
        text-white text-base
        transition-all duration-300
        hover:from-[#062623] hover:to-[#7F8F7C] cursor-pointer">

                    <span wire:loading.remove>Submit Application</span>
                    <span wire:loading>Submitting...</span>
                </button>

            </form>
            @endif
        </div>
    </div>
    @endif
</div>