<x-app-layout>

    <div class="py-12" style="background-color: #DED8D0;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#F5EFE6] sm:rounded-lg shadow-xl">
                <div class="p-6 lg:p-8">

                    {{-- Hero Section / Header Utama --}}
                    <div class="relative bg-cover bg-center rounded-lg overflow-hidden mb-12"
                         style="background-image: url('{{ asset('assets/katsu.jpg') }}'); min-height: 300px;">
                        <div class="absolute inset-0 bg-black opacity-40 rounded-lg"></div>
                        <div
                            class="relative z-10 p-8 text-center text-white flex flex-col justify-center items-center h-full">
                            <h1 class="text-5xl font-extrabold mb-4 drop-shadow-lg">
                                Ingin Makan Apa Hari Ini?
                            </h1>
                            <p class="text-xl mb-8 max-w-2xl drop-shadow-md">
                                Dapatkan rekomendasi makanan terbaik yang paling cocok dengan selera dan kriteria Anda!
                            </p>
                            <a href="{{ route('user.recommendation') }}"
                                class="inline-block bg-[#A95500] hover:bg-[white] text-white hover:text-[#A95500] font-semibold px-8 py-4 rounded-lg shadow-md text-lg transition duration-300 ease-in-out transform hover:scale-105">
                                Mulai Rekomendasikan Makananmu Sekarang →
                            </a>
                        </div>
                    </div>

                    {{-- Section Menu Makan Siang --}}
                    <h2 class="text-3xl font-bold text-[#4A2C2A] mb-8 text-center">Menu Makan Siang Untukmu</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                        {{-- Card Nasi Goreng --}}
                        <div
                            x-data="{ open: false }"
                            @click="open = !open"
                            class="relative bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 cursor-pointer"
                        >
                            <!-- Gambar -->
                            <div class="relative w-full h-40 overflow-hidden">
                                <img src="{{ asset('assets/fried-rice.jpg') }}" alt="Nasi Goreng"
                                    class="w-full h-full object-cover rounded-t-xl">

                                <!-- Overlay deskripsi dengan animasi slide up -->
                                <div
                                    x-show="open"
                                    x-transition:enter="transition transform duration-300"
                                    x-transition:enter-start="translate-y-full opacity-0"
                                    x-transition:enter-end="translate-y-0 opacity-100"
                                    x-transition:leave="transition transform duration-300"
                                    x-transition:leave-start="translate-y-0 opacity-100"
                                    x-transition:leave-end="translate-y-full opacity-0"
                                    class="absolute bottom-0 left-0 w-full bg-white text-md text-gray-700 p-2 opacity-85"
                                    style="border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;" 
                                    >
                                    Nasi goreng klasik dengan telur, ayam, dan sayuran segar. <br>
                                    <span class="text-sm text-gray-500">Harga: Rp 15.000</span>
                                </div>
                            </div>

                            <!-- Nama Makanan -->
                            <div class="p-4 text-center">
                                <p class="font-semibold text-[#5C4033] text-lg mb-2">Nasi Goreng</p>
                            </div>
                        </div>

                        {{-- Card Ayam Asam Manis --}}
                        <div
                            x-data="{ open: false }"
                            @click="open = !open"
                            class="relative bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 cursor-pointer"
                        >
                            <!-- Gambar -->
                            <div class="relative w-full h-40 overflow-hidden">
                                <img src="{{ asset('assets/ayam-asamanis.jpg') }}" alt="Ayam Asam Manis"
                                    class="w-full h-full object-cover rounded-t-xl">

                                <!-- Overlay deskripsi dengan animasi slide up -->
                                <div
                                    x-show="open"
                                    x-transition:enter="transition transform duration-300"
                                    x-transition:enter-start="translate-y-full opacity-0"
                                    x-transition:enter-end="translate-y-0 opacity-100"
                                    x-transition:leave="transition transform duration-300"
                                    x-transition:leave-start="translate-y-0 opacity-100"
                                    x-transition:leave-end="translate-y-full opacity-0"
                                    class="absolute bottom-0 left-0 w-full bg-white text-md text-gray-700 p-2 opacity-85"
                                    style="border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;" 
                                    >
                                    Potongan ayam fillet digoreng renyah, disiram saus asam manis yang segar. <br>
                                    <span class="text-sm text-gray-500">Harga: Rp 16.000</span>
                                </div>
                            </div>

                            <!-- Nama Makanan -->
                            <div class="p-4 text-center">
                                <p class="font-semibold text-[#5C4033] text-lg mb-2">Ayam Asam Manis</p>
                            </div>
                        </div>
    
                        {{-- Card Bakso --}}
                        <div
                            x-data="{ open: false }"
                            @click="open = !open"
                            class="relative bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 cursor-pointer"
                        >
                            <!-- Gambar -->
                            <div class="relative w-full h-40 overflow-hidden">
                                <img src="{{ asset('assets/Bakso.jpg') }}" alt="Bakso"
                                    class="w-full h-full object-cover rounded-t-xl">

                                <!-- Overlay deskripsi dengan animasi slide up -->
                                <div
                                    x-show="open"
                                    x-transition:enter="transition transform duration-300"
                                    x-transition:enter-start="translate-y-full opacity-0"
                                    x-transition:enter-end="translate-y-0 opacity-100"
                                    x-transition:leave="transition transform duration-300"
                                    x-transition:leave-start="translate-y-0 opacity-100"
                                    x-transition:leave-end="translate-y-full opacity-0"
                                    class="absolute bottom-0 left-0 w-full bg-white text-md text-gray-700 p-2 opacity-85"
                                    style="border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;" 
                                    >
                                    Bakso urat atau halus dengan kuah kaldu sapi yang gurih, toping lengkap. <br>
                                    <span class="text-sm text-gray-500">Harga: Rp 12.000</span>
                                </div>
                            </div>

                            <!-- Nama Makanan -->
                            <div class="p-4 text-center">
                                <p class="font-semibold text-[#5C4033] text-lg mb-2">Bakso</p>
                            </div>
                        </div>

                        {{-- Card Teriyaki --}}
                        <div
                            x-data="{ open: false }"
                            @click="open = !open"
                            class="relative bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 cursor-pointer"
                        >
                            <!-- Gambar -->
                            <div class="relative w-full h-40 overflow-hidden">
                                <img src="{{ asset('assets/teriyaki.jpg') }}" alt="Teriyaki"
                                    class="w-full h-full object-cover rounded-t-xl">

                                <!-- Overlay deskripsi dengan animasi slide up -->
                                <div
                                    x-show="open"
                                    x-transition:enter="transition transform duration-300"
                                    x-transition:enter-start="translate-y-full opacity-0"
                                    x-transition:enter-end="translate-y-0 opacity-100"
                                    x-transition:leave="transition transform duration-300"
                                    x-transition:leave-start="translate-y-0 opacity-100"
                                    x-transition:leave-end="translate-y-full opacity-0"
                                    class="absolute bottom-0 left-0 w-full bg-white text-md text-gray-700 p-2 opacity-85"
                                    style="border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;" 
                                    >
                                    Daging ayam atau sapi yang dimasak dengan saus teriyaki manis gurih. <br>
                                    <span class="text-sm text-gray-500">Harga: Rp 15.000</span>
                                </div>
                            </div>

                            <!-- Nama Makanan -->
                            <div class="p-4 text-center">
                                <p class="font-semibold text-[#5C4033] text-lg mb-2">Teriyaki</p>
                            </div>
                        </div>

                        {{-- Card Teriyaki --}}
                        <div
                            x-data="{ open: false }"
                            @click="open = !open"
                            class="relative bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 cursor-pointer"
                        >
                            <!-- Gambar -->
                            <div class="relative w-full h-40 overflow-hidden">
                                <img src="{{ asset('assets/mie-im.jpg') }}" alt="Mie Ayam"
                                    class="w-full h-full object-cover rounded-t-xl">

                                <!-- Overlay deskripsi dengan animasi slide up -->
                                <div
                                    x-show="open"
                                    x-transition:enter="transition transform duration-300"
                                    x-transition:enter-start="translate-y-full opacity-0"
                                    x-transition:enter-end="translate-y-0 opacity-100"
                                    x-transition:leave="transition transform duration-300"
                                    x-transition:leave-start="translate-y-0 opacity-100"
                                    x-transition:leave-end="translate-y-full opacity-0"
                                    class="absolute bottom-0 left-0 w-full bg-white text-md text-gray-700 p-2 opacity-85"
                                    style="border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;" 
                                    >
                                    Daging ayam atau sapi yang dimasak dengan saus teriyaki manis gurih. <br>
                                    <span class="text-sm text-gray-500">Harga: Rp 13.000</span>
                                </div>
                            </div>

                            <!-- Nama Makanan -->
                            <div class="p-4 text-center">
                                <p class="font-semibold text-[#5C4033] text-lg mb-2">Mie Ayam</p>
                            </div>
                        </div>

                        {{-- Card Ayam Geprek --}}
                        <div
                            x-data="{ open: false }"
                            @click="open = !open"
                            class="relative bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 cursor-pointer"
                        >
                            <!-- Gambar -->
                            <div class="relative w-full h-40 overflow-hidden">
                                <img src="{{ asset('assets/ayam-geprek.jpg') }}" alt="Ayam Geprek"
                                    class="w-full h-full object-cover rounded-t-xl">

                                <!-- Overlay deskripsi dengan animasi slide up -->
                                <div
                                    x-show="open"
                                    x-transition:enter="transition transform duration-300"
                                    x-transition:enter-start="translate-y-full opacity-0"
                                    x-transition:enter-end="translate-y-0 opacity-100"
                                    x-transition:leave="transition transform duration-300"
                                    x-transition:leave-start="translate-y-0 opacity-100"
                                    x-transition:leave-end="translate-y-full opacity-0"
                                    class="absolute bottom-0 left-0 w-full bg-white text-md text-gray-700 p-2 opacity-85"
                                    style="border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;" 
                                    >
                                    Ayam goreng krispi dengan sambal geprek pedas nampol. Cocok untuk pecinta pedas! <br>
                                    <span class="text-sm text-gray-500">Harga: Rp 15.000</span>
                                </div>
                            </div>

                            <!-- Nama Makanan -->
                            <div class="p-4 text-center">
                                <p class="font-semibold text-[#5C4033] text-lg mb-2">Ayam Geprek</p>
                            </div>
                        </div>
        
                        {{-- Card Ayam Penyet --}}
                        <div
                            x-data="{ open: false }"
                            @click="open = !open"
                            class="relative bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 cursor-pointer"
                        >
                            <!-- Gambar -->
                            <div class="relative w-full h-40 overflow-hidden">
                                <img src="{{ asset('assets/penyet.jpg') }}" alt="Ayam Penyet"
                                    class="w-full h-full object-cover rounded-t-xl">

                                <!-- Overlay deskripsi dengan animasi slide up -->
                                <div
                                    x-show="open"
                                    x-transition:enter="transition transform duration-300"
                                    x-transition:enter-start="translate-y-full opacity-0"
                                    x-transition:enter-end="translate-y-0 opacity-100"
                                    x-transition:leave="transition transform duration-300"
                                    x-transition:leave-start="translate-y-0 opacity-100"
                                    x-transition:leave-end="translate-y-full opacity-0"
                                    class="absolute bottom-0 left-0 w-full bg-white text-md text-gray-700 p-2 opacity-85"
                                    style="border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;" 
                                    >
                                    Ayam goreng empuk yang dipenyet dengan sambal terasi khas. <br>
                                    <span class="text-sm text-gray-500">Harga: Rp 15.000</span>
                                </div>
                            </div>

                            <!-- Nama Makanan -->
                            <div class="p-4 text-center">
                                <p class="font-semibold text-[#5C4033] text-lg mb-2">Ayam Penyet</p>
                            </div>
                        </div>

                        {{-- Card Indomie --}}
                        <div
                            x-data="{ open: false }"
                            @click="open = !open"
                            class="relative bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 cursor-pointer"
                        >
                            <!-- Gambar -->
                            <div class="relative w-full h-40 overflow-hidden">
                                <img src="{{ asset('assets/indomie.jpeg') }}" alt="Indomie"
                                    class="w-full h-full object-cover rounded-t-xl">

                                <!-- Overlay deskripsi dengan animasi slide up -->
                                <div
                                    x-show="open"
                                    x-transition:enter="transition transform duration-300"
                                    x-transition:enter-start="translate-y-full opacity-0"
                                    x-transition:enter-end="translate-y-0 opacity-100"
                                    x-transition:leave="transition transform duration-300"
                                    x-transition:leave-start="translate-y-0 opacity-100"
                                    x-transition:leave-end="translate-y-full opacity-0"
                                    class="absolute bottom-0 left-0 w-full bg-white text-md text-gray-700 p-2 opacity-85"
                                    style="border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;" 
                                    >
                                    Indomie goreng original dengan telur mata sapi dan taburan bawang goreng. <br>
                                    <span class="text-sm text-gray-500">Harga: Rp 10.000</span>
                                </div>
                            </div>

                            <!-- Nama Makanan -->
                            <div class="p-4 text-center">
                                <p class="font-semibold text-[#5C4033] text-lg mb-2">Indomie</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>