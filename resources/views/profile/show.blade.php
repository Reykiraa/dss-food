<x-app-layout>
    <x-slot name="header">
        <div class="relative bg-cover bg-center py-16 rounded-b-xl" style="background-image: url('/assets/bg-user.jpg');">
            <div class="absolute inset-0 bg-black opacity-40 rounded-b-xl"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white text-center">
                <h2 class="font-playfair-display text-5xl font-bold leading-tight drop-shadow-md">
                    Profil Mahasiswa
                </h2>
                <p class="mt-2 text-xl font-raleway drop-shadow-md">Halo, {{ Auth::user()->name }}!</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-[#DED8D0] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg p-8 md:p-12">
                <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-8">
                    <div class="md:col-span-1 lg:col-span-1 md:border-r md:border-gray-200 md:pr-8">
                        <nav class="space-y-4">
                            <a href="#profile-information-section" class="nav-link-profile flex items-center text-lg font-semibold text-gray-700 hover:text-[#A95500] transition duration-200 active-link-initial">
                                <svg class="w-6 h-6 mr-2 text-[#A95500]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg> {{-- Ikon User --}}
                                Informasi Pribadi
                            </a>
                            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                                <a href="#update-password-section" class="nav-link-profile flex items-center text-lg font-semibold text-gray-700 hover:text-[#A95500] transition duration-200">
                                    <svg class="w-6 h-6 mr-2 text-[#A95500]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg> {{-- Ikon Gembok --}}
                                    Ganti Kata Sandi
                                </a>
                            @endif
                            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                                <a href="#two-factor-authentication-section" class="nav-link-profile flex items-center text-lg font-semibold text-gray-700 hover:text-[#A95500] transition duration-200">
                                    <svg class="w-6 h-6 mr-2 text-[#A95500]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.007 12.007 0 002.92 12c0 3.072 1.83 5.783 4.46 8.05l-4.787 1.488a1 1 0 00-.594 1.25l.89 2.894a1 1 0 001.25.594l1.488-.479c2.267 2.63 4.978 4.46 8.05 4.46a12.007 12.007 0 009.08-3.92c-.618-1.574-.955-3.238-1.026-4.944a12.007 12.007 0 00-.074-1.574c-.053-.53-.086-.88-.086-.88z"></path></svg>
                                    Otentikasi Dua Faktor
                                </a>
                            @endif
                            <a href="#browser-sessions-section" class="nav-link-profile flex items-center text-lg font-semibold text-gray-700 hover:text-[#A95500] transition duration-200">
                                <svg class="w-6 h-6 mr-2 text-[#A95500]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9.75 12H13L13 17L19.75 17L19.75 7L4.25 7L4.25 17L9.75 17Z"></path></svg>
                                Sesi Peramban
                            </a>
                            @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                                <a href="#delete-account-section" class="nav-link-profile flex items-center text-lg font-semibold text-gray-700 hover:text-[#A95500] transition duration-200">
                                    <svg class="w-6 h-6 mr-2 text-[#A95500]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    Hapus Akun
                                </a>
                            @endif
                        </nav>
                    </div>

                    <div class="md:col-span-3 lg:col-span-4 space-y-10">

                        {{-- Section informasi profil --}}
                        <div id="profile-information-section" class="profile-section p-6 bg-[#FEFBF6] rounded-lg shadow-sm border-l-4 border-[#A95500]">
                            <div class="max-w-xl">
                                @livewire('profile.update-profile-information-form')
                            </div>
                        </div>

                        {{-- Section ganti kata sandi --}}
                        @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                            <div id="update-password-section" class="profile-section p-6 bg-[#FEFBF6] rounded-lg shadow-sm border-l-4 border-[#A95500]">
                                <div class="max-w-xl">
                                    @livewire('profile.update-password-form')
                                </div>
                            </div>
                        @endif

                        {{-- Section autentikasi dua faktor --}}
                        @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                            <div id="two-factor-authentication-section" class="profile-section p-6 bg-[#FEFBF6] rounded-lg shadow-sm border-l-4 border-[#A95500]">
                                <div class="max-w-xl">
                                    @livewire('profile.two-factor-authentication-form')
                                </div>
                            </div>
                        @endif

                        {{-- Section sesi peramban --}}
                        <div id="browser-sessions-section" class="profile-section p-6 bg-[#FEFBF6] rounded-lg shadow-sm border-l-4 border-[#A95500]">
                            <div class="max-w-xl">
                                @livewire('profile.logout-other-browser-sessions-form')
                            </div>
                        </div>

                        {{-- Section delete akun --}}
                        @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                            <div id="delete-account-section" class="profile-section p-6 bg-[#FEFBF6] rounded-lg shadow-sm border-l-4 border-[#A95500]">
                                <div class="max-w-xl">
                                    @livewire('profile.delete-user-form')
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navLinks = document.querySelectorAll('.nav-link-profile');
            const sections = document.querySelectorAll('.profile-section');
            const headerOffset = 80; // Sesuaikan dengan tinggi fixed header Anda

            const highlightNavLink = () => {
                let currentActiveSectionId = '';
                sections.forEach(section => {
                    const rect = section.getBoundingClientRect();
                    // Check if section is mostly visible in the viewport
                    if (rect.top <= (window.innerHeight / 2) && rect.bottom >= (window.innerHeight / 2)) {
                        currentActiveSectionId = section.getAttribute('id');
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove('text-[#A95500]', 'font-semibold');
                    link.classList.add('text-gray-700');
                    // Find the SVG inside the link and reset its color too if needed
                    const svg = link.querySelector('svg');
                    if (svg) {
                        svg.classList.remove('text-[#A95500]'); // Remove active color from SVG
                        svg.classList.add('text-gray-700'); // Add default color to SVG
                    }

                    if (link.getAttribute('href') === `#${currentActiveSectionId}`) {
                        link.classList.add('text-[#A95500]', 'font-semibold');
                        link.classList.remove('text-gray-700');
                        if (svg) {
                            svg.classList.add('text-[#A95500]'); // Set active color for SVG
                            svg.classList.remove('text-gray-700');
                        }
                    }
                });

                // Highlight first link if no section is active (e.g., at top of page)
                if (!currentActiveSectionId && navLinks.length > 0) {
                     navLinks[0].classList.add('text-[#A95500]', 'font-semibold');
                     navLinks[0].classList.remove('text-gray-700');
                     const firstSvg = navLinks[0].querySelector('svg');
                     if (firstSvg) {
                         firstSvg.classList.add('text-[#A95500]');
                         firstSvg.classList.remove('text-gray-700');
                     }
                }
            };

            window.addEventListener('scroll', highlightNavLink);
            highlightNavLink();

            navLinks.forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();

                    const targetId = this.getAttribute('href').substring(1);
                    const targetElement = document.getElementById(targetId);

                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - headerOffset,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
</x-app-layout>