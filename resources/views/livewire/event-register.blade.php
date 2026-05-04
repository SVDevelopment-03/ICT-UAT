<div>

    @if ($showModal)
    <div class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center" style="z-index: 99;">
        <div class="bg-white w-full max-w-2xl rounded-2xl p-8 relative shadow-xl">

            <!-- Close -->
            <button
                type="button"
                wire:click="closeModal"
                class="absolute top-4 right-4 text-gray-400 hover:text-black text-xl cursor-pointer">
                ✕
            </button>

            @if ($submitted)
            <!-- SUCCESS -->
            <div class="text-center py-10">
                <h3 class="text-2xl font-semibold text-green-700 mb-3">
                    🎉 Registration Submitted
                </h3>
                <p class="text-gray-600">
                    Thank you! We will contact you soon.
                </p>

                <button
                    type="button"
                    wire:click="closeModal"
                    class="mt-6 px-6 py-2 rounded-full bg-green-600 text-white cursor-pointer">
                    Close
                </button>
            </div>

            @else

            <!-- HEADER -->
            <div class="mb-6 text-center">
                <h2 class="text-2xl font-semibold text-gray-800">
                    Event Registration
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Please fill in your details to register
                </p>
            </div>

            <form wire:submit.prevent="submit" class="space-y-6">

                <input type="hidden" wire:model="eventId">

                <!-- 👤 PERSONAL INFO -->
                <div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="text-sm text-gray-600">Full Name *</label>
                            <input type="text"
                                wire:model.defer="name"
                                class="w-full border rounded-lg p-2 mt-1">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-sm text-gray-600">Email *</label>
                            <input type="email"
                                wire:model.defer="email"
                                class="w-full border rounded-lg p-2 mt-1">
                            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-sm text-gray-600">Phone *</label>
                            <input type="tel"
                                wire:model.defer="phone"
                                required
                                inputmode="numeric"
                                pattern="^\+?[0-9]{10,15}$"
                                title="Enter a valid phone number (e.g., +971501234567)"
                                maxlength="15"
                                class="w-full border rounded-lg p-2 mt-1" oninput="this.value = this.value.replace(/[^0-9+]/g, '')">
                            @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="text-sm text-gray-600">City</label>
                            <input type="text"
                                wire:model.defer="city"
                                class="w-full border rounded-lg p-2 mt-1">
                        </div>

                    </div>
                </div>

                <!-- 🏢 PROFESSIONAL INFO -->
                <div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="text-sm text-gray-600">Company / Organization</label>
                            <input type="text"
                                wire:model.defer="company"
                                class="w-full border rounded-lg p-2 mt-1">
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Number of Attendees *</label>
                            <input type="number"
                                wire:model.defer="attendees_count"
                                min="1"
                                max="5"
                                class="w-full border rounded-lg p-2 mt-1">

                            @error('attendees_count')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

                <!-- 📝 MESSAGE -->
                <div>
                    <label class="text-sm text-gray-600">Message (Optional)</label>
                    <textarea
                        wire:model.defer="message"
                        rows="3"
                        class="w-full border rounded-lg p-2 mt-1"></textarea>
                </div>

                <!-- ✅ CONSENT -->
                <div class="flex items-start gap-2">
                    <input type="checkbox"
                        wire:model="consent"
                        id="consent"
                        class="mt-1">

                    <label for="consent" class="text-sm text-gray-600">
                        I agree to the processing of my personal data for event registration and communication.
                    </label>
                </div>

                @error('consent')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror

                <!-- 🚀 SUBMIT -->
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full py-3 rounded-full
                    bg-[linear-gradient(90deg,_#347366_0%,_#BCA78A_100%)]
                    text-white font-medium text-base
                    hover:opacity-90 transition cursor-pointer">

                    Submit Registration
                </button>

            </form>

            @endif
        </div>
    </div>
    @endif

</div>