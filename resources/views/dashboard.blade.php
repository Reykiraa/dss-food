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
                            <a href="{{ route('user.input') }}"
                                class="inline-block bg-[#A95500] hover:bg-[#8a4600] text-white font-semibold px-8 py-4 rounded-lg shadow-md text-lg transition duration-300 ease-in-out transform hover:scale-105">
                                Mulai Rekomendasikan Makananmu Sekarang →
                            </a>
                        </div>
                    </div>

                    {{-- Section Menu Makan Siang --}}
                    <h2 class="text-3xl font-bold text-[#4A2C2A] mb-8 text-center">Menu Makan Siang Untukmu</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                        {{-- Card Nasi Goreng --}}
                        <div class="bg-white rounded-xl shadow-md transition-all duration-200 hover:shadow-lg cursor-pointer"
                             x-data="{ open: false }" @click="open = !open">
                            <img src="{{ asset('assets/fried-rice.jpg') }}" alt="Nasi Goreng"
                                class="rounded-t-xl w-full h-40 object-cover">
                            <div class="p-4">
                                <p class="text-center font-semibold text-[#5C4033] text-lg mb-2">Nasi Goreng</p>
                                <div x-show="open" x-collapse.duration.500ms>
                                    <p class="text-sm text-gray-600 leading-relaxed text-center mt-2">
                                        Nasi goreng klasik dengan telur, ayam, dan sayuran segar. Pilihan sempurna untuk makan siang cepat dan lezat.
                                    </p>
                                    <p class="text-center text-xs text-gray-500 mt-2">
                                        Harga: Rp 20.000
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Card Ayam Asam Manis --}}
                        <div class="bg-white rounded-xl shadow-md transition-all duration-200 hover:shadow-lg cursor-pointer"
                             x-data="{ open: false }" @click="open = !open">
                            <img src="{{ asset('assets/ayam-asamanis.jpg') }}" alt="Ayam Asam Manis"
                                class="rounded-t-xl w-full h-40 object-cover">
                            <div class="p-4">
                                <p class="text-center font-semibold text-[#5C4033] text-lg mb-2">Ayam Asam Manis</p>
                                <div x-show="open" x-collapse.duration.500ms>
                                    <p class="text-sm text-gray-600 leading-relaxed text-center mt-2">
                                        Potongan ayam fillet digoreng renyah, disiram saus asam manis yang segar.
                                    </p>
                                    <p class="text-center text-xs text-gray-500 mt-2">
                                        Harga: Rp 28.000
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Card Bakso --}}
                        <div class="bg-white rounded-xl shadow-md transition-all duration-200 hover:shadow-lg cursor-pointer"
                             x-data="{ open: false }" @click="open = !open">
                            <img src="{{ asset('assets/bakso.jpg') }}" alt="Bakso"
                                class="rounded-t-xl w-full h-40 object-cover">
                            <div class="p-4">
                                <p class="text-center font-semibold text-[#5C4033] text-lg mb-2">Bakso</p>
                                <div x-show="open" x-collapse.duration.500ms>
                                    <p class="text-sm text-gray-600 leading-relaxed text-center mt-2">
                                        Bakso urat atau halus dengan kuah kaldu sapi yang gurih, toping lengkap.
                                    </p>
                                    <p class="text-center text-xs text-gray-500 mt-2">
                                        Harga: Rp 15.000
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Card Teriyaki --}}
                        <div class="bg-white rounded-xl shadow-md transition-all duration-200 hover:shadow-lg cursor-pointer"
                             x-data="{ open: false }" @click="open = !open">
                            <img src="{{ asset('assets/teriyaki.jpg') }}" alt="Teriyaki"
                                class="rounded-t-xl w-full h-40 object-cover">
                            <div class="p-4">
                                <p class="text-center font-semibold text-[#5C4033] text-lg mb-2">Teriyaki</p>
                                <div x-show="open" x-collapse.duration.500ms>
                                    <p class="text-sm text-gray-600 leading-relaxed text-center mt-2">
                                        Daging ayam atau sapi yang dimasak dengan saus teriyaki manis gurih.
                                    </p>
                                    <p class="text-center text-xs text-gray-500 mt-2">
                                        Harga: Rp 30.000
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Card Mie Ayam --}}
                        <div class="bg-white rounded-xl shadow-md transition-all duration-200 hover:shadow-lg cursor-pointer"
                             x-data="{ open: false }" @click="open = !open">
                            <img src="{{ asset('assets/mie-im.jpg') }}" alt="Mie Ayam"
                                class="rounded-t-xl w-full h-40 object-cover">
                            <div class="p-4">
                                <p class="text-center font-semibold text-[#5C4033] text-lg mb-2">Mie Ayam</p>
                                <div x-show="open" x-collapse.duration.500ms>
                                    <p class="text-sm text-gray-600 leading-relaxed text-center mt-2">
                                        Mie kenyal dengan topping ayam cincang gurih dan pangsit kriuk.
                                    </p>
                                    <p class="text-center text-xs text-gray-500 mt-2">
                                        Harga: Rp 18.000
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Card Ayam Geprek --}}
                        <div class="bg-white rounded-xl shadow-md transition-all duration-200 hover:shadow-lg cursor-pointer"
                             x-data="{ open: false }" @click="open = !open">
                            <img src="{{ asset('assets/ayam-geprek.jpg') }}" alt="Ayam Geprek"
                                class="rounded-t-xl w-full h-40 object-cover">
                            <div class="p-4">
                                <p class="text-center font-semibold text-[#5C4033] text-lg mb-2">Ayam Geprek</p>
                                <div x-show="open" x-collapse.duration.500ms>
                                    <p class="text-sm text-gray-600 leading-relaxed text-center mt-2">
                                        Ayam goreng krispi dengan sambal geprek pedas nampol. Cocok untuk pecinta pedas!
                                    </p>
                                    <p class="text-center text-xs text-gray-500 mt-2">
                                        Harga: Rp 25.000
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Card Ayam Penyet --}}
                        <div class="bg-white rounded-xl shadow-md transition-all duration-200 hover:shadow-lg cursor-pointer"
                             x-data="{ open: false }" @click="open = !open">
                            <img src="{{ asset('assets/penyet.jpg') }}" alt="Ayam Penyet"
                                class="rounded-t-xl w-full h-40 object-cover">
                            <div class="p-4">
                                <p class="text-center font-semibold text-[#5C4033] text-lg mb-2">Ayam Penyet</p>
                                <div x-show="open" x-collapse.duration.500ms>
                                    <p class="text-sm text-gray-600 leading-relaxed text-center mt-2">
                                        Ayam goreng empuk yang dipenyet dengan sambal terasi khas.
                                    </p>
                                    <p class="text-center text-xs text-gray-500 mt-2">
                                        Harga: Rp 22.000
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Card Indomie --}}
                        <div class="bg-white rounded-xl shadow-md transition-all duration-200 hover:shadow-lg cursor-pointer"
                             x-data="{ open: false }" @click="open = !open">
                            <img src="{{ asset('assets/indomie.jpeg') }}" alt="Indomie"
                                class="rounded-t-xl w-full h-40 object-cover">
                            <div class="p-4">
                                <p class="text-center font-semibold text-[#5C4033] text-lg mb-2">Indomie</p>
                                <div x-show="open" x-collapse.duration.500ms>
                                    <p class="text-sm text-gray-600 leading-relaxed text-center mt-2">
                                        Indomie goreng original dengan telur mata sapi dan taburan bawang goreng.
                                    </p>
                                    <p class="text-center text-xs text-gray-500 mt-2">
                                        Harga: Rp 12.000
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>