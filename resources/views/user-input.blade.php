<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#4A2C2A] leading-tight">
            {{ __('Pesan Makananmu Sekarang!') }}
        </h2>
    </x-slot>

    <div class="py-12" style="background-color: #DED8D0;">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#F5EFE6] overflow-hidden shadow-xl sm:rounded-lg" x-data="{ loading: false, showRecommendation: false, recommendedFood: null }">
                <div class="p-6 lg:p-8 border-b border-[#DED8D0]">
                    <h1 class="text-4xl font-extrabold text-[#4A2C2A] mb-4 text-center">
                        Makan Apa Hari Ini Ganteng?
                    </h1>
                    <p class="text-center text-[#5C4033] mb-8 max-w-2xl mx-auto">
                        Isi beberapa detail di bawah ini dan kami akan merekomendasikan hidangan kopi yang paling pas untukmu!
                    </p>

                    <form action="#" method="POST" class="space-y-6" @submit.prevent="loading = true; setTimeout(() => { showRecommendation = true; loading = false; recommendedFood = { name: 'Ayam Geprek', image: '/assets/ayam-geprek.jpg' }; }, 5000);">
                        @csrf

                        {{-- Section Estimasi Pembelian --}}
                        <div class="bg-white p-6 rounded-lg shadow-sm">
                            <label for="estimasi_pembelian" class="block text-lg font-medium text-[#4A2C2A] mb-2">
                                Berapa anggaran pembelianmu?
                            </label>
                            <div class="relative mt-1 rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <span class="text-gray-500 sm:text-sm">Rp</span>
                                </div>
                                <input type="number" id="estimasi_pembelian" name="estimasi_pembelian"
                                            placeholder="Cth: 25000"
                                            class="block w-full pl-10 pr-12 py-2 border border-[#DED8D0] rounded-md text-[#5C4033] placeholder-[#A0937D] focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm">
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-gray-500 sm:text-sm">.00</span>
                                </div>
                            </div>
                        </div>

                        {{-- Section Waktu Maksimal --}}
                        <div class="bg-white p-6 rounded-lg shadow-sm">
                            <label for="waktu_maksimal" class="block text-lg font-medium text-[#4A2C2A] mb-2">
                                Berapa lama waktu maksimal makananmu hingga jadi?
                            </label>
                            <div class="relative mt-1 rounded-md shadow-sm">
                                <input type="number" id="waktu_maksimal" name="waktu_maksimal"
                                            placeholder="Cth: 30"
                                            class="block w-full pr-12 py-2 border border-[#DED8D0] rounded-md text-[#5C4033] placeholder-[#A0937D] focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm">
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-gray-500 sm:text-sm">menit</span>
                                </div>
                            </div>
                        </div>

                        {{-- Section Kriteria Penilaian --}}
                        <div class="bg-white p-6 rounded-lg shadow-sm">
                            <flux:text class="text-xs">Skala 1-5 digunakana sebagai (1: Sangat Buruk, 2: Buruk, 3: Biasa saja, 4: Baik, 5: Sangat Baik)</flux:text>
                            <p class="block text-lg font-medium text-[#4A2C2A] mb-4">
                                Beri skor 1-5 untuk kriteria berikut untuk menentukan makananmu:
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
                                @foreach(['Rasa', 'Porsi', 'Gizi', 'Kebersihan'] as $kriteria)
                                <div class="flex items-center justify-between">
                                    <label for="{{ strtolower($kriteria) }}" class="text-[#5C4033] text-base">
                                        {{ $kriteria }}
                                    </label>
                                    <input type="number" id="{{ strtolower($kriteria) }}" name="{{ strtolower($kriteria) }}"
                                                min="1" max="5" placeholder="1-5"
                                                class="w-24 px-3 py-2 border border-[#DED8D0] rounded-md text-[#5C4033] placeholder-[#A0937D] text-center focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm">
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Tombol Submit --}}
                        <div class="pt-6 text-center">
                            <button type="submit"
                                        class="inline-flex items-center px-8 py-3 border border-transparent rounded-md font-semibold text-base text-white uppercase tracking-wider
                                                bg-[#7A4C3C] hover:bg-[#6A3C2C] focus:outline-none focus:ring-2 focus:ring-[#7A4C3C] focus:ring-offset-2 focus:ring-offset-[#DED8D0] transition ease-in-out duration-150">
                                Dapatkan Rekomendasi
                                <svg class="ml-2 -mr-1 w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                            </button>
                        </div>
                    </form>

                    <div x-show="loading"
                            class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-30">
                        <div class="bg-white p-8 rounded-xl shadow-xl w-[90%] max-w-md text-center">
                            <h2 class="text-2xl font-bold text-[#2A1E1E] mb-2">Tunggu sebentar ya ganteng</h2>
                            <p class="text-[#4A2C2A] mb-6">Kami sedang memproses rekomendasi menu terbaik untukmu</p>
                            <div class="flex justify-center mb-4">
                                <svg class="animate-spin h-12 w-12 text-[#7A4C3C]" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                            </div>
                            <p class="text-[#5C4033] mb-4">sedang memproses...</p>
                            <button @click="loading = false; showRecommendation = false;"
                                        class="px-6 py-2 bg-red-500 text-white rounded-full shadow hover:bg-red-600">
                                Batalkan
                            </button>
                        </div>
                    </div>

                    <div x-show="showRecommendation"
                            class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-30">
                        <div class="bg-[#F5EFE6] rounded-xl shadow-xl w-[90%] max-w-md p-6">
                            <div class="flex justify-end">
                                <button @click="showRecommendation = false" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <div class="flex flex-col items-center justify-center mt-4">
                                <img :src="recommendedFood ? recommendedFood.image : ''" alt="" class="w-48 h-48 rounded-full object-cover shadow-md mb-4">
                                <h2 class="text-2xl font-semibold text-[#4A2C2A] mb-2" x-text="recommendedFood ? recommendedFood.name : 'Makanan Rekomendasi'"></h2>
                                <p class="text-center text-[#5C4033] mb-4">Menu ini dipilih berdasarkan data kriteria yang kamu isi sebelumnya, selamat makan siang ya!</p>
                                <button @click="showRecommendation = false" class="bg-[#7A4C3C] hover:bg-[#6A3C2C] text-white font-bold py-3 px-6 rounded-full focus:outline-none focus:shadow-outline transition ease-in-out duration-150">
                                    Oke, Terima Kasih!
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>