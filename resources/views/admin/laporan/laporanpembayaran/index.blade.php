<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-float { animation: float 3s ease-in-out infinite; }
        .animate-float-slow { animation: float 4s ease-in-out infinite; }

        .field-input {
            transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
        }
        .field-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .18);
        }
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

                    <a href="{{ route('admin.absensi') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg
                       {{ request()->routeIs('admin.absensi')
                            ? 'bg-blue-500 text-white shadow-lg shadow-blue-500/30'
                            : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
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
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Tagihan
                    </a>

                    <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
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

            <!-- Logout -->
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
        <main class="flex-1 overflow-y-auto p-5 md:p-8">

            <!-- Header -->
            <div class="mb-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Laporan Pembayaran</h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Kelola Data Laporan Pembayaran Siswa
                    </p>
                </div>

                <!-- Tombol Unduh PDF -->
                
<a href="{{ route('laporan.pembayaran.pdf', request()->only(['nama_siswa', 'status'])) }}"
   class="bg-red-600 text-white px-5 py-3 rounded-lg">
    Unduh PDF
</a>

            </div>


            <!-- Panel Filter + Search -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 mb-6">

                <div class="flex items-center gap-2 mb-4">
                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-filter text-xs"></i>
                    </span>
                    <h2 class="text-sm font-semibold text-slate-700">Filter Laporan</h2>
                </div>

                <form action="{{ route('laporan.pembayaran') }}" method="GET"
                      class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">

                    {{-- Pencarian Nama Siswa / Order ID --}}
                    <div class="md:col-span-4">
                        <label for="search" class="block text-xs font-semibold text-slate-600 mb-2 uppercase tracking-wide">
                            Cari Nama Siswa atau Order ID
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                                </svg>
                            </div>

                            
<input
    type="text"
    name="search"
    value="{{ request('search') }}"
    placeholder="Cari nama siswa atau Order ID..."
    class="w-full border border-gray-300 rounded-lg px-4 py-3"
>

                            @if(request('search'))
                                <a href="{{ route('laporan.pembayaran', request()->except('search')) }}"
                                   class="absolute inset-y-0 right-0 pr-3 flex items-center
                                          text-slate-400 hover:text-slate-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Filter Status --}}
                    <div class="md:col-span-4">
                        <label for="status" class="block text-xs font-semibold text-slate-600 mb-2 uppercase tracking-wide">
                            Status Pembayaran
                        </label>
                        <select id="status"
                                name="status"
                                class="field-input w-full py-2.5 px-3 rounded-lg border border-slate-200
                                       bg-white text-sm text-slate-700">
                            <option value="">Semua Status</option>
                            <option value="Success" {{ request('status') == 'Success' ? 'selected' : '' }}>Success</option>
                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Failed" {{ request('status') == 'Failed' ? 'selected' : '' }}>Failed</option>
                            <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    {{-- Hidden field agar filter lama tidak hilang --}}
                    <input type="hidden" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}">
                    <input type="hidden" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}">
                    <input type="hidden" name="idMahasiswa" value="{{ request('idMahasiswa') }}">
                    <input type="hidden" name="nama_siswa" value="{{ request('nama_siswa') }}">

                    {{-- Aksi --}}
                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit"
                                class="flex-1 inline-flex items-center justify-center gap-2
                                       bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold
                                       px-4 py-2.5 rounded-lg transition-colors
                                       shadow-sm shadow-blue-500/30">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                            Cari
                        </button>

                        <a href="{{ route('laporan.pembayaran') }}"
                           class="flex-1 inline-flex items-center justify-center gap-2
                                  bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold
                                  px-4 py-2.5 rounded-lg transition-colors">
                            <i class="fa-solid fa-rotate-left text-xs"></i>
                            Reset
                        </a>
                    </div>

                </form>
            </div>


            <!-- Card Tabel -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-[#3176e4] text-white">
                            <tr>
                                <th class="px-6 py-4 font-semibold whitespace-nowrap">No</th>
                                <th class="px-6 py-4 font-semibold whitespace-nowrap">Order ID</th>
                                <th class="px-6 py-4 font-semibold whitespace-nowrap">Nama Siswa</th>
                                <th class="px-6 py-4 font-semibold whitespace-nowrap">Bulan Tagihan</th>
                                <th class="px-6 py-4 font-semibold whitespace-nowrap">Tanggal Pembayaran</th>
                                <th class="px-6 py-4 font-semibold whitespace-nowrap">Jumlah</th>
                                <th class="px-6 py-4 font-semibold whitespace-nowrap">Metode</th>
                                <th class="px-6 py-4 font-semibold whitespace-nowrap">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($pembayaran as $item)

                                <tr class="hover:bg-slate-50 transition-colors">

                                    <td class="px-6 py-4 text-slate-500">
                                        {{ $pembayaran->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-700 font-medium font-mono text-xs">
                                        {{ $item->order_id ?? $item->transactionId ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 font-semibold text-slate-800">
                                        {{ $item->namaSiswa ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                                        {{ $item->bulan ?? '-' }}
                                        {{ $item->tahun ?? '' }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                                        {{ $item->tanggal
                                            ? \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-800 font-bold whitespace-nowrap">
                                        Rp {{ number_format($item->jumlah ?? 0, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-700">
                                        @if(!empty($item->paymentMethod))
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg
                                                         bg-slate-100 text-slate-700 text-xs font-semibold whitespace-nowrap">
                                                <i class="fa-solid fa-wallet text-[10px] text-slate-400"></i>
                                                {{ $item->paymentMethod }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">

                                        @if ($item->status === 'Success')

                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                                                         bg-green-100 text-green-700 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                                Success
                                            </span>

                                        @elseif ($item->status === 'Pending')

                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                                                         bg-yellow-100 text-yellow-700 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                                Pending
                                            </span>

                                        @elseif ($item->status === 'Failed')

                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                                                         bg-red-100 text-red-700 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                Failed
                                            </span>

                                        @elseif ($item->status === 'Cancelled')

                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                                                         bg-slate-100 text-slate-700 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                Cancelled
                                            </span>

                                        @else

                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                                                         bg-slate-100 text-slate-700 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                {{ $item->status ?? '-' }}
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center">
                                                <i class="fa-solid fa-inbox text-slate-400"></i>
                                            </div>
                                            <p class="text-sm font-semibold text-slate-600">Belum ada data pembayaran.</p>
                                            <p class="text-xs text-slate-400">Coba ubah filter atau reset pencarian.</p>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $pembayaran->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </main>

    </div>

    <!-- ================= TOAST NOTIFIKASI (TENGAH LAYAR) ================= -->
    <div id="downloadToast"
         role="status"
         aria-live="polite"
         onclick="if (event.target === this) hideToast()"
         style="position: fixed; inset: 0; z-index: 9999;"
         class="hidden items-center justify-center p-4 bg-slate-900/20 backdrop-blur-[1px]">

        <div class="flex items-start gap-3 w-full max-w-sm
                    bg-white border border-slate-200 shadow-2xl rounded-2xl p-5">
            <div id="toastIconWrap"
                 class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-emerald-100 text-emerald-600">
                <i id="toastIcon" class="fa-solid fa-check text-base"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p id="toastTitle" class="text-sm font-bold text-slate-800">Berhasil diunduh</p>
                <p id="toastMessage" class="text-xs text-slate-500 mt-0.5 break-all"></p>
            </div>
            <button type="button" onclick="hideToast()" class="text-slate-400 hover:text-slate-600 shrink-0">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
    </div>

    <script>
        let toastTimer = null;

        function showToast(type, title, message) {
            const toast = document.getElementById('downloadToast');
            const iconWrap = document.getElementById('toastIconWrap');
            const icon = document.getElementById('toastIcon');
            const titleEl = document.getElementById('toastTitle');
            const msgEl = document.getElementById('toastMessage');

            titleEl.textContent = title;
            msgEl.textContent = message;

            if (type === 'error') {
                iconWrap.className = 'w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-red-100 text-red-600';
                icon.className = 'fa-solid fa-triangle-exclamation text-base';
            } else {
                iconWrap.className = 'w-10 h-10 rounded-full flex items-center justify-center shrink-0 bg-emerald-100 text-emerald-600';
                icon.className = 'fa-solid fa-check text-base';
            }

            toast.classList.remove('hidden');
            toast.classList.add('flex');

            clearTimeout(toastTimer);
            toastTimer = setTimeout(hideToast, 4000);
        }

        function hideToast() {
            const toast = document.getElementById('downloadToast');
            toast.classList.add('hidden');
            toast.classList.remove('flex');
        }

        document.getElementById('btnUnduhPdf')?.addEventListener('click', async function (e) {
            e.preventDefault();

            const btn = this;
            const textEl = document.getElementById('textPdf');
            const iconEl = document.getElementById('iconPdf');
            const url = btn.getAttribute('href');

            if (btn.dataset.loading === '1') return;
            btn.dataset.loading = '1';
            btn.classList.add('opacity-70', 'pointer-events-none');
            textEl.textContent = 'Menyiapkan...';
            iconEl.classList.add('animate-spin');

            try {
                const response = await fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const contentType = response.headers.get('content-type') || '';
                if (!response.ok || contentType.includes('text/html')) {
                    throw new Error('Sesi mungkin berakhir atau server gagal membuat PDF.');
                }

                const disposition = response.headers.get('Content-Disposition') || '';
                const match = disposition.match(/filename\*?=(?:UTF-8'')?["']?([^"';]+)["']?/i);
                const filename = match ? decodeURIComponent(match[1]) : 'laporan-absensi.pdf';

                const blob = await response.blob();
                const blobUrl = window.URL.createObjectURL(blob);

                const link = document.createElement('a');
                link.href = blobUrl;
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                link.remove();

                setTimeout(() => window.URL.revokeObjectURL(blobUrl), 1500);

                showToast('success', 'PDF berhasil diunduh', filename);
            } catch (error) {
                showToast('error', 'Gagal mengunduh PDF', error.message || 'Coba muat ulang halaman.');
            } finally {
                btn.dataset.loading = '0';
                btn.classList.remove('opacity-70', 'pointer-events-none');
                textEl.textContent = 'Unduh PDF';
                iconEl.classList.remove('animate-spin');
            }
        });
    </script>

</body>
</html>