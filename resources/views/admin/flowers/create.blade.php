@extends('admin.layouts.app')
@section('title', 'Tambah Bunga Baru')

@section('content')
@php
    $oldOccasions = collect(old('occasions', []))->map(fn ($v) => (string) $v)->values();
    $oldColors = collect(old('colors', []))->map(fn ($v) => (string) $v)->values();
@endphp

<div class="max-w-4xl bg-[#141414] border border-[#262626] rounded-xl p-8 shadow-xl" x-data="{ 
    variants: [],
    addVariant() {
        this.variants.push({ name: '', price: '', image: null });
    },
    removeVariant(index) {
        this.variants.splice(index, 1);
    },
    occasionOpen: false,
    selectedOccasions: @json($oldOccasions),
    colorOpen: false,
    selectedColors: @json($oldColors),
    toggleOccasion(id) {
        const s = String(id);
        this.selectedOccasions = this.selectedOccasions.includes(s)
            ? this.selectedOccasions.filter(x => x !== s)
            : [...this.selectedOccasions, s];
    },
    toggleColor(id) {
        const s = String(id);
        this.selectedColors = this.selectedColors.includes(s)
            ? this.selectedColors.filter(x => x !== s)
            : [...this.selectedColors, s];
    }
}">
    
    @if ($errors->any())
        <div class="bg-red-950/80 border border-red-500 text-red-200 p-4 rounded-md mb-6 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.bunga.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-semibold text-[#A8A29E] mb-2 uppercase tracking-widest">Nama Bunga</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full bg-[#0A0A0A] border border-[#262626] rounded-md p-3 text-sm focus:border-[#C9A24B] focus:ring-1 focus:ring-[#C9A24B] text-[#F5F0E6]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#A8A29E] mb-2 uppercase tracking-widest">Kategori</label>
                <select name="category_id" required class="w-full bg-[#0A0A0A] border border-[#262626] rounded-md p-3 text-sm focus:border-[#C9A24B] text-[#F5F0E6]">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Blok Harga & Tagging SPR (Acara & Warna) -->
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-[#A8A29E] mb-2 uppercase tracking-widest">Harga Utama / Dasar (Rp)</label>
                    <input type="number" name="price" value="{{ old('price') }}" required
                           class="w-full bg-[#0A0A0A] border border-[#262626] rounded-md p-3 text-sm focus:border-[#C9A24B] text-[#F5F0E6]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#A8A29E] mb-2 uppercase tracking-widest">Harga Diskon (Opsional)</label>
                    <input type="number" name="discount_price" value="{{ old('discount_price') }}"
                           class="w-full bg-[#0A0A0A] border border-[#262626] rounded-md p-3 text-sm focus:border-[#C9A24B] text-[#F5F0E6]">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Dropdown Multi-Select Acara -->
                <div class="relative" @click.outside="occasionOpen = false">
                    <label class="block text-xs font-semibold text-[#A8A29E] mb-2 uppercase tracking-widest">Acara / Momen</label>
                    <button type="button"
                            @click="occasionOpen = !occasionOpen; colorOpen = false"
                            class="w-full bg-[#0A0A0A] border border-[#262626] rounded-md p-3 text-sm text-left flex items-center justify-between gap-2 focus:border-[#C9A24B] text-[#F5F0E6]">
                        <span class="truncate" x-text="selectedOccasions.length ? selectedOccasions.length + ' acara dipilih' : 'Pilih Acara (bisa lebih dari satu)'"></span>
                        <span class="text-[#A8A29E] text-xs">▾</span>
                    </button>

                    <template x-for="id in selectedOccasions" :key="'occ-input-' + id">
                        <input type="hidden" name="occasions[]" :value="id">
                    </template>

                    <div x-show="occasionOpen" x-cloak
                         class="absolute z-30 mt-1.5 w-full bg-[#121212] border border-[#262626] rounded-md shadow-2xl max-h-56 overflow-y-auto py-1">
                        @forelse($occasions ?? [] as $occ)
                            <label class="flex items-center gap-2.5 px-3.5 py-2 text-sm text-[#F5F0E6] hover:bg-[#1E1E1E] cursor-pointer">
                                <input type="checkbox"
                                       value="{{ $occ->id }}"
                                       :checked="selectedOccasions.includes('{{ $occ->id }}')"
                                       @change="toggleOccasion('{{ $occ->id }}')"
                                       class="rounded border-[#3A3A3A] bg-[#0A0A0A] text-[#C9A24B] focus:ring-[#C9A24B]">
                                <span>{{ $occ->name }}</span>
                            </label>
                        @empty
                            <p class="px-3.5 py-2 text-xs text-[#A8A29E]">Belum ada data acara.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Dropdown Multi-Select Warna -->
                <div class="relative" @click.outside="colorOpen = false">
                    <label class="block text-xs font-semibold text-[#A8A29E] mb-2 uppercase tracking-widest">Warna / Nuansa</label>
                    <button type="button"
                            @click="colorOpen = !colorOpen; occasionOpen = false"
                            class="w-full bg-[#0A0A0A] border border-[#262626] rounded-md p-3 text-sm text-left flex items-center justify-between gap-2 focus:border-[#C9A24B] text-[#F5F0E6]">
                        <span class="truncate" x-text="selectedColors.length ? selectedColors.length + ' warna dipilih' : 'Pilih Warna (bisa lebih dari satu)'"></span>
                        <span class="text-[#A8A29E] text-xs">▾</span>
                    </button>

                    <template x-for="id in selectedColors" :key="'col-input-' + id">
                        <input type="hidden" name="colors[]" :value="id">
                    </template>

                    <div x-show="colorOpen" x-cloak
                         class="absolute z-30 mt-1.5 w-full bg-[#121212] border border-[#262626] rounded-md shadow-2xl max-h-56 overflow-y-auto py-1">
                        @forelse($colors ?? [] as $col)
                            <label class="flex items-center gap-2.5 px-3.5 py-2 text-sm text-[#F5F0E6] hover:bg-[#1E1E1E] cursor-pointer">
                                <input type="checkbox"
                                       value="{{ $col->id }}"
                                       :checked="selectedColors.includes('{{ $col->id }}')"
                                       @change="toggleColor('{{ $col->id }}')"
                                       class="rounded border-[#3A3A3A] bg-[#0A0A0A] text-[#C9A24B] focus:ring-[#C9A24B]">
                                <span>{{ $col->name }}</span>
                            </label>
                        @empty
                            <p class="px-3.5 py-2 text-xs text-[#A8A29E]">Belum ada data warna.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#A8A29E] mb-2 uppercase tracking-widest">Deskripsi</label>
            <textarea name="description" rows="4" required class="w-full bg-[#0A0A0A] border border-[#262626] rounded-md p-3 text-sm focus:border-[#C9A24B] text-[#F5F0E6]">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-semibold text-[#A8A29E] mb-2 uppercase tracking-widest">Status</label>
                <select name="status" class="w-full bg-[#0A0A0A] border border-[#262626] rounded-md p-3 text-sm focus:border-[#C9A24B] text-[#F5F0E6]">
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active (Tampil)</option>
                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="sold_out" {{ old('status') == 'sold_out' ? 'selected' : '' }}>Sold Out (Habis)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#A8A29E] mb-2 uppercase tracking-widest">Foto Utama Produk (Bisa banyak)</label>
                <input type="file" name="images[]" multiple accept="image/*" class="w-full bg-[#0A0A0A] border border-[#262626] rounded-md p-2.5 text-sm text-[#A8A29E] file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#C9A24B] file:text-black hover:file:bg-[#E3C16F]">
            </div>
        </div>

        <!-- Bagian Varian / Model Pilihan -->
        <div class="border-t border-[#262626] pt-6 mt-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h3 class="text-base font-serif text-[#C9A24B]">Varian / Model Pilihan (Opsional)</h3>
                    <p class="text-xs text-[#A8A29E]">Tambahkan varian seperti A, B, C beserta harga dan gambar modelnya (opsional).</p>
                </div>
                <button type="button" @click="addVariant()" class="px-3 py-1.5 bg-[#262626] text-[#F5F0E6] text-xs font-semibold rounded hover:bg-[#C9A24B] hover:text-black transition">
                    + Tambah Varian
                </button>
            </div>

            <div class="space-y-4">
                <template x-for="(variant, index) in variants" :key="index">
                    <div class="flex flex-col md:flex-row gap-4 items-center p-4 bg-[#0A0A0A] rounded-lg border border-[#262626]">
                        <div class="w-full md:w-1/4">
                            <label class="block text-[10px] text-[#A8A29E] mb-1 uppercase tracking-wider">Nama/Label (cth: A)</label>
                            <input type="text" :name="`variants[${index}][name]`" x-model="variant.name" placeholder="A" required class="w-full bg-[#141414] border border-[#262626] rounded p-2 text-sm text-white">
                        </div>
                        
                        <div class="w-full md:w-1/4">
                            <label class="block text-[10px] text-[#A8A29E] mb-1 uppercase tracking-wider">Harga (Rp)</label>
                            <input type="number" :name="`variants[${index}][price]`" x-model="variant.price" placeholder="50000" required class="w-full bg-[#141414] border border-[#262626] rounded p-2 text-sm text-white">
                        </div>

                        <div class="w-full md:w-2/4">
                            <label class="block text-[10px] text-[#A8A29E] mb-1 uppercase tracking-wider">Gambar Model Ini (Opsional)</label>
                            <input type="file" :name="`variants[${index}][image]`" accept="image/*" class="w-full text-xs text-[#A8A29E] file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#C9A24B] file:text-black">
                        </div>

                        <button type="button" @click="removeVariant(index)" class="text-red-400 hover:text-red-300 md:mt-5 text-sm font-bold px-2 py-1">
                            ✕
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex justify-end gap-4 pt-4 border-t border-[#262626]">
            <a href="{{ route('admin.bunga.index') }}" class="px-6 py-2.5 border border-[#262626] text-[#A8A29E] rounded-md hover:text-white transition">Batal</a>
            <button type="submit" class="bg-[#C9A24B] text-black font-bold px-6 py-2.5 rounded-md hover:bg-[#E3C16F] transition">Simpan Produk</button>
        </div>
    </form>
</div>
@endsection