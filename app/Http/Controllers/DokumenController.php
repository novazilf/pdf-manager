<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use setasign\Fpdi\Fpdi;

class DokumenController extends Controller
{
    public function index()
    {
        $dokumens = Dokumen::latest()->get();

        return view('dokumen.index', compact('dokumens'));
    }

    // 1. UPLOAD SINGLE PDF (BATAS MAKSIMAL 2 MB = 2048 KB)
    public function store(Request $request)
    {
        $request->validate([
            'file_pdf' => 'required|file|mimes:pdf|mimetypes:application/pdf|max:2048',
        ], [
            'file_pdf.required'  => 'Pilih file PDF terlebih dahulu.',
            'file_pdf.mimes'     => 'Format file ditolak! Hanya menerima dokumen PDF.',
            'file_pdf.mimetypes' => 'Tipe MIME file harus application/pdf.',
            'file_pdf.max'       => 'Upload ditolak! Ukuran file melebihi batas maksimal 2 MB.',
        ]);

        $file = $request->file('file_pdf');
        $namaAsli = $file->getClientOriginalName();
        $path = $file->store('dokumen', 'public');

        Dokumen::create([
            'nama_asli' => $namaAsli,
            'nama_file' => basename($path),
            'path_file' => $path,
            'ukuran'    => $file->getSize(),
        ]);

        return redirect()->route('dokumen.index')
            ->with('success', 'Berhasil! File PDF (di bawah 2 MB) telah diunggah.');
    }

    // 2. LIHAT PDF DI BROWSER
    public function show(Dokumen $dokumen)
    {
        abort_unless(
            Storage::disk('public')->exists($dokumen->path_file),
            404
        );

        return response()->file(
            Storage::disk('public')->path($dokumen->path_file),
            ['Content-Type' => 'application/pdf']
        );
    }

    // 3. DOWNLOAD PDF
    public function download(Dokumen $dokumen)
    {
        abort_unless(
            Storage::disk('public')->exists($dokumen->path_file),
            404
        );

        return response()->download(
            Storage::disk('public')->path($dokumen->path_file),
            $dokumen->nama_asli
        );
    }

    // 4. FITUR TAMBAHAN: MERGE PDF (MENGGABUNGKAN BEBERAPA PDF)
    public function merge(Request $request)
    {
        $request->validate([
            'files_pdf'   => 'required|array|min:2',
            'files_pdf.*' => 'required|file|mimes:pdf|max:2048',
        ], [
            'files_pdf.required' => 'Pilih minimal 2 file PDF untuk digabungkan.',
            'files_pdf.min'      => 'Minimal pilih 2 file PDF untuk proses Merge.',
            'files_pdf.*.mimes'  => 'Semua file yang digabungkan harus berformat PDF.',
            'files_pdf.*.max'    => 'Ukuran masing-masing file maksimal 2 MB.',
        ]);

        $pdf = new Fpdi();

        foreach ($request->file('files_pdf') as $file) {
            $pageCount = $pdf->setSourceFile($file->getPathname());
            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $templateId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($templateId);
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($templateId);
            }
        }

        $namaBaru = 'Merged_' . date('Ymd_His') . '.pdf';
        $namaFileUnik = Str::random(40) . '.pdf';
        $pathSimpan = 'dokumen/' . $namaFileUnik;

        Storage::disk('public')->put($pathSimpan, $pdf->Output('S'));

        Dokumen::create([
            'nama_asli' => $namaBaru,
            'nama_file' => $namaFileUnik,
            'path_file' => $pathSimpan,
            'ukuran'    => Storage::disk('public')->size($pathSimpan),
        ]);

        return redirect()->route('dokumen.index')
            ->with('success', 'Berhasil menggabungkan ' . count($request->file('files_pdf')) . ' file PDF menjadi ' . $namaBaru);
    }

    // 5. FITUR TAMBAHAN: SPLIT PDF (MEMISAHKAN PDF PER HALAMAN)
    public function split(Dokumen $dokumen)
    {
        abort_unless(
            Storage::disk('public')->exists($dokumen->path_file),
            404
        );

        $sourcePath = Storage::disk('public')->path($dokumen->path_file);
        $sourcePdf = new Fpdi();
        $pageCount = $sourcePdf->setSourceFile($sourcePath);

        if ($pageCount <= 1) {
            return redirect()->route('dokumen.index')
                ->withErrors(['split' => 'Dokumen ini hanya memiliki 1 halaman sehingga tidak dapat di-split.']);
        }

        $baseName = pathinfo($dokumen->nama_asli, PATHINFO_FILENAME);

        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            $newPdf = new Fpdi();
            $newPdf->setSourceFile($sourcePath);
            $templateId = $newPdf->importPage($pageNo);
            $size = $newPdf->getTemplateSize($templateId);

            $newPdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $newPdf->useTemplate($templateId);

            $namaHalaman = $baseName . '_Halaman_' . $pageNo . '.pdf';
            $namaFileUnik = Str::random(40) . '.pdf';
            $pathSimpan = 'dokumen/' . $namaFileUnik;

            Storage::disk('public')->put($pathSimpan, $newPdf->Output('S'));

            Dokumen::create([
                'nama_asli' => $namaHalaman,
                'nama_file' => $namaFileUnik,
                'path_file' => $pathSimpan,
                'ukuran'    => Storage::disk('public')->size($pathSimpan),
            ]);
        }

        return redirect()->route('dokumen.index')
            ->with('success', "Berhasil memisahkan dokumen menjadi {$pageCount} file halaman terpisah.");
    }
}
