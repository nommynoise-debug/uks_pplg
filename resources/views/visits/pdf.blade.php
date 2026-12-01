<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan UKS</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            color: #1f332b;
            margin: 0;
            padding: 16px;
        }
        .header {
            border-bottom: 2.5px solid #2d7a5e;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #1b4332;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 10px;
            color: #52796f;
        }
        .meta {
            margin-bottom: 12px;
            background: #f3faf6;
            border: 1px solid #c6e8d5;
            padding: 8px 10px;
            border-radius: 6px;
            font-size: 9.5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #2d7a5e;
            color: #ffffff;
            text-align: left;
            padding: 7px 6px;
            font-size: 9.5px;
            border: 1px solid #24624c;
        }
        td {
            padding: 6px;
            border: 1px solid #d5eadf;
            vertical-align: top;
            font-size: 9.5px;
        }
        tr:nth-child(even) td {
            background-color: #f6fbf8;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 8.5px;
            font-weight: bold;
        }
        .badge-selesai { background: #dcfce7; color: #166534; }
        .badge-dirawat { background: #e0f2fe; color: #075985; }
        .badge-dirujuk { background: #fef3c7; color: #92400e; }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <table style="border: none; width: 100%;">
            <tr>
                <td style="border: none; background: transparent; width: 58px; padding: 0; vertical-align: middle;">
                    @if (file_exists(public_path('images/logo-ukatel-icon.png')))
                        <img src="{{ public_path('images/logo-ukatel-icon.png') }}" alt="Logo UKATEL" style="width: 48px; height: 48px;">
                    @endif
                </td>
                <td style="border: none; background: transparent; padding: 0 0 0 8px; vertical-align: middle;">
                    <h1>LAPORAN DATA KUNJUNGAN SISWA — UKS LULU SEHAT</h1>
                    <p>UKATEL (Unit Kesehatan Telkom) &bull; Sistem Informasi Usaha Kesehatan Sekolah Terpadu</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="meta">
        <strong>Dicetak pada:</strong> {{ $generatedAt->format('d/m/Y H:i') }} WIB &nbsp;|&nbsp;
        <strong>Petugas:</strong> {{ $officer->name ?? 'Admin UKS' }} &nbsp;|&nbsp;
        <strong>Total Data:</strong> {{ $visits->count() }} kunjungan
        @if (!empty($filters['date_from']) || !empty($filters['date_to']))
            &nbsp;|&nbsp; <strong>Periode:</strong> {{ $filters['date_from'] ?: 'Awal' }} s/d {{ $filters['date_to'] ?: 'Sekarang' }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 12%;">Waktu Kunjungan</th>
                <th style="width: 15%;">Siswa & Kelas</th>
                <th style="width: 24%;">Keluhan & Diagnosa</th>
                <th style="width: 18%;">Obat</th>
                <th style="width: 17%;">Tindakan</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($visits as $index => $visit)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $visit->visited_at->format('d/m/Y') }}</strong><br>
                        <span style="color: #52796f;">{{ $visit->visited_at->format('H:i') }} WIB</span>
                    </td>
                    <td>
                        <strong>{{ $visit->student->name ?? '-' }}</strong><br>
                        NIS: {{ $visit->student->nis ?? '-' }} ({{ $visit->student->class_name ?? '-' }})
                    </td>
                    <td>
                        {{ $visit->complaint }}
                        @if ($visit->diagnosis)
                            <br><strong>Diagnosa:</strong> {{ $visit->diagnosis }}
                        @endif
                    </td>
                    <td>
                        @if ($visit->medicine)
                            <strong>{{ $visit->medicine->name }}</strong> ({{ $visit->medicine_qty }} {{ $visit->medicine->unit }})
                        @else
                            Tanpa obat
                        @endif
                    </td>
                    <td>{{ $visit->action_taken ?: '-' }}</td>
                    <td>
                        <span class="badge badge-{{ $visit->status }}">{{ $visit->status_label }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 14px;">Tidak ada data kunjungan sesuai filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,<br>Petugas UKS Lulu Sehat</p>
        <br><br>
        <p><strong>{{ $officer->name ?? 'Petugas UKS' }}</strong></p>
    </div>
</body>
</html>
