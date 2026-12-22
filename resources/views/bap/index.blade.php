<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IDMS-BAP — Intelligence Document Monitoring System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <nav class="bg-slate-900 text-white px-6 py-4 shadow">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-lg font-bold tracking-wide leading-tight whitespace-nowrap">IDMS-BAP</h1>
            <p class="text-xs text-slate-400 leading-tight truncate">
                Intelligence Document Monitoring System — Berita Acara Pemeriksaan
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <span class="text-xs text-slate-300 whitespace-nowrap">{{ auth()->user()->name }}</span>
            <span class="text-xs bg-emerald-600/20 text-emerald-300 border border-emerald-500/30 px-3 py-1 rounded-full whitespace-nowrap">
                Laravel + MySQL Active
            </span>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="text-xs bg-slate-700 hover:bg-slate-600 text-white border border-slate-500/40 px-3 py-1.5 rounded-lg whitespace-nowrap cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>

    <main class="max-w-7xl mx-auto p-6 space-y-6">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Kartu Statistik Monitoring -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase">Total Dokumen BAP</p>
                <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-amber-600 uppercase">Pending Verifikasi</p>
                <p class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['pending'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-rose-600 uppercase">Needs Review</p>
                <p class="text-3xl font-bold text-rose-600 mt-1">{{ $stats['needs_review'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-emerald-600 uppercase">Verified (Lengkap)</p>
                <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['verified'] }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Registrasi & Upload Dokumen BAP -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h2 class="font-bold text-base text-slate-900 border-b pb-3 mb-4">Registrasi Dokumen BAP Baru</h2>
                <form action="{{ route('bap.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Dokumen BAP</label>
                        <select name="bap_type" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                            <option value="Berita Acara Serah Terima (BAST)">Berita Acara Serah Terima (BAST)</option>
                            <option value="Berita Acara Pemeriksaan Pekerjaan (BAPP)">Berita Acara Pemeriksaan Pekerjaan (BAPP)</option>
                            <option value="Berita Acara Penghapusan Aset">Berita Acara Penghapusan Aset</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Judul / Perihal Dokumen</label>
                        <input type="text" name="title" required placeholder="Contoh: Serah Terima 50 Unit Mesin Printing Epson" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kode SOP Acuan</label>
                        <input type="text" name="sop_code" value="SOP-BAP-2026" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Unggah Berkas BAP (PDF / DOCX / TXT / Gambar)</label>
                        <input type="file" name="document_file" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs bg-slate-50">
                    </div>
                    <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                        Simpan & Jalankan Pemindaian Cerdas
                    </button>
                </form>
            </div>

            <!-- Tabel Monitoring Dokumen -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h2 class="font-bold text-base text-slate-900">Daftar Monitoring Dokumen BAP</h2>
                    <form method="GET" action="{{ route('bap.index') }}" class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor / judul..." class="border border-slate-300 rounded-lg px-3 py-1.5 text-xs">
                        <select name="status" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="needs_review" {{ request('status') == 'needs_review' ? 'selected' : '' }}>Needs Review</option>
                            <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                        </select>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs text-slate-600 uppercase">
                            <tr>
                                <th class="px-4 py-3">No. BAP & SOP</th>
                                <th class="px-4 py-3">Judul & Jenis</th>
                                <th class="px-4 py-3">Kata Kunci Terdeteksi</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse($documents as $doc)
                                <tr>
                                    <td class="px-4 py-3">
                                        <p class="font-mono font-bold text-blue-700">{{ $doc->bap_number }}</p>
                                        <p class="text-slate-400">{{ $doc->sop_code }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="font-semibold text-slate-800">{{ $doc->title }}</p>
                                        <p class="text-slate-500">{{ $doc->bap_type }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-1">
                                            @forelse($doc->matched_keywords ?? [] as $kw)
                                                <span class="bg-indigo-50 text-indigo-700 border border-indigo-200 px-2 py-0.5 rounded text-[10px] font-semibold">{{ $kw }}</span>
                                            @empty
                                                <span class="text-slate-400">-</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($doc->verification_status === 'verified')
                                            <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full font-semibold">Verified</span>
                                        @elseif($doc->verification_status === 'needs_review')
                                            <span class="bg-rose-100 text-rose-800 px-2.5 py-1 rounded-full font-semibold">Needs Review</span>
                                        @else
                                            <span class="bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full font-semibold">Pending</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center space-x-2">
                                        <a href="{{ route('bap.show', $doc->id) }}" class="inline-block bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 rounded font-medium">
                                            Verifikasi Checklist
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-slate-400">
                                        Belum ada dokumen BAP. Silakan tambahkan dokumen baru di formulir sebelah kiri.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>