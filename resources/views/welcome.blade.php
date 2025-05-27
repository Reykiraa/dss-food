<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Rekomendasi Makan Siang Kantin Kampus</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,700|raleway:400,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .hero-section {
            background-image: url('{{ asset('kantek.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
        }

        .hero-overlay {
            
            background-color: rgba(0, 0, 0, 0.6);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        /* Animasi */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeIn 1s ease-out forwards;
        }

        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out forwards;
        }

        .delay-500 {
            animation-delay: 0.5s;
        }

        .delay-1000 {
            animation-delay: 1s;
        }

        /* Styling untuk kartu fitur dan menu */
        .feature-card, .menu-card {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .menu-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="font-raleway antialiased text-gray-800 bg-white">

    <header class="bg-white shadow-md fixed w-full z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center text-2xl font-bold text-[#A95500]">
                <img src="{{ asset('assets/araslogo.svg') }}" alt="Logo Kampus" class="h-8 mr-2">
                FoodChoice Kampus
            </a>
            <nav class="space-x-6 hidden md:block">
                <a href="#home" class="text-gray-700 hover:text-[#A95500] font-semibold transition duration-200">Beranda</a>
                <a href="#about" class="text-gray-700 hover:text-[#A95500] font-semibold transition duration-200">Tentang SPK</a>
                <a href="#recommendations" class="text-gray-700 hover:text-[#A95500] font-semibold transition duration-200">Rekomendasi</a>
                <a href="#contact" class="text-gray-700 hover:text-[#A95500] font-semibold transition duration-200">Kontak</a>
            </nav>
            <div class="flex items-center space-x-4">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="px-5 py-2 border border-[#A95500] text-[#A95500] rounded-full hover:bg-[#A95500] hover:text-white transition duration-300 hidden md:inline-block">Login</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="px-5 py-2 bg-[#A95500] text-white rounded-full hover:bg-[#8a4600] transition duration-300">Daftar</a>
                @endif
                <button id="mobile-menu-button" class="md:hidden text-gray-700 focus:outline-none focus:text-[#A95500]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>
            </div>
        </div>
        <div id="mobile-menu-overlay" class="fixed inset-0 bg-black bg-opacity-75 z-40 hidden"></div>
        <div id="mobile-menu" class="md:hidden fixed top-0 right-0 w-64 h-full bg-white shadow-lg z-50 transform translate-x-full transition-transform duration-300 ease-in-out">
            <div class="p-6 flex flex-col items-start space-y-4">
                <button id="close-mobile-menu" class="self-end text-gray-700 hover:text-[#A95500]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <a href="#home" class="text-gray-800 hover:text-[#A95500] font-semibold text-lg py-2 block w-full">Beranda</a>
                <a href="#about" class="text-gray-800 hover:text-[#A95500] font-semibold text-lg py-2 block w-full">Tentang SPK</a>
                <a href="#recommendations" class="text-gray-800 hover:text-[#A95500] font-semibold text-lg py-2 block w-full">Rekomendasi</a>
                <a href="#contact" class="text-gray-800 hover:text-[#A95500] font-semibold text-lg py-2 block w-full">Kontak</a>
                <a href="{{ route('login') }}" class="px-5 py-2 border border-[#A95500] text-[#A95500] rounded-full hover:bg-[#A95500] hover:text-white transition duration-300 w-full text-center mt-4">Login</a>
                <a href="{{ route('register') }}" class="px-5 py-2 bg-[#A95500] text-white rounded-full hover:bg-[#8a4600] transition duration-300 w-full text-center">Daftar</a>
            </div>
        </div>
    </header>

    <main>
        <section id="home" class="hero-section h-screen flex items-center justify-center text-white text-center pt-16 md:pt-0">
            <div class="hero-overlay flex items-center justify-center">
                <div class="p-8 max-w-4xl">
                    <h1 class="text-5xl md:text-7xl font-playfair-display font-bold leading-tight mb-4 animate-fade-in-up">
                        Temukan Rekomendasi Makan Siang Terbaik di <span class="text-[#FFD700]">Kantin Kampus Anda!</span>
                    </h1>
                    <p class="text-xl md:text-2xl mb-8 opacity-0 animate-fade-in delay-500">
                        Bingung mau makan apa? Sistem Pendukung Keputusan kami siap membantu Anda memilih hidangan paling pas.
                    </p>
                    <a href="{{ route('login') }}" class="inline-block px-10 py-4 bg-[#FFD700] text-[#A95500] font-semibold text-lg rounded-full shadow-lg hover:bg-[#e6c200] transform hover:scale-105 transition duration-300 opacity-0 animate-fade-in delay-1000">
                        Dapatkan Rekomendasi Sekarang!
                    </a>
                </div>
            </div>
        </section>

        <section id="about" class="py-16 md:py-24 bg-[#F5EFE6] text-gray-800">
            <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="order-2 md:order-1">
                    <img src="{{ asset('assets/ilustration.png') }}" alt="Tentang Sistem Pendukung Keputusan" class="rounded-xl shadow-2xl w-full h-auto object-cover max-h-[400px]">
                </div>
                <div class="order-1 md:order-2">
                    <h2 class="text-4xl font-playfair-display font-bold text-[#4A2C2A] mb-6">Tentang Sistem Kami</h2>
                    <p class="text-lg leading-relaxed mb-4">
                        Sistem Pendukung Keputusan ini dirancang khusus untuk mahasiswa yang sering kesulitan menentukan pilihan makan siang di kantin kampus. Kami menganalisis berbagai kriteria untuk memberikan rekomendasi yang paling sesuai dengan preferensi Anda.
                    </p>
                    <p class="text-lg leading-relaxed mb-6">
                        Dengan mengadopsi metode ARAS, sistem ini tidak hanya memberikan rekomendasi secara intuitif, tetapi juga berdasarkan perhitungan matematis yang mempertimbangkan berbagai aspek penting dalam pengambilan keputusan pemilihan makan siang. Hal ini memastikan bahwa rekomendasi yang diberikan lebih objektif, terukur, dan sesuai dengan preferensi pengguna. Karena itu, anda bisa menghemat waktu, menghindari kebingungan, dan selalu mendapatkan pilihan makan siang yang memuaskan setiap hari.
                    </p>
                    <a href="#recommendations" class="inline-block px-8 py-3 bg-[#A95500] text-white font-semibold rounded-full hover:bg-[#8a4600] transition duration-300">
                        Bagaimana Cara Kerjanya?
                    </a>
                </div>
            </div>
        </section>

        <section id="how-it-works" class="py-16 md:py-24 bg-white text-gray-800">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl font-playfair-display font-bold text-[#4A2C2A] mb-12">Bagaimana Sistem Kami Bekerja?</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="feature-card bg-[#F5EFE6] rounded-xl shadow-md p-8 flex flex-col items-center">
                        <img src="{{ asset('assets/input.png') }}" alt="Input Preferensi" class="w-24 h-24 mb-4 object-contain">
                        <h3 class="text-2xl font-semibold text-[#A95500] mb-2">1. Input Preferensi</h3>
                        <p class="text-gray-700">Masukkan kriteria Anda seperti budget, waktu maksimal anda menunggu, gizi, porsi dll.</p>
                    </div>
                    <div class="feature-card bg-[#F5EFE6] rounded-xl shadow-md p-8 flex flex-col items-center">
                        <img src="{{ asset('assets/analisis.png') }}" alt="Analisis Data" class="w-24 h-24 mb-4 object-contain">
                        <h3 class="text-2xl font-semibold text-[#A95500] mb-2">2. Analisis Cepat</h3>
                        <p class="text-gray-700">Dengan metode ARAS, Sistem kami akan memproses data dengan algoritma cerdas yang cepat</p>
                    </div>
                    <div class="feature-card bg-[#F5EFE6] rounded-xl shadow-md p-8 flex flex-col items-center">
                        <img src="{{ asset('assets/recomend.png') }}" alt="Dapatkan Rekomendasi" class="w-24 h-24 mb-4 object-contain">
                        <h3 class="text-2xl font-semibold text-[#A95500] mb-2">3. Rekomendasi Akurat</h3>
                        <p class="text-gray-700">Dapatkan daftar hidangan terbaik yang sesuai dengan keinginan Anda.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="recommendations" class="py-16 md:py-24 bg-[#FEFBF6] text-gray-800">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl font-playfair-display font-bold text-[#4A2C2A] mb-12">Contoh Rekomendasi Pilihan Kantin</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="menu-card bg-white rounded-xl shadow-md overflow-hidden">
                        <img src="{{ asset('assets/fried-rice.jpg') }}" alt="Nasi Goreng Kantek" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <h3 class="text-2xl font-semibold text-[#4A2C2A] mb-2">Nasi Goreng Spesial Kantek</h3>
                            <p class="text-gray-700 mb-4">Pilihan klasik yang selalu jadi favorit mahasiswa dengan porsi pas.</p>
                            <span class="text-xl font-bold text-[#A95500]">Rp 18.000</span>
                            <div class="mt-4 text-sm text-gray-600">Cocok untuk: Budget Rasa Wah! & Cepat</div>
                        </div>
                    </div>
                    <div class="menu-card bg-white rounded-xl shadow-md overflow-hidden">
                        <img src="{{ asset('assets/penyet.jpg') }}" alt="Ayam Penyet Kantin B" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <h3 class="text-2xl font-semibold text-[#4A2C2A] mb-2">Ayam Penyet Kantek</h3>
                            <p class="text-gray-700 mb-4">Ayam goreng empuk dengan sambal pedas nampol dan lalapan segar.</p>
                            <span class="text-xl font-bold text-[#A95500]">Rp 15.000</span>
                            <div class="mt-4 text-sm text-gray-600">Cocok untuk: Pedas, Porsi Kenyang</div>
                        </div>
                    </div>
                    <div class="menu-card bg-white rounded-xl shadow-md overflow-hidden">
                        <img src="{{ asset('assets/katsu.jpg') }}" alt="Chicken Katsu Kantin C" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <h3 class="text-2xl font-semibold text-[#4A2C2A] mb-2">Chicken Katsu Kawah</h3>
                            <p class="text-gray-700 mb-4">Chicken katsu renyah disiram saus lava yang PEDASSSS.</p>
                            <span class="text-xl font-bold text-[#A95500]">Rp 15.000</span>
                            <div class="mt-4 text-sm text-gray-600">Cocok untuk: Gizi, Budget Tipis</div>
                        </div>
                    </div>
                    <div class="menu-card bg-white rounded-xl shadow-md overflow-hidden">
                        <img src="{{ asset('assets/indomie.jpeg') }}" alt="Indomie Spesial Kantin D" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <h3 class="text-2xl font-semibold text-[#4A2C2A] mb-2">Indomie Telor Kantek</h3>
                            <p class="text-gray-700 mb-4">Indomie favorit dengan topping lengkap untuk porsi ekstra.</p>
                            <span class="text-xl font-bold text-[#A95500]">Rp 10.000</span>
                            <div class="mt-4 text-sm text-gray-600">Cocok untuk: Super Hemat, Instan</div>
                        </div>
                    </div>
                    <div class="menu-card bg-white rounded-xl shadow-md overflow-hidden">
                        <img src="{{ asset('assets/mie-im.jpg') }}" alt="teriyaki" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <h3 class="text-2xl font-semibold text-[#4A2C2A] mb-2">Mie Ayam</h3>
                            <p class="text-gray-700 mb-4">Mie ayam dengan bumbu yang khas dan mengenyangkan</p>
                            <span class="text-xl font-bold text-[#A95500]">Rp 12.000</span>
                            <div class="mt-4 text-sm text-gray-600">Cocok untuk: Makanan Khas, Rasa Joss Gandos!</div>
                        </div>
                    </div>
                    <div class="menu-card bg-white rounded-xl shadow-md overflow-hidden">
                        <img src="{{ asset('../assets/ayam-asamanis.jpg') }}" alt="asam manis" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <h3 class="text-2xl font-semibold text-[#4A2C2A] mb-2">Ayam Asam Manis Kawah</h3>
                            <p class="text-gray-700 mb-4">Pilihan sehat dan menyegarkan dengan buah-buahan pilihan.</p>
                            <span class="text-xl font-bold text-[#A95500]">Rp 15.000</span>
                            <div class="mt-4 text-sm text-gray-600">Cocok untuk: Hidup Sehat, Ngenyangin</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-[#A95500] text-white py-16 text-center">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl font-playfair-display font-bold mb-4">Siap untuk Rekomendasi Terbaik?</h2>
                <p class="text-xl mb-8">Login atau daftar sekarang untuk mulai mendapatkan rekomendasi makan siang yang sesuai selera Anda!</p>
                <a href="{{ route('login') }}" class="inline-block px-10 py-4 bg-white text-[#A95500] font-semibold text-lg rounded-full shadow-lg hover:bg-gray-100 transform hover:scale-105 transition duration-300">
                    Mulai Sekarang!
                </a>
            </div>
        </section>

        <section id="contact" class="py-16 md:py-24 bg-white text-gray-800">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl font-playfair-display font-bold text-[#4A2C2A] mb-8">Hubungi Kami</h2>
                <p class="text-lg mb-4">Punya pertanyaan tentang sistem atau ingin memberikan masukan?</p>
                <p class="text-xl font-semibold text-[#A95500] mb-2">Email: support@foodchoicekampus.com</p>
                <p class="text-xl font-semibold text-[#A95500] mb-6">Telepon: (+62) 8123456789</p>
                <p class="text-gray-700">Group 2 Decision Support System, Politeknik Negeri Jakarta</p>
            </div>
        </section>

    </main>

    <footer class="bg-[#4A2C2A] text-white py-8 text-center">
        <div class="container mx-auto px-6">
            <p>&copy; {{ date('Y') }} FoodChoice Kampus. Ditenagai oleh Tuhan yang Maha Esa.</p>
            <div class="flex justify-center space-x-4 mt-4">
                <a href="#" class="text-white hover:text-[#FFD700]"><img src="{{ asset('icons/ig.png') }}" alt="Instagram" class="h-6 w-6"></a>
                <a href="#" class="text-white hover:text-[#FFD700]"><img src="{{ asset('icons/google.png') }}" alt="google" class="h-6 w-6"></a>
                <a href="#" class="text-white hover:text-[#FFD700]"><img src="{{ asset('icons/fb.png') }}" alt="Facebook" class="h-6 w-6"></a>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling untuk navigas
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();

                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);

                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Mobile Menu Toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const closeMobileMenuButton = document.getElementById('close-mobile-menu');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.remove('translate-x-full');
            mobileMenuOverlay.classList.remove('hidden');
        });

        closeMobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.add('translate-x-full');
            mobileMenuOverlay.classList.add('hidden');
        });

        mobileMenuOverlay.addEventListener('click', () => {
            mobileMenu.classList.add('translate-x-full');
            mobileMenuOverlay.classList.add('hidden');
        });

        // Tutup menu mobile saat link di dalamnya diklik
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('translate-x-full');
                mobileMenuOverlay.classList.add('hidden');
            });
        });

        // Intersection Observer untuk animasi saat section terlihat
        const animateElements = document.querySelectorAll('.animate-fade-in-up, .animate-fade-in');

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: '0px',
            threshold: 0.2
        });

        animateElements.forEach(element => {
            element.style.opacity = '0';
            if (element.classList.contains('animate-fade-in-up')) {
                element.style.transform = 'translateY(20px)';
            }
            observer.observe(element);
        });
    </script>
</body>
</html>