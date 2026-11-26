<?php
namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use App\Imports\MahasiswaImport;
use App\Exports\MahasiswaExport;
use Maatwebsite\Excel\Facades\Excel;
class ExcelController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::latest()->get();

        return view('excel.index', compact('mahasiswas'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file_excel.required' => 'Pilih file Excel terlebih dahulu.',
            'file_excel.mimes'    => 'Format file ditolak! Hanya menerima .xlsx, .xls, atau .csv.',
            'file_excel.max'      => 'Ukuran file maksimal 2 MB.',
        ]);

        Excel::import(new MahasiswaImport, $request->file('file_excel'));

        return redirect()->route('excel.index')
            ->with('success', 'Berhasil! Data Excel telah diimport ke database MySQL.');
    }

    public function export()
    {
        return Excel::download(new MahasiswaExport, 'data_mahasiswa.xlsx');
    }
}