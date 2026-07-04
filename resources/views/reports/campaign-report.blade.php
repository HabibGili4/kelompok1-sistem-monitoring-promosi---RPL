<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Campaign - SI-MONIKA</title>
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
            margin-bottom: 20px;
            font-size: 11px;
            color: #666;
        }
        .meta div {
            margin-bottom: 5px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #1e40af;
            border-bottom: 2px solid #bfdbfe;
            padding-bottom: 5px;
            margin: 20px 0 10px 0;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        .info-box {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px;
        }
        .info-box .label {
            font-size: 10px;
            color: #6b7280;
            text-transform: uppercase;
        }
        .info-box .value {
            font-size: 16px;
            font-weight: bold;
            color: #111827;
            margin-top: 3px;
        }
        .score-box {
            text-align: center;
            border: 2px solid #1e40af;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }
        .score-box .score-value {
            font-size: 48px;
            font-weight: bold;
            color: #1e40af;
        }
        .score-box .score-label {
            font-size: 12px;
            color: #6b7280;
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

    <div class="title">LAPORAN CAMPAIGN</div>

    <div class="meta">
        <div><strong>Campaign:</strong> {{ $campaign->nama_campaign }}</div>
        <div><strong>Jenis:</strong> {{ $campaign->jenis_campaign }}</div>
        <div><strong>Periode:</strong> {{ $campaign->periode_mulai?->format('d M Y') }} — {{ $campaign->periode_selesai?->format('d M Y') }}</div>
        <div><strong>Dicetak:</strong> {{ $generatedAt }} | <strong>Oleh:</strong> {{ $generatedBy }}</div>
    </div>

    <div class="section-title">Informasi Campaign</div>
    <div class="info-grid">
        <div class="info-box">
            <div class="label">Alokasi Anggaran</div>
            <div class="value">Rp {{ number_format($campaign->alokasi_anggaran_awal ?? 0, 0, ',', '.') }}</div>
        </div>
        <div class="info-box">
            <div class="label">Target KPI Awal</div>
            <div class="value">{{ number_format($campaign->target_kpi_awal ?? 0, 2) }}</div>
        </div>
        <div class="info-box">
            <div class="label">Rata-rata KPI Achievement</div>
            <div class="value">{{ number_format($analytics['avg_kpi_pct'], 1) }}%</div>
        </div>
        <div class="info-box">
            <div class="label">Budget Utilization</div>
            <div class="value">{{ number_format($analytics['budget_utilization_pct'], 1) }}%</div>
        </div>
    </div>

    <div class="section-title">Skor Analitik</div>
    <div class="score-box">
        <div class="score-value">{{ number_format($analytics['overall_score'], 0) }}</div>
        <div class="score-label">SKOR AKHIR</div>
        <div style="margin-top: 10px;">
            @if ($analytics['recommendation'] === 'Layak Diperluas')
                <span class="badge-success" style="font-size: 12px; padding: 5px 15px;">{{ $analytics['recommendation'] }}</span>
            @elseif ($analytics['recommendation'] === 'Perlu Evaluasi')
                <span class="badge-warning" style="font-size: 12px; padding: 5px 15px;">{{ $analytics['recommendation'] }}</span>
            @else
                <span class="badge-danger" style="font-size: 12px; padding: 5px 15px;">{{ $analytics['recommendation'] }}</span>
            @endif
        </div>
    </div>

    <div class="section-title">Rincian Skor</div>
    <table>
        <thead>
            <tr>
                <th>Metrik</th>
                <th>Nilai</th>
                <th>Bobot</th>
                <th>Skor</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>KPI Achievement</td>
                <td>{{ number_format($analytics['avg_kpi_pct'], 2) }}%</td>
                <td>40%</td>
                <td>{{ number_format(min($analytics['avg_kpi_pct'], 100) * 0.4, 2) }}</td>
            </tr>
            <tr>
                <td>Budget Score</td>
                <td>{{ number_format($analytics['budget_utilization_pct'], 2) }}%</td>
                <td>30%</td>
                <td>
                    @if ($analytics['budget_utilization_pct'] <= 100)
                        {{ number_format(100 * 0.3, 2) }}
                    @elseif ($analytics['budget_utilization_pct'] <= 120)
                        {{ number_format(75 * 0.3, 2) }}
                    @elseif ($analytics['budget_utilization_pct'] <= 150)
                        {{ number_format(50 * 0.3, 2) }}
                    @else
                        {{ number_format(25 * 0.3, 2) }}
                    @endif
                </td>
            </tr>
            <tr>
                <td>ROAS Score</td>
                <td>{{ number_format($analytics['roas'], 2) }}x</td>
                <td>30%</td>
                <td>
                    @if ($analytics['roas'] >= 2)
                        {{ number_format(100 * 0.3, 2) }}
                    @elseif ($analytics['roas'] >= 1)
                        {{ number_format(75 * 0.3, 2) }}
                    @elseif ($analytics['roas'] >= 0.5)
                        {{ number_format(50 * 0.3, 2) }}
                    @else
                        {{ number_format(25 * 0.3, 2) }}
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    @if ($achievements->isNotEmpty())
        <div class="section-title">Capaian KPI</div>
        <table>
            <thead>
                <tr>
                    <th>Indikator</th>
                    <th>Target</th>
                    <th>Aktual</th>
                    <th>Pencapaian</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($achievements as $achievement)
                    <tr>
                        <td>{{ $achievement['nama_indikator'] ?? '-' }}</td>
                        <td>{{ number_format($achievement['target'] ?? 0, 2) }}</td>
                        <td>{{ number_format($achievement['actual'] ?? 0, 2) }}</td>
                        <td>
                            @php
                                $pct = ($achievement['target'] ?? 0) > 0
                                    ? (($achievement['actual'] ?? 0) / ($achievement['target'] ?? 1)) * 100
                                    : 0;
                            @endphp
                            {{ number_format($pct, 1) }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        <p><strong>Catatan:</strong> ROAS menggunakan proxy pendapatan (click × 10.000). Skor akhir = (KPI × 40%) + (Anggaran × 30%) + (ROAS × 30%).</p>
        <p style="margin-top: 10px;">Dokumen ini dihasilkan secara otomatis oleh SI-MONIKA — Sistem Informasi Monitoring Kampanye</p>
        <p>Dicetak pada: {{ $generatedAt }}</p>
    </div>
</body>
</html>
