<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Executive Summary - SI-MONIKA</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #1e40af;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header .logo {
            font-size: 24px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        .header .company {
            font-size: 14px;
            color: #555;
        }
        .header .address {
            font-size: 10px;
            color: #777;
        }
        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
            margin: 20px 0;
            padding: 10px;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
        }
        .meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 11px;
            color: #666;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #1e40af;
            border-bottom: 2px solid #bfdbfe;
            padding-bottom: 5px;
            margin: 20px 0 10px 0;
        }
        .summary-cards {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }
        .summary-card {
            flex: 1;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
        }
        .summary-card .label {
            font-size: 10px;
            color: #6b7280;
            text-transform: uppercase;
        }
        .summary-card .value {
            font-size: 18px;
            font-weight: bold;
            color: #111827;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            text-align: left;
            font-size: 10px;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
            color: #374151;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #e5e7eb;
            font-size: 10px;
            color: #6b7280;
            text-align: center;
        }
        .no-select {
            user-select: none;
            -webkit-user-select: none;
        }
    </style>
</head>
<body class="no-select">
    <div class="header">
        <div class="logo">NAMA PERUSAHAAN</div>
        <div class="company">PT. Contoh Perusahaan Indonesia</div>
        <div class="address">Jl. Contoh No. 123, Jakarta Selatan, DKI Jakarta 12345</div>
    </div>

    <div class="title">LAPORAN EXECUTIVE SUMMARY</div>

    <div class="meta">
        <div>
            <strong>Periode:</strong>
            @if ($periodeMulai && $periodeSelesai)
                {{ \Carbon\Carbon::parse($periodeMulai)->format('d M Y') }} — {{ \Carbon\Carbon::parse($periodeSelesai)->format('d M Y') }}
            @else
                Semua Data
            @endif
        </div>
        <div>
            <strong>Dicetak:</strong> {{ $generatedAt }}
        </div>
        <div>
            <strong>Oleh:</strong> {{ $generatedBy }}
        </div>
    </div>

    <div class="section-title">Ringkasan Global</div>
    <div class="summary-cards">
        <div class="summary-card">
            <div class="label">Kampanye Aktif</div>
            <div class="value">{{ $summary['total_campaign_aktif'] }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Realisasi Anggaran</div>
            <div class="value">Rp {{ number_format($summary['total_realisasi_anggaran'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Global KPI</div>
            <div class="value">{{ number_format($summary['global_kpi_achievement'], 1) }}%</div>
        </div>
        <div class="summary-card">
            <div class="label">Sisa Saldo</div>
            <div class="value">Rp {{ number_format($summary['sisa_saldo_divisi'], 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="section-title">Detail Per Campaign</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Campaign</th>
                <th>Jenis</th>
                <th>Periode</th>
                <th>KPI %</th>
                <th>Budget %</th>
                <th>ROAS</th>
                <th>Skor</th>
                <th>Rekomendasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($campaigns as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $item['nama_campaign'] }}</strong></td>
                    <td>{{ $item['jenis_campaign'] }}</td>
                    <td>{{ $item['periode_mulai'] }} — {{ $item['periode_selesai'] }}</td>
                    <td>
                        @if ($item['avg_kpi_pct'] >= 80)
                            <span style="color: #059669;">{{ number_format($item['avg_kpi_pct'], 1) }}%</span>
                        @elseif ($item['avg_kpi_pct'] >= 50)
                            <span style="color: #d97706;">{{ number_format($item['avg_kpi_pct'], 1) }}%</span>
                        @else
                            <span style="color: #dc2626;">{{ number_format($item['avg_kpi_pct'], 1) }}%</span>
                        @endif
                    </td>
                    <td>{{ number_format($item['budget_utilization_pct'], 1) }}%</td>
                    <td>{{ number_format($item['roas'], 2) }}x</td>
                    <td><strong>{{ number_format($item['overall_score'], 0) }}</strong></td>
                    <td>
                        @if ($item['recommendation'] === 'Layak Diperluas')
                            <span class="badge-success">{{ $item['recommendation'] }}</span>
                        @elseif ($item['recommendation'] === 'Perlu Evaluasi')
                            <span class="badge-warning">{{ $item['recommendation'] }}</span>
                        @else
                            <span class="badge-danger">{{ $item['recommendation'] }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; color: #6b7280;">Tidak ada data campaign aktif.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Catatan:</strong> ROAS menggunakan proxy pendapatan (click × 10.000). Skor akhir = (KPI × 40%) + (Anggaran × 30%) + (ROAS × 30%).</p>
        <p style="margin-top: 10px;">Dokumen ini dihasilkan secara otomatis oleh SI-MONIKA — Sistem Informasi Monitoring Kampanye</p>
        <p>Dicetak pada: {{ $generatedAt }}</p>
    </div>
</body>
</html>
