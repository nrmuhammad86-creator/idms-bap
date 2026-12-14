<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi {{ $bapDocument->bap_number }} — IDMS-BAP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <nav class="bg-slate-900 text-white px-6 py-4 shadow">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="{{ route('bap.index') }}" class="text-sm text-slate-300 hover:text-white">&larr; Kembali ke Dashboard IDMS-BAP</a>
            <span class="font-mono text-sm font-bold">{{ $bapDocument->bap_number }}</span>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-6 space-y-6">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-mono bg-blue-100 text-blue-800 px-2.5 py-0.5 rounded">{{ $bapDocument->sop_code }}</span>
                <h1 class="text-xl font-bold text-slate-900 mt-2">{{ $bapDocument->title }}</h1>
                <p class="text-sm text-slate-500">{{ $bapDocument->bap_type }}</p>
                @if($bapDocument->file_path)
                    <a href="{{ asset('storage/' . $bapDocument->file_path) }}" target="_blank" class="inline-block mt-3 text-xs font-semibold text-blue-700 hover:underline">
                        Lihat / Unduh Berkas Lampiran &rarr;
                    </a>
                @endif
            </div>

            <div class="text-left sm:text-right">
                <p class="text-xs text-slate-500 mb-1">Status Verifikasi:</p>
                @if($bapDocument->verification_status === 'verified')
                    <span class="bg-emerald-100 text-emerald-800 px-3 py-1.5 rounded-full text-xs font-bold">VERIFIED</span>
                @elseif($bapDocument->verification_status === 'needs_review')
                    <span class="bg-rose-100 text-rose-800 px-3 py-1.5 rounded-full text-xs font-bold">NEEDS REVIEW</span>
                @else
                    <span class="bg-amber-100 text-amber-800 px-3 py-1.5 rounded-full text-xs font-bold">PENDING</span>
                @endif
            </div>
        </div>

        <!-- Form Checklist Verifikasi -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <h2 class="font-bold text-base text-slate-900 border-b pb-3 mb-4">Checklist Kepatuhan SOP Dokumen</h2>
            <form action="{{ route('bap.verify', $bapDocument->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="divide-y divide-slate-100">
                    @foreach($bapDocument->checklistItems as $item)
                        <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="fulfilled[]" value="{{ $item->id }}" {{ $item->is_fulfilled ? 'checked' : '' }} class="mt-1 w-4 h-4 text-blue-600 rounded">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $item->item_name }}</p>
                                    <span class="text-[11px] uppercase font-bold {{ $item->requirement_type === 'mandatory' ? 'text-rose-600' : 'text-slate-400' }}">
                                        {{ $item->requirement_type }}
                                    </span>
                                </div>
                            </label>
                            <input type="text" name="notes[{{ $item->id }}]" value="{{ $item->notes }}" placeholder="Catatan pemeriksa..." class="border border-slate-300 rounded-lg px-3 py-1.5 text-xs w-full sm:w-64">
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t flex justify-between items-center">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-2.5 rounded-lg text-sm transition">
                        Simpan Hasil Verifikasi Checklist
                    </button>
                </div>
            </form>

            <form action="{{ route('bap.destroy', $bapDocument->id) }}" method="POST" onsubmit="return confirm('Hapus dokumen BAP ini?')" class="mt-4 text-right">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-rose-600 hover:underline">Hapus Dokumen</button>
            </form>
        </div>
    </main>
</body>
</html>