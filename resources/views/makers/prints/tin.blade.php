<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eTIN_Certificate-{{ $data['tinNo'] ?? $record->identifier_no }}</title>
    <style>
        @page { size: A4; margin: 15mm; }
        body { font-family: Georgia, 'Times New Roman', serif; background: #e2e8f0; margin: 0; padding: 20px; color: #0f172a; }
        .actions { text-align: center; margin-bottom: 16px; font-family: sans-serif; }
        .actions a, .actions button { padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 13px; border: none; cursor: pointer; text-decoration: none; margin: 0 5px; display: inline-block; }
        .btn-back { background: #334155; color: #fff; }
        .btn-print { background: #2563eb; color: #fff; }
        .sheet { max-width: 740px; margin: 0 auto; background: #fff; padding: 44px; border: 5px double #1e3a8a; box-shadow: 0 10px 30px rgba(0,0,0,.1); }
        .header { text-align: center; border-bottom: 2px solid #cbd5e1; padding-bottom: 14px; margin-bottom: 20px; }
        .header p { margin: 3px 0; font-size: 13px; font-weight: 700; }
        .header h2 { margin: 8px 0 0; font-size: 18px; color: #1e3a8a; text-transform: uppercase; }
        .tin-box { background: #eff6ff; border: 1px solid #93c5fd; padding: 12px 16px; border-radius: 8px; display: flex; justify-content: space-between; font-family: sans-serif; margin-bottom: 18px; }
        .details { border: 1px solid #cbd5e1; padding: 16px; border-radius: 8px; font-family: sans-serif; font-size: 13px; line-height: 1.9; }
        .footer { margin-top: 52px; padding-top: 16px; border-top: 1px solid #cbd5e1; display: flex; justify-content: space-between; align-items: flex-end; font-family: sans-serif; font-size: 11px; }
        @media print { body { background: #fff; padding: 0; } .actions { display: none; } .sheet { box-shadow: none; max-width: 100%; } }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('maker.tin') }}" class="btn-back">&larr; ফর্মে ফিরে যান</a>
        <button onclick="window.print()" class="btn-print">টিন সার্টিফিকেট প্রিন্ট / PDF</button>
    </div>

    @php
        $tinNo = $data['tinNo'] ?? $record->identifier_no ?? '';
        $qrText = "TIN: {$tinNo} | Name: " . ($data['name'] ?? '') . " | Circle: " . ($data['circle'] ?? '');
        $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=" . urlencode($qrText);
    @endphp

    <div class="sheet">
        <div class="header">
            <img src="{{ asset('assets/media/bd-govt-logo.png') }}" alt="BD Logo" style="width:52px;height:52px;margin-bottom:6px;" onerror="this.style.display='none'">
            <p>Government of the People's Republic of Bangladesh</p>
            <p style="font-size: 15px; color: #1e3a8a; text-transform: uppercase;">National Board of Revenue</p>
            <h2>Taxpayer's Identification Number (TIN) Certificate</h2>
        </div>

        <div class="tin-box">
            <div>
                <div style="font-size:11px;color:#64748b;">TIN :</div>
                <div style="font-family:monospace;font-size:16px;font-weight:800;letter-spacing:1.5px;">{{ $tinNo }}</div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:11px;color:#64748b;">Taxpayer Status:</div>
                <div style="font-weight:700;">{{ $data['status'] ?? 'Individual' }}</div>
            </div>
        </div>

        <div class="details">
            <div>Name of Taxpayer: <strong>{{ $data['name'] ?? '' }}</strong></div>
            <div>Father's Name: <strong>{{ $data['father'] ?? '' }}</strong></div>
            <div>Mother's Name: <strong>{{ $data['mother'] ?? '' }}</strong></div>
            <div>Taxes Circle: <strong>{{ $data['circle'] ?? '' }}</strong></div>
            <div>Taxes Zone: <strong>{{ $data['zone'] ?? '' }}</strong></div>
            <div>Registration Date: <strong>{{ $data['date'] ?? '' }}</strong></div>
        </div>

        <div class="footer">
            <div>
                <img src="{{ $qrUrl }}" alt="QR Code" style="width:86px;height:86px;border:1px solid #cbd5e1;padding:3px;">
                <div style="font-size:9px;color:#64748b;margin-top:3px;">NBR e-TIN Verification QR</div>
            </div>
            <div style="text-align:center;">
                <div style="border-top:1px solid #334155;padding:5px 24px 0;font-weight:700;">Deputy Commissioner of Taxes</div>
                <div style="color:#64748b;font-size:10px;">National Board of Revenue (NBR)</div>
            </div>
        </div>
    </div>
</body>
</html>
