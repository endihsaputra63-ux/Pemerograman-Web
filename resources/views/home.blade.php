<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Firefly Blog & Portal Multi-Role</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-900">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm sticky top-0 z-50" x-data="{ openRole: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-orange-500">Firefly<span class="text-gray-700">Blog</span></span>
                    <div class="hidden md:flex space-x-8 ml-10">
                        <a href="#" class="text-gray-700 hover:text-orange-500 font-medium">Blogs</a>
                        <a href="#" class="text-gray-500 hover:text-orange-500 font-medium">Categories</a>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="relative hidden sm:block">
                        <input type="text" placeholder="Search..." class="bg-gray-100 text-sm rounded-full pl-4 pr-10 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500 w-60">
                        <span class="absolute right-3 top-2.5 text-gray-400">🔍</span>
                    </div>

                    <div class="relative">
                        <button @click="openRole = !openRole" class="bg-orange-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-orange-600 transition flex items-center space-x-1">
                            <span>Portal Login</span>
                            <span x-text="openRole ? '▲' : '▼'"></span>
                        </button>
                        
                        <!-- DROPDOWN MENU -->
                        <div x-show="openRole" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             @click.away="openRole = false" 
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-2 border border-gray-100 text-sm">
                            <a href="/admin/login" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-500">🛡️ Dashboard Admin</a>
                            <a href="/manager/login" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-500">📊 Portal Manager</a>
                            <a href="/kasir/login" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-500">💸 Staff Kasir</a>
                            <a href="/gudang/login" class="block px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-500">📦 Staff Gudang</a>
                            <div class="border-t my-1"></div>
                            <a href="/login" class="block px-4 py-2 font-medium text-orange-500 hover:bg-orange-50">🛒 Portal Pembeli</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- ARTIKEL UTAMA -->
            <div class="lg:col-span-2 relative group overflow-hidden rounded-2xl shadow-md bg-white">
                <img src="https://images.unsplash.com/photo-1444653389962-8149286c578a?q=80&w=1200" alt="Hero Image" class="w-full h-[400px] object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-6 flex flex-col justify-end text-white">
                    <span class="bg-red-600 text-xs font-semibold uppercase tracking-wider px-2.5 py-1 rounded w-max mb-3">Nasional</span>
                    <h1 class="text-2xl md:text-3xl font-bold mb-2">Pemerintah Luncurkan Program Kota Hijau untuk Masa Depan Berkelanjutan</h1>
                    <p class="text-gray-200 text-sm line-clamp-2">Program ini bertujuan untuk mengurangi emisi karbon, meningkatkan kualitas udara, dan menciptakan lingkungan perkotaan yang lebih sehat dan nyaman.</p>
                    <div class="flex items-center space-x-3 mt-4 text-xs text-gray-300">
                        <span>📅 24 Mei 2026</span>
                        <span>•</span>
                        <span>Oleh Redaksi</span>
                    </div>
                </div>
            </div>

            <!-- ARTIKEL SAMPING -->
            <div class="flex flex-col justify-between space-y-6">
                <div class="flex bg-white rounded-xl shadow-sm p-4 space-x-4 items-center border border-gray-100 hover:shadow-md transition">
                    <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?q=80&w=300" class="w-24 h-24 object-cover rounded-lg" alt="Side 1">
                    <div>
                        <span class="text-xs font-bold text-blue-600 uppercase">Pendidikan</span>
                        <h3 class="font-semibold text-gray-900 text-sm line-clamp-2 mt-1">Kurikulum Merdeka Memberikan Dampak Positif bagi Siswa</h3>
                        <span class="text-xs text-gray-400 block mt-2">23 Mei 2024 | Oleh Admin</span>
                    </div>
                </div>

                <div class="flex bg-white rounded-xl shadow-sm p-4 space-x-4 items-center border border-gray-100 hover:shadow-md transition">
                    <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=300" class="w-24 h-24 object-cover rounded-lg" alt="Side 2">
                    <div>
                        <span class="text-xs font-bold text-purple-600 uppercase">Teknologi</span>
                        <h3 class="font-semibold text-gray-900 text-sm line-clamp-2 mt-1">Keamanan Transaksi Digital: Tips Melindungi Data Pribadi Anda</h3>
                        <span class="text-xs text-gray-400 block mt-2">22 Mei 2024 | Oleh Staff</span>
                    </div>
                </div>
            </div>

        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 mb-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- BLOG POST -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden p-6 hover:shadow-md transition">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800" class="w-full h-64 object-cover rounded-xl mb-4" alt="Main Blog">
                    <span class="text-xs font-bold text-orange-500 uppercase">Berita</span>
                    <h2 class="text-xl font-bold text-gray-900 mt-1 mb-2">Informasi Kegiatan Kantor Pusat Periode Juni 2026</h2>
                    <p class="text-gray-600 text-sm mb-4">Laporan aktivitas manajemen, kasir, logistik gudang, dan pelayanan transaksi pembeli dalam satu bulan terakhir.</p>
                    <div class="flex items-center space-x-3 text-xs text-gray-400">
                        <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-700">AS</div>
                        <div>
                            <p class="font-semibold text-gray-700">Admin Satu</p>
                            <p>09 Jun 2026</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR -->
            <div class="space-y-6">
                <div class="bg-gradient-to-br from-gray-900 to-gray-800 text-white rounded-2xl p-6 shadow-md">
                    <h3 class="text-lg font-bold mb-4 border-b border-gray-700 pb-2">🔑 Status Hak Akses</h3>
                    <ul class="space-y-3 text-xs text-gray-300">
                        <li class="flex justify-between"><span>Admin:</span> <span class="text-green-400 font-semibold">Akses Penuh</span></li>
                        <li class="flex justify-between"><span>Manager:</span> <span class="text-blue-400 font-semibold">Laporan & Kontrol</span></li>
                        <li class="flex justify-between"><span>Kasir:</span> <span class="text-yellow-400 font-semibold">Transaksi & Kas</span></li>
                        <li class="flex justify-between"><span>Gudang:</span> <span class="text-orange-400 font-semibold">Stok & Logistik</span></li>
                        <li class="flex justify-between"><span>Pembeli:</span> <span class="text-pink-400 font-semibold">Katalog & Order</span></li>
                    </ul>
                </div>
            </div>

        </div>
    </main>

</body>
</html>