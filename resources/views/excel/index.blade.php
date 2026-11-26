<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Selamat Datang di Aplikasi Manajemen File Excel — Laravel</title>
    <style>
        :root {
            --primary: #15803d;
            --primary-hover: #166534;
            --bg: #f1f5f9;
            --surface: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }
        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #0f172a 0%, #14532d 100%);
            color: white;
            padding: 18px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .nav-container {
            max-width: 1050px;
            margin: auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .brand h1 { font-size: 20px; font-weight: 700; }
        .brand p { font-size: 13px; color: #cbd5e1; }
        .nav-links { display: flex; gap: 10px; }
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            background: rgba(255,255,255,0.1);
            transition: 0.2s;
        }
        .nav-links a.active, .nav-links a:hover {
            background: #16a34a;
        }

        /* Layout */
        .container { max-width: 1050px; margin: auto; padding: 0 20px 40px; }
        .card {
            background: var(--surface);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            border: 1px solid var(--border);
            margin-bottom: 24px;
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 10px;
        }
        .card-header h3 { font-size: 16px; color: #0f172a; }
        .badge-format {
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }

        /* Form */
        .file-box {
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            padding: 16px;
            background: #f8fafc;
            margin-bottom: 14px;
        }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #334155; }
        input[type="file"] { width: 100%; font-size: 13px; }
        .hint { font-size: 12px; color: var(--muted); margin-top: 6px; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-export { background: #1e3a8a; color: white; }
        .btn-export:hover { background: #1d4ed8; }

        /* Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-success { background: #dcfce7; color: #166534; border-left: 5px solid #16a34a; }
        .alert-error { background: #fee2e2; color: #991b1b; border-left: 5px solid #dc2626; }

        /* Table */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            text-transform: uppercase;
            padding: 12px 14px;
            text-align: left;
            border-bottom: 2px solid var(--border);
        }
        td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }
        tr:hover td { background: #f8fafc; }
        .nim-badge {
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 6px;
            font-family: monospace;
            font-weight: 600;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <div class="brand">
            <h1>📊 Sistem Pengelolaan File Excel</h1>
            <p>Import Data Spreadsheet ke MySQL & Export Excel (.xlsx)</p>
        </div>
        <div class="nav-links">
            <a href="{{ route('dokumen.index') }}">Kelola PDF</a>
            <a href="{{ route('excel.index') }}" class="active">Kelola Excel</a>
        </div>
    </div>
</nav>

<div class="container">

    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>⚠️ {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Card 1: Form Import Excel -->
    <div class="card">
        <div class="card-header">
            <h3>📥 Import Data Excel ke Database</h3>
            <span class="badge-format">Format: .xlsx / .xls / .csv</span>
        </div>

        <form action="{{ route('excel.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="file-box">
                <label for="file_excel">Pilih File Excel atau CSV:</label>
                <input type="file" name="file_excel" id="file_excel" required>
                <p class="hint">Pastikan baris pertama (header) file Excel berisi kolom: <b>nim</b>, <b>nama</b>, dan <b>kelas</b> (huruf kecil).</p>
            </div>
            <button type="submit" class="btn btn-primary">Upload & Import ke MySQL</button>
        </form>
    </div>

    <!-- Card 2: Daftar Data & Tombol Export -->
    <div class="card">
        <div class="card-header">
            <h3>📋 Daftar Data Mahasiswa ({{ $mahasiswas->count() }} Data)</h3>
            <a href="{{ route('excel.export') }}" class="btn btn-export">⬇️ Export & Download Excel (.xlsx)</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">No.</th>
                        <th style="width: 180px;">NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th style="width: 150px;">Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswas as $mhs)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="nim-badge">{{ $mhs->nim }}</span></td>
                            <td><strong>{{ $mhs->nama }}</strong></td>
                            <td>{{ $mhs->kelas }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 30px; color: #64748b;">
                                Belum ada data hasil import. Silakan unggah file Excel di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>