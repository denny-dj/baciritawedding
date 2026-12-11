{{-- Fitur 2 — Laporan Data Booking (PDF via dompdf / HTML siap cetak) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Booking Bacirita Wedding — {{ $generatedAt }}</title>
    <style>
        @page { size: A4 landscape; margin: 14mm 12mm; }
        * { box-sizing: border-box; }
        body { font-family: {{ $forPdf ? '"DejaVu Sans", sans-serif' : '"Segoe UI", Roboto, Arial, sans-serif' }}; font-size: 10px; color: #111; margin: 0; }
        .head { width: 100%; border-bottom: 2px solid #111; padding-bottom: 10px; margin-bottom: 14px; }
        .head td { vertical-align: middle; }
        .logo { height: 40px; }
        h1 { font-size: 16px; margin: 0; letter-spacing: .5px; }
        .meta { color: #666; font-size: 9px; margin-top: 3px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #111; color: #fff; text-align: left; font-size: 9px; text-transform: uppercase; letter-spacing: .4px; padding: 7px 6px; }
        table.data td { border-bottom: 1px solid #e3e3df; padding: 6px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f7f7f5; }
        .no { width: 22px; color: #888; }
        .status { display: inline-block; padding: 2px 7px; border: 1px solid #111; border-radius: 10px; font-size: 8.5px; white-space: nowrap; }
        .msg { color: #444; }
        .foot { margin-top: 14px; color: #888; font-size: 8.5px; text-align: right; }
        .noprint { margin: 0 0 12px; padding: 10px 12px; background: #fff8e1; border: 1px solid #f0d58a; font-size: 12px; }
        .noprint button { margin-left: 8px; padding: 6px 12px; background: #111; color: #fff; border: 0; cursor: pointer; }
        @media print { .noprint { display: none; } body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
    </style>
</head>
<body>
    @unless ($forPdf)
        <div class="noprint">
            Tekan <b>Ctrl + P</b> lalu pilih <b>Simpan sebagai PDF</b> (orientasi Landscape).
            <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    @endunless

    <table class="head">
        <tr>
            <td>
                <h1>DATA PELANGGAN BOOKING</h1>
                <div class="meta">Bacirita Wedding — Islamic Wedding &amp; Planner · Dicetak {{ $generatedAt }} · {{ $rows->count() }} data</div>
            </td>
            <td style="text-align:right;">
                @if ($logo)
                    <img src="{{ $logo }}" class="logo" alt="Bacirita Wedding">
                @endif
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="no">No</th>
                @foreach ($columns as $label)
                    <th>{{ $label }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $i => $row)
                <tr>
                    <td class="no">{{ $i + 1 }}</td>
                    @foreach (array_keys($columns) as $key)
                        <td @class(['msg' => $key === 'message'])>
                            @if ($key === 'status' && $row[$key] !== '')
                                <span class="status">{{ $row[$key] }}</span>
                            @elseif ($key === 'message')
                                {{ \Illuminate\Support\Str::limit($row[$key], 160) }}
                            @else
                                {{ $row[$key] }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="foot">Dokumen internal — Bacirita Wedding</div>

    @unless ($forPdf)
        <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });</script>
    @endunless
</body>
</html>
