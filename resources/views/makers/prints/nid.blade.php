<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="initial-scale=1.0, width=device-width"/>
    <title>NID_V1-{{ $data['nid_no'] ?? $record->identifier_no ?? '764658189118' }}</title>
    
    <link href="https://fonts.maateen.me/solaiman-lipi/font.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="{{ asset('assets/js/bcmath-min.js') }}"></script>
    <script src="{{ asset('assets/js/pdf417-min.js') }}"></script>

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
        }

        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .cards-container {
                gap: 20px !important;
                margin-top: 15px !important;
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

        /* Laminated Pouch Effect */
        .nid-laminate-card {
            width: 326px;
            height: 208px;
            background: #ffffff;
            border-radius: 12px;
            padding: 4px;
            box-sizing: border-box;
            box-shadow: 0 4px 15px rgba(0,0,0,0.18);
            position: relative;
            user-select: none;
        }

        .nid-dashed-border {
            width: 100%;
            height: 100%;
            border: 1px dashed #718096;
            border-radius: 8px;
            padding: 2.5px;
            box-sizing: border-box;
        }

        .nid-solid-card {
            width: 100%;
            height: 100%;
            border: 1.2px solid #000000;
            box-sizing: border-box;
            background: #fff;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* FRONT CARD STYLES */
        .front-header {
            height: 48px;
            display: flex;
            align-items: center;
            padding: 2px 4px;
            position: relative;
            z-index: 2;
        }

        .front-logo {
            width: 38px;
            height: 38px;
            position: absolute;
            left: 4px;
            top: 5px;
        }

        .front-header-text {
            width: 100%;
            text-align: center;
            padding-left: 36px;
        }

        .gov-title-bn {
            font-size: 14px;
            font-weight: bold;
            color: #000;
            line-height: 1.1;
            margin: 0;
            letter-spacing: -0.2px;
        }

        .gov-title-en {
            font-size: 8.8px;
            font-family: Arial, sans-serif;
            font-weight: 600;
            color: #15803d;
            line-height: 1.15;
            margin: 0;
            letter-spacing: 0.1px;
        }

        .card-type-title {
            font-size: 9.5px;
            font-family: Arial, 'SolaimanLipi', sans-serif;
            line-height: 1.1;
            margin: 0;
            margin-top: 1px;
        }

        .card-type-red {
            color: #dc2626;
            font-weight: bold;
            font-family: Arial, sans-serif;
            font-size: 9px;
            letter-spacing: 0.2px;
        }

        .card-type-bn {
            font-weight: bold;
            color: #000;
            font-size: 11px;
        }

        .divider-solid {
            width: 100%;
            height: 1.2px;
            background: #000;
            margin: 0;
            padding: 0;
        }

        .front-body {
            flex: 1;
            display: flex;
            position: relative;
            padding: 3px 4px 2px 4px;
        }

        .watermark-emblem {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 135px;
            height: 135px;
            opacity: 0.85;
            pointer-events: none;
            z-index: 1;
        }

        .photo-signature-col {
            width: 68px;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
            padding-right: 2px;
        }

        .user-photo {
            width: 64px;
            height: 76px;
            object-fit: cover;
            border: 1px solid #475569;
            background: #e2e8f0;
            display: block;
        }

        .user-sign-box {
            width: 64px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-top: 1px;
        }

        .user-sign-img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        .user-sign-fallback {
            font-family: 'Brush Script MT', cursive, sans-serif;
            font-size: 16px;
            color: #0f172a;
            transform: rotate(-4deg);
        }

        .info-col {
            flex: 1;
            padding-left: 6px;
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
        }

        .info-row {
            font-size: 11.2px;
            color: #000;
            line-height: 1.2;
            display: flex;
            align-items: baseline;
        }

        .info-label {
            font-weight: bold;
            margin-right: 4px;
            white-space: nowrap;
        }

        .info-value-bn {
            font-weight: 500;
        }

        .info-value-en {
            font-family: Arial, sans-serif;
            font-size: 10.5px;
            font-weight: 500;
        }

        .row-dob {
            color: #dc2626 !important;
            font-weight: bold;
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin-top: 1px;
        }

        .row-nid {
            color: #dc2626 !important;
            font-weight: bold;
            font-family: Arial, sans-serif;
            font-size: 12.5px;
            letter-spacing: 0.3px;
            margin-top: 1px;
        }

        /* BACK CARD STYLES */
        .back-top-box {
            padding: 3px 6px;
            text-align: center;
            font-size: 8.8px;
            line-height: 1.25;
            color: #111;
        }

        .back-address-container {
            padding: 4px 6px 3px 6px;
            min-height: 52px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .back-address-text {
            font-size: 9.8px;
            line-height: 1.25;
            color: #000;
        }

        .back-blood-row {
            font-size: 10px;
            font-weight: bold;
            color: #000;
            display: flex;
            align-items: center;
            margin-top: auto;
            padding-top: 4px;
        }

        .blood-red {
            color: #dc2626;
            font-weight: bold;
            font-size: 13px;
            font-family: Arial, sans-serif;
            margin-left: 4px;
        }

        .back-sign-row {
            padding: 2px 8px 1px 8px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            position: relative;
        }

        .issuer-sign-img {
            height: 18px;
            margin-bottom: -3px;
        }

        .back-sign-label {
            font-size: 9.2px;
            color: #000;
            line-height: 1.1;
        }

        .back-barcode-container {
            width: 100%;
            height: 48px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            padding: 0;
            margin-top: auto;
            box-sizing: border-box;
        }

        .back-barcode-container canvas {
            width: 100% !important;
            height: 48px !important;
            display: block;
        }
    </style>
</head>
<body>

    <div class="action-bar no-print">
        <a href="{{ route('maker.nid') }}" class="btn-back">← ফর্মে ফিরে যান</a>
        <button onclick="window.print()" class="btn-print">প্রিন্ট করুন</button>
    </div>

    @php
        $nameBn = $data['nameBn'] ?? 'মোঃ সোহাগ ইসলাম';
        $nameEn = $data['nameEn'] ?? 'MD Sohag Islam';
        $guardianLabel = $data['guardian_label'] ?? 'পিতা:';
        $fatherName = $data['fatherName'] ?? 'মোঃ ফেরদৌস আলম';
        $motherName = $data['motherName'] ?? 'মোছাঃ সহিদা বেগম';
        $dob = $data['dob'] ?? '02-06-2002';
        $nidNo = $data['nid_no'] ?? $record->identifier_no ?? '764658189118';
        $address = $data['address'] ?? 'বাসা/হোল্ডিং: বেংমারি ডংগাপাড়া, নীলফামারী';
        $bloodGroup = $data['blood_group'] ?? 'A+';
        $issueDate = $data['issue_date'] ?? '05-08-2021';
        $photo = !empty($data['photo']) ? $data['photo'] : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80';
        $signature = $data['signature'] ?? '';
    @endphp

    <div class="cards-container flex flex-col md:flex-row items-center justify-center gap-6">

        <!-- FRONT CARD REPLICA -->
        <div class="nid-laminate-card">
            <div class="nid-dashed-border">
                <div class="nid-solid-card">
                    
                    <!-- Header -->
                    <div class="front-header">
                        <img src="{{ asset('assets/media/card/map-logo.jpg') }}" class="front-logo" alt="EC Logo">
                        <div class="front-header-text">
                            <h3 class="gov-title-bn">গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</h3>
                            <p class="gov-title-en">Government of the People's Republic of Bangladesh</p>
                            <p class="card-type-title">
                                <span class="card-type-red">NATIONAL ID CARD</span> <span style="font-size:11px;">/</span> <span class="card-type-bn">জাতীয় পরিচয় পত্র</span>
                            </p>
                        </div>
                    </div>

                    <div class="divider-solid"></div>

                    <!-- Body -->
                    <div class="front-body">
                        <!-- Watermark Emblem -->
                        <img src="{{ asset('assets/media/card/flower-logo.png') }}" class="watermark-emblem" alt="Watermark">

                        <!-- Photo & Signature -->
                        <div class="photo-signature-col">
                            <img src="{{ $photo }}" class="user-photo" alt="Photo">
                            <div class="user-sign-box">
                                @if(!empty($signature))
                                    <img src="{{ $signature }}" class="user-sign-img" alt="Signature">
                                @else
                                    <span class="user-sign-fallback">{{ explode(' ', $nameEn)[0] ?? 'Sohag' }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Info Rows -->
                        <div class="info-col">
                            <div class="info-row">
                                <span class="info-label">নাম:</span>
                                <span class="info-value-bn">{{ $nameBn }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label" style="font-family: Arial, sans-serif;">Name:</span>
                                <span class="info-value-en">{{ $nameEn }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">{{ $guardianLabel }}</span>
                                <span class="info-value-bn">{{ $fatherName }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">মাতা:</span>
                                <span class="info-value-bn">{{ $motherName }}</span>
                            </div>
                            <div class="info-row row-dob">
                                <span>Date Of Birth:</span>&nbsp;<span>{{ $dob }}</span>
                            </div>
                            <div class="info-row row-nid">
                                <span>ID NO:</span><span>{{ $nidNo }}</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- BACK CARD REPLICA -->
        <div class="nid-laminate-card">
            <div class="nid-dashed-border">
                <div class="nid-solid-card">
                    
                    <!-- Notice Box -->
                    <div class="back-top-box" style="flex-shrink: 0;">
                        এই কার্ডটি গণপ্রজাতন্ত্রী বাংলাদেশ সরকারের সম্পত্তি। কার্ডটি ব্যবহারকারী ব্যতীত অন্য কোথাও পাওয়া গেলে নিকটস্থ পোস্ট অফিসে জমা দেয়ার জন্য অনুরোধ করা হলো।
                    </div>

                    <div class="divider-solid" style="flex-shrink: 0;"></div>

                    <!-- Address & Blood Group Box (Takes all flexible gap between address and blood group) -->
                    <div class="back-address-container" style="flex: 1; min-height: 0; padding: 4px 6px 3px 6px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div class="back-address-text"><strong>ঠিকানা:</strong> {{ $address }}</div>
                        <div class="back-blood-row" style="margin-top: auto; padding-top: 2px;">
                            <span>রক্তের গ্রুপ / Blood Group:</span>
                            <span class="blood-red">{{ $bloodGroup }}</span>
                        </div>
                    </div>

                    <div class="divider-solid" style="flex-shrink: 0;"></div>

                    <!-- Signatures Row (Tight, no gap below) -->
                    <div class="back-sign-row" style="flex-shrink: 0;">
                        <div>
                            <img src="{{ asset('assets/media/card/start_from_27_01_2025.png') }}" class="issuer-sign-img" alt="Sign">
                            <div class="back-sign-label">প্রদানকারী কর্তৃপক্ষের স্বাক্ষর</div>
                        </div>
                        <div class="back-sign-label" style="padding-bottom: 2px;">
                            প্রদানের তারিখ: {{ $issueDate }}
                        </div>
                    </div>

                    <!-- Line immediately above barcode -->
                    <div class="divider-solid" style="flex-shrink: 0;"></div>

                    <!-- PDF417 2D Barcode (Flush to bottom, no empty space) -->
                    <div class="back-barcode-container" id="barcode_container" style="height: 46px; flex-shrink: 0; margin-top: 0;">
                        <!-- Canvas generated dynamically via JS -->
                    </div>

                </div>
            </div>
        </div>

    </div>

    <script>
        window.onload = function() {
            var nameEn = "{{ $nameEn }}";
            var dob = "{{ $dob }}";
            var nidNo = "{{ $nidNo }}";
            var hub3_code = '<pin>' + nidNo + '</pin><name>' + nameEn + '</name><DOB>' + dob + '</DOB><FP></FP><F>Right Index</F><TYPE></TYPE><V>2.0</V><ds>302c0214103fc01240542ed736c0b48858c1c03d80006215021416e73728de9618fedcd368c88d8f3a2e72096d</ds>';
            
            try {
                if (typeof PDF417 !== 'undefined') {
                    PDF417.init(hub3_code);
                    var barcode = PDF417.getBarcodeArray();
                    var bw = 2;
                    var bh = 2;
                    var canvas = document.createElement('canvas');
                    canvas.width = bw * barcode['num_cols'];
                    canvas.height = bh * barcode['num_rows'];
                    var container = document.getElementById('barcode_container');
                    if (container) {
                        container.innerHTML = '';
                        container.appendChild(canvas);
                        var ctx = canvas.getContext('2d');
                        var y = 0;
                        for (var r = 0; r < barcode['num_rows']; ++r) {
                            var x = 0;
                            for (var c = 0; c < barcode['num_cols']; ++c) {
                                if (barcode['bcode'][r][c] == 1) {
                                    ctx.fillRect(x, y, bw, bh);
                                }
                                x += bw;
                            }
                            y += bh;
                        }
                    }
                }
            } catch(e) {
                console.log('Barcode error:', e);
            }

            setTimeout(function() {
                window.print();
            }, 600);
        };
    </script>
</body>
</html>
