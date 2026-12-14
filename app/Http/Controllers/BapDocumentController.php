<?php

namespace App\Http\Controllers;

use App\Models\BapChecklistItem;
use App\Models\BapDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BapDocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = BapDocument::with('checklistItems')->latest();

        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('bap_number', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('sop_code', 'like', "%{$search}%")
                  ->orWhere('bap_type', 'like', "%{$search}%");
            });
        }

        $documents = $query->get();

        $stats = [
            'total' => BapDocument::count(),
            'pending' => BapDocument::where('verification_status', 'pending')->count(),
            'verified' => BapDocument::where('verification_status', 'verified')->count(),
            'needs_review' => BapDocument::where('verification_status', 'needs_review')->count(),
        ];

        return view('bap.index', compact('documents', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bap_type' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'sop_code' => 'nullable|string|max:50',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,png|max:5120',
        ]);

        $filePath = null;
        $extractedText = '';

        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $filePath = $file->store('bap_documents', 'public');
            $extractedText = @file_get_contents($file->getRealPath()) ?: '';
        }

        $corpus = strtolower($validated['title'] . ' ' . $validated['bap_type'] . ' ' . ($validated['sop_code'] ?? '') . ' ' . $extractedText);
        $dictionary = [
            'serah terima', 'tanda tangan', 'materai', 'spesifikasi',
            'invoice', 'faktur', 'purchase order', 'po', 'sop',
            'inspeksi', 'garansi', 'uji fungsi', 'lampiran'
        ];

        $matched = [];
        foreach ($dictionary as $kw) {
            if (str_contains($corpus, $kw)) {
                $matched[] = strtoupper($kw);
            }
        }

        $nextId = (BapDocument::max('id') ?? 0) + 1;
        $bapNumber = 'BAP-' . now()->format('Ym') . '-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);

        $document = BapDocument::create([
            'bap_number' => $bapNumber,
            'bap_type' => $validated['bap_type'],
            'title' => $validated['title'],
            'sop_code' => $validated['sop_code'] ?: 'SOP-BAP-01',
            'file_path' => $filePath,
            'matched_keywords' => array_values(array_unique($matched)),
            'verification_status' => 'pending',
        ]);

        $templates = $this->getChecklistTemplate($validated['bap_type']);
        foreach ($templates as $tpl) {
            BapChecklistItem::create([
                'bap_document_id' => $document->id,
                'item_name' => $tpl['name'],
                'requirement_type' => $tpl['type'],
                'is_fulfilled' => false,
            ]);
        }

        return redirect()->route('bap.show', $document->id)
            ->with('success', "Dokumen {$bapNumber} berhasil dibuat & dipindai sistem cerdas.");
    }

    public function show(BapDocument $bapDocument)
    {
        $bapDocument->load('checklistItems');
        return view('bap.show', compact('bapDocument'));
    }

    public function verifyChecklist(Request $request, BapDocument $bapDocument)
    {
        $fulfilledIds = $request->input('fulfilled', []);
        $notes = $request->input('notes', []);

        foreach ($bapDocument->checklistItems as $item) {
            $item->update([
                'is_fulfilled' => in_array($item->id, $fulfilledIds),
                'notes' => $notes[$item->id] ?? null,
            ]);
        }

        $unfulfilledMandatory = $bapDocument->checklistItems()
            ->where('requirement_type', 'mandatory')
            ->where('is_fulfilled', false)
            ->count();

        if ($unfulfilledMandatory === 0) {
            $bapDocument->update([
                'verification_status' => 'verified',
                'verified_at' => now(),
            ]);
            $msg = 'Seluruh syarat wajib terpenuhi. Status dokumen otomatis menjadi VERIFIED.';
        } else {
            $bapDocument->update([
                'verification_status' => 'needs_review',
                'verified_at' => null,
            ]);
            $msg = "Masih ada {$unfulfilledMandatory} syarat wajib yang belum terpenuhi (Status: NEEDS REVIEW).";
        }

        return redirect()->route('bap.show', $bapDocument->id)->with('success', $msg);
    }

    public function destroy(BapDocument $bapDocument)
    {
        if ($bapDocument->file_path) {
            Storage::disk('public')->delete($bapDocument->file_path);
        }
        $bapDocument->delete();

        return redirect()->route('bap.index')->with('success', 'Dokumen BAP berhasil dihapus.');
    }

    private function getChecklistTemplate(string $bapType): array
    {
        return match ($bapType) {
            'Berita Acara Serah Terima (BAST)' => [
                ['name' => 'Nomor Purchase Order (PO) / Kontrak tercantum valid', 'type' => 'mandatory'],
                ['name' => 'Tanda tangan & stempel pihak vendor dan penerima', 'type' => 'mandatory'],
                ['name' => 'Daftar kuantitas dan spesifikasi barang sesuai fisik', 'type' => 'mandatory'],
                ['name' => 'Dokumentasi foto serah terima barang', 'type' => 'optional'],
            ],
            'Berita Acara Pemeriksaan Pekerjaan (BAPP)' => [
                ['name' => 'Hasil uji fungsi (commissioning) dinyatakan lolos', 'type' => 'mandatory'],
                ['name' => 'Tanda tangan tim pemeriksa teknis & pengawas', 'type' => 'mandatory'],
                ['name' => 'Lampiran laporan progres pekerjaan 100%', 'type' => 'mandatory'],
                ['name' => 'Sertifikat garansi resmi dilampirkan', 'type' => 'optional'],
            ],
            default => [
                ['name' => 'Nomor dan tanggal dokumen sesuai registrasi SOP', 'type' => 'mandatory'],
                ['name' => 'Pengesahan pejabat berwenang lengkap', 'type' => 'mandatory'],
                ['name' => 'Dokumen pendukung / lampiran utama tersedia', 'type' => 'mandatory'],
                ['name' => 'Catatan audit tambahan', 'type' => 'na'],
            ],
        };
    }
}