@props(['id' => 'google-recaptcha'])

<div wire:ignore class="my-4">
    <div id="{{ $id }}" class="captcha-container"></div>
</div>

@error('captcha')
<p class="text-red-500 text-xs mt-1">{{ $message }}</p>
@enderror

{{-- This ensures the script is only loaded once, even if 10 forms are on the page --}}
@once
<script src="https://www.google.com/recaptcha/api.js?render=explicit" async defer></script>
@endonce

<script>
    document.addEventListener('livewire:initialized', () => {
        const renderCaptcha = () => {
            const container = document.getElementById('{{ $id }}');

            // Check if container exists and is empty to prevent "Already Rendered" error
            if (container && container.innerHTML.trim() === '') {
                grecaptcha.render('{{ $id }}', {
                    'sitekey': "{{ config('services.recaptcha.site_key') }}",
                    'callback': (response) => {
                        // Update property without triggering a refresh
                        @this.set('captcha', response, false);
                    },
                    'expired-callback': () => {
                        @this.set('captcha', null, false);
                    }
                });
            }
        };

        renderCaptcha();

        // Compatibility for wire:navigate
        document.addEventListener('livewire:navigated', renderCaptcha);

        // Global listener to reset the widget visually
        window.addEventListener('reset-captcha', () => {
            try {
                grecaptcha.reset();
            } catch (e) {
                // Silently fail if widget isn't ready
            }
        });
    });
</script>