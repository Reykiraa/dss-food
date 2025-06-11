<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Makanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="container mx-auto p-4 max-w-lg">
        <div class="mb-8">
            <a href="{{ route('dashboard') }}" class="bg-[#7A4C3C] hover:bg-[#6A3C2C] text-white py-2 px-6 rounded-full text-sm font-semibold transition duration-300">Kembali</a>
        </div>

        <div class="flex flex-col items-center">
            <div class="flex flex-col items-center w-full mb-8">
                {{-- Ganti src dengan path gambar Anda --}}
                <img src="https://placehold.co/150x150/f59e0b/333?text=Ayam+Geprek" alt="Ayam Geprek" class="w-32 h-32 md:w-40 md:h-40 rounded-full object-cover border-4 border-white shadow-lg">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mt-4">
                    #1 Ayam Geprek <span class="text-gray-500 font-semibold">score 920</span>
                </h1>
                <p class="text-gray-500 text-lg mt-1">Best Recomendation</p>
            </div>

            <h2 class="text-xl font-semibold text-gray-700 mb-6">Alternative Recomendation</h2>

            <div class="w-full space-y-3">
                @php
                    // Data dummy untuk ditampilkan, bisa diganti dengan data dari controller
                    $alternatives = [
                        ['rank' => 2, 'name' => 'Telur Gimbal', 'score' => 800, 'image' => 'https://placehold.co/100x100/f59e0b/333?text=Telur+Gimbal'],
                        ['rank' => 3, 'name' => 'Ayam Goreng', 'score' => 650, 'image' => 'https://placehold.co/100x100/f59e0b/333?text=Ayam+Goreng'],
                        ['rank' => 4, 'name' => 'Indomie', 'score' => 500, 'image' => 'https://placehold.co/100x100/f59e0b/333?text=Indomie'],
                    ];
                @endphp

                @foreach ($alternatives as $item)
                <div class="bg-white rounded-xl shadow-md p-4 flex items-center justify-between hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center gap-4">
                        {{-- Ganti src dengan path gambar Anda --}}
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-12 h-12 rounded-full object-cover">
                        <p class="text-lg font-semibold text-gray-800">#{{ $item['rank'] }} {{ $item['name'] }}</p>
                    </div>
                    <span class="text-gray-500 font-medium">score {{ $item['score'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>