<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Trade_License-{{ $data['license_no'] ?? $record->identifier_no ?? 'TRD/DNCC/341553/2022' }}</title>
    
    <!-- Authentic Bengali Web Fonts -->
    <link href="https://fonts.maateen.me/solaiman-lipi/font.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        @page {
            size: A4 portrait;
            margin: 6mm 8mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: 'SolaimanLipi', 'Hind Siliguri', Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 15px 0;
            color: #000;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .page-container {
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
        }

        .action-bar {
            text-align: center;
            margin-bottom: 15px;
        }

        .btn-print {
            background: #16a34a;
            color: white;
            font-weight: bold;
            padding: 9px 28px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            margin: 0 5px;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25);
            transition: all 0.2s;
        }

        .btn-print:hover {
            background: #15803d;
        }

        .btn-back {
            background: #475569;
            color: white;
            font-weight: bold;
            padding: 9px 22px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
            margin: 0 5px;
        }

        /* The overall A4 sheet width - completely borderless at root */
        .page-container {
            background: white;
            width: 730px;
            padding: 12px 16px;
            position: relative;
            box-shadow: 0 4px 25px rgba(0,0,0,0.08);
            font-size: 11px;
            line-height: 1.38;
        }

        /* 1. Header Section - Completely borderless on clean white paper */
        .top-header {
            margin-bottom: 6px;
        }

        .corp-title {
            text-align: center;
            font-size: 23px;
            font-weight: 700;
            margin: 0;
            color: #000;
            letter-spacing: 0.3px;
        }

        .corp-url {
            text-align: center;
            font-size: 13px;
            font-weight: 500;
            margin: 1px 0 6px 0;
            color: #111;
        }

        .header-columns {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-top: 2px;
        }

        .header-left {
            width: 195px;
        }

        .qr-frame {
            width: 76px;
            height: 76px;
            border: 1px solid #777;
            padding: 2px;
            margin-bottom: 4px;
            background: #fff;
        }

        .qr-frame img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .issue-box {
            font-size: 11px;
            line-height: 1.35;
        }

        .issue-title {
            text-decoration: underline;
            font-weight: bold;
            display: block;
            margin-bottom: 2px;
        }

        .issue-row {
            display: flex;
            gap: 4px;
        }

        .issue-row span:first-child {
            width: 75px;
            color: #222;
        }

        .header-center {
            text-align: center;
            flex: 1;
            padding: 0 10px;
        }

        .center-logo {
            width: 66px;
            height: 66px;
            object-fit: contain;
            margin: 0 auto;
        }

        .license-heading {
            font-size: 18px;
            font-weight: bold;
            margin-top: 3px;
            color: #000;
            letter-spacing: 0.3px;
        }

        .license-no-line {
            font-size: 12.5px;
            font-weight: bold;
            margin-top: 2px;
            color: #000;
        }

        .license-no-line span {
            font-family: monospace;
        }

        .header-right {
            width: 140px;
            display: flex;
            justify-content: flex-end;
        }

        .owner-photo-box {
            width: 100px;
            height: 120px;
            border: 1px solid #777;
            padding: 1px;
            background: #fff;
        }

        .owner-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* 2. Statutory Law Notice Box (Single Standalone Border Box) */
        .statutory-box {
            border: 1px solid #000;
            padding: 4px 6px;
            font-size: 9.8px;
            text-align: justify;
            line-height: 1.4;
            margin-top: 6px;
            margin-bottom: 6px;
            color: #000;
        }

        /* 3. Main Data Table Box (Contains rows 1-12, validity, AND signature section) */
        .main-table-box {
            border: 1px solid #000;
            position: relative;
            font-size: 11px;
            line-height: 1.38;
        }

        .table-watermark {
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.06;
            width: 290px;
            height: 290px;
            object-fit: contain;
            pointer-events: none;
            z-index: 1;
        }

        .table-content {
            position: relative;
            z-index: 2;
        }

        .table-section {
            padding: 4px 8px;
        }

        .t-row {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5px;
        }

        .t-label {
            width: 205px;
            flex-shrink: 0;
            color: #000;
        }

        .t-sep {
            width: 12px;
            flex-shrink: 0;
            text-align: center;
        }

        .t-val {
            flex-grow: 1;
            color: #000;
        }

        .t-val-bold {
            font-weight: bold;
        }

        .t-divider {
            border-top: 1px solid #000;
        }

        .grid-2col {
            display: flex;
            justify-content: space-between;
        }

        .grid-col {
            width: 48%;
        }

        .fees-grid {
            display: flex;
            justify-content: space-between;
            padding: 0 4px;
        }

        .fee-item {
            display: flex;
            justify-content: space-between;
            padding-right: 20px;
            margin-bottom: 1px;
        }

        .validity-line {
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            padding: 5px 0;
            border-top: 1px solid #000;
            color: #000;
        }

        /* 4. Bottom Signatures & Seal Section - INSIDE the main table box */
        .signature-section {
            border-top: 1px solid #000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 30px 10px 30px;
            min-height: 96px;
            background: transparent;
        }

        .sign-col {
            width: 180px;
            text-align: center;
        }

        .sign-img-wrap {
            height: 42px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin-bottom: 2px;
        }

        .sign-img {
            max-height: 42px;
            max-width: 150px;
            object-fit: contain;
            display: block;
        }

        .sign-line {
            border-top: 1px solid #000;
            width: 140px;
            margin: 0 auto;
        }

        .sign-title {
            padding-top: 2px;
            font-size: 11px;
            font-weight: bold;
            color: #000;
            white-space: nowrap;
        }

        .seal-col {
            width: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .seal-img {
            width: 76px;
            height: 76px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }
    </style>
</head>
<body>

    <div class="action-bar no-print">
        <a href="{{ route('maker.trade') }}" class="btn-back">← এডিট ফর্মে ফিরে যান</a>
        <button onclick="window.print()" class="btn-print">প্রিন্ট / PDF ডাউনলোড</button>
    </div>

    @php
        $corpType = $data['corp_type'] ?? 'dncc';
        $isDscc = ($corpType === 'dscc');

        $corpTitle = $data['corp_title'] ?? ($isDscc ? 'ঢাকা দক্ষিণ সিটি কর্পোরেশন' : 'ঢাকা উত্তর সিটি কর্পোরেশন');
        $corpWebsite = $data['corp_website'] ?? ($isDscc ? 'www.dscc.gov.bd' : 'www.dncc.gov.bd');
        $licenseNo = $data['license_no'] ?? $record->identifier_no ?? ($isDscc ? 'TRD/DSCC/004873/2021' : 'TRD/DNCC/341553/2022');
        
        $logoUrl = asset('assets/media/trade/' . ($isDscc ? 'dscc_logo.png' : 'dncc_logo.png'));
        $sealUrl = asset('assets/media/trade/' . ($isDscc ? 'seal_dscc.png' : 'seal_dncc.png'));
        $signSupUrl = asset('assets/media/trade/' . ($isDscc ? 'sign_sup_dscc.png' : 'sign_sup_dncc.png'));
        $signOffUrl = asset('assets/media/trade/' . ($isDscc ? 'sign_off_dscc.png' : 'sign_off_dncc.png'));
        $wmUrl = asset('assets/media/trade/' . ($isDscc ? 'wm_dscc.png' : 'wm_dncc.png'));
        
        // Authentic sample photo default if none uploaded
        $defaultPhoto = asset('assets/media/trade/' . ($isDscc ? 'sample_photo_dscc.jpg' : 'sample_photo_dncc.jpg'));
        $photoUrl = !empty($data['photo_url']) ? $data['photo_url'] : $defaultPhoto;

        $qrUrl = $corpWebsite . "/verify?lic=" . urlencode($licenseNo);
        $qrImg = 'https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=' . urlencode($qrUrl);
    @endphp

    <div class="page-container">
        
        <!-- 1. Header (Completely Borderless) -->
        <div class="top-header">
            <h1 class="corp-title">{{ $corpTitle }}</h1>
            <p class="corp-url">{{ $corpWebsite }}</p>

            <div class="header-columns">
                
                <!-- Left: QR Code & Issue Details -->
                <div class="header-left">
                    <div class="qr-frame">
                        <img src="{{ $qrImg }}" alt="QR">
                    </div>
                    <div class="issue-box">
                        <span class="issue-title">লাইসেন্স ইস্যুর বিবরণ</span>
                        <div class="issue-row"><span>ইস্যুর তারিখ</span><span>: {{ $data['issue_date'] ?? '20/09/2022' }}</span></div>
                        <div class="issue-row"><span>ইস্যুর সময়</span><span>: {{ $data['issue_time'] ?? '10:19:27' }}</span></div>
                    </div>
                </div>

                <!-- Center: Logo & License Title -->
                <div class="header-center">
                    <img src="{{ $logoUrl }}" class="center-logo" alt="Logo">
                    <div class="license-heading">ই-ট্রেড লাইসেন্স</div>
                    <div class="license-no-line">
                        লাইসেন্স নং : <span>{{ $licenseNo }}</span>
                    </div>
                </div>

                <!-- Right: Owner Photo -->
                <div class="header-right">
                    <div class="owner-photo-box">
                        <img src="{{ $photoUrl }}" alt="Owner Photo">
                    </div>
                </div>

            </div>
        </div>

        <!-- 2. Statutory Law Notice Box (Single Border Box) -->
        <div class="statutory-box">
            স্থানীয় সরকার (সিটি কর্পোরেশন) আইন, ২০০৯ (২০০৯ সনের ৬০ নং আইন) এর ধারা-৮৪-তে প্রদত্ত ক্ষমতাবলে সরকার প্রণীত আদর্শ কর তফসিল ২০১৬ এর ১০ অনুচ্ছেদ অনুযায়ী ব্যবসা,বৃত্তি,পেশা বা শিল্প প্রতিষ্ঠানের উপর আরোপিত কর আদায়ের লক্ষ্যে নিম্নে বর্ণিত ব্যক্তি/প্রতিষ্ঠানের অনুকূলে অত্র ট্রেড লাইসেন্সটি ইস্যু করা হলো।
        </div>

        <!-- 3. Main Data Table Box (Contains rows 1-12, validity & signatures) -->
        <div class="main-table-box">
            
            <!-- Watermark in Center of Table -->
            <img src="{{ $wmUrl }}" class="table-watermark" alt="Watermark">

            <div class="table-content">
                
                <!-- Section 1: Rows 1 to 8 -->
                <div class="table-section">
                    <div class="t-row">
                        <span class="t-label">১। ব্যবসা প্রতিষ্ঠানের নাম</span>
                        <span class="t-sep">:</span>
                        <span class="t-val t-val-bold">{{ $data['business_name'] ?? 'অহিকন টেকনোলজী এন্ড কম্পিউটার জোন' }}</span>
                    </div>
                    <div class="t-row">
                        <span class="t-label">২। প্রতিষ্ঠানের মালিকের নাম</span>
                        <span class="t-sep">:</span>
                        <span class="t-val t-val-bold">{{ $data['owner_name'] ?? 'সাহিদুর রহমান' }}</span>
                    </div>
                    <div class="t-row">
                        <span class="t-label">৩। পিতা / স্বামীর নাম</span>
                        <span class="t-sep">:</span>
                        <span class="t-val">{{ $data['father_husband_name'] ?? 'খোরশেদ আলম' }}</span>
                    </div>
                    <div class="t-row">
                        <span class="t-label">৪। মাতার নাম</span>
                        <span class="t-sep">:</span>
                        <span class="t-val">{{ $data['mother_name'] ?? 'রোকেয়া' }}</span>
                    </div>
                    <div class="t-row">
                        <span class="t-label">৫। ব্যবসার প্রকৃতি</span>
                        <span class="t-sep">:</span>
                        <span class="t-val">{{ $data['business_nature'] ?? 'তথ্য প্রযুক্তি' }}</span>
                    </div>
                    <div class="t-row">
                        <span class="t-label">৬। ব্যবসার ধরণ</span>
                        <span class="t-sep">:</span>
                        <span class="t-val">{{ $data['business_type'] ?? 'কম্পিউটার প্রশিক্ষণ' }}</span>
                    </div>
                    <div class="t-row">
                        <span class="t-label">৭। প্রতিষ্ঠানের ঠিকানা</span>
                        <span class="t-sep">:</span>
                        <span class="t-val">{{ $data['business_address'] ?? 'সুভাস্তু নজর ভ্যালি, ৪র্থ তলা, শাহাজাদপুর, ঢাকা-১২১২' }}</span>
                    </div>
                    <div class="t-row">
                        <div style="width: 55%; display: flex;">
                            <span style="width: 205px;">৮। অঞ্চল / বাজার শাখা</span>
                            <span style="width: 12px; text-align: center;">:</span>
                            <span><strong>{{ $data['zone'] ?? '৪' }}</strong></span>
                        </div>
                        <div style="width: 45%; display: flex;">
                            <span style="width: 105px;">ওয়ার্ড / মার্কেট</span>
                            <span style="width: 12px; text-align: center;">:</span>
                            <span>{{ $data['ward'] ?? 'সুভাস্তু নজর ভ্যালি' }}</span>
                        </div>
                    </div>
                    <div class="t-row">
                        <span style="width: 205px; padding-left: 18px;">এলাকা</span>
                        <span class="t-sep">:</span>
                        <span class="t-val">{{ $data['area'] ?? 'শাহাজাদপুর/বাড্ডা' }}</span>
                    </div>
                </div>

                <div class="t-divider"></div>

                <!-- Section 2: Rows 9 to 11 with Addresses -->
                <div class="table-section">
                    <div class="t-row">
                        <div style="width: 55%; display: flex;">
                            <span style="width: 205px;">৯। এনআইডি/পাসপোর্ট/জন্ম নিবং নং</span>
                            <span style="width: 12px; text-align: center;">:</span>
                            <span style="font-family: monospace; font-weight: bold;">{{ $data['nid'] ?? '৫১১৫৮৫১৫৪৭০০২' }}</span>
                        </div>
                        <div style="width: 45%; display: flex;">
                            <span style="width: 105px;">বিআইএন নং</span>
                            <span style="width: 12px; text-align: center;">:</span>
                            <span style="font-family: monospace;">{{ $data['bin'] ?? '' }}</span>
                        </div>
                    </div>
                    <div class="t-row">
                        <div style="width: 55%; display: flex;">
                            <span style="width: 205px; padding-left: 18px;">ফোন</span>
                            <span style="width: 12px; text-align: center;">:</span>
                            <span style="font-family: monospace;">{{ $data['phone'] ?? '০১৮১২৪০১৩০৬' }}</span>
                        </div>
                        <div style="width: 45%; display: flex;">
                            <span style="width: 105px;">ই-মেইল</span>
                            <span style="width: 12px; text-align: center;">:</span>
                            <span style="font-family: monospace; font-size: 10px;">{{ $data['email'] ?? 'bcs.sani@gmail.com' }}</span>
                        </div>
                    </div>
                    <div class="t-row">
                        <div style="width: 55%; display: flex;">
                            <span style="width: 205px;">১০। অর্থ বছর</span>
                            <span style="width: 12px; text-align: center;">:</span>
                            <span style="font-weight: bold;">{{ $data['fiscal_year'] ?? '২০২২-২০২৩ (নবায়নকৃত)' }}</span>
                        </div>
                        <div style="width: 45%; display: flex;">
                            <span style="width: 105px;">ব্যবসা শুরুর তারিখ</span>
                            <span style="width: 12px; text-align: center;">:</span>
                            <span>{{ $data['start_date'] ?? '০১/১০/২০০৯' }}</span>
                        </div>
                    </div>

                    <!-- Addresses 2 Columns -->
                    <div class="grid-2col" style="margin-top: 3px;">
                        
                        <!-- Present Address -->
                        <div class="grid-col">
                            <div style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">১১। মালিকের বর্তমান ঠিকানা</div>
                            <div style="padding-left: 8px;">
                                <div class="t-row"><span style="width: 76px;">হোল্ডিং নং</span><span>: {{ $data['pre_holding'] ?? '৩০৯/৪/২' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">রোড নং</span><span>: {{ $data['pre_road'] ?? 'মেইন রোড' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">গ্রাম / মহল্লা</span><span>: {{ $data['pre_village'] ?? 'শাহাজাদপুর' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">পোস্টকোড</span><span>: {{ $data['pre_postcode'] ?? '১২১২' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">থানা</span><span>: {{ $data['pre_thana'] ?? 'বাড্ডা' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">জেলা</span><span>: {{ $data['pre_district'] ?? 'ঢাকা' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">বিভাগ</span><span>: {{ $data['pre_division'] ?? 'ঢাকা' }}</span></div>
                            </div>
                        </div>

                        <!-- Permanent Address -->
                        <div class="grid-col">
                            <div style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">মালিকের স্থায়ী ঠিকানা</div>
                            <div style="padding-left: 8px;">
                                <div class="t-row"><span style="width: 76px;">হোল্ডিং নং</span><span>: {{ $data['per_holding'] ?? 'হাজী বাদশা মিয়া বাড়ী' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">রোড নং</span><span>: {{ $data['per_road'] ?? 'শহীদ মোস্তফা মিয়া' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">গ্রাম / মহল্লা</span><span>: {{ $data['per_village'] ?? 'উত্তর কেরোয়া' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">পোস্টকোড</span><span>: {{ $data['per_postcode'] ?? '৩৭১০' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">থানা</span><span>: {{ $data['per_thana'] ?? 'রায়পুর' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">জেলা</span><span>: {{ $data['per_district'] ?? 'লক্ষ্মীপুর' }}</span></div>
                                <div class="t-row"><span style="width: 76px;">বিভাগ</span><span>: {{ $data['per_division'] ?? 'চট্টগ্রাম' }}</span></div>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="t-divider"></div>

                <!-- Section 3: Row 12 Fees Table -->
                <div class="table-section">
                    <div style="font-weight: bold; margin-bottom: 2px;">১২। ট্রেড লাইসেন্স/নবায়ন ফি (বার্ষিক)</div>
                    <div class="fees-grid">
                        <div style="width: 48%;">
                            <div class="fee-item"><span>লাইসেন্স/নবায়ন ফি</span><span>: <strong>{{ $data['fee_license'] ?? '১০০০' }}</strong></span></div>
                            <div class="fee-item"><span>সারচার্জ</span><span>: <strong>{{ $data['fee_surcharge'] ?? '১২০০' }}</strong></span></div>
                            <div class="fee-item"><span>আয়কর / উৎসকর</span><span>: <strong>{{ $data['fee_tax'] ?? '৩০০০' }}</strong></span></div>
                            <div class="fee-item"><span>বকেয়া (২০২১-২০২২)</span><span>: <strong>{{ $data['fee_arrears'] ?? '১৪৮০' }}</strong></span></div>
                            <div class="fee-item"><span>সংশোধনী ফি</span><span>: <strong>{{ $data['fee_amendment'] ?? '০.০০' }}</strong></span></div>
                        </div>
                        <div style="width: 48%;">
                            <div class="fee-item"><span>সাইনবোর্ড কর</span><span>: <strong>{{ $data['fee_signboard'] ?? '৪৪০' }}</strong></span></div>
                            <div class="fee-item"><span>ভ্যাট</span><span>: <strong>{{ $data['fee_vat'] ?? '৬২৮' }}</strong></span></div>
                            <div class="fee-item"><span>ফর্ম ফি</span><span>: <strong>{{ $data['fee_form'] ?? '১০০' }}</strong></span></div>
                            <div class="fee-item" style="border-top: 1px solid #999; padding-top: 2px; margin-top: 2px;">
                                <span style="font-weight: bold;">সর্বমোট</span>
                                <span>: <strong style="font-size: 12px;">{{ $data['fee_total'] ?? '১০৮৮৪.০০' }}</strong></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Validity Line Inside Table -->
                <div class="validity-line">
                    অত্র ট্রেড লাইসেন্স এর মেয়াদ {{ $data['validity_date'] ?? '৩০ শে জুন, ২০২৩ পর্যন্ত' }}
                </div>

                <!-- 4. Bottom Signatures & Seal Section - Inside Main Table Box at Bottom -->
                <div class="signature-section">
                    
                    <!-- Left: Supervisor -->
                    <div class="sign-col">
                        <div class="sign-img-wrap">
                            <img src="{{ $signSupUrl }}" class="sign-img" alt="Supervisor Signature">
                        </div>
                        <div class="sign-line"></div>
                        <div class="sign-title">লাইসেন্স ও বিজ্ঞাপন সুপারভাইজার</div>
                    </div>

                    <!-- Center: Official Zone Seal Stamp -->
                    <div class="seal-col">
                        <img src="{{ $sealUrl }}" class="seal-img" alt="Official Seal">
                    </div>

                    <!-- Right: Tax Officer -->
                    <div class="sign-col">
                        <div class="sign-img-wrap">
                            <img src="{{ $signOffUrl }}" class="sign-img" alt="Tax Officer Signature">
                        </div>
                        <div class="sign-line"></div>
                        <div class="sign-title">কর কর্মকর্তা</div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>
