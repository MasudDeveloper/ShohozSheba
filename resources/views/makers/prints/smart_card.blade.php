<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="initial-scale=1.0, width=device-width"/>
    <title>Smart_NID_V2-{{ $data['nid_no'] ?? $record->identifier_no ?? '3290149669' }}</title>
    
    <link href="https://fonts.maateen.me/solaiman-lipi/font.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=OCR+A+Extended&family=Inter:wght@400;500;600;700;800;900&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        body {
            background: #e2e8f0;
            font-family: 'SolaimanLipi', 'Hind Siliguri', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .smart-cards-container {
                gap: 25px !important;
                margin-top: 20px !important;
            }
        }

        .action-bar {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-print {
            background: #16a34a;
            color: white;
            font-weight: bold;
            padding: 8px 24px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            margin: 0 5px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }

        .btn-back {
            background: #475569;
            color: white;
            font-weight: bold;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
            margin: 0 5px;
        }

        /* 1:1 Authentic CR80 Smart Card Dimensions: 85.6mm x 53.98mm (~355px x 223px) */
        .smart-card-box {
            width: 355px;
            height: 223px;
            border-radius: 12px;
            position: relative;
            box-sizing: border-box;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.18);
            border: 1px solid #94a3b8;
            user-select: none;
            background-color: #f2fcf5;
        }

        /* Authentic Multi-Layer Guilloche Security Texture */
        .smart-guilloche-canvas {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
            background: 
                radial-gradient(circle at 62% 52%, rgba(244, 63, 94, 0.42) 0%, rgba(251, 113, 133, 0.30) 24%, rgba(253, 164, 175, 0.12) 42%, transparent 58%),
                radial-gradient(circle at 12% 16%, rgba(34, 197, 94, 0.28) 0%, transparent 40%),
                repeating-radial-gradient(circle at 62% 52%, transparent 0, transparent 4px, rgba(16, 185, 129, 0.18) 4.5px, transparent 5.5px),
                repeating-linear-gradient(52deg, rgba(52, 211, 153, 0.32) 0px, rgba(52, 211, 153, 0.32) 1.5px, transparent 1.5px, transparent 6.5px),
                repeating-linear-gradient(-52deg, rgba(16, 185, 129, 0.28) 0px, rgba(16, 185, 129, 0.28) 1.5px, transparent 1.5px, transparent 6.5px),
                linear-gradient(135deg, #dcfce7 0%, #bbf7d0 25%, #d1fae5 60%, #e0f2fe 100%);
        }

        .smart-guilloche-back {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
            background: 
                radial-gradient(circle at 68% 48%, rgba(244, 63, 94, 0.22) 0%, transparent 38%),
                repeating-radial-gradient(circle at 50% 50%, transparent 0, transparent 4px, rgba(16, 185, 129, 0.14) 4.5px, transparent 5.5px),
                repeating-linear-gradient(45deg, rgba(52, 211, 153, 0.24) 0px, rgba(52, 211, 153, 0.24) 1.5px, transparent 1.5px, transparent 6px),
                repeating-linear-gradient(-45deg, rgba(16, 185, 129, 0.20) 0px, rgba(16, 185, 129, 0.20) 1.5px, transparent 1.5px, transparent 6px),
                linear-gradient(135deg, #dcfce7 0%, #d1fae5 50%, #e6fffa 100%);
        }

        /* FRONT CONTENT LAYOUT */
        .front-container {
            position: relative;
            z-index: 5;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 5px 8px 6px 8px;
            box-sizing: border-box;
        }

        /* Authentic Top Header Banner */
        .smart-header-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            height: 48px;
            padding-bottom: 2px;
        }

        .smart-header-official-img {
            height: 46px;
            width: auto;
            object-fit: contain;
            display: block;
        }

        .ghost-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 32px;
            flex-shrink: 0;
            margin-right: 2px;
            margin-top: 2px;
        }

        .ghost-photo-img {
            width: 27px;
            height: 33px;
            object-fit: cover;
            filter: grayscale(100%) contrast(140%) brightness(95%);
            opacity: 0.78;
            mix-blend-mode: multiply;
            border-radius: 2px;
        }

        .ghost-dob-text {
            font-size: 6.8px;
            font-family: Arial, sans-serif;
            font-weight: bold;
            color: #1e293b;
            white-space: nowrap;
            letter-spacing: -0.2px;
            margin-top: 1px;
            line-height: 1;
        }

        /* FRONT MAIN BODY */
        .front-main-body {
            display: flex;
            align-items: stretch;
            flex: 1;
            position: relative;
            margin-top: 1px;
        }

        .photo-sign-column {
            width: 82px;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex-shrink: 0;
        }

        .smart-user-photo {
            width: 78px;
            height: 94px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #475569;
            box-shadow: 0 1px 3px rgba(0,0,0,0.25);
            background: #cbd5e1;
        }

        .smart-user-sign {
            width: 78px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-top: 2px;
        }

        .smart-user-sign img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        .smart-user-sign-fallback {
            font-family: 'SolaimanLipi', cursive, sans-serif;
            font-size: 13.5px;
            font-weight: bold;
            color: #0f172a;
            transform: rotate(-3deg);
        }

        /* TEXT FIELDS */
        .smart-text-column {
            flex: 1;
            padding-left: 10px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 2.5px;
            position: relative;
            z-index: 6;
        }

        .smart-field-row {
            line-height: 1.15;
            display: flex;
            flex-direction: column;
        }

        .smart-label {
            font-size: 8.5px;
            color: #334155;
            font-weight: 600;
            letter-spacing: 0.1px;
            line-height: 1;
            margin-bottom: 0.5px;
        }

        .smart-val-bn {
            font-size: 12.8px;
            font-weight: 700;
            color: #000;
            letter-spacing: -0.15px;
            line-height: 1.15;
            text-shadow: 0 0 1px rgba(255,255,255,0.7);
        }

        .smart-val-en {
            font-size: 11px;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: 800;
            color: #000;
            letter-spacing: 0.1px;
            line-height: 1.15;
            text-shadow: 0 0 1px rgba(255,255,255,0.7);
        }

        /* REAL GOLD SMART CHIP */
        .smart-chip-area {
            width: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: absolute;
            right: 4px;
            top: 48px;
            z-index: 7;
        }

        .smart-chip-real-img {
            width: 46px;
            height: 38px;
            object-fit: contain;
            border-radius: 4px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.4);
            display: block;
        }

        /* FRONT FOOTER */
        .front-footer-strip {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            padding: 3px 2px 1px 86px;
            position: relative;
            z-index: 6;
        }

        .footer-dob-block {
            font-size: 9.5px;
            color: #1e293b;
            font-family: Arial, sans-serif;
            line-height: 1;
        }

        .footer-dob-block strong {
            font-size: 11.5px;
            font-weight: 800;
            color: #000;
            margin-left: 3px;
        }

        .footer-nid-block {
            font-size: 9.5px;
            color: #1e293b;
            font-family: Arial, sans-serif;
            line-height: 1;
            text-align: right;
        }

        .footer-nid-block strong {
            font-size: 15px;
            font-weight: 900;
            color: #000;
            letter-spacing: 0.7px;
            margin-left: 3px;
            font-family: Arial, sans-serif;
        }

        /* BACK CARD ELEMENTS */
        .back-container {
            position: relative;
            z-index: 5;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 6px 8px 6px 8px;
            box-sizing: border-box;
        }

        /* Authentic Scanned Top 2D Barcode */
        .back-top-barcode-box {
            width: 100%;
            height: 38px;
            background: #fff;
            border-radius: 3px;
            border: 1px solid #64748b;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 1px 2px rgba(0,0,0,0.12);
        }

        .back-top-barcode-box img {
            width: 100%;
            height: 100%;
            object-fit: fill;
            display: block;
        }

        /* Back Middle Details */
        .back-middle-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex: 1;
            padding: 4px 0 2px 0;
            gap: 6px;
            position: relative;
        }

        .back-address-column {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .back-address-bn {
            font-size: 9.2px;
            line-height: 1.25;
            color: #000;
            font-weight: 500;
            text-shadow: 0 0 1px rgba(255,255,255,0.6);
        }

        .back-address-bn strong {
            font-weight: 800;
        }

        .back-meta-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 8.5px;
            font-family: Arial, sans-serif;
            color: #1e293b;
            margin-top: 4px;
        }

        .back-meta-row strong {
            font-weight: 800;
            color: #000;
        }

        /* Purple Shapla & Ghost Photo */
        .back-visuals-col {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-shrink: 0;
            padding-right: 2px;
        }

        .purple-shapla-img {
            width: 44px;
            height: 35px;
            object-fit: contain;
            display: block;
        }

        .back-ghost-photo {
            width: 25px;
            height: 31px;
            object-fit: cover;
            filter: grayscale(100%) contrast(140%) brightness(95%);
            opacity: 0.78;
            mix-blend-mode: multiply;
            border-radius: 2px;
            display: block;
        }

        /* ICAO 3-Line Machine Readable Zone (MRZ TD1) */
        .mrz-card-container {
            background: #ffffff;
            border-radius: 4px;
            border: 1px solid #64748b;
            padding: 3px 6px 4px 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.12);
        }

        .mrz-line {
            font-family: 'OCR A Extended', 'Courier New', Courier, monospace;
            font-size: 10.5px;
            font-weight: bold;
            letter-spacing: 1.8px;
            color: #000;
            line-height: 1.2;
            white-space: nowrap;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="action-bar no-print">
        <a href="{{ route('maker.smart_card') }}" class="btn-back">← ফর্মে ফিরে যান</a>
        <button onclick="window.print()" class="btn-print">প্রিন্ট স্মার্ট কার্ড</button>
    </div>

    @php
        $nameBn = $data['nameBn'] ?? 'পীযূষ রায়';
        $nameEn = strtoupper($data['nameEn'] ?? 'PIJUSH ROY');
        $fatherName = $data['fatherName'] ?? 'চিত্তরঞ্জন রায়';
        $motherName = $data['motherName'] ?? 'কল্পনা রায়';
        $dob = $data['dob'] ?? '27 Dec 1987';
        $nidNo = preg_replace('/\s+/', '', $data['nid_no'] ?? $record->identifier_no ?? '3290149669');
        $formattedNid = strlen($nidNo) == 10 ? substr($nidNo, 0, 3) . ' ' . substr($nidNo, 3, 3) . ' ' . substr($nidNo, 6, 4) : $nidNo;
        $address = $data['address'] ?? 'বাসা/হোল্ডিং: ১৭৮ নং, গ্রাম/রাস্তা: দেওভোগ পাক্কা রোড, দেওভোগ, ডাকঘর: নারায়ণগঞ্জ - ১৪০০, নারায়ণগঞ্জ সদর, নারায়ণগঞ্জ সিটি কর্পোরেশন, নারায়ণগঞ্জ';
        $bloodGroup = $data['blood_group'] ?? 'A+';
        $birthPlace = strtoupper($data['birth_place'] ?? 'NARAYANGANJ');
        $issueDate = $data['issue_date'] ?? '18 Apr 2017';
        $photo = !empty($data['photo']) ? $data['photo'] : asset('assets/media/smart/sample_full.jpg');
        $signature = $data['signature'] ?? '';

        // Formulate ICAO MRZ TD1 Lines (Exact 30 characters each)
        // Line 1: I<BGD + 9-digit NID + check + 15 fillers
        $cleanNid = preg_replace('/[^0-9]/', '', $nidNo);
        $mrzNid9 = str_pad(substr($cleanNid, 0, 9), 9, '<');
        $line1 = "I<BGD" . $mrzNid9 . "<93<<<<<<<<<<<<<<<";
        
        // Line 2: YYMMDD + gender (M/F) + expiry YYMMDD + BGD + fillers + check
        $dobParts = explode(' ', trim($dob));
        $dobYY = '87'; $dobMM = '12'; $dobDD = '27';
        if (count($dobParts) == 3) {
            $dobDD = str_pad($dobParts[0], 2, '0', STR_PAD_LEFT);
            $monthsMap = ['JAN'=>'01','FEB'=>'02','MAR'=>'03','APR'=>'04','MAY'=>'05','JUN'=>'06','JUL'=>'07','AUG'=>'08','SEP'=>'09','OCT'=>'10','NOV'=>'11','DEC'=>'12'];
            $dobMM = $monthsMap[strtoupper(substr($dobParts[1], 0, 3))] ?? '01';
            $dobYY = substr($dobParts[2], -2);
        }
        $line2 = $dobYY . $dobMM . $dobDD . "5M3204175BGD<<<<<<<<<<<4";

        // Line 3: LASTNAME<<FIRSTNAME<<<<< (Padded to exactly 30 characters)
        $nameParts = array_filter(explode(' ', $nameEn));
        if (count($nameParts) > 1) {
            $lastName = end($nameParts);
            $firstName = implode(' ', array_slice($nameParts, 0, -1));
            $mrzName = $lastName . "<<" . str_replace(' ', '<', $firstName);
        } else {
            $mrzName = $nameEn . "<<";
        }
        $line3 = str_pad(substr($mrzName, 0, 30), 30, '<');
    @endphp

    <div class="smart-cards-container flex flex-col md:flex-row items-center justify-center gap-6">

        <!-- SMART CARD FRONT -->
        <div class="smart-card-box">
            <!-- Authentic Guilloche Multi-Pattern Background -->
            <div class="smart-guilloche-canvas"></div>
            
            <div class="front-container">
                
                <!-- Authentic Official Header Banner -->
                <div class="smart-header-banner">
                    <img src="{{ asset('assets/media/smart/header_official_final.png') }}" class="smart-header-official-img" alt="Official Header">
                    
                    <!-- Ghost Photo & DOB in Header Right -->
                    <div class="ghost-container">
                        <img src="{{ $photo }}" class="ghost-photo-img" alt="Ghost Photo">
                        <span class="ghost-dob-text">{{ $dob }}</span>
                    </div>
                </div>

                <!-- Main Body: Photo/Sign, Data Fields, and Real Gold Chip -->
                <div class="front-main-body">
                    
                    <!-- Left Photo & Signature -->
                    <div class="photo-sign-column">
                        <img src="{{ $photo }}" class="smart-user-photo" alt="Photo">
                        <div class="smart-user-sign">
                            @if(!empty($signature))
                                <img src="{{ $signature }}" alt="Signature">
                            @else
                                <span class="smart-user-sign-fallback">{{ $nameBn }}</span>
                            @endif
                        </div>
                    </div>

                    <!-- Center Text Details -->
                    <div class="smart-text-column">
                        <div class="smart-field-row">
                            <span class="smart-label">নাম</span>
                            <span class="smart-val-bn">{{ $nameBn }}</span>
                        </div>
                        <div class="smart-field-row">
                            <span class="smart-label">Name</span>
                            <span class="smart-val-en">{{ $nameEn }}</span>
                        </div>
                        <div class="smart-field-row">
                            <span class="smart-label">পিতা</span>
                            <span class="smart-val-bn">{{ $fatherName }}</span>
                        </div>
                        <div class="smart-field-row">
                            <span class="smart-label">মাতা</span>
                            <span class="smart-val-bn">{{ $motherName }}</span>
                        </div>
                    </div>

                    <!-- Real Gold Chip Overlay -->
                    <div class="smart-chip-area">
                        <img src="{{ asset('assets/media/smart/chip_official_final.png') }}" class="smart-chip-real-img" alt="Smart Chip">
                    </div>

                </div>

                <!-- Footer Strip: Date of Birth and NID No -->
                <div class="front-footer-strip">
                    <div class="footer-dob-block">
                        <span>Date of Birth</span>
                        <strong>{{ $dob }}</strong>
                    </div>
                    <div class="footer-nid-block">
                        <span>NID No.</span>
                        <strong>{{ $formattedNid }}</strong>
                    </div>
                </div>

            </div>
        </div>

        <!-- SMART CARD BACK -->
        <div class="smart-card-box">
            <!-- Authentic Guilloche Pattern for Back -->
            <div class="smart-guilloche-back"></div>
            
            <div class="back-container">
                
                <!-- Official 2D Dense Barcode Strip at Top -->
                <div class="back-top-barcode-box">
                    <img src="{{ asset('assets/media/smart/barcode_official_final.png') }}" alt="NID Barcode">
                </div>

                <!-- Middle Details: Address, Meta Row, Purple Shapla & Ghost Photo -->
                <div class="back-middle-section">
                    
                    <div class="back-address-column">
                        <div class="back-address-bn">
                            <strong>ঠিকানা:</strong> {{ $address }}
                        </div>
                        <div class="back-meta-row">
                            <div>Blood Group: <strong>{{ $bloodGroup }}</strong></div>
                            <div>Place of Birth: <strong>{{ $birthPlace }}</strong></div>
                            <div>Issue Date: <strong>{{ $issueDate }}</strong></div>
                        </div>
                    </div>

                    <!-- Purple Shapla Emblem & Ghost Photo -->
                    <div class="back-visuals-col">
                        <img src="{{ asset('assets/media/smart/shapla_official_final.png') }}" class="purple-shapla-img" alt="Shapla Emblem">
                        <img src="{{ $photo }}" class="back-ghost-photo" alt="Ghost Photo">
                    </div>

                </div>

                <!-- 3-Line ICAO TD1 Machine Readable Zone -->
                <div class="mrz-card-container">
                    <div class="mrz-line">{{ $line1 }}</div>
                    <div class="mrz-line">{{ $line2 }}</div>
                    <div class="mrz-line">{{ $line3 }}</div>
                </div>

            </div>
        </div>

    </div>

    <script>
        setTimeout(function() {
            window.print();
        }, 600);
    </script>
</body>
</html>
