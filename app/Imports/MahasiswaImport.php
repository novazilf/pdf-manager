<?php
namespace App\Imports;
use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
class MahasiswaImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row): Model|array|null
    {
        if (empty($row['nim'])) {
            return null;
        }

        return new Mahasiswa([
            'nim'   => (string) $row['nim'],
            'nama'  => $row['nama'] ?? '-',
            'kelas' => $row['kelas'] ?? '-',
        ]);
    }
}