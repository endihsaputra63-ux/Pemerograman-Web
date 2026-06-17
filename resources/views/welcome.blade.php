<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Boys - Solusi Material Bangunan Terpercaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Space Grotesk', 'sans-serif'] },
                    colors: {
                        brand: { 50: '#fff7ed', 100: '#ffedd5', 200: '#fed7aa', 300: '#fdba74', 400: '#fb923c', 500: '#f97316', 600: '#ea580c', 700: '#c2410c', 800: '#9a3412', 900: '#7c2d12', 950: '#431407' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.5); }
        .dark .glass { background: rgba(17,24,39,0.8); border-color: rgba(255,255,255,0.08); }
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
    </style>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 antialiased" x-data="{
    darkMode: localStorage.getItem('darkMode') === 'true',
    mobileMenu: false,
    donateModal: false,
    cartCount: 0,
    activeKategori: 'Semua',
    testiIndex: 0,
    testimonials: [
        { name: 'Ir. H. Dedy Kusuma', role: 'Kontraktor - Agung Properti', text: 'Material Boys sangat memudahkan pengadaan material proyek. Harga transparan dan pengiriman tepat waktu!', img: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&auto=format&fit=crop' },
        { name: 'Ibu Ratna Astuti', role: 'Renovasi Rumah Pribadi', text: 'Staf sangat ramah dan membantu memilih material yang tepat. Proses pembayaran juga mudah sekali.', img: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&auto=format&fit=crop' },
        { name: 'Pak Budi Santoso', role: 'Developer Perumahan', text: 'Sudah 3 tahun langganan, stok selalu ready dan harga bersaing. Sangat recommended!', img: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop' }
    ]
}" :class="{ 'dark': darkMode }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))">

    <!-- ANNOUNCEMENT BAR -->
    <div class="bg-gradient-to-r from-emerald-700 via-gray-900 to-red-700 text-white text-xs font-medium py-2.5 px-4 text-center relative z-50">
        <span class="inline-flex items-center gap-2">
            <span class="font-bold uppercase tracking-wider text-[10px] bg-white/20 px-2 py-0.5 rounded">🇵🇸 Solidaritas</span>
            <span>2.5% laba bersih kami untuk rekonstruksi Palestina.</span>
            <button @click="donateModal = true" class="underline hover:text-orange-300 font-bold ml-1">Donasi →</button>
        </span>
    </div>

    <!-- NAVBAR -->
    <header class="sticky top-0 z-40 glass border-b border-gray-200/50 dark:border-gray-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5 group">
                <div class="bg-gray-900 dark:bg-orange-600 p-2.5 rounded-2xl shadow-lg group-hover:scale-105 transition">
                    <svg class="w-6 h-6 text-orange-500 dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <span class="font-display font-extrabold text-xl text-gray-900 dark:text-white">Material <span class="text-orange-500">Boys</span></span>
                    <span class="block text-[9px] font-bold tracking-widest text-gray-400 uppercase -mt-0.5">Enterprise Hub</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-gray-600 dark:text-gray-300">
                <a href="#kategori" class="hover:text-orange-600 transition">Kategori</a>
                <a href="#produk" class="hover:text-orange-600 transition">Produk</a>
                <a href="#tentang" class="hover:text-orange-600 transition">Tentang</a>
                <a href="#testimoni" class="hover:text-orange-600 transition">Testimoni</a>
                <a href="#donasi" class="hover:text-orange-600 transition">Donasi</a>
                <a href="/blog" class="hover:text-orange-600 transition">Blog</a>
            </nav>

            <div class="flex items-center gap-3">
                <button @click="darkMode = !darkMode" class="p-2.5 rounded-xl border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
                <a href="/admin/login" class="bg-gray-900 dark:bg-orange-600 hover:bg-gray-800 dark:hover:bg-orange-500 text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-lg transition">
                    Portal Login
                </a>
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16">
        <div class="relative rounded-[2.5rem] overflow-hidden bg-gray-950 text-white min-h-[520px] flex items-center p-8 sm:p-16 shadow-2xl">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=1200&auto=format&fit=crop" alt="Konstruksi" class="w-full h-full object-cover brightness-[0.2]">
                <div class="absolute inset-0 bg-gradient-to-r from-gray-950 via-gray-950/70 to-transparent"></div>
            </div>
            <div class="relative z-10 max-w-2xl space-y-6">
                <div class="inline-flex items-center gap-2 bg-orange-500/10 text-orange-400 border border-orange-500/20 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> SNI Certified · Terpercaya
                </div>
                <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight font-display leading-[1.05]">
                    Solusi Material Bangunan Terpercaya <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-amber-300">untuk Proyek Anda</span>
                </h1>
                <p class="text-gray-300 text-sm sm:text-base leading-relaxed max-w-lg">
                    Penyedia semen, pasir, besi, cat, keramik, dan peralatan konstruksi berkualitas SNI dengan harga terbaik. Pengiriman cepat langsung ke lokasi proyek.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="#produk" class="bg-orange-600 hover:bg-orange-500 text-white font-extrabold text-sm px-8 py-3.5 rounded-2xl shadow-lg shadow-orange-600/30 text-center transition hover:-translate-y-0.5">
                        Belanja Sekarang →
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white text-sm font-bold px-6 py-3.5 rounded-2xl text-center transition">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- KATEGORI PRODUK -->
    <section id="kategori" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <span class="text-xs font-bold text-orange-600 uppercase tracking-widest">Kategori Kami</span>
            <h2 class="text-3xl font-extrabold font-display mt-2 text-gray-900 dark:text-white">Pilih Kategori Material</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Temukan material bangunan berkualitas sesuai kebutuhan proyek Anda</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-4">
            @php
                $icons = ['Semen' => '🧱', 'Pasir' => '⏳', 'Batu' => '🪨', 'Besi' => '⚙️', 'Cat' => '🎨', 'Keramik' => '🔲', 'Peralatan Bangunan' => '🔨'];
            @endphp
            @forelse($kategoris as $kat)
                <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5 text-center hover:shadow-xl hover:border-orange-200 dark:hover:border-orange-800 hover:-translate-y-1 transition-all duration-300 cursor-pointer group">
                    <span class="text-3xl block mb-2">{{ $icons[$kat->nama_kategori] ?? '📦' }}</span>
                    <h4 class="font-bold text-xs text-gray-700 dark:text-gray-200 group-hover:text-orange-600 transition">{{ $kat->nama_kategori }}</h4>
                    <span class="text-[10px] text-gray-400">{{ $kat->produk_count }} produk</span>
                </div>
            @empty
                @foreach(['Semen', 'Pasir', 'Batu', 'Besi', 'Cat', 'Keramik', 'Peralatan'] as $def)
                    <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-5 text-center hover:shadow-xl transition-all cursor-pointer">
                        <span class="text-3xl block mb-2">{{ $icons[$def] ?? '📦' }}</span>
                        <h4 class="font-bold text-xs text-gray-700 dark:text-gray-200">{{ $def }}</h4>
                    </div>
                @endforeach
            @endforelse
        </div>
    </section>

    <!-- PRODUK UNGGULAN -->
    <section id="produk" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <span class="text-xs font-bold text-orange-600 uppercase tracking-widest">Produk Unggulan</span>
            <h2 class="text-3xl font-extrabold font-display mt-2 text-gray-900 dark:text-white">Material Pilihan Terbaik</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($produkUnggulan as $produk)
                <div class="bg-white dark:bg-gray-900 rounded-3xl p-5 border border-gray-100 dark:border-gray-800 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="relative rounded-2xl overflow-hidden bg-gray-100 dark:bg-gray-800 h-44 mb-4 flex items-center justify-center">
                            <span class="text-5xl">🏗️</span>
                            <span class="absolute top-2.5 right-2.5 bg-gray-900/90 text-white text-[10px] font-bold px-2 py-1 rounded-lg">{{ $produk->kategoriProduk?->nama_kategori ?? '-' }}</span>
                        </div>
                        <h4 class="font-display font-bold text-sm text-gray-900 dark:text-white group-hover:text-orange-600 transition">{{ $produk->nama_produk }}</h4>
                        <div class="flex items-center gap-1 mt-1">
                            @for($i=0; $i<5; $i++) <span class="text-amber-400 text-xs">★</span> @endfor
                            <span class="text-[10px] text-gray-400 ml-1">(4.8)</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-50 dark:border-gray-800 flex items-center justify-between">
                        <div>
                            <span class="block text-[10px] text-gray-400 font-semibold uppercase">Harga</span>
                            <span class="font-bold text-sm text-orange-600">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</span>
                            <span class="text-[10px] text-gray-400">/{{ $produk->satuan }}</span>
                        </div>
                        <a href="/pembeli/login" class="bg-gray-900 dark:bg-orange-600 hover:bg-orange-600 text-white p-2.5 rounded-xl transition text-xs font-bold">🛒</a>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-12 text-gray-400">
                    <p class="text-lg">Belum ada produk. Tambahkan melalui Admin Panel.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- TENTANG MATERIAL BOYS -->
    <section id="tentang" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <span class="text-xs font-bold text-orange-600 uppercase tracking-widest">Tentang Kami</span>
                <h2 class="text-3xl font-extrabold font-display text-gray-900 dark:text-white">Material Boys - Partner Konstruksi Andalan Anda</h2>
                <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed">
                    Berdiri sejak 2014, Material Boys telah melayani ribuan proyek konstruksi mulai dari renovasi rumah hingga pembangunan gedung bertingkat. Kami berkomitmen menyediakan material berkualitas SNI dengan harga kompetitif dan pelayanan prima.
                </p>
                <div class="flex items-start gap-3 bg-orange-50 dark:bg-orange-950/20 p-4 rounded-2xl border border-orange-100 dark:border-orange-900/30">
                    <span class="text-2xl">📍</span>
                    <div>
                        <h4 class="font-bold text-sm text-gray-900 dark:text-white">Alamat Toko</h4>
                        <p class="text-xs text-gray-600 dark:text-gray-300">Jl. Pangeran Asshogiri, Bekasi, Jawa Barat</p>
                        <p class="text-xs text-gray-400 mt-1">Senin - Sabtu: 07:00 - 17:00 WIB</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white dark:bg-gray-900 p-6 rounded-3xl border border-gray-100 dark:border-gray-800 text-center">
                    <span class="text-3xl font-extrabold text-orange-600 font-display block">10+</span>
                    <span class="text-xs font-bold text-gray-500 mt-1">Tahun Berdiri</span>
                </div>
                <div class="bg-white dark:bg-gray-900 p-6 rounded-3xl border border-gray-100 dark:border-gray-800 text-center">
                    <span class="text-3xl font-extrabold text-orange-600 font-display block">5000+</span>
                    <span class="text-xs font-bold text-gray-500 mt-1">Pelanggan Puas</span>
                </div>
                <div class="bg-white dark:bg-gray-900 p-6 rounded-3xl border border-gray-100 dark:border-gray-800 text-center">
                    <span class="text-3xl font-extrabold text-orange-600 font-display block">400+</span>
                    <span class="text-xs font-bold text-gray-500 mt-1">Jenis Produk</span>
                </div>
                <div class="bg-white dark:bg-gray-900 p-6 rounded-3xl border border-gray-100 dark:border-gray-800 text-center">
                    <span class="text-3xl font-extrabold text-orange-600 font-display block">1200+</span>
                    <span class="text-xs font-bold text-gray-500 mt-1">Proyek Selesai</span>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONI -->
    <section id="testimoni" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="glass dark:bg-gray-900/50 dark:border-gray-800 rounded-[2.5rem] p-8 sm:p-14 max-w-4xl mx-auto text-center space-y-8 border border-gray-200/60">
            <span class="text-xs font-bold text-orange-600 uppercase tracking-widest">Testimoni Pelanggan</span>
            <div class="min-h-[140px] flex flex-col items-center justify-center">
                <p class="text-base sm:text-lg italic text-gray-700 dark:text-gray-200 font-medium max-w-2xl leading-relaxed">
                    "<span x-text="testimonials[testiIndex].text"></span>"
                </p>
                <div class="mt-6 flex items-center gap-3">
                    <img :src="testimonials[testiIndex].img" class="w-12 h-12 rounded-full object-cover border-2 border-orange-500 shadow-sm">
                    <div class="text-left">
                        <span class="block font-display font-extrabold text-xs text-gray-900 dark:text-white" x-text="testimonials[testiIndex].name"></span>
                        <span class="block text-[10px] text-gray-400" x-text="testimonials[testiIndex].role"></span>
                    </div>
                </div>
            </div>
            <div class="flex justify-center gap-3">
                <button @click="testiIndex = (testiIndex - 1 + testimonials.length) % testimonials.length" class="p-2.5 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-xl transition">←</button>
                <template x-for="(t, i) in testimonials">
                    <button @click="testiIndex = i" class="w-2.5 h-2.5 rounded-full transition" :class="testiIndex === i ? 'bg-orange-500' : 'bg-gray-300 dark:bg-gray-600'"></button>
                </template>
                <button @click="testiIndex = (testiIndex + 1) % testimonials.length" class="p-2.5 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-xl transition">→</button>
            </div>
        </div>
    </section>

    <!-- DONASI PALESTINA -->
    <section id="donasi" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-gradient-to-br from-emerald-950 via-gray-950 to-red-950 rounded-[2.5rem] p-8 sm:p-14 border border-emerald-900/50 text-white flex flex-col lg:flex-row gap-10 items-center relative overflow-hidden">
            <!-- Image Side -->
            <div class="w-full lg:w-2/5 relative z-10">
                <div class="rounded-3xl overflow-hidden border-2 border-emerald-800/50 shadow-2xl">
                    <img src="{{ asset('images/palestine-solidarity.jpg') }}" alt="Solidaritas Palestina" class="w-full h-64 lg:h-80 object-cover" onerror="this.src='https://images.unsplash.com/photo-1591604466107-ec97de577aff?w=600&auto=format&fit=crop'">
                </div>
            </div>
            <!-- Content Side -->
            <div class="w-full lg:w-3/5 space-y-5 relative z-10">
                <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider">🇵🇸 Solidaritas Palestina</span>
                <h3 class="text-2xl sm:text-3xl font-extrabold font-display leading-tight">Bersama Membangun Kembali Harapan di Gaza</h3>
                <p class="text-sm text-gray-300 leading-relaxed">
                    Setiap pembelian material di Material Boys, 2.5% laba bersih kami salurkan untuk membangun klinik, sekolah, dan tempat penampungan di Palestina melalui lembaga kemanusiaan terpercaya.
                </p>
                <div class="space-y-2">
                    <div class="flex justify-between text-xs font-bold">
                        <span>Donasi Terkumpul</span>
                        <span class="text-emerald-400">Rp {{ number_format($totalDonasi ?? 417380000, 0, ',', '.') }} / Rp {{ number_format($targetDonasi ?? 500000000, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-full bg-gray-900 rounded-full h-3 overflow-hidden border border-gray-800">
                        <div class="bg-gradient-to-r from-emerald-500 to-amber-400 h-full rounded-full" style="width: {{ min((($totalDonasi ?? 417380000) / ($targetDonasi ?? 500000000)) * 100, 100) }}%"></div>
                    </div>
                </div>
                <button @click="donateModal = true" class="bg-white text-gray-900 hover:bg-emerald-50 font-extrabold text-sm px-8 py-3.5 rounded-2xl shadow-xl transition hover:scale-105">
                    Donasi Sekarang →
                </button>
            </div>
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-emerald-500/10 rounded-full blur-[100px] pointer-events-none"></div>
        </div>
    </section>

    <!-- ARTIKEL & BLOG -->
    @if(!empty($posts) && count($posts) > 0)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <span class="text-xs font-bold text-orange-600 uppercase tracking-widest">Blog & Artikel</span>
            <h2 class="text-3xl font-extrabold font-display mt-2 text-gray-900 dark:text-white">Berita Terbaru</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($posts as $post)
                <a href="/blog/{{ $post->slug }}" class="bg-white dark:bg-gray-900 rounded-3xl border border-gray-100 dark:border-gray-800 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="h-44 bg-gray-100 dark:bg-gray-800 overflow-hidden">
                        <img src="{{ $post->featured_image ?? 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=400&auto=format' }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-5 space-y-2">
                        <span class="text-[10px] font-bold text-orange-600 uppercase">{{ $post->created_at->format('d M Y') }}</span>
                        <h4 class="font-display font-bold text-sm text-gray-900 dark:text-white line-clamp-2">{{ $post->title }}</h4>
                        <p class="text-xs text-gray-500 line-clamp-2">{{ $post->excerpt ?? Str::limit(strip_tags($post->body), 100) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="text-center mt-8">
            <a href="/blog" class="text-sm font-bold text-orange-600 hover:text-orange-500 transition">Lihat Semua Artikel →</a>
        </div>
    </section>
    @endif

    <!-- FOOTER -->
    <footer class="bg-gray-950 text-gray-400 py-16 border-t border-gray-900 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div class="space-y-4">
                <span class="font-display font-extrabold text-xl text-white">Material <span class="text-orange-500">Boys</span></span>
                <p class="text-xs leading-relaxed">Sistem ERP Digital Toko Material & Bangunan terintegrasi. Profesional, modern, dan terpercaya sejak 2014.</p>
                <p class="text-[10px] text-gray-500">Built with Laravel, Filament, Alpine.js & Tailwind CSS</p>
            </div>
            <div>
                <h4 class="font-bold text-sm text-white mb-4">Akses Portal</h4>
                <div class="space-y-2.5 text-xs">
                    <a href="/admin/login" class="block hover:text-orange-400 transition">→ Admin Dashboard</a>
                    <a href="/manager/login" class="block hover:text-orange-400 transition">→ Manager Portal</a>
                    <a href="/kasir/login" class="block hover:text-orange-400 transition">→ Kasir POS</a>
                    <a href="/gudang/login" class="block hover:text-orange-400 transition">→ Staff Gudang</a>
                    <a href="/pembeli/login" class="block hover:text-orange-400 transition">→ Portal Pembeli</a>
                </div>
            </div>
            <div>
                <h4 class="font-bold text-sm text-white mb-4">Kontak & Lokasi</h4>
                <div class="space-y-2 text-xs">
                    <p>📍 Jl. Pangeran Asshogiri, Bekasi, Jawa Barat</p>
                    <p>📞 (021) 8234-5678</p>
                    <p>✉️ support@materialboys.co.id</p>
                    <p>🕐 Senin - Sabtu: 07:00 - 17:00 WIB</p>
                </div>
            </div>
            <div>
                <h4 class="font-bold text-sm text-white mb-4">Ikuti Kami</h4>
                <div class="flex gap-3">
                    <a href="#" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-orange-600 flex items-center justify-center text-sm transition">📘</a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-orange-600 flex items-center justify-center text-sm transition">📷</a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-orange-600 flex items-center justify-center text-sm transition">🐦</a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-gray-800 hover:bg-orange-600 flex items-center justify-center text-sm transition">📺</a>
                </div>
                <div class="mt-4 bg-emerald-900/30 border border-emerald-800/30 p-3 rounded-xl">
                    <span class="text-[10px] font-bold text-emerald-400">🇵🇸 Solidaritas Palestina</span>
                    <p class="text-[10px] text-gray-400 mt-1">2.5% laba bersih untuk kemanusiaan</p>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 mt-10 border-t border-gray-900 text-center text-[11px] text-gray-600">
            &copy; 2026 Material Boys Enterprise Hub. All rights reserved. Kelompok 4.
        </div>
    </footer>

    <!-- MODAL DONASI -->
    <div x-show="donateModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-950/80 backdrop-blur-md" style="display:none">
        <div @click.away="donateModal = false" class="bg-white dark:bg-gray-900 rounded-[2rem] w-full max-w-md p-8 border border-gray-100 dark:border-gray-800 shadow-2xl relative">
            <button @click="donateModal = false" class="absolute top-5 right-5 text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
            <div class="text-center space-y-4">
                <span class="text-3xl">🇵🇸</span>
                <h3 class="font-display font-extrabold text-xl text-gray-900 dark:text-white">Donasi untuk Palestina</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Salurkan donasi kemanusiaan Anda untuk membantu saudara di Palestina.</p>
                <form action="#" method="POST" class="space-y-4 text-left pt-2">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Nama Donatur</label>
                        <input type="text" name="nama_donatur" required class="w-full border border-gray-200 dark:border-gray-700 dark:bg-gray-800 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Nominal (Rp)</label>
                        <input type="number" name="jumlah" min="10000" required placeholder="100000" class="w-full border border-gray-200 dark:border-gray-700 dark:bg-gray-800 rounded-xl px-4 py-2.5 text-sm font-bold focus:ring-2 focus:ring-orange-500 focus:border-transparent outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Metode Pembayaran</label>
                        <select name="metode_bayar" class="w-full border border-gray-200 dark:border-gray-700 dark:bg-gray-800 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent outline-none">
                            <option value="transfer">Transfer Bank</option>
                            <option value="qris">QRIS</option>
                            <option value="ewallet">E-Wallet</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-sm py-3.5 rounded-2xl shadow-lg transition">
                        Konfirmasi Donasi →
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
