<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>

    @vite('resources/css/app.css')
    @filamentStyles
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-900">

    <div class="w-full max-w-md">

        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <img src="{{ asset('images/logo.svg') }}" class="h-18">
        </div>

        <!-- Card -->
        <div class="bg-white dark:bg-gray-800 shadow-lg p-8" style="padding: 20px;border-radius: 8px;">

            <h2 class="text-lg text-center text-gray-900 dark:text-white mb-8">
                Reset Password
            </h2>

            <form method="POST" action="/reset-password" class="space-y-6">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email address
                    </label>
                    <input
                        type="email"
                        name="email"
                        required
                        class="w-full h-10 px-4 border border-gray-300
                    dark:border-gray-600 dark:bg-gray-700 dark:text-white
                    focus:border-gray-400 focus:ring-0 outline-none">
                </div>

                <!-- New Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        New Password
                    </label>

                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            minlength="8"
                            pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}"
                            title="Must contain at least 8 characters, one uppercase, one lowercase, one number and one special character"
                            class="w-full h-10 px-4 pr-14 border border-gray-300">

                        <button type="button"
                            onclick="togglePassword('password')"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500">

                            <!-- Heroicon Eye -->
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M15 12m-3 0a3 3 0 106 0a3 3 0 10-6 0M2.458 12C3.732 7.943
                                7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057
                                -5.064 7-9.542 7-4.477 0-8.268-2.943
                                -9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Confirm Password
                    </label>

                    <div class="relative">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            class="w-full h-10 px-4 pr-14 border border-gray-300
                        dark:border-gray-600 dark:bg-gray-700 dark:text-white
                        focus:border-gray-400 focus:ring-0 outline-none">

                        <button type="button"
                            onclick="togglePassword('password_confirmation')"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M15 12m-3 0a3 3 0 106 0a3 3 0 10-6 0M2.458 12C3.732 7.943
                                7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057
                                -5.064 7-9.542 7-4.477 0-8.268-2.943
                                -9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="cursor-pointer w-full h-12 text-white  transition"
                    style="background: oklch(0.596 0.145 163.225);">
                    Reset Password
                </button>

            </form>

        </div>

    </div>

    @filamentScripts

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('password_confirmation');

        confirmPassword.addEventListener('input', function() {
            if (confirmPassword.value !== password.value) {
                confirmPassword.setCustomValidity("Passwords do not match");
            } else {
                confirmPassword.setCustomValidity("");
            }
        });
    </script>

</body>

</html>