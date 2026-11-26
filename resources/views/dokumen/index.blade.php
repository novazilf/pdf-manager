<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Dokumen PDF — Laravel</title>
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-hover: #1d4ed8;
            --secondary: #0f766e;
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
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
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
        .brand h1 { font-size: 20px; font-weight: 700; letter-spacing: 0.3px; }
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
            background: #2563eb;
        }

        /* Layout */
        .container { max-width: 1050px; margin: auto; padding: 0 20px 40px; }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }
        .card {
            background: var(--surface);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            border: 1px solid var(--border);
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }
        .card-header h3 { font-size: 16px; color: #0f172a; }
        .badge-limit {
            background: #dbeafe;
            color: #1e40af;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }
        .badge-opt {
            background: #fef3c7;
            color: #92400e;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }

        /* Form Elements */
        .file-box {
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            padding: 16px;
            background: #f8fafc;
            margin-bottom: 14px;
            transition: 0.2s;
        }
        .file-box:hover { border-color: #2563eb; background: #eff6ff; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #334155; }
        input[type="file"] { width: 100%; font-size: 13px; }
        .hint { font-size: 12px; color: var(--muted); margin-top: 6px; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
            width: 100%;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-merge { background: var(--secondary); color: white; }
        .btn-merge:hover { background: #115e59; }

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
            letter-spacing: 0.5px;
            padding: 12px 14px;
            text-align: left;
            border-bottom: 2px solid var(--border);
        }
        td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            vertical-align: middle;
        }
        tr:hover td { background: #f8fafc; }
        .size-pill {
            background: #f1f5f9;
            color: #334155;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }
        .action-group { display: flex; gap: 6px; flex-wrap: wrap; }
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-view { background: #e0f2fe; color: #0369a1; }
        .btn-view:hover { background: #bae6fd; }
        .btn-down { background: #dcfce7; color: #15803d; }
        .btn-down:hover { background: #bbf7d0; }
        .btn-split { background: #fef3c7; color: #b45309; }
        .btn-split:hover { background: #fde68a; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <div class="brand">
            <h1>📄 Sistem Pengelolaan Dokumen</h1>
            <p>Upload, Validasi (Max 2 MB), Merge & Split PDF</p>
        </div>
        <div class="nav-links">
            <a href="{{ route('dokumen.index') }}" class="active">Kelola PDF</a>
            <a href="{{ url('/excel') }}">Kelola Excel</a>
        </div>
    </div>
</nav>

<div class="container">

    <!-- Notifikasi Sukses & Error -->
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

    <!-- Grid 2 Kolom: Upload Tunggal & Merge PDF -->
    <div class="grid-2">
        <!-- Card 1: Upload PDF (Max 2 MB) -->
        <div class="card">
            <div class="card-header">
                <h3>📤 Upload Dokumen PDF</h3>
                <span class="badge-limit">Maksimal 2 MB</span>
            </div>
            <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="file-box">
                    <label for="file_pdf">Pilih 1 File PDF:</label>
                    <input type="file" name="file_pdf" id="file_pdf" accept=".pdf,.doc,.docx,.jpg,.png" required>
                    <p class="hint">File < 2 MB akan disimpan. File > 2 MB atau non-PDF otomatis ditolak.</p>
                </div>
                <button type="submit" class="btn btn-primary">Upload PDF</button>
            </form>
        </div>

        <!-- Card 2: Merge PDF (Opsional) -->
        <div class="card">
            <div class="card-header">
                <h3>🔗 Merge PDF (Gabung File)</h3>
                <span class="badge-opt">Fitur Pengembangan</span>
            </div>
            <form action="{{ route('dokumen.merge') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="file-box">
                    <label for="files_pdf">Pilih 2 atau Lebih File PDF:</label>
                    <input type="file" name="files_pdf[]" id="files_pdf" accept="application/pdf,.pdf" multiple required>
                    <p class="hint">Tahan tombol <b>Ctrl</b> saat memilih beberapa file PDF sekaligus.</p>
                </div>
                <button type="submit" class="btn btn-merge">Gabungkan Jadi 1 PDF</button>
            </form>
        </div>
    </div>

    <!-- Card 3: Tabel Daftar Dokumen -->
    <div class="card">
        <div class="card-header">
            <h3>📚 Daftar Dokumen Tersimpan ({{ $dokumens->count() }} File)</h3>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>Nama Dokumen</th>
                        <th style="width: 120px;">Ukuran</th>
                        <th style="width: 160px;">Waktu Upload</th>
                        <th style="width: 240px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dokumens as $dokumen)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $dokumen->nama_asli }}</strong></td>
                            <td><span class="size-pill">{{ number_format($dokumen->ukuran / 1024, 2) }} KB</span></td>
                            <td style="color: #64748b; font-size: 13px;">
                                {{ $dokumen->created_at->format('d M Y, H:i') }}
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('dokumen.show', $dokumen) }}" target="_blank" class="btn-sm btn-view">👁️ Lihat</a>
                                    <a href="{{ route('dokumen.download', $dokumen) }}" class="btn-sm btn-down">⬇️ Unduh</a>
                                    <form action="{{ route('dokumen.split', $dokumen) }}" method="POST" style="display:inline;" onsubmit="return confirm('Pisahkan setiap halaman pada PDF ini menjadi file terpisah?');">
                                        @csrf
                                        <button type="submit" class="btn-sm btn-split">✂️ Split</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 30px; color: #64748b;">
                                Belum ada dokumen PDF yang diunggah. Silakan upload atau merge PDF di atas.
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