<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <!-- Logo -->
                <div class="px-6 mb-10 flex items-center gap-3">
                    <div class="w-12 h-12 flex items-center justify-center">
                        <img src="{{ asset('logo-gbq.png') }}" alt="Logo Griya Bintang Quran" class="w-full h-full object-contain">
                    </div>
                    <span class="text-white font-bold text-lg tracking-wide leading-tight">GBQ Extra Academy</span>
                </div>

                <!-- Navigation -->
                <nav class="flex flex-col gap-1 px-3 text-slate-300 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg
                       {{ request()->routeIs('admin.dashboard')
                            ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/30'
                            : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('admin.mahasiswa') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg
                       {{ request()->routeIs('admin.mahasiswa')
                            ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/30'
                            : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Siswa
                    </a>

                    <a href="{{ route('admin.guru') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg
                       {{ request()->routeIs('admin.guru')
                            ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/30'
                            : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Guru
                    </a>

                    <a href="{{ route('admin.absensi') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Absensi
                    </a>

                    <a href="{{ route('admin.tagihan.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg
                       {{ request()->routeIs('admin.tagihan.*')
                            ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/30'
                            : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        Tagihan
                    </a>

                    <!-- Pembayaran (ACTIVE) -->
                    <a href="{{ route('admin.pembayaran.pembayaran') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg
                       {{ request()->routeIs('admin.pembayaran.*')
                            ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/30'
                            : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 12h.01M3 9h18"/>
                        </svg>
                        Pembayaran
                    </a>

                    <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Laporan
                    </a>
                </nav>
            </div>

            <div class="px-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg
                               text-slate-300 text-sm font-medium
                               hover:bg-red-500 hover:text-white
                               transition-colors w-full text-left">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= MAIN CONTENT ================= -->
        <main class="flex-1 overflow-y-auto p-8">

            <!-- Header + Search -->
            <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Data Pembayaran Siswa</h1>
                    <p class="text-sm text-slate-500 mt-1">Kelola riwayat pembayaran tagihan siswa</p>
                </div>

               <form action="{{ route('admin.pembayaran.pembayaran') }}" method="GET"
      class="flex flex-wrap items-center gap-2 flex-1 md:w-auto">
    <div class="relative flex-1 md:w-72">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
            </svg>
        </div>

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama atau email siswa..."
               class="w-full pl-10 pr-10 py-2.5 rounded-lg border border-slate-200
                      bg-white text-sm text-slate-700 placeholder-slate-400
                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                      transition-all">

        @if(request('search'))
            <a href="{{ route('admin.pembayaran.pembayaran') }}"
               class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>
        @endif
    </div>

    <!-- Filter Bulan & Tahun -->
    <input type="month"
           name="periode"
           value="{{ request('periode') }}"
           class="px-3 py-2.5 rounded-lg border border-slate-200 bg-white text-sm text-slate-700
                  focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">

    <!-- Filter Status -->
    <select name="status"
            class="px-3 py-2.5 rounded-lg border border-slate-200 bg-white text-sm text-slate-700
                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        <option value="">Semua Status</option>
        <option value="Success"   {{ request('status') === 'Success'   ? 'selected' : '' }}>Lunas</option>
        <option value="Pending"   {{ request('status') === 'Pending'   ? 'selected' : '' }}>Pending</option>
        <option value="Failed"    {{ request('status') === 'Failed'    ? 'selected' : '' }}>Gagal</option>
        <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>Dibatalkan</option>
    </select>

    <button type="submit"
            class="px-4 py-2.5 rounded-lg bg-blue-500 text-white text-sm font-semibold
                   hover:bg-blue-600 transition-colors shadow-sm shadow-blue-500/30">
        Cari
    </button>
</form>
            </div>

            <!-- Card Tabel -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-[#3176e4] text-white">
                            <tr>
                                <th class="px-6 py-4">No</th>
                                <th class="px-6 py-4">Nama Siswa</th>
                                <th class="px-6 py-4">Bulan</th>
                                <th class="px-6 py-4">Jumlah</th>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($pembayaran as $item)
                                <tr class="hover:bg-slate-50">

                                    <td class="px-6 py-4">
                                        {{ $pembayaran->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4 font-medium">
                                        {{ $item->tagihan->siswa->nama ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $item->tagihan->bulan ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 font-semibold">
                                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ \Carbon\Carbon::parse($item->paidAt ?? $item->tanggal)->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @switch($item->status)
                                            @case('Success')
                                                <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">Lunas</span>
                                                @break
                                            @case('Pending')
                                                <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">Pending</span>
                                                @break
                                            @case('Failed')
                                                <span class="px-3 py-1 rounded-full text-xs bg-red-100 text-red-700">Gagal</span>
                                                @break
                                            @case('Cancelled')
                                                <span class="px-3 py-1 rounded-full text-xs bg-slate-200 text-slate-700">Dibatalkan</span>
                                                @break
                                            @default
                                                <span class="px-3 py-1 rounded-full text-xs bg-slate-100 text-slate-600">{{ $item->status }}</span>
                                        @endswitch
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('admin.pembayaran.detail', $item->idPembayaran) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg
                                                  bg-blue-100 text-blue-700 text-xs font-semibold
                                                  hover:bg-blue-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Detail
                                        </a>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-slate-500">
                                        Belum ada data pembayaran.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $pembayaran->links() }}
                </div>
            </div>

        </main>

    </div>

</body>
</html>