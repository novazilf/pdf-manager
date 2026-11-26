<?php
namespace App\Exports;
use App\Models\Mahasiswa;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MahasiswaExport implements FromCollection, WithHeadings
{
    public function collection(): Enumerable
    {
        return Mahasiswa::select('nim', 'nama', 'kelas')->get();
    }

    public function headings(): array
    {
        return ['NIM', 'Nama Mahasiswa', 'Kelas'];
    }
}