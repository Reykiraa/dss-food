<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Illuminate\Support\Collection;

new #[Layout('components.layouts.app')] #[Title("Master Data Alternatif")] class extends Component {
    public Collection $alternatives;
    public array $criteria;
    public array $criteriaLabels;

    public bool $showAddEditModal = false;
    public bool $showDeleteModal = false;
    public ?int $editingAlternativeId = null;
    public ?int $deletingAlternativeId = null;

    public string $alternativeName = '';
    public array $alternativeValues = []; // [ 'C1' => null, 'C2' => null, ... ]

    public function mount(): void
    {
        // Define criteria codes and their display labels
        $this->criteria = ['C1', 'C2', 'C3', 'C4', 'C5', 'C6'];
        $this->criteriaLabels = [
            'C1' => 'Harga (Rp)',
            'C2' => 'Waktu Saji (menit)',
            'C3' => 'Rasa (1-5)',
            'C4' => 'Porsi (1-5)',
            'C5' => 'Gizi (1-5)',
            'C6' => 'Kebersihan (1-5)',
        ];

        // Initialize alternativeValues structure
        foreach ($this->criteria as $criterion) {
            $this->alternativeValues[$criterion] = null;
        }

        // Sample data - in a real application, you would load this from a database
        $this->alternatives = collect([
            [
                'id' => 1,
                'name' => 'Nasi Goreng Spesial',
                'values' => ['C1' => 25000, 'C2' => 15, 'C3' => 5, 'C4' => 4, 'C5' => 3, 'C6' => 4],
            ],
            [
                'id' => 2,
                'name' => 'Ayam Bakar Madu',
                'values' => ['C1' => 35000, 'C2' => 25, 'C3' => 4, 'C4' => 5, 'C5' => 4, 'C6' => 5],
            ],
            [
                'id' => 3,
                'name' => 'Soto Ayam Lamongan',
                'values' => ['C1' => 20000, 'C2' => 20, 'C3' => 4, 'C4' => 3, 'C5' => 3, 'C6' => 4],
            ],
        ]);
    }

    private function resetForm(): void
    {
        $this->alternativeName = '';
        foreach ($this->criteria as $criterion) {
            $this->alternativeValues[$criterion] = null;
        }
        $this->editingAlternativeId = null;
    }

    public function openAddModal(): void
    {
        $this->resetForm();
        $this->showAddEditModal = true;
    }

    public function openEditModal(int $id): void
    {
        $alternative = $this->alternatives->firstWhere('id', $id);
        if ($alternative) {
            $this->editingAlternativeId = $id;
            $this->alternativeName = $alternative['name'];
            $this->alternativeValues = $alternative['values'];
            $this->showAddEditModal = true;
        }
    }

    public function saveAlternative(): void
    {
        // Basic validation
        $this->validate([
            'alternativeName' => 'required|string|min:3',
            'alternativeValues.C1' => 'required|numeric|min:0', // Harga
            'alternativeValues.C2' => 'required|numeric|min:0', // Waktu Saji
            'alternativeValues.C3' => 'required|numeric|min:1|max:5', // Rasa
            'alternativeValues.C4' => 'required|numeric|min:1|max:5', // Porsi
            'alternativeValues.C5' => 'required|numeric|min:1|max:5', // Gizi
            'alternativeValues.C6' => 'required|numeric|min:1|max:5', // Kebersihan
        ]);

        if ($this->editingAlternativeId !== null) {
            // Update existing alternative
            $this->alternatives = $this->alternatives->map(function ($alt) {
                if ($alt['id'] === $this->editingAlternativeId) {
                    $alt['name'] = $this->alternativeName;
                    $alt['values'] = $this->alternativeValues;
                }
                return $alt;
            });
            // session()->flash('message', 'Alternatif berhasil diperbarui.');
        } else {
            // Add new alternative
            $newId = $this->alternatives->isNotEmpty() ? $this->alternatives->max('id') + 1 : 1;
            $this->alternatives->push([
                'id' => $newId,
                'name' => $this->alternativeName,
                'values' => $this->alternativeValues,
            ]);
            // session()->flash('message', 'Alternatif berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function openDeleteModal(int $id): void
    {
        $this->deletingAlternativeId = $id;
        $this->showDeleteModal = true;
    }

    public function confirmDelete(): void
    {
        $this->alternatives = $this->alternatives->filter(fn($alt) => $alt['id'] !== $this->deletingAlternativeId)->values();
        // session()->flash('message', 'Alternatif berhasil dihapus.');
        $this->closeModal();
    }

    public function closeModal(): void
    {
        $this->showAddEditModal = false;
        $this->showDeleteModal = false;
        $this->resetForm();
        $this->deletingAlternativeId = null;
    }

    // Helper to get validation error messages for criterion inputs
    public function getError($field)
    {
        // This is a simplified way. For complex error messages, you might need a more robust solution.
        // Livewire's default error handling with $errors->first() in the blade is usually sufficient.
        // This is more for custom logic if needed.
        return $this->getErrorBag()->first($field);
    }

    protected function messages()
    {
        $messages = [
            'alternativeName.required' => 'Nama alternatif tidak boleh kosong.',
            'alternativeName.min' => 'Nama alternatif minimal 3 karakter.',
        ];
        foreach ($this->criteria as $crit) {
            $label = $this->criteriaLabels[$crit] ?? $crit;
            $messages["alternativeValues.{$crit}.required"] = "Nilai untuk {$label} tidak boleh kosong.";
            $messages["alternativeValues.{$crit}.numeric"] = "Nilai untuk {$label} harus berupa angka.";
            $messages["alternativeValues.{$crit}.min"] = "Nilai untuk {$label} minimal :min.";
            if (in_array($crit, ['C3', 'C4', 'C5', 'C6'])) { // Criteria with max value
                 $messages["alternativeValues.{$crit}.max"] = "Nilai untuk {$label} maksimal :max.";
            }
        }
        return $messages;
    }


    public function with(): array
    {
        return [
            'alternativesData' => $this->alternatives,
            'criteriaHeaders' => $this->criteria,
            'criteriaDisplayLabels' => $this->criteriaLabels,
        ];
    }
};

?>

<div class="py-12" style="background-color: #DED8D0;">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-[#F5EFE6] overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 lg:p-8 border-b border-[#DED8D0]">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-bold text-[#4A2C2A]">
                        Master Data Alternatif
                    </h1>
                    <button wire:click="openAddModal"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-sm text-white bg-[#7A4C3C] hover:bg-[#6A3C2C] focus:outline-none focus:ring-2 focus:ring-[#7A4C3C] focus:ring-offset-2 focus:ring-offset-[#DED8D0] transition ease-in-out duration-150">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Tambah Alternatif
                    </button>
                </div>

                {{-- Success Message --}}
                {{-- @if (session()->has('message'))
                    <div class="mb-4 p-3 rounded-lg bg-green-200 text-green-800 text-sm">
                        {{ session('message') }}
                    </div>
                @endif --}}

                {{-- Table Data Alternatif --}}
                <div class="overflow-x-auto bg-white rounded-lg shadow">
                    <table class="min-w-full divide-y divide-[#DED8D0]">
                        <thead class="bg-[#EAE0D5]">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-[#4A2C2A] uppercase tracking-wider">
                                    No
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-[#4A2C2A] uppercase tracking-wider">
                                    Nama Alternatif
                                </th>
                                @foreach ($criteriaHeaders as $criterion)
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-[#4A2C2A] uppercase tracking-wider">
                                    {{ $criteriaDisplayLabels[$criterion] ?? $criterion }}
                                </th>
                                @endforeach
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-[#4A2C2A] uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-[#EAE0D5]">
                            @forelse ($alternativesData as $index => $alternative)
                            <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-[#F9F5F0]' }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#5C4033]">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-[#5C4033]">{{ $alternative['name'] }}</td>
                                @foreach ($criteriaHeaders as $criterion)
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#5C4033]">
                                    {{ $alternative['values'][$criterion] ?? '-' }}
                                </td>
                                @endforeach
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button wire:click="openEditModal({{ $alternative['id'] }})"
                                        class="text-[#7A4C3C] hover:text-[#4A2C2A] mr-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" viewBox="0 0 20 20" fill="currentColor">
                                          <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                          <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                        </svg>
                                        Edit
                                    </button>
                                    <button wire:click="openDeleteModal({{ $alternative['id'] }})"
                                        class="text-red-600 hover:text-red-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" viewBox="0 0 20 20" fill="currentColor">
                                          <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ count($criteriaHeaders) + 3 }}" class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500">
                                    Tidak ada data alternatif.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Add/Edit Modal --}}
    @if ($showAddEditModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            {{-- Background overlay --}}
            <div wire:click="closeModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

            {{-- Modal panel --}}
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-[#F5EFE6] rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form wire:submit.prevent="saveAlternative">
                    <div class="bg-[#F5EFE6] px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-[#4A2C2A]" id="modal-title">
                                    {{ $editingAlternativeId ? 'Edit Alternatif' : 'Tambah Alternatif Baru' }}
                                </h3>
                                <div class="mt-4 space-y-4">
                                    <div>
                                        <label for="alternativeName" class="block text-sm font-medium text-[#5C4033]">Nama Alternatif</label>
                                        <input type="text" wire:model.defer="alternativeName" id="alternativeName"
                                            class="mt-1 block w-full py-2 px-3 border border-[#DED8D0] rounded-md shadow-sm focus:outline-none focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm text-[#5C4033] placeholder-[#A0937D]"
                                            placeholder="Contoh: Ayam Geprek">
                                        @error('alternativeName') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                                    </div>

                                    @foreach ($criteria as $criterionCode)
                                    <div>
                                        <label for="alternativeValue_{{ $criterionCode }}" class="block text-sm font-medium text-[#5C4033]">
                                            {{ $criteriaLabels[$criterionCode] ?? $criterionCode }}
                                        </label>
                                        <input type="number" wire:model.defer="alternativeValues.{{ $criterionCode }}" id="alternativeValue_{{ $criterionCode }}"
                                            step="{{ in_array($criterionCode, ['C1', 'C2']) ? '1' : '1' }}" {{-- C1, C2 can be larger numbers, others 1-5 --}}
                                            min="{{ in_array($criterionCode, ['C3','C4','C5','C6']) ? '1' : '0' }}"
                                            max="{{ in_array($criterionCode, ['C3','C4','C5','C6']) ? '5' : '' }}"
                                            class="mt-1 block w-full py-2 px-3 border border-[#DED8D0] rounded-md shadow-sm focus:outline-none focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm text-[#5C4033] placeholder-[#A0937D]"
                                            placeholder="{{ $criteriaLabels[$criterionCode] ?? $criterionCode }} ({{ in_array($criterionCode, ['C3','C4','C5','C6']) ? '1-5' : 'angka' }})">
                                        @error("alternativeValues.{$criterionCode}") <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-[#EAE0D5] px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#7A4C3C] text-base font-medium text-white hover:bg-[#6A3C2C] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#7A4C3C] sm:ml-3 sm:w-auto sm:text-sm">
                            Simpan
                        </button>
                        <button type="button" wire:click="closeModal"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#7A4C3C] sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if ($showDeleteModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title-delete" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div wire:click="closeModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-[#F5EFE6] rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-[#F5EFE6] px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-[#4A2C2A]" id="modal-title-delete">
                                Hapus Alternatif
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-[#5C4033]">
                                    Apakah Anda yakin ingin menghapus alternatif ini? Tindakan ini tidak dapat dibatalkan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-[#EAE0D5] px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button wire:click="confirmDelete" type="button"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Hapus
                    </button>
                    <button wire:click="closeModal" type="button"
                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#7A4C3C] sm:mt-0 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
