<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marksheet-{{ $data['roll'] ?? $record->identifier_no }}</title>
    <style>
        @page { size: A4; margin: 12mm; }
        body { font-family: 'Courier New', Courier, monospace; background: #e2e8f0; margin: 0; padding: 20px; color: #0f172a; }
        .actions { text-align: center; margin-bottom: 16px; font-family: sans-serif; }
        .actions a, .actions button { padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 13px; border: none; cursor: pointer; text-decoration: none; margin: 0 5px; display: inline-block; }
        .btn-back { background: #334155; color: #fff; }
        .btn-print { background: #db2777; color: #fff; }
        .sheet { max-width: 760px; margin: 0 auto; background: #fff; padding: 38px 42px; border: 3px solid #1e293b; box-shadow: 0 10px 30px rgba(0,0,0,.1); }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 18px; }
        .header h2 { margin: 0; font-size: 17px; text-transform: uppercase; }
        .header p { margin: 4px 0; font-size: 12px; font-weight: 700; }
        .info { border: 1px solid #94a3b8; padding: 12px 14px; font-size: 12px; line-height: 1.7; margin-bottom: 16px; background: #f8fafc; }
        .grid-3 { display: flex; justify-content: space-between; border-top: 1px dashed #cbd5e1; margin-top: 6px; padding-top: 6px; }
        table.marks { width: 100%; border-collapse: collapse; font-size: 12px; margin-bottom: 16px; }
        table.marks th, table.marks td { border: 1px solid #334155; padding: 7px 10px; }
        table.marks th { background: #f1f5f9; text-align: left; }
        .gpa-bar { background: #ecfdf5; border: 1px solid #6ee7b7; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center; font-weight: 800; font-size: 14px; color: #065f46; }
        .footer { margin-top: 44px; padding-top: 14px; border-top: 1px solid #94a3b8; display: flex; justify-content: space-between; align-items: flex-end; font-size: 11px; }
        @media print { body { background: #fff; padding: 0; } .actions { display: none; } .sheet { box-shadow: none; max-width: 100%; } }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('maker.marksheet') }}" class="btn-back">&larr; ফর্মে ফিরে যান</a>
        <button onclick="window.print()" class="btn-print">মার্কশিট প্রিন্ট / PDF</button>
    </div>

    @php
        $qrText = "Exam: " . ($data['exam'] ?? '') . " | Board: " . ($data['board'] ?? '') . " | Roll: " . ($data['roll'] ?? '') . " | GPA: " . ($data['gpa'] ?? '');
        $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=96x96&data=" . urlencode($qrText);
    @endphp

    <div class="sheet">
        <div class="header">
            <h2>BOARD OF INTERMEDIATE AND SECONDARY EDUCATION, {{ $data['board'] ?? 'DHAKA' }}</h2>
            <p>BANGLADESH</p>
            <p style="font-size: 15px; text-decoration: underline;">ACADEMIC TRANSCRIPT ({{ $data['exam'] ?? 'HSC' }} - {{ $data['year'] ?? '2022' }})</p>
        </div>

        <div class="info">
            <div>Name of Student: <strong>{{ $data['name'] ?? '' }}</strong></div>
            <div>Father's Name: <strong>{{ $data['father'] ?? '' }}</strong></div>
            <div>Mother's Name: <strong>{{ $data['mother'] ?? '' }}</strong></div>
            <div>Institution: <strong>{{ $data['institute'] ?? '' }}</strong></div>
            <div class="grid-3">
                <span>Roll No: <strong>{{ $data['roll'] ?? '' }}</strong></span>
                <span>Reg No: <strong>{{ $data['reg'] ?? '' }}</strong></span>
                <span>Passing Year: <strong>{{ $data['year'] ?? '' }}</strong></span>
            </div>
        </div>

        <table class="marks">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th style="text-align:center;">Marks</th>
                    <th style="text-align:center;">Letter Grade</th>
                    <th style="text-align:right;">Grade Point</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Bangla</td><td style="text-align:center;">165</td><td style="text-align:center;font-weight:700;">A+</td><td style="text-align:right;">5.0</td></tr>
                <tr><td>English</td><td style="text-align:center;">158</td><td style="text-align:center;font-weight:700;">A+</td><td style="text-align:right;">5.0</td></tr>
                <tr><td>Information &amp; Communication Tech</td><td style="text-align:center;">88</td><td style="text-align:center;font-weight:700;">A+</td><td style="text-align:right;">5.0</td></tr>
                <tr><td>Physics / Economics</td><td style="text-align:center;">172</td><td style="text-align:center;font-weight:700;">A+</td><td style="text-align:right;">5.0</td></tr>
            </tbody>
        </table>

        <div class="gpa-bar">
            <span>Grade Point Average (GPA):</span>
            <span>{{ $data['gpa'] ?? '5.00' }}</span>
        </div>

        <div class="footer">
            <div>Date of Issue: {{ now()->format('d-m-Y') }}</div>
            <img src="{{ $qrUrl }}" alt="QR" style="width:74px;height:74px;border:1px solid #cbd5e1;padding:2px;">
            <div style="border-top: 1px solid #0f172a; padding: 4px 14px 0; font-weight: 700;">Controller of Examinations</div>
        </div>
    </div>
</body>
</html>
