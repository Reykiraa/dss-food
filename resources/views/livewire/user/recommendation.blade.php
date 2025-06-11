<?php

namespace App\Livewire;

use App\Models\Alternatives;
use App\Models\AlternativesEvaluations;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] #[Title("Rekomendasi")] class extends Component {

    // 1. Public properties to store form input, with validation rules
    #[Rule('required|numeric|min:5000')]
    public $estimasi_pembelian;

    #[Rule('required|numeric|min:1')]
    public $waktu_maksimal;

    #[Rule('required|numeric|min:1|max:5')]
    public $rasa;

    #[Rule('required|numeric|min:1|max:5')]
    public $porsi;

    #[Rule('required|numeric|min:1|max:5')]
    public $gizi;

    #[Rule('required|numeric|min:1|max:5')]
    public $kebersihan;

    #[Rule('required|in:global,local')]
    public $mode = "global";

    // 2. Public property to hold the recommendation result
    public ?array $result = null;

    /**
     * 3. This method is called when the form is submitted.
     * It contains the recommendation logic.
     */
    public function getRecommendation(): void
    {
        if ($this->mode == "global") {
            $decisionMatrix = Alternatives::getNormalizedWeightedDecisionMatrix();
        } else {
            // First, validate the input
            $this->validate();
            
            $scaled_benefit_sum = $this->rasa + $this->porsi + $this->gizi + $this->kebersihan;

            $hargaTotalNormalized = AlternativesEvaluations::where('criteria_code', '=', 'C1')
                ->get('value')
                ->map(fn($v) => 1 / $v['value'])
                ->sum();
            $waktuTotalNormalized = AlternativesEvaluations::where('criteria_code', '=', 'C2')
                ->get('value')
                ->map(fn($v) => 1 / $v['value'])
                ->sum();
            
            $new_weights = [
                'C1' => (1 / $this->estimasi_pembelian) / $hargaTotalNormalized,
                'C2' => (1 / $this->waktu_maksimal) / $waktuTotalNormalized,
                'C3' => $this->rasa / $scaled_benefit_sum,
                'C4' => $this->porsi / $scaled_benefit_sum,
                'C5' => $this->gizi / $scaled_benefit_sum,
                'C6' => $this->kebersihan / $scaled_benefit_sum,
            ];

            $decisionMatrix = Alternatives::getNormalizedWeightedDecisionMatrix($new_weights);
        }

        $optimalityFunctionS = [];
        foreach ($decisionMatrix as $key => $value) {
            $optimalityFunctionS[$key] = array_sum($value);
        }

        $utilityDegreeK = [];
        foreach($optimalityFunctionS as $i=>$si){
            if($i != 'A0') {
                $utilityDegreeK[$i] = $si / $optimalityFunctionS['A0'];
            }
        }
        arsort($utilityDegreeK);
        $this->result = array_map(fn ($key, $vScore) => [
            'score' => $vScore,
            'alternative' => Alternatives::where('code', '=', $key)->first()
        ], 
        array_keys($utilityDegreeK),
        array_values($utilityDegreeK));
    }
}; ?>

<div class="py-12" style="background-color: #DED8D0;">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-[#F5EFE6] overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 lg:p-8 border-b border-[#DED8D0]">
                <h1 class="text-4xl font-extrabold text-[#4A2C2A] mb-4 text-center">
                    Makan Apa Hari Ini Ganteng?
                </h1>
                <p class="text-center text-[#5C4033] mb-8 max-w-2xl mx-auto">
                    Isi beberapa detail di bawah ini dan kami akan merekomendasikan hidangan yang paling pas untukmu!
                </p>

                {{-- 4. Change form tag to use wire:submit --}}
                <form wire:submit="getRecommendation" class="space-y-6">
                    <div class="flex flex-col">
                        <label class="inline-flex items-center">
                            <input type="radio" class="form-radio" name="mode" value="global" wire:model.live="mode">
                            <span class="ml-2">Gunakan Bobot Global</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" class="form-radio" name="mode" value="local" wire:model.live="mode">
                            <span class="ml-2">Gunakan Preferensi Saya</span>
                        </label>
                        @error('mode') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    @if ($mode == "local")
                    {{-- Section Estimasi Pembelian --}}
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <label for="estimasi_pembelian" class="block text-lg font-medium text-[#4A2C2A] mb-2">
                            Berapa anggaran pembelianmu?
                        </label>
                        <div class="relative mt-1 rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <span class="text-gray-500 sm:text-sm">Rp</span>
                            </div>
                            {{-- 5. Add wire:model to bind input to public property --}}
                            <input wire:model="estimasi_pembelian" type="number" id="estimasi_pembelian"
                                placeholder="Cth: 25000"
                                class="block w-full pl-10 pr-12 py-2 border border-[#DED8D0] rounded-md text-[#5C4033] placeholder-[#A0937D] focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm">
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                <span class="text-gray-500 sm:text-sm">.00</span>
                            </div>
                        </div>
                        @error('estimasi_pembelian') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Section Waktu Maksimal --}}
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <label for="waktu_maksimal" class="block text-lg font-medium text-[#4A2C2A] mb-2">
                            Berapa lama waktu maksimal makananmu hingga jadi?
                        </label>
                        <div class="relative mt-1 rounded-md shadow-sm">
                            {{-- 5. Add wire:model --}}
                            <input wire:model="waktu_maksimal" type="number" id="waktu_maksimal" placeholder="Cth: 30"
                                class="block w-full pr-12 py-2 border border-[#DED8D0] rounded-md text-[#5C4033] placeholder-[#A0937D] focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm">
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                <span class="text-gray-500 sm:text-sm">menit</span>
                            </div>
                        </div>
                         @error('waktu_maksimal') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Section Kriteria Penilaian --}}
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <p class="text-xs text-gray-500">Skala 1-5 (1: Sangat Tidak Penting, 5: Sangat Penting)</p>
                        <p class="block text-lg font-medium text-[#4A2C2A] mb-4">
                            Seberapa penting kriteria berikut dalam menentukan makananmu?
                        </p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
                            @foreach(['Rasa', 'Porsi', 'Gizi', 'Kebersihan'] as $kriteria)
                                <div class="flex items-center justify-between">
                                    <label for="{{ strtolower($kriteria) }}" class="text-[#5C4033] text-base">
                                        {{ $kriteria }}
                                    </label>
                                    {{-- 5. Add wire:model for each criteria --}}
                                    <input wire:model="{{ strtolower($kriteria) }}" type="number" id="{{ strtolower($kriteria) }}"
                                        min="1" max="5" placeholder="1-5"
                                        class="w-24 px-3 py-2 border border-[#DED8D0] rounded-md text-[#5C4033] placeholder-[#A0937D] text-center focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm">
                                </div>
                                @error(strtolower($kriteria)) <span class="text-red-500 text-xs mt-1 md:col-start-2">{{ $message }}</span> @enderror
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Tombol Submit --}}
                    <div class="pt-6 text-center">
                        <button type="submit"
                            class="inline-flex items-center px-8 py-3 border border-transparent rounded-md font-semibold text-base text-white uppercase tracking-wider bg-[#7A4C3C] hover:bg-[#6A3C2C] focus:outline-none focus:ring-2 focus:ring-[#7A4C3C] focus:ring-offset-2 focus:ring-offset-[#DED8D0] transition ease-in-out duration-150">
                            Dapatkan Rekomendasi
                            <svg class="ml-2 -mr-1 w-4 h-4" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </form>

                {{-- 6. Conditionally display the result view --}}
                @if ($result)
                    <div class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-30">
                        <div x-on:click.away="$wire.set('result', null)" class="bg-[#F5EFE6] rounded-xl shadow-xl w-[90%] max-w-md p-6">
                            <div class="flex justify-end">
                                <button @click="$wire.set('result', null)" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <div class="flex flex-col items-center justify-center">
                                <h2 class="text-xl font-semibold text-gray-700 mb-6">Alternative Recomendation</h2>

                                <div class="w-full space-y-3">
                                    @foreach ($result as $item)
                                        <div class="bg-white rounded-xl shadow-md p-4 flex items-center justify-between hover:shadow-lg transition-shadow duration-300">
                                            <div class="flex items-center gap-4">
                                                {{-- Ganti src dengan path gambar Anda --}}
                                                <img src="https://placehold.co/150x150/f59e0b/333?text={{ $item['alternative']->label }}" alt="{{ $item['alternative']->label }}" class="w-12 h-12 rounded-full object-cover">
                                                <p class="text-lg font-semibold text-gray-800">#{{ $loop->iteration }} {{ $item['alternative']->label }}</p>
                                            </div>
                                            <span class="text-gray-500 font-medium">score {{ round($item['score'] * 100, 2) }}%</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>