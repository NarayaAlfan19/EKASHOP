@php
    $cleanPrimaryPath = $flower->primaryImage
        ? str_replace(['public/', 'storage/'], '', $flower->primaryImage->path)
        : null;
    $primaryImgUrl = $cleanPrimaryPath ? asset('storage/' . $cleanPrimaryPath) : '';

    $firstVariant = $flower->variants->first();
    $firstVariantCleanPath = ($firstVariant && $firstVariant->image)
        ? str_replace(['public/', 'storage/'], '', $firstVariant->image)
        : null;

    // Tentukan gambar awal (jika varian pertama punya gambar, pakai itu; jika tidak, pakai gambar utama)
    $initialImg = $firstVariantCleanPath ? asset('storage/' . $firstVariantCleanPath) : $primaryImgUrl;
    $initialPrice = number_format($firstVariant ? $firstVariant->price : ($flower->discount_price ?? $flower->price), 0, ',', '.');
    $initialId = $firstVariant ? $firstVariant->id : '';
@endphp

<!DOCTYPE html>
<html lang="id" x-data="flowerDetailApp()">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $flower->meta_title ?? $flower->name }} - EKASHOP</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}?v=2">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}?v=2">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function flowerDetailApp() {
            return {
                isOpen: false,
                activeImage: @js($initialImg),
                currentPrice: @js($initialPrice),
                selectedVariant: @js((string) $initialId),
                selectVariant(price, image, id) {
                    this.currentPrice = new Intl.NumberFormat('id-ID').format(price);
                    this.activeImage = image;
                    this.selectedVariant = id;
                },
                recommenderOpen: false,
                recLoading: false,
                recResults: [],
                recError: '',
                recForm: {
                    occasion: '',
                    color: '',
                    max_price: '',
                    query: ''
                },
                openRecommender() {
                    this.recommenderOpen = true;
                    if (this.recResults.length === 0) {
                        this.fetchRecommendations();
                    }
                },
                async fetchRecommendations() {
                    this.recLoading = true;
                    this.recError = '';
                    try {
                        const res = await fetch(@js(route('recommendations.flowers')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.recForm)
                        });
                        if (!res.ok) {
                            throw new Error('Gagal memuat rekomendasi (' + res.status + ')');
                        }
                        const data = await res.json();
                        this.recResults = data.recommendations || [];
                    } catch (e) {
                        this.recError = e.message;
                    } finally {
                        this.recLoading = false;
                    }
                }
            };
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#0A0A0A] text-[#F5F0E6] font-sans antialiased selection:bg-[#C9A24B] selection:text-black">

    <!-- Navbar -->
    <header class="bg-[#141414]/95 backdrop-blur-md border-b border-[#262626] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/logo.jpeg') }}"
                     alt="Logo EKASHOP"
                     class="h-9 w-9 rounded-full object-cover border border-[#C9A24B]/50 bg-[#141414]"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <span class="hidden w-9 h-9 rounded-full border border-[#C9A24B]/50 bg-[#C9A24B]/10 items-center justify-center text-[#C9A24B] font-serif text-lg font-bold group-hover:bg-[#C9A24B] group-hover:text-black transition">
                    E
                </span>
                <span class="text-3xl font-serif tracking-widest bg-gradient-to-r from-[#C9A24B] to-[#E3C16F] bg-clip-text text-transparent">
                    EKASHOP
                </span>
            </a>
            
            <div class="flex items-center space-x-5">
                <a href="{{ route('home') }}" class="group inline-flex items-center gap-2.5 px-3.5 py-2 rounded-full border border-[#2D281E] hover:border-[#C9A24B]/60 bg-[#18150E]/60 hover:bg-[#211C11] text-[11px] uppercase tracking-[0.18em] text-[#D6CEBE] hover:text-[#E8CA7A] transition-all duration-200">
                    <span class="w-5 h-5 rounded-full bg-[#C9A24B]/10 group-hover:bg-[#C9A24B]/20 flex items-center justify-center text-[#C9A24B] transition-colors">
                        <svg class="w-3 h-3 group-hover:-translate-x-0.5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </span>
                    <span>Katalog</span>
                </a>

                <a href="{{ route('cart.index') }}" class="relative p-2 text-[#A8A29E] hover:text-[#C9A24B] transition duration-300 group flex items-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    
                    @php
                        $cartCount = collect(session()->get('cart', []))->sum('quantity');
                    @endphp

                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 h-5 w-5 bg-[#C9A24B] text-black text-[10px] font-bold flex items-center justify-center rounded-full shadow-md">
                            {{ $cartCount }}
                        </span>
                    @else
                        <span class="absolute top-0 right-0 h-4 w-4 bg-[#C9A24B] text-black text-[10px] font-bold flex items-center justify-center rounded-full transform scale-0 group-hover:scale-100 transition-transform">0</span>
                    @endif
                </a>
            </div>
        </div>
    </header>

    <!-- Notifikasi Flash Message -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div class="bg-emerald-950/80 border border-emerald-500 text-emerald-200 p-4 rounded-xl text-sm flex items-center justify-between shadow-lg">
                <span>{{ session('success') }}</span>
                <a href="{{ route('cart.index') }}" class="underline font-bold hover:text-white transition">Lihat Keranjang →</a>
            </div>
        </div>
    @endif

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-[#141414] rounded-2xl shadow-xl border border-[#262626] overflow-hidden grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
            
            <!-- Galeri Foto -->
            <div>
                <div class="h-96 bg-[#0A0A0A] rounded-xl overflow-hidden border border-[#262626] flex items-center justify-center relative group">
                    <template x-if="activeImage">
                        <img :src="activeImage" 
                             alt="{{ $flower->name }}" 
                             class="w-full h-full object-cover cursor-pointer hover:scale-105 transition duration-300"
                             @click="isOpen = true">
                    </template>

                    <template x-if="!activeImage">
                        <div class="flex items-center justify-center h-full text-[#A8A29E]/50">No Image Available</div>
                    </template>
                    
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center pointer-events-none text-xs text-[#C9A24B] font-semibold tracking-wider uppercase" x-show="activeImage">
                        Klik untuk memperbesar
                    </div>
                </div>
            </div>

            <!-- Informasi Produk -->
            <div>
                <span class="text-xs uppercase tracking-wider text-[#C9A24B] font-semibold bg-[#0A0A0A] border border-[#C9A24B]/30 px-3 py-1 rounded-full">{{ $flower->category->name ?? 'Koleksi' }}</span>
                <h1 class="text-3xl font-serif text-[#F5F0E6] mt-3">{{ $flower->name }}</h1>
                
                <div class="mt-4 flex items-baseline gap-3">
                    <span class="text-2xl font-bold text-[#C9A24B]">Rp <span x-text="currentPrice"></span></span>
                    @if($flower->discount_price && $flower->variants->count() === 0)
                        <span class="text-[#A8A29E]/60 line-through text-lg">Rp {{ number_format($flower->price, 0, ',', '.') }}</span>
                    @endif
                </div>

                <p class="text-[#A8A29E] mt-6 leading-relaxed">{{ $flower->description }}</p>

                <!-- Pilihan Varian -->
                @if($flower->variants->count() > 0)
                    <div class="mt-6 border-t border-[#262626] pt-6">
                        <label class="block text-xs font-semibold text-[#A8A29E] mb-3 uppercase tracking-widest">
                            Pilih Varian / Model:
                        </label>
                        <div class="flex flex-wrap gap-3">
                            @foreach($flower->variants as $variant)
                                @php
                                    $vClean = $variant->image ? str_replace(['public/', 'storage/'], '', $variant->image) : null;
                                    $variantImgUrl = $vClean ? asset('storage/' . $vClean) : $primaryImgUrl;
                                @endphp
                                <button type="button" 
                                    @click="selectVariant({{ $variant->price }}, '{{ $variantImgUrl }}', '{{ $variant->id }}')"
                                    :class="selectedVariant == '{{ $variant->id }}' ? 'bg-[#C9A24B] text-black font-bold shadow-[0_0_15px_rgba(201,162,75,0.3)]' : 'bg-[#0A0A0A] text-[#F5F0E6] border border-[#262626] hover:border-[#C9A24B]'"
                                    class="px-4 py-2 rounded-lg text-sm transition duration-200">
                                    {{ $variant->name }} (Rp {{ number_format($variant->price, 0, ',', '.') }})
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mt-6 border-t border-[#262626] pt-6 space-y-3">
                    @if($flower->size)
                        <div class="flex items-center text-sm">
                            <span class="font-semibold w-32 text-[#A8A29E]">Ukuran:</span>
                            <span class="text-[#F5F0E6]">{{ $flower->size }}</span>
                        </div>
                    @endif

                    <div class="flex items-start text-sm">
                        <span class="font-semibold w-32 text-[#A8A29E] shrink-0">Acara (Occasion):</span>
                        <span class="text-[#F5F0E6] flex flex-wrap gap-1.5">
                            @forelse($flower->occasions as $occ)
                                <span class="bg-[#0A0A0A] border border-[#262626] text-[#F5F0E6] text-xs px-2 py-1 rounded">{{ $occ->name }}</span>
                            @empty
                                <span class="text-[#A8A29E]/60 text-xs">-</span>
                            @endforelse
                        </span>
                    </div>

                    <div class="flex items-start text-sm">
                        <span class="font-semibold w-32 text-[#A8A29E] shrink-0">Warna:</span>
                        <span class="text-[#F5F0E6] flex flex-wrap items-center gap-2">
                            @forelse($flower->colors as $col)
                                <span class="inline-flex items-center gap-1.5 bg-[#0A0A0A] border border-[#262626] text-xs px-2 py-1 rounded">
                                    <span class="inline-block w-3 h-3 rounded-full" style="background-color: {{ $col->hex ?? '#C9A24B' }}; border: 1px solid #555;"></span>
                                    {{ $col->name }}
                                </span>
                            @empty
                                <span class="text-[#A8A29E]/60 text-xs">-</span>
                            @endforelse
                        </span>
                    </div>
                </div>

                <!-- Tombol Tambah ke Keranjang & Bantu Saya Memilih -->
                <div class="mt-8 space-y-3">
                    <form action="{{ route('cart.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="flower_id" value="{{ $flower->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="variant_id" x-model="selectedVariant">
                        
                        <button type="submit" class="w-full bg-[#C9A24B] hover:bg-[#E3C16F] text-black font-bold py-3.5 px-6 rounded-xl shadow-[0_0_15px_rgba(201,162,75,0.2)] transition duration-300 flex items-center justify-center gap-2 uppercase tracking-wider text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Tambah ke Keranjang
                        </button>
                    </form>

                    <button type="button"
                        @click="openRecommender()"
                        class="w-full bg-[#0A0A0A] hover:bg-[#1c1c1c] text-[#C9A24B] font-semibold py-3 px-6 rounded-xl border border-[#C9A24B]/50 transition duration-300 flex items-center justify-center gap-2 text-sm">
                        <span>Bantu Saya Memilih</span>
                    </button>
                </div>
            </div>

        </div>

        <!-- Produk Terkait -->
        @if($relatedFlowers->count() > 0)
            <div class="mt-16">
                <h3 class="text-2xl font-serif text-[#F5F0E6] mb-6">Produk Terkait</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($relatedFlowers as $rel)
                        @php
                            $relClean = $rel->primaryImage ? str_replace(['public/', 'storage/'], '', $rel->primaryImage->path) : null;
                        @endphp
                        <div class="bg-[#141414] rounded-xl shadow-md hover:shadow-[0_0_25px_rgba(201,162,75,0.05)] transition overflow-hidden border border-[#262626] flex flex-col justify-between">
                            <div class="h-48 bg-[#0A0A0A]">
                                @if($relClean)
                                    <img src="{{ asset('storage/' . $relClean) }}" alt="{{ $rel->name }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="p-4">
                                <h4 class="font-serif text-lg text-[#F5F0E6] line-clamp-1">{{ $rel->name }}</h4>
                                <span class="text-[#C9A24B] font-bold text-sm mt-1 block">Rp {{ number_format($rel->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="p-4 pt-0">
                                <a href="{{ route('flower.show', $rel->slug) }}" class="block w-full text-center bg-[#0A0A0A] hover:bg-[#C9A24B] hover:text-black text-[#C9A24B] font-semibold py-2 rounded-lg border border-[#C9A24B]/30 text-sm transition">Lihat</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </main>

    <!-- MODAL SISTEM PEMBERI REKOMENDASI (SPR) -->
    <div x-show="recommenderOpen"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4 backdrop-blur-sm"
         @click.self="recommenderOpen = false"
         @keydown.escape.window="recommenderOpen = false">

        <div class="bg-[#141414] border border-[#262626] rounded-2xl max-w-2xl w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-[#262626] pb-4">
                <div>
                    <h3 class="text-xl font-serif text-[#C9A24B]">Bantu Saya Memilih</h3>
                    <p class="text-xs text-[#A8A29E] mt-1">Pilih preferensi atau tulis kebutuhan Anda agar sistem mencocokkan pilihan terbaik.</p>
                </div>
                <button type="button" @click="recommenderOpen = false" class="text-[#A8A29E] hover:text-white text-2xl leading-none">×</button>
            </div>

            <form @submit.prevent="fetchRecommendations()" class="mt-5 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-[#A8A29E] mb-1.5 uppercase tracking-wider">Acara / Momen</label>
                        <select x-model="recForm.occasion" class="w-full bg-[#0A0A0A] border border-[#262626] focus:border-[#C9A24B] rounded-lg px-3 py-2.5 text-sm text-[#F5F0E6]">
                            <option value="">Semua Acara</option>
                            @foreach($flower->occasions as $occ)
                                <option value="{{ $occ->id }}">{{ $occ->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-[#A8A29E] mb-1.5 uppercase tracking-wider">Warna Dominan</label>
                        <select x-model="recForm.color" class="w-full bg-[#0A0A0A] border border-[#262626] focus:border-[#C9A24B] rounded-lg px-3 py-2.5 text-sm text-[#F5F0E6]">
                            <option value="">Semua Warna</option>
                            @foreach($flower->colors as $col)
                                <option value="{{ $col->id }}">{{ $col->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-[#A8A29E] mb-1.5 uppercase tracking-wider">Budget Maksimal (Rp)</label>
                    <select x-model="recForm.max_price" class="w-full bg-[#0A0A0A] border border-[#262626] focus:border-[#C9A24B] rounded-lg px-3 py-2.5 text-sm text-[#F5F0E6]">
                        <option value="">Bebas / Semua Harga</option>
                        <option value="100000">≤ Rp 100.000</option>
                        <option value="250000">≤ Rp 250.000</option>
                        <option value="500000">≤ Rp 500.000</option>
                        <option value="1000000">≤ Rp 1.000.000</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-[#A8A29E] mb-1.5 uppercase tracking-wider">Kebutuhan Tambahan (Opsional)</label>
                    <input type="text"
                           x-model="recForm.query"
                           placeholder="Contoh: kado wisuda, buket elegan, warna lembut..."
                           class="w-full bg-[#0A0A0A] border border-[#262626] focus:border-[#C9A24B] rounded-lg px-3 py-2.5 text-sm text-[#F5F0E6]">
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="recommenderOpen = false" class="px-4 py-2 rounded-lg text-sm text-[#A8A29E] hover:text-white">Batal</button>
                    <button type="submit"
                            :disabled="recLoading"
                            class="bg-[#C9A24B] hover:bg-[#E3C16F] text-black font-semibold px-5 py-2 rounded-lg text-sm transition">
                        <span x-show="!recLoading">Cari Rekomendasi</span>
                        <span x-show="recLoading">Mencocokkan...</span>
                    </button>
                </div>
            </form>

            <p x-show="recError" x-text="recError" class="mt-4 text-xs text-red-400"></p>

            <div class="mt-6 border-t border-[#262626] pt-5" x-show="recResults.length > 0">
                <h4 class="text-sm font-semibold text-[#F5F0E6] mb-3">Rekomendasi Terbaik Untuk Anda:</h4>
                <div class="space-y-3">
                    <template x-for="item in recResults" :key="item.id">
                        <div class="flex items-center justify-between bg-[#0A0A0A] border border-[#262626] rounded-xl p-3 gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <img :src="item.image" :alt="item.name" class="w-14 h-14 rounded-lg object-cover bg-[#141414] shrink-0" x-show="item.image">
                                <div class="min-w-0">
                                    <p class="font-serif text-sm text-[#F5F0E6] truncate" x-text="item.name"></p>
                                    <p class="text-xs text-[#C9A24B] font-semibold" x-text="item.price_formatted"></p>
                                    <p class="text-[11px] text-[#A8A29E] truncate" x-text="item.reason"></p>
                                </div>
                            </div>
                            <a :href="item.url" class="shrink-0 bg-[#C9A24B] hover:bg-[#E3C16F] text-black text-xs font-semibold px-3 py-2 rounded-lg transition">
                                Lihat
                            </a>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL LIGHTBOX FULLSCREEN -->
    <div x-show="isOpen" 
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/95 p-4 backdrop-blur-sm"
         @click.self="isOpen = false"
         @keydown.escape.window="isOpen = false">
        
        <div class="relative max-w-5xl w-full max-h-[90vh] flex items-center justify-center">
            <button @click="isOpen = false" class="absolute -top-12 right-0 text-[#F5F0E6] hover:text-[#C9A24B] text-4xl font-light transition">×</button>
            <img :src="activeImage" class="max-w-full max-h-[85vh] object-contain rounded-xl border border-[#C9A24B]/30 shadow-2xl">
        </div>
    </div>

</body>
</html>