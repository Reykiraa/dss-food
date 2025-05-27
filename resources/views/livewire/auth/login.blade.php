<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: false);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email) . '|' . request()->ip());
    }
}; ?>

<body class="bg-[#532E1C] flex items-center justify-center py-12 px-4">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex w-full max-w-7xl">
        <!-- LEFT SIDE (LOGIN) -->
        <div class="w-full md:w-1/2 p-8 flex flex-col justify-center">
            <!-- Logo -->
            <div class="flex justify-center mb-4">
                <img src="{{ asset('icons/google.jpg') }}" alt="Logo" class="h-12">
            </div>

            <!-- Headline -->
            <h1 class="text-3xl font-bold text-center mb-2 text-[#532E1C]">
                Welcome Back!
            </h1>
            <p class="text-center text-gray-600 mb-6">
                Log in to your account
            </p>

            <!-- Session Status -->
            <x-auth-session-status class="text-center mb-4" :status="session('status')" />

            <!-- Login Form -->
            <form wire:submit="login" class="flex flex-col gap-4">
                <flux:input wire:model="email" :label="__('Email address')" type="email" required autofocus
                    autocomplete="email" placeholder="email@example.com" />
                <flux:input wire:model="password" :label="__('Password')" type="password" required
                    autocomplete="current-password" :placeholder="__('Password')" viewable />

                <div class="flex items-center justify-between">
                    <flux:checkbox wire:model="remember" :label="__('Remember me')" />
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-[#532E1C] hover:underline">
                            Forgot your password?
                        </a>
                    @endif
                </div>

                <flux:button variant="primary" type="submit" class="w-full bg-[#532E1C] hover:bg-[#6b3a24] text-white">
                    Log in
                </flux:button>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center">
                <hr class="flex-grow border-gray-300">
                <span class="px-2 text-sm text-gray-500">or continue with</span>
                <hr class="flex-grow border-gray-300">
            </div>

            <!-- Google Login Button -->
            <x-auth.login-with-provider provider="google" />

            <!-- Register Link -->
            @if (Route::has('register'))
                <p class="mt-4 text-center text-sm text-gray-600">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-[#532E1C] hover:underline">Sign up</a>
                </p>
            @endif
        </div>

        <!-- RIGHT SIDE (SLIDER INSIDE CARD) -->
        <div class="hidden md:block w-1/2 relative">
            <div id="slider" class="w-full h-full aspect-[16/9] bg-cover bg-center transition-opacity duration-700 rounded-r-2xl"
                style="background-image: url('{{ asset('fried-rice.jpg') }}');">
                <div class="absolute inset-0 bg-black bg-opacity-40 rounded-r-2xl"></div>
            </div>
        </div>
    </div>
</body>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const images = [
            '{{ asset('assets/fried-rice.jpg') }}',
            '{{ asset('assets/penyet.jpg') }}',
            '{{ asset('assets/geprek.jpg') }}'
        ];
        let index = 0;
        const slider = document.getElementById('slider');

        setInterval(() => {
            index = (index + 1) % images.length;
            slider.style.opacity = 0;
            setTimeout(() => {
                slider.style.backgroundImage = `url(${images[index]})`;
                slider.style.opacity = 1;
            }, 300);
        }, 4000);
    });
</script>