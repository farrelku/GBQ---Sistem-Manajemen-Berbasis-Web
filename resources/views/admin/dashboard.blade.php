<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-100 h-screen overflow-hidden">

    <div class="flex h-full">

        <!-- ================= SIDEBAR ================= -->
        <aside class="w-64 bg-slate-800 flex flex-col justify-between py-8 shrink-0 shadow-xl">
            <div>
               <div class="px-6 mb-10 flex items-center gap-3">
                    <div class="w-12 h-12 flex items-center justify-center">
                        <img src="{{ asset('logo-gbq.png') }}" alt="Logo Griya Bintang Quran" class="w-full h-full object-contain">
                    </div>
                    <span class="text-white font-bold text-lg tracking-wide leading-tight">GBQ Extra Academy</span>
                </div>

                <nav class="flex flex-col gap-1 px-3 text-slate-300 text-sm font-medium">
                    <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-600 text-white shadow-lg shadow-blue-600/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </a>
                    <a href="/mahasiswa/admin" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Siswa
                    </a>
                    <a href="/guru/admin" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.5 10.5v6a1.5 1.5 0 001.5 1.5h12a1.5 1.5 0 001.5-1.5v-6"/>
                        </svg>
                        Guru
                    </a>
                    <a href="/admin/absensi" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        Absensi
                    </a>
                    <a href="/tagihan/admin" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Tagihan
                    </a>
                    <a href="{{ route('admin.pembayaran.pembayaran') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        Pembayaran
                    </a>
                    <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Laporan
                    </a>
                </nav>
            </div>

            <div class="px-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 text-sm font-medium hover:bg-red-500 hover:text-white transition-colors w-full text-left">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= MAIN CONTENT ================= -->
        <main class="flex-1 overflow-y-auto">
            
            <!-- Top Bar -->
            <header class="bg-white border-b border-slate-200 px-8 py-4 flex justify-between items-center sticky top-0 z-10">
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Welcome, Admin</h1>
                    <p class="text-sm text-slate-500">Berikut adalah ringkasan data hari ini</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-semibold">
                        A
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="p-8 flex flex-col gap-6 max-w-6xl">

                <!-- ============================================= -->
                <!-- HERO CARD - GAMBAR MENTOK KE BAWAH            -->
                <!-- ============================================= -->
                <div class="relative w-full rounded-3xl overflow-hidden bg-blue-600 shadow-xl">
                    
                    <!-- Dekorasi Background -->
                    <div class="absolute inset-0 opacity-20 pointer-events-none">
                        <div class="absolute -top-24 -left-24 w-96 h-96 bg-white rounded-full blur-3xl"></div>
                        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-blue-400 rounded-full blur-3xl"></div>
                    </div>

                    <!-- Konten Grid: items-stretch agar kolom kanan memanjang ke bawah -->
                    <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch px-8 md:px-12 pt-8 md:pt-12">
                        
                        <!-- Kiri: Teks -->
                        <div class="text-white space-y-4 pb-8 md:pb-12">
                            <h2 class="text-3xl md:text-4xl lg:text-[42px] font-bold leading-tight tracking-tight">
                               Selamat Datang di <br class="hidden md:block"> Dashboard Admin!
                            </h2>
                            <p class="text-blue-100 text-base md:text-lg leading-relaxed max-w-lg">
                                Kelola data siswa, guru, absensi, dan pembayaran dengan mudah dalam satu platform.
                            </p>
                        </div>

                        <!-- Kanan: Gambar (Dibuat flex items-end agar mentok bawah) -->
                        <div class="flex justify-center md:justify-end items-end relative">
                            <!-- Efek glow di belakang gambar -->
                            <div class="absolute inset-0 bg-blue-500 rounded-full blur-2xl opacity-40 scale-75 mb-10"></div>
                           <img
                            src="{{ asset('foto.png') }}"
                            alt="Ilustrasi Dashboard Admin"
                            class="relative z-10 w-auto max-w-[200px] md:max-w-[320px] h-auto max-h-[320px] object-contain drop-shadow-2xl rounded-b-none"
                        >
                        </div>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Card Mahasiswa -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 hover:shadow-md hover:border-blue-200 transition-all">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Jumlah Siswa</p>
                                <h3 class="text-3xl font-extrabold text-slate-800 tracking-tight">
                                    {{ number_format($jumlahSiswa) }}
                                </h3>
                                
                            </div>
                            <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Card Guru -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 hover:shadow-md hover:border-purple-200 transition-all">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500 mb-1">Jumlah Guru</p>
                               <h3 class="text-3xl font-extrabold text-slate-800 tracking-tight">
                                    {{ number_format($jumlahGuru) }}
                                </h3>
                                
                            </div>
                            <div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </main>

    </div>

</body>
</html>