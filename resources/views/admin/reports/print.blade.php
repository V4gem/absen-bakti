<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi - {{ $periodLabel }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
            color: #000;
        }

        .header h2 {
            font-size: 16px;
            font-weight: normal;
            color: #000;
        }

        .header p {
            color: #333;
            margin-top: 5px;
        }

        .summary {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 5px;
        }

        .summary-item {
            text-align: center;
        }

        .summary-item .value {
            font-size: 24px;
            font-weight: bold;
        }

        .summary-item .label {
            font-size: 11px;
            color: #333;
        }

        /* Color Classes */
        .color-green {
            color: #10B981;
        }

        .color-orange {
            color: #F59E0B;
        }

        .color-red {
            color: #DC2626;
        }

        .color-black {
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
            font-size: 11px;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-green {
            background: #D1FAE5;
            color: #059669;
        }

        .badge-orange {
            background: #FEF3C7;
            color: #D97706;
        }

        .badge-red {
            background: #FEE2E2;
            color: #DC2626;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin: 20px 0 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #333;
            color: #000;
        }

        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }

        .signature {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 5px;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()"
            style="padding: 10px 20px; background: #10B981; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Cetak Laporan
        </button>
        <button onclick="window.close()"
            style="padding: 10px 20px; background: #64748B; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
            Tutup
        </button>
    </div>

    <div class="header">
        <h1>LAPORAN ABSENSI
            {{ strtoupper($reportType === 'daily' ? 'HARIAN' : ($reportType === 'weekly' ? 'MINGGUAN' : 'BULANAN')) }}
            BAKTI
        </h1>
        <h2>SISTEM ABSENSI INTERNSHIP - BAKTI KOMDIGI</h2>
        <p>Periode: {{ $periodLabel }}</p>
        @if($divisi)
            <p>Divisi: {{ $divisi }}</p>
        @endif
        @php
        // Gunakan request('date') karena $date tidak terbaca dari controller
        $tanggalCek = $date ?? request('date');
        $isWeekend = \Carbon\Carbon::parse($tanggalCek)->isWeekend();
        @endphp
        @if(($holiday || $isWeekend) && $reportType === 'daily')
            <p style="margin-top: 10px; padding: 8px; background: #FEF3C7; color: #D97706; border-radius: 4px;">
                <strong>{{ $holiday ? 'HARI LIBUR: ' . $holiday->name : 'HARI LIBUR: AKHIR PEKAN' }}</strong>
            </p>
        @endif
    </div>

    <div class="summary">
        <div class="summary-item">
            <div class="value color-green">{{ $summary['total'] }}</div>
            <div class="label">Total Internship</div>
        </div>
        <div class="summary-item">
            <div class="value color-green">{{ $summary['hadir'] }}</div>
            <div class="label">Hadir</div>
        </div>
        <div class="summary-item">
            <div class="value color-red">{{ $summary['terlambat'] }}</div>
            <div class="label">Terlambat</div>
        </div>
        <div class="summary-item">
            <div class="value color-orange">{{ $summary['izin'] }}</div>
            <div class="label">Izin</div>
        </div>
        <div class="summary-item">
            <div class="value color-orange">{{ $summary['sakit'] }}</div>
            <div class="label">Sakit</div>
        </div>
        <div class="summary-item">
            <div class="value color-red">{{ $summary['alpha'] }}</div>
            <div class="label">{{ (($holiday || $isWeekend) && $reportType === 'daily') ? 'Libur' : 'Alpha' }}</div>
        </div>
    </div>

    <div class="section-title">DATA KEHADIRAN INTERNSHIP</div>
    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="100">NIM</th>
                <th>Nama Internship</th>
                <th width="150">Divisi</th>
                <th width="150">Institusi</th>
                <th width="80">Hadir</th>
                <th width="80">Terlambat</th>
                <th width="80">Ket</th>
            </tr>
        </thead>
        <tbody>
            @forelse($interns as $index => $intern)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $intern->nim }}</td>
                    <td>{{ $intern->nama }}</td>
                    <td>{{ $intern->divisi }}</td>
                    <td>{{ $intern->institusi ?? '-' }}</td>
                    <td style="text-align: center" class="color-green">{{ $intern->attendance_summary['hadir'] }}</td>
                    <td style="text-align: center" class="color-red">{{ $intern->attendance_summary['terlambat'] }}</td>
                    <td>
                        @if($intern->attendance_summary['izin'] > 0)
                            <span class="badge badge-orange">{{ $intern->attendance_summary['izin'] }} Izin</span>
                        @elseif($intern->attendance_summary['sakit'] > 0)
                            <span class="badge badge-orange">{{ $intern->attendance_summary['sakit'] }} Sakit</span>
                        @elseif($intern->attendance_summary['hadir'] > 0 || $intern->attendance_summary['terlambat'] > 0)
                            <span class="badge badge-green">Hadir</span>
                        @else
                            @if(($holiday || $isWeekend) && $reportType === 'daily')
                                <span class="badge badge-orange">Libur</span>
                            @else
                                <span class="badge badge-red">Alpha</span>
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div></div>
        <div class="signature">
            <p>{{ now()->format('d F Y') }}</p>
            <p>Mengetahui,</p>
            <p>Pimpinan</p>
            <div class="signature-line">
                <p>____________________</p>
            </div>
        </div>
    </div>
</body>

</html>