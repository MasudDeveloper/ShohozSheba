<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surokkha_Vaccine-{{ $data['certNo'] ?? $record->identifier_no }}</title>
    <style>
        @page { size: A4; margin: 12mm; }
        body { font-family: 'Inter', Arial, sans-serif; background: #e2e8f0; margin: 0; padding: 20px; color: #0f172a; }
        .actions { text-align: center; margin-bottom: 16px; }
        .actions a, .actions button { padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 13px; border: none; cursor: pointer; text-decoration: none; margin: 0 5px; display: inline-block; }
        .btn-back { background: #334155; color: #fff; }
        .btn-print { background: #2563eb; color: #fff; }
        .sheet { max-width: 760px; margin: 0 auto; background: #fff; padding: 36px 40px; border: 2px solid #0284c7; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,.1); }
        .header { text-align: center; border-bottom: 2px solid #e0f2fe; padding-bottom: 14px; margin-bottom: 18px; }
        .header h2 { margin: 6px 0 2px; font-size: 17px; color: #0369a1; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 12px; color: #475569; font-weight: 600; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; font-size: 12px; margin-bottom: 18px; }
        .box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; line-height: 1.75; }
        table.doses { width: 100%; border-collapse: collapse; font-size: 12px; margin-bottom: 18px; }
        table.doses th, table.doses td { border: 1px solid #bae6fd; padding: 8px 10px; text-align: left; }
        table.doses th { background: #e0f2fe; color: #0c4a6e; }
        .footer { margin-top: 32px; padding-top: 14px; border-top: 1px solid #cbd5e1; display: flex; justify-content: space-between; align-items: center; font-size: 11px; }
        @media print { body { background: #fff; padding: 0; } .actions { display: none; } .sheet { box-shadow: none; max-width: 100%; } }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('maker.vaccine') }}" class="btn-back">&larr; ফর্মে ফিরে যান</a>
        <button onclick="window.print()" class="btn-print">ভ্যাকসিন কার্ড প্রিন্ট / PDF</button>
    </div>

    @php
        $certNo = $data['certNo'] ?? $record->identifier_no ?? '';
        $qrText = "Cert: {$certNo} | Name: " . ($data['name'] ?? '') . " | NID: " . ($data['nidNo'] ?? '') . " | Vaccine: " . ($data['vaccineName'] ?? '');
        $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=" . urlencode($qrText);
    @endphp

    <div class="sheet">
        <div class="header">
            <img src="{{ asset('assets/media/bd-govt-logo.png') }}" alt="BD Logo" style="width:48px;height:48px;" onerror="this.style.display='none'">
            <p>Government of the People's Republic of Bangladesh</p>
            <p>Ministry of Health and Family Welfare • Directorate General of Health Services (DGHS)</p>
            <h2>COVID-19 Vaccination Certificate</h2>
        </div>

        <div class="grid-2">
            <div class="box">
                <div><strong>Certificate No:</strong> <span style="font-family:monospace;">{{ $certNo }}</span></div>
                <div><strong>Beneficiary Name:</strong> {{ $data['name'] ?? '' }}</div>
                <div><strong>Date of Birth:</strong> {{ $data['dob'] ?? '' }}</div>
                <div><strong>Gender:</strong> {{ $data['gender'] ?? 'Male' }}</div>
            </div>
            <div class="box">
                <div><strong>NID No:</strong> <span style="font-family:monospace;">{{ $data['nidNo'] ?? '' }}</span></div>
                <div><strong>Passport No:</strong> <span style="font-family:monospace;">{{ $data['passportNo'] ?? '' }}</span></div>
                <div><strong>Nationality:</strong> {{ $data['nationality'] ?? 'Bangladeshi' }}</div>
                <div><strong>Vaccination Center:</strong> {{ $data['center'] ?? '' }}</div>
            </div>
        </div>

        <table class="doses">
            <thead>
                <tr>
                    <th>Dose</th>
                    <th>Date of Vaccination</th>
                    <th>Name of Vaccine</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Dose 1</td><td>{{ $data['dose1Date'] ?? '' }}</td><td>{{ $data['vaccineName'] ?? '' }}</td><td>Completed</td></tr>
                <tr><td>Dose 2</td><td>{{ $data['dose2Date'] ?? '' }}</td><td>{{ $data['vaccineName'] ?? '' }}</td><td>Completed</td></tr>
                @if(!empty($data['boosterDate']))
                    <tr><td>Booster Dose</td><td>{{ $data['boosterDate'] }}</td><td>{{ $data['vaccineName'] ?? '' }}</td><td>Completed</td></tr>
                @endif
            </tbody>
        </table>

        <div class="footer">
            <div>
                <div style="font-weight:700;color:#0369a1;">Verified by Surokkha Digital System</div>
                <div style="color:#64748b;margin-top:4px;">To verify, scan the QR code on the right.</div>
            </div>
            <img src="{{ $qrUrl }}" alt="QR Code" style="width:86px;height:86px;border:1px solid #bae6fd;padding:3px;">
        </div>
    </div>
</body>
</html>
