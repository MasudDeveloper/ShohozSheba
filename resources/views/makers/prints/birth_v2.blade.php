<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birth_Certificate_V2-{{ $data['brNumber'] ?? $record->identifier_no }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page { size: A4; margin: 12mm; }
        body { font-family: 'Hind Siliguri', 'Inter', sans-serif; background: #e2e8f0; margin: 0; padding: 20px; color: #0f172a; }
        .actions { text-align: center; margin-bottom: 16px; }
        .actions a, .actions button { padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 13px; border: none; cursor: pointer; text-decoration: none; margin: 0 5px; display: inline-block; }
        .btn-back { background: #334155; color: #fff; }
        .btn-print { background: #059669; color: #fff; }
        .sheet { max-width: 780px; margin: 0 auto; background: #fff; padding: 40px 44px; border: 3px double #065f46; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,.1); }
        .header { text-align: center; border-bottom: 2px solid #cbd5e1; padding-bottom: 14px; margin-bottom: 18px; }
        .header img { width: 54px; height: 54px; margin-bottom: 6px; }
        .header p { margin: 2px 0; font-size: 12px; color: #475569; font-weight: 600; }
        .header h2 { margin: 6px 0 2px; font-size: 18px; color: #064e3b; }
        .header h3 { margin: 0; font-size: 13px; color: #0f172a; text-transform: uppercase; letter-spacing: .5px; }
        .meta { display: flex; justify-content: space-between; background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 14px; border-radius: 8px; font-size: 12px; margin-bottom: 16px; }
        table.data { width: 100%; border-collapse: collapse; font-size: 12px; }
        table.data td { padding: 8px 6px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        table.data td.lbl { width: 34%; color: #475569; font-weight: 600; }
        table.data td.val { font-weight: 700; color: #0f172a; }
        .footer { margin-top: 48px; padding-top: 16px; border-top: 1px solid #cbd5e1; display: flex; justify-content: space-between; align-items: flex-end; font-size: 11px; }
        .sig-box { text-align: center; width: 160px; }
        .sig-line { border-top: 1px solid #334155; padding-top: 5px; font-weight: 700; }
        @media print { body { background: #fff; padding: 0; } .actions { display: none; } .sheet { box-shadow: none; max-width: 100%; } }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('maker.birth_v2') }}" class="btn-back">&larr; ফর্মে ফিরে যান</a>
        <button onclick="window.print()" class="btn-print">প্রিন্ট / PDF ডাউনলোড</button>
    </div>

    @php
        $brNo = $data['brNumber'] ?? $record->identifier_no ?? '';
        $qrText = "BRN: {$brNo} | Name: " . ($data['nameEn'] ?? '') . " | DOB: " . ($data['dateOfBirth'] ?? '');
        $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=" . urlencode($qrText);
    @endphp

    <div class="sheet">
        <div class="header">
            <img src="{{ asset('assets/media/bd-govt-logo.png') }}" alt="BD Logo" onerror="this.style.display='none'">
            <p>গণপ্রজাতন্ত্রী বাংলাদেশ সরকার • Government of the People's Republic of Bangladesh</p>
            <p>জন্ম ও মৃত্যু নিবন্ধকের কার্যালয় • Office of the Registrar, Birth and Death Registration</p>
            <p style="color:#047857;">{{ $data['officeNameBn'] ?? '' }} / {{ $data['officeNameEn'] ?? '' }}</p>
            <h2>জন্ম নিবন্ধন সনদ</h2>
            <h3>Birth Registration Certificate</h3>
        </div>

        <div class="meta">
            <div>
                <div>নিবন্ধন নং (BRN): <strong style="font-family: monospace; font-size: 13px;">{{ $brNo }}</strong></div>
                <div>নিবন্ধনের তারিখ (Date of Registration): <strong>{{ $data['dateOfReg'] ?? '' }}</strong></div>
            </div>
            <div style="text-align: right;">
                <div>লিঙ্গ / Sex: <strong>{{ $data['sex'] ?? '' }}</strong></div>
                <div>ইস্যুর তারিখ / Date of Issue: <strong>{{ $data['dateOfIssue'] ?? '' }}</strong></div>
            </div>
        </div>

        <table class="data">
            <tr><td class="lbl">জন্ম তারিখ (Date of Birth)</td><td class="val">{{ $data['dateOfBirth'] ?? '' }}</td></tr>
            <tr><td class="lbl">কথায় (In Words)</td><td class="val" style="font-style: italic;">{{ $data['dateOfBirthInWord'] ?? '' }}</td></tr>
            <tr><td class="lbl">নাম (Name)</td><td class="val">{{ $data['nameBn'] ?? '' }}<br><span style="text-transform: uppercase; color:#334155;">{{ $data['nameEn'] ?? '' }}</span></td></tr>
            <tr><td class="lbl">পিতার নাম (Father's Name)</td><td class="val">{{ $data['fnameBn'] ?? '' }}<br><span style="text-transform: uppercase; color:#334155;">{{ $data['fnameEn'] ?? '' }}</span></td></tr>
            <tr><td class="lbl">পিতার জাতীয়তা (Father's Nationality)</td><td class="val">{{ $data['fNationBn'] ?? 'বাংলাদেশী' }} / {{ $data['fNationEn'] ?? 'Bangladeshi' }}</td></tr>
            <tr><td class="lbl">মাতার নাম (Mother's Name)</td><td class="val">{{ $data['mNameBn'] ?? '' }}<br><span style="text-transform: uppercase; color:#334155;">{{ $data['mNameEn'] ?? '' }}</span></td></tr>
            <tr><td class="lbl">মাতার জাতীয়তা (Mother's Nationality)</td><td class="val">{{ $data['mNationBn'] ?? 'বাংলাদেশী' }} / {{ $data['mNationEn'] ?? 'Bangladeshi' }}</td></tr>
            <tr><td class="lbl">জন্মস্থান (Place of Birth)</td><td class="val">{{ $data['placeOfBirthBn'] ?? '' }} / {{ $data['placeOfBirthEn'] ?? '' }}</td></tr>
        </table>

        <div class="footer">
            <div class="sig-box"><div class="sig-line">প্রস্তুতকারীর স্বাক্ষর<br><span style="font-weight:400; color:#64748b;">Prepared By</span></div></div>
            <div style="text-align:center;">
                <img src="{{ $qrUrl }}" alt="QR" style="width:82px; height:82px; border:1px solid #cbd5e1; padding:3px;">
                <div style="font-size:9px; color:#64748b; margin-top:2px;">Verify QR</div>
            </div>
            <div class="sig-box"><div class="sig-line">নিবন্ধকের স্বাক্ষর ও সিল<br><span style="font-weight:400; color:#64748b;">Registrar Signature</span></div></div>
        </div>
    </div>
</body>
</html>
