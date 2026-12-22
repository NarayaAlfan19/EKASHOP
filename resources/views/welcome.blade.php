<!DOCTYPE html>
<html lang="id" x-data="catalogApp()">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog EKASHOP</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}?v=2">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        function catalogApp() {
            return {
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
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @js(csrf_token()),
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
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-luxury { font-family: 'Cormorant Garamond', Georgia, serif; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0A0A0A; }
        ::-webkit-scrollbar-thumb { background: #262626; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #C9A24B; }
    </style>
</head>
<body class="bg-[#090909] text-[#F5F0E6] antialiased selection:bg-[#C9A24B] selection:text-black">

    <!-- Navbar -->
    <nav class="border-b border-[#242424] bg-[#090909]/85 backdrop-blur-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-20">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/logo.jpeg') }}"
                     alt="Logo EKASHOP"
                     class="h-9 w-9 rounded-full object-cover border border-[#C9A24B]/50 bg-[#090909]"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <span class="hidden w-9 h-9 rounded-full border border-[#C9A24B]/50 bg-[#C9A24B]/10 items-center justify-center text-[#C9A24B] font-luxury text-lg font-bold group-hover:bg-[#C9A24B] group-hover:text-black transition">
                    E
                </span>
                <span class="font-luxury text-3xl font-semibold tracking-[0.2em] bg-gradient-to-r from-[#C9A24B] via-[#E8CC7D] to-[#C9A24B] bg-clip-text text-transparent">
                    EKASHOP
                </span>
            </a>

            <div class="flex items-center gap-3 sm:gap-5">
                <button type="button"
                        @click="openRecommender()"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-[#C9A24B] to-[#E3C16F] text-black font-semibold px-4 py-2.5 rounded-full hover:brightness-105 transition text-xs uppercase tracking-wider shadow-[0_4px_20px_rgba(201,162,75,0.25)] cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                    </svg>
                    <span>Bantu Saya Memilih</span>
                </button>

                <a href="{{ route('cart.index') }}" class="relative p-2.5 rounded-full border border-[#242424] bg-[#121212] text-[#A8A29E] hover:text-[#C9A24B] hover:border-[#C9A24B]/50 transition duration-300 group flex items-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    
                    @php
                        $cartCount = collect(session()->get('cart', []))->sum('quantity');
                    @endphp

                    @if($cartCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 h-5 min-w-[20px] px-1 bg-[#C9A24B] text-black text-[10px] font-bold flex items-center justify-center rounded-full shadow-md">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    <!-- Notifikasi Flash Message -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div class="bg-emerald-950/80 border border-emerald-500/60 text-emerald-200 p-4 rounded-xl text-sm flex items-center justify-between shadow-lg">
                <span>{{ session('success') }}</span>
                <a href="{{ route('cart.index') }}" class="underline font-bold hover:text-white transition">Lihat Keranjang →</a>
            </div>
        </div>
    @endif

    <!-- Hero Section (Lebih Ringkas & Mewah) -->
    <header class="relative overflow-hidden border-b border-[#1F1F1F] bg-[radial-gradient(ellipse_at_top,_#1B1710_0%,_#090909_70%)] py-12 md:py-16 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full border border-[#C9A24B]/30 bg-[#C9A24B]/5 text-[#C9A24B] text-[11px] uppercase tracking-[0.22em] mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#C9A24B]"></span>
                Koleksi Rangkaian Eksklusif
            </div>

            <h1 class="font-luxury text-4xl sm:text-5xl md:text-6xl font-semibold text-[#F5F0E6] leading-tight tracking-tight">
                Momen Indah, <span class="italic font-normal text-[#C9A24B]">Bunga Sempurna</span>
            </h1>

            <p class="text-[#A8A29E] max-w-xl mx-auto mt-4 text-sm sm:text-base font-light leading-relaxed">
                Temukan rangkaian bunga segar maupun artificial yang dirangkai sepenuh hati untuk setiap momen berharga Anda.
            </p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <button type="button"
                        @click="openRecommender()"
                        class="px-6 py-2.5 rounded-full bg-[#161616] hover:bg-[#1f1b13] text-[#E3C16F] border border-[#C9A24B]/40 text-xs uppercase tracking-widest font-semibold transition cursor-pointer">
                    Bingung Memilih? Coba Rekomendasi
                </button>
                <a href="#katalog-produk"
                   class="px-6 py-2.5 rounded-full text-[#A8A29E] hover:text-[#F5F0E6] text-xs uppercase tracking-widest transition">
                    Jelajahi Katalog ↓
                </a>
            </div>
        </div>
    </header>

    <!-- Main Catalog -->
    <main id="katalog-produk" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col lg:flex-row gap-8 relative">
        
        <!-- Sidebar Filter -->
        <aside class="w-full lg:w-72 shrink-0">
            <form action="{{ route('home') }}" method="GET" class="bg-[#121212] border border-[#222222] rounded-2xl p-5 sticky top-24 shadow-2xl">
                <div class="flex items-center justify-between border-b border-[#222222] pb-4 mb-5">
                    <h2 class="font-luxury text-2xl font-semibold text-[#C9A24B] flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filter Pencarian
                    </h2>
                    @if(request()->anyFilled(['search', 'category', 'occasion', 'branch', 'sort']))
                        <a href="{{ route('home') }}" class="text-[11px] text-[#A8A29E] hover:text-[#C9A24B] underline">Reset</a>
                    @endif
                </div>
                
                <div class="space-y-4">
                    <!-- Pencarian -->
                    <div>
                        <label class="block text-[11px] font-semibold text-[#A8A29E] mb-1.5 uppercase tracking-wider">Kata Kunci</label>
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama bunga atau tag..." 
                                   class="w-full bg-[#0A0A0A] border border-[#262626] rounded-xl pl-9 pr-3 py-2.5 text-sm focus:border-[#C9A24B] focus:outline-none text-[#F5F0E6] placeholder-[#A8A29E]/40 transition">
                            <svg class="w-4 h-4 text-[#A8A29E]/50 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-[11px] font-semibold text-[#A8A29E] mb-1.5 uppercase tracking-wider">Kategori</label>
                        <div class="relative">
                            <select name="category" class="w-full bg-[#0A0A0A] border border-[#262626] rounded-xl px-3.5 py-2.5 pr-9 text-sm focus:border-[#C9A24B] focus:outline-none text-[#F5F0E6] cursor-pointer appearance-none transition">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c->slug }}" {{ request('category') == $c->slug ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                            <svg class="w-4 h-4 text-[#A8A29E] pointer-events-none absolute right-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    <!-- Acara -->
                    <div>
                        <label class="block text-[11px] font-semibold text-[#A8A29E] mb-1.5 uppercase tracking-wider">Acara</label>
                        <div class="relative">
                            <select name="occasion" class="w-full bg-[#0A0A0A] border border-[#262626] rounded-xl px-3.5 py-2.5 pr-9 text-sm focus:border-[#C9A24B] focus:outline-none text-[#F5F0E6] cursor-pointer appearance-none transition">
                                <option value="">Semua Acara</option>
                                @foreach($occasions as $o)
                                    <option value="{{ $o->slug }}" {{ request('occasion') == $o->slug ? 'selected' : '' }}>{{ $o->name }}</option>
                                @endforeach
                            </select>
                            <svg class="w-4 h-4 text-[#A8A29E] pointer-events-none absolute right-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    <!-- Cabang -->
                    <div>
                        <label class="block text-[11px] font-semibold text-[#A8A29E] mb-1.5 uppercase tracking-wider">Ketersediaan Cabang</label>
                        <div class="relative">
                            <select name="branch" class="w-full bg-[#0A0A0A] border border-[#262626] rounded-xl px-3.5 py-2.5 pr-9 text-sm focus:border-[#C9A24B] focus:outline-none text-[#F5F0E6] cursor-pointer appearance-none transition">
                                <option value="">Semua Cabang</option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}" {{ request('branch') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                @endforeach
                            </select>
                            <svg class="w-4 h-4 text-[#A8A29E] pointer-events-none absolute right-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    <!-- Urutkan -->
                    <div>
                        <label class="block text-[11px] font-semibold text-[#A8A29E] mb-1.5 uppercase tracking-wider">Urutkan</label>
                        <div class="relative">
                            <select name="sort" class="w-full bg-[#0A0A0A] border border-[#262626] rounded-xl px-3.5 py-2.5 pr-9 text-sm focus:border-[#C9A24B] focus:outline-none text-[#F5F0E6] cursor-pointer appearance-none transition">
                                <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                                <option value="termurah" {{ request('sort') == 'termurah' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="termahal" {{ request('sort') == 'termahal' ? 'selected' : '' }}>Harga Tertinggi</option>
                            </select>
                            <svg class="w-4 h-4 text-[#A8A29E] pointer-events-none absolute right-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-2.5 mt-6 pt-5 border-t border-[#222222]">
                    <button type="submit" class="w-full bg-gradient-to-r from-[#C9A24B] to-[#E3C16F] text-black font-bold py-2.5 rounded-xl hover:brightness-105 transition duration-300 text-xs uppercase tracking-wider shadow-[0_4px_15px_rgba(201,162,75,0.2)] cursor-pointer">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('home') }}" class="w-full text-center border border-[#262626] text-[#A8A29E] font-medium py-2 rounded-xl hover:border-[#A8A29E]/50 hover:text-[#F5F0E6] transition duration-300 text-xs">
                        Reset Filter
                    </a>
                </div>
            </form>
        </aside>

        <!-- Product Grid Section -->
        <section class="flex-1 min-w-0">
            <!-- Quick Category Pills & Info Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-[#1F1F1F]">
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <a href="{{ route('home', request()->except(['category', 'page'])) }}"
                       class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-medium transition {{ !request('category') ? 'bg-[#C9A24B] text-black font-semibold' : 'bg-[#141414] text-[#A8A29E] border border-[#242424] hover:border-[#C9A24B]/50 hover:text-[#F5F0E6]' }}">
                        Semua
                    </a>
                    @foreach($categories as $c)
                        <a href="{{ route('home', array_merge(request()->except('page'), ['category' => $c->slug])) }}"
                           class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-medium transition {{ request('category') == $c->slug ? 'bg-[#C9A24B] text-black font-semibold' : 'bg-[#141414] text-[#A8A29E] border border-[#242424] hover:border-[#C9A24B]/50 hover:text-[#F5F0E6]' }}">
                            {{ $c->name }}
                        </a>
                    @endforeach
                </div>

                <p class="text-xs text-[#A8A29E] shrink-0">
                    Menampilkan <span class="text-[#F5F0E6] font-semibold">{{ $flowers->count() }}</span> dari {{ $flowers->total() }} koleksi
                </p>
            </div>

            @if($flowers->isEmpty())
                <div class="min-h-[380px] flex flex-col items-center justify-center py-16 px-4 bg-[#121212] border border-[#242424] rounded-2xl border-dashed">
                    <div class="p-5 bg-[#C9A24B]/10 rounded-full mb-5 border border-[#C9A24B]/20">
                        <svg class="w-12 h-12 text-[#C9A24B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-luxury text-2xl text-[#F5F0E6] mb-2">Bunga tidak ditemukan</h3>
                    <p class="text-[#A8A29E] text-sm text-center max-w-md">Kombinasi pencarian atau filter yang Anda pilih belum tersedia. Silakan ubah kriteria pencarian Anda.</p>
                    <a href="{{ route('home') }}" class="mt-6 px-6 py-2.5 border border-[#C9A24B] text-[#C9A24B] text-xs uppercase tracking-wider font-semibold rounded-full hover:bg-[#C9A24B] hover:text-black transition duration-300">
                        Reset Semua Filter
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($flowers as $flower)
                        <div class="bg-[#121212] border border-[#222222] hover:border-[#C9A24B]/60 hover:-translate-y-1 hover:shadow-[0_12px_35px_rgba(201,162,75,0.08)] transition-all duration-300 rounded-2xl overflow-hidden group flex flex-col">
                            <a href="{{ route('flower.show', $flower->slug) }}" class="flex-grow flex flex-col">
                                <!-- Bingkai gambar rapi agar poster katalog tidak terpotong -->
                                <div class="p-3 pb-0">
                                    <div class="aspect-[4/5] bg-[#181818] rounded-xl relative overflow-hidden flex items-center justify-center border border-[#262626]/80">
                                        @php
                                            $cleanPath = $flower->primaryImage ? str_replace(['public/', 'storage/'], '', $flower->primaryImage->path) : null;
                                        @endphp

                                        @if($cleanPath)
                                            <img src="{{ asset('storage/' . $cleanPath) }}"
                                                 alt="{{ $flower->name }}"
                                                 loading="lazy"
                                                 class="object-contain w-full h-full p-1.5 group-hover:scale-[1.03] transition duration-500 ease-out">
                                        @else
                                            <div class="w-full h-full flex flex-col items-center justify-center text-[#A8A29E]/50">
                                                <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                <span class="text-[10px] tracking-widest uppercase">No Image</span>
                                            </div>
                                        @endif

                                        @if($flower->discount_price)
                                            <span class="absolute top-2.5 right-2.5 bg-[#C9A24B] text-black text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider shadow">
                                                Promo
                                            </span>
                                        @endif
                                        
                                        @if($flower->status === 'sold_out')
                                            <div class="absolute inset-0 bg-black/60 backdrop-blur-[1px] flex items-center justify-center">
                                                <span class="bg-red-950/90 text-red-200 text-xs px-3.5 py-1.5 rounded-full border border-red-800/70 font-semibold tracking-widest uppercase">
                                                    Stok Habis
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="p-5 flex flex-col flex-grow">
                                    <div class="flex items-center justify-between gap-2 mb-1.5">
                                        <span class="text-[10px] text-[#C9A24B]/90 uppercase tracking-[0.18em] font-semibold">
                                            {{ $flower->category->name ?? 'Koleksi' }}
                                        </span>
                                    </div>

                                    <h3 class="font-luxury text-2xl font-semibold leading-snug mb-3 text-[#F5F0E6] group-hover:text-[#C9A24B] transition-colors duration-300 line-clamp-1">
                                        {{ $flower->name }}
                                    </h3>
                                    
                                    <div class="mt-auto pt-3 border-t border-[#1F1F1F] flex items-center justify-between gap-2">
                                        <div>
                                            @if($flower->discount_price)
                                                <p class="text-[#C9A24B] font-semibold text-base">Rp {{ number_format($flower->discount_price, 0, ',', '.') }}</p>
                                                <p class="text-[#A8A29E]/50 text-xs line-through">Rp {{ number_format($flower->price, 0, ',', '.') }}</p>
                                            @else
                                                <p class="text-[#C9A24B] font-semibold text-base">Rp {{ number_format($flower->price, 0, ',', '.') }}</p>
                                            @endif
                                        </div>

                                        <span class="text-[11px] font-medium text-[#A8A29E] group-hover:text-[#C9A24B] transition flex items-center gap-1">
                                            Detail
                                            <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $flowers->links() }}
                </div>
            @endif
        </section>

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
                    <h3 class="font-luxury text-2xl font-semibold text-[#C9A24B]">Bantu Saya Memilih</h3>
                    <p class="text-xs text-[#A8A29E] mt-1">Pilih preferensi atau tulis kebutuhan Anda agar sistem mencocokkan pilihan terbaik.</p>
                </div>
                <button type="button" @click="recommenderOpen = false" class="text-[#A8A29E] hover:text-white text-2xl leading-none">×</button>
            </div>

            <form @submit.prevent="fetchRecommendations()" class="mt-5 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-[#A8A29E] mb-1.5 uppercase tracking-wider">Acara / Momen</label>
                        <select x-model="recForm.occasion" class="w-full bg-[#0A0A0A] border border-[#262626] focus:border-[#C9A24B] rounded-xl px-3 py-2.5 text-sm text-[#F5F0E6]">
                            <option value="">Semua Acara</option>
                            @foreach($occasions as $occ)
                                <option value="{{ $occ->id }}">{{ $occ->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-[#A8A29E] mb-1.5 uppercase tracking-wider">Warna / Nuansa</label>
                        <select x-model="recForm.color" class="w-full bg-[#0A0A0A] border border-[#262626] focus:border-[#C9A24B] rounded-xl px-3 py-2.5 text-sm text-[#F5F0E6]">
                            <option value="">Semua Warna</option>
                            @if(isset($colors))
                                @foreach($colors as $col)
                                    <option value="{{ $col->id }}">{{ $col->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-[#A8A29E] mb-1.5 uppercase tracking-wider">Budget Maksimal (Rp)</label>
                    <select x-model="recForm.max_price" class="w-full bg-[#0A0A0A] border border-[#262626] focus:border-[#C9A24B] rounded-xl px-3 py-2.5 text-sm text-[#F5F0E6]">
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
                           class="w-full bg-[#0A0A0A] border border-[#262626] focus:border-[#C9A24B] rounded-xl px-3 py-2.5 text-sm text-[#F5F0E6]">
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="recommenderOpen = false" class="px-4 py-2 rounded-xl text-sm text-[#A8A29E] hover:text-white">Batal</button>
                    <button type="submit"
                            :disabled="recLoading"
                            class="bg-[#C9A24B] hover:bg-[#E3C16F] text-black font-semibold px-5 py-2 rounded-xl text-sm transition cursor-pointer">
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
                                    <p class="font-luxury text-lg text-[#F5F0E6] truncate" x-text="item.name"></p>
                                    <p class="text-xs text-[#C9A24B] font-semibold" x-text="item.price_formatted"></p>
                                    <p class="text-[11px] text-[#A8A29E] truncate" x-text="item.reason"></p>
                                </div>
                            </div>
                            <a :href="item.url" class="shrink-0 bg-[#C9A24B] hover:bg-[#E3C16F] text-black text-xs font-semibold px-3.5 py-2 rounded-xl transition">
                                Lihat
                            </a>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

</body>
</html>