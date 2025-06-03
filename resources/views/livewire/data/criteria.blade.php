<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Illuminate\Support\Collection;
use App\Models\Criteria;

new #[Layout('components.layouts.app')] #[Title("Master Data Kriteria - SPK ARAS")]
    class extends Component {
    public $criterias;

    public bool $showAddEditModal = false;
    public bool $showDeleteModal = false;
    public ?string $editingCriterionId = null;
    public ?string $deletingCriterionId = null;

    public string $criterionCode = '';
    public string $criterionName = '';
    public string $criterionType = 'benefit';
    public ?float $criterionWeight = null;

    public function mount(): void
    {
        $this->loadCriterias();
    }

    public function loadCriterias(): void
    {
        $this->criterias = Criteria::all();
    }

    private function resetForm(): void
    {
        $this->criterionCode = '';
        $this->criterionName = '';
        $this->criterionType = 'benefit';
        $this->criterionWeight = null;
        $this->editingCriterionId = null;
        $this->resetValidation();
    }

    public function openAddModal(): void
    {
        $this->resetForm();
        $this->showAddEditModal = true;
    }

    public function openEditModal(int $id): void
    {
        $criterion = Criteria::find($id);
        if ($criterion) {
            $this->editingCriterionId = $criterion->id;
            $this->criterionCode = $criterion->code;
            $this->criterionName = $criterion->label;
            $this->criterionType = $criterion->attribute;
            $this->criterionWeight = $criterion->weight;
            $this->showAddEditModal = true;
        }
    }

    public function saveCriterion(): void
    {
        $rules = [
            'criterionCode' => 'required|string|max:10',
            'criterionName' => 'required|string|min:3|max:255',
            'criterionType' => 'required|in:benefit,cost',
            'criterionWeight' => 'required|numeric|min:0.01|max:1.00',
        ];

        if (!$this->editingCriterionId) {
            $rules['criterionCode'] .= '|unique:criterias,code';
            $rules['criterionName'] .= '|unique:criterias,label'; 
        } else {
            $rules['criterionName'] .= '|unique:criterias,label,' . $this->editingCriterionId;
        }

        $this->validate($rules, [
            'criterionCode.required' => 'Kode kriteria wajib diisi.',
            'criterionCode.unique' => 'Kode kriteria sudah ada.',
            'criterionCode.max' => 'Kode kriteria maksimal 10 karakter.',
            'criterionName.required' => 'Nama kriteria wajib diisi.',
            'criterionName.min' => 'Nama kriteria minimal 3 karakter.',
            'criterionName.max' => 'Nama kriteria maksimal 255 karakter.',
            'criterionName.unique' => 'Nama kriteria sudah ada.',
            'criterionType.required' => 'Jenis kriteria wajib dipilih.',
            'criterionType.in' => 'Jenis kriteria tidak valid.',
            'criterionWeight.required' => 'Bobot kriteria wajib diisi.',
            'criterionWeight.numeric' => 'Bobot kriteria harus berupa angka.',
            'criterionWeight.min' => 'Bobot kriteria minimal 0.01.',
            'criterionWeight.max' => 'Bobot kriteria maksimal 1.00.',
        ]);

        if ($this->editingCriterionId !== null) {
            $criterion = Criteria::find($this->editingCriterionId);
            if ($criterion) {
                $criterion->update([
                    'label' => $this->criterionName,
                    'attribute' => $this->criterionType,
                    'weight' => $this->criterionWeight,
                ]);
                session()->flash('message', 'Kriteria berhasil diperbarui!');
            }
        } else {
            Criteria::create([
                'code' => $this->criterionCode,
                'label' => $this->criterionName,
                'attribute' => $this->criterionType,
                'weight' => $this->criterionWeight,
            ]);
            session()->flash('message', 'Kriteria berhasil ditambahkan!');
        }

        $this->closeModal();
        $this->loadCriterias();
    }

    public function openDeleteModal(int $id): void
    {
        $this->deletingCriterionId = $id;
        $this->showDeleteModal = true;
    }

    public function confirmDelete(): void
    {
        $criterion = Criteria::find($this->deletingCriterionId);
        if ($criterion) {
            $criterion->delete();
            session()->flash('message', 'Kriteria berhasil dihapus!');
        }
        $this->closeModal();
        $this->loadCriterias();
    }

    public function closeModal(): void
    {
        $this->showAddEditModal = false;
        $this->showDeleteModal = false;
        $this->resetForm();
        $this->deletingCriterionId = null;
    }

    protected function messages()
    {
        return [
            'criterionCode.required' => 'Kode kriteria tidak boleh kosong.',
            'criterionCode.unique' => 'Kode kriteria sudah ada.',
            'criterionCode.max' => 'Kode kriteria maksimal 10 karakter.',
            'criterionName.required' => 'Nama kriteria tidak boleh kosong.',
            'criterionName.min' => 'Nama kriteria minimal 3 karakter.',
            'criterionName.max' => 'Nama kriteria maksimal 255 karakter.',
            'criterionName.unique' => 'Nama kriteria sudah ada.',
            'criterionType.required' => 'Jenis kriteria harus dipilih.',
            'criterionType.in' => 'Jenis kriteria tidak valid.',
            'criterionWeight.required' => 'Bobot kriteria tidak boleh kosong.',
            'criterionWeight.numeric' => 'Bobot kriteria harus angka.',
            'criterionWeight.min' => 'Bobot kriteria minimal 0.01.',
            'criterionWeight.max' => 'Bobot kriteria maksimal 1.00.',
        ];
    }

    public function with(): array
    {
        return [
            'criteria' => $this->criterias,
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
                        Master Data Kriteria (SPK ARAS)
                    </h1>
                    <button wire:click="openAddModal"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-sm text-white bg-[#7A4C3C] hover:bg-[#6A3C2C] focus:outline-none focus:ring-2 focus:ring-[#7A4C3C] focus:ring-offset-2 focus:ring-offset-[#DED8D0] transition ease-in-out duration-150">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                clip-rule="evenodd" />
                        </svg>
                        Tambah Kriteria
                    </button>
                </div>

                {{-- Success Message --}}
                @if (session()->has('message'))
                    <div class="mb-4 p-3 rounded-lg bg-green-200 text-green-800 text-sm">
                        {{ session('message') }}
                    </div>
                @endif

                {{-- Table Data Kriteria --}}
                <div class="overflow-x-auto bg-white rounded-lg shadow">
                    <table class="min-w-full divide-y divide-[#DED8D0]">
                        <thead class="bg-[#EAE0D5]">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-[#4A2C2A] uppercase tracking-wider">
                                    No</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-[#4A2C2A] uppercase tracking-wider">
                                    Kode</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-[#4A2C2A] uppercase tracking-wider">
                                    Nama Kriteria</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-[#4A2C2A] uppercase tracking-wider">
                                    Jenis</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-[#4A2C2A] uppercase tracking-wider">
                                    Bobot</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-[#4A2C2A] uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-[#EAE0D5]">
                            @forelse ($criterias as $index => $criterion)
                                <tr class="{{ $index % 2 == 0 ? 'bg-white' : 'bg-[#F9F5F0]' }}">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-[#5C4033]">{{ $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-[#5C4033]">
                                        {{ $criterion->code }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-[#5C4033]">{{ $criterion->label }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-[#5C4033] capitalize">
                                        {{ $criterion->attribute }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-[#5C4033]">
                                        {{ number_format($criterion->weight, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button wire:click="openEditModal({{ $criterion->id }})"
                                            class="text-[#7A4C3C] hover:text-[#4A2C2A] mr-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline"
                                                viewBox="0 0 20 20" fill="currentColor">
                                                <path
                                                    d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd"
                                                    d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Edit
                                        </button>
                                        <button wire:click="openDeleteModal({{ $criterion->id }})"
                                            class="text-red-600 hover:text-red-800">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline"
                                                viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500">
                                        Tidak ada data kriteria.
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
                <div wire:click="closeModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                    aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div
                    class="inline-block align-bottom bg-[#F5EFE6] rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form wire:submit.prevent="saveCriterion">
                        <div class="bg-[#F5EFE6] px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start w-full">
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                    <h3 class="text-lg leading-6 font-medium text-[#4A2C2A]" id="modal-title">
                                        {{ $editingCriterionId ? 'Edit Kriteria' : 'Tambah Kriteria Baru' }}
                                    </h3>
                                    <div class="mt-4 space-y-4">
                                        <div>
                                            <label for="criterionCode" class="block text-sm font-medium text-[#5C4033]">Kode
                                                Kriteria</label>
                                            <input type="text" wire:model.defer="criterionCode" id="criterionCode" {{ $editingCriterionId ? 'disabled' : '' }}
                                                class="mt-1 block w-full py-2 px-3 border border-[#DED8D0] rounded-md shadow-sm focus:outline-none focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm text-[#5C4033] placeholder-[#A0937D] {{ $editingCriterionId ? 'bg-gray-100' : '' }}"
                                                placeholder="Cth: C1">
                                            @error('criterionCode') <span class="text-xs text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div>
                                            <label for="criterionName" class="block text-sm font-medium text-[#5C4033]">Nama
                                                Kriteria</label>
                                            <input type="text" wire:model.defer="criterionName" id="criterionName"
                                                class="mt-1 block w-full py-2 px-3 border border-[#DED8D0] rounded-md shadow-sm focus:outline-none focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm text-[#5C4033] placeholder-[#A0937D]"
                                                placeholder="Cth: Harga">
                                            @error('criterionName') <span class="text-xs text-red-500">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div>
                                            <label for="criterionType"
                                                class="block text-sm font-medium text-[#5C4033]">Jenis Kriteria</label>
                                            <select wire:model.defer="criterionType" id="criterionType"
                                                class="mt-1 block w-full py-2 px-3 border border-[#DED8D0] bg-white rounded-md shadow-sm focus:outline-none focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm text-[#5C4033]">
                                                <option value="benefit">Benefit</option>
                                                <option value="cost">Cost</option>
                                            </select>
                                            @error('criterionType') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                                        </div>
                                        <div>
                                            <label for="criterionWeight"
                                                class="block text-sm font-medium text-[#5C4033]">Bobot Kriteria</label>
                                            <input type="number" step="0.01" wire:model.defer="criterionWeight"
                                                id="criterionWeight"
                                                class="mt-1 block w-full py-2 px-3 border border-[#DED8D0] rounded-md shadow-sm focus:outline-none focus:ring-[#7A4C3C] focus:border-[#7A4C3C] sm:text-sm text-[#5C4033] placeholder-[#A0937D]"
                                                placeholder="Cth: 0.25 (antara 0.01-1.00)">
                                            @error('criterionWeight') <span
                                                class="text-xs text-red-500">{{ $message }}</span> @enderror
                                        </div>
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
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title-delete" role="dialog"
            aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div wire:click="closeModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                    aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div
                    class="inline-block align-bottom bg-[#F5EFE6] rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-[#F5EFE6] px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-[#4A2C2A]" id="modal-title-delete">
                                    Hapus Kriteria
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-[#5C4033]">
                                        Apakah Anda yakin ingin menghapus kriteria ini? Tindakan ini tidak dapat dibatalkan.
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