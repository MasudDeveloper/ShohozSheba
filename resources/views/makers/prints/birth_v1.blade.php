<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birth_Certificate-{{ $data['BrNumber'] ?? $record->identifier_no ?? '20227815588116753' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.0/css/bootstrap.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/card.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bn-font.css') }}">
    <link href="https://fonts.cdnfonts.com/css/solaimanlipi" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=REM:wght@400;500;600;700&family=Roboto+Slab:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <style>
        @page {
            margin: 0;
            size: A4;
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
        }

        @media print {
            #button_group {
                display: none !important;
            }
            body {
                background: white !important;
            }
        }

        .button_group {
            text-align: center;
            margin: 15px 0;
            padding: 10px;
        }

        .button_group button {
            background: orange;
            padding: 8px 20px;
            color: white;
            font-weight: bold;
            border: 1px solid #ccc;
            margin: 0 5px;
            cursor: pointer;
            font-size: 14px;
            border-radius: 4px;
        }

        .button_group button:hover {
            background: #00006f;
        }

        .button_group button.active {
            background: blue;
        }

        button#printBtn {
            background: #16a34a;
        }

        #whiteBlack {
            background: #333;
        }

        .correct_duplicate {
            position: absolute;
            border: 2px solid #111;
            padding: 3px 8px;
            right: 45px;
            top: 63px;
            font-size: 14.4px;
            font-family: SolaimanLipi, 'Hind Siliguri', sans-serif !important;
            display: none;
            z-index: 1000;
            background: white;
        }

        .blackwhite {
            filter: grayscale(100%) !important;
        }

        .back-btn {
            background: #475569 !important;
            text-decoration: none;
            padding: 8px 20px;
            color: white;
            font-weight: bold;
            border-radius: 4px;
            display: inline-block;
            margin-right: 10px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div id="button_group">
        <div class="button_group">
            <a href="{{ route('maker.birth_v1') }}" class="back-btn">← ফর্মে ফিরে যান</a>
            <button id="newBtn" class="active">নতুন</button>
            <button id="correctedBtn">সংশোধিত</button>
            <button id="duplicateBtn">প্রতিলিপি</button>
            <button id="whiteBlack">সাদাকালো</button>
            <button id="printBtn">প্রিন্ট</button>
        </div>
    </div>
    
    @php
        $brNumber = $data['BrNumber'] ?? $record->identifier_no ?? '20227815588116753';
        $qrCode = $data['randomChar'] ?? 'EFYA';
        $qrUrl = !empty($data['qr_link']) ? $data['qr_link'] : 'https://bdris.gov.bd/certificate/verify?key=' . base64_encode($qrCode);
        $qrImg = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode($qrUrl);
        $encodedQr = base64_encode($qrCode);
    @endphp

    <div class="a4_page" id="a4_page">
        <div class="main_wrapper">
            <div class="correct_duplicate" style="display:none;">
                <p></p>
            </div>
            <img src="{{ asset('assets/images/ri_1.png') }}" class="main_logo" alt="Government Border">
            <span style="z-index: 10;">
                <div class="mr_header">
                    <div class="left_part_hidden"></div>
                    <div class="left_part">
                        <img style="height:110px; width:110px;" src="{{ $qrImg }}" alt="Verification QR Code">
                        <h2>{{ $encodedQr }}</h2>
                    </div>
                    <div class="middle_part">
                        <img src="{{ asset('assets/images/bd_logo.png') }}" alt="Bangladesh Crest" class="main_logo_r">
                        <img src="{{ asset('assets/images/bd_logo.png') }}" alt="" style="opacity: 0;">
                        <h2>Government of the People's Republic of Bangladesh</h2>
                        <p class="office">Office of the Registrar, Birth and Death Registration</p>
                        <p class="address1">{{ $data['office_upazila'] ?? 'Pangashia' }}</p>
                        <p class="address2">{{ $data['office_zilla'] ?? 'Dumki, Patuakhali' }}</p>
                        <p class="rule_y">(Rule 9, 10)</p>
                        <h1><span class="bn">জন্ম নিবন্ধন সনদ /</span> <span class="en" style="font-family: 'Roboto Slab', serif;">Birth Registration Certificate</span></h1>
                    </div>
                    <div class="right_part_hidden"></div>
                    <div class="right_part">
                        <canvas style="height: 26px; width:220px;" id="barcode"></canvas>
                    </div>
                </div>

                <div class="mr_body">
                    <div class="top_part1">
                        <div class="left">
                            <p>Date of Registration</p>
                            <p>{{ $data['DateOfReg'] ?? date('Y-m-d') }}</p>
                        </div>
                        <div class="middle">
                            <h2>Birth Registration Number</h2>
                            <h1 style="font-weight:500 !important;">{{ $brNumber }}</h1>
                        </div>
                        <div class="right">
                            <p>Date of Issuance</p>
                            <p>{{ $data['DataOfIssue'] ?? date('Y-m-d') }}</p>
                        </div>
                    </div>

                    <div class="middle">
                        <div style="margin-top: 2px;margin-bottom: 5px;" class="new_td_2">
                            <div class="left">
                                <div class="part1">
                                    <p class="bn">Date of Birth<span style="margin-left: 39px;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span class="bn">{{ $data['dateOfBirth'] ?? '2000-01-01' }}</span></p>
                                </div>
                            </div>
                            <div class="right">
                                <div class="part1">
                                    <p><span style="margin-left: 95px;" class="clone">Sex :</span></p>
                                </div>
                                <div class="part2">
                                    <p><span>{{ $data['Sex'] ?? 'Male' }}</span></p>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 5px;margin-bottom: 24px !important;" class="td">
                            <div class="left">
                                <div style="width: 126px;" class="part1">
                                    <p>In Word<span>:</span></p>
                                </div>
                                <div class="part2" style="width: 400px;">
                                    <p><span style="margin-left:5px; font-style: italic;">{{ $data['dateOfBirthInWord'] ?? 'First of January Two Thousand' }}</span></p>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 7px;" class="new_td">
                            <div class="left">
                                <div class="part1">
                                    <p class="bn">নাম<span style="margin-left: 100px;" class="clone">:</span></p>
                                </div>
                                <div class="part2" id="name_data_bn">
                                    <p><span class="bn">{{ $data['nameBn'] ?? 'আব্দুল মুহাইমিন' }}</span></p>
                                </div>
                            </div>
                            <div class="right">
                                <div class="part1">
                                    <p style="font-weight:500">Name<span style="margin-left: 95px;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span style="font-weight:500">{{ $data['nameEn'] ?? 'Abdul Muhaimin' }}</span></p>
                                </div>
                            </div>
                        </div>

                        <div id="mother_content" style="margin-top: 17px;" class="new_td">
                            <div class="left">
                                <div class="part1">
                                    <p class="bn">মাতা<span style="margin-left: 94px;" class="clone">:</span></p>
                                </div>
                                <div class="part2" id="motherName_data_bn">
                                    <p><span class="bn">{{ $data['mNameBn'] ?? 'মোসাঃ লাকী আকতার' }}</span></p>
                                </div>
                            </div>
                            <div class="right">
                                <div class="part1">
                                    <p style="font-weight:500">Mother<span style="margin-left: 87px;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span style="font-weight:500">{{ $data['mNameEn'] ?? 'Mst Lucky Akter' }}</span></p>
                                </div>
                            </div>
                        </div>

                        <div id="motherNanality_content" style="margin-top: 17px;" class="new_td">
                            <div class="left">
                                <div class="part1">
                                    <p class="bn">মাতার জাতীয়তা<span style="margin-left: 26px;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span class="bn">{{ $data['mNationBn'] ?? 'বাংলাদেশি' }}</span></p>
                                </div>
                            </div>
                            <div class="right">
                                <div class="part1">
                                    <p style="font-weight:500">Nationality<span style="margin-left: 64px;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span style="font-weight:500">{{ $data['mNationEn'] ?? 'Bangladeshi' }}</span></p>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 16px;" class="new_td">
                            <div class="left">
                                <div class="part1">
                                    <p class="bn">পিতা<span style="margin-left: 94px;" class="clone">:</span></p>
                                </div>
                                <div class="part2" id="fatherName_data_bn">
                                    <p><span class="bn">{{ $data['fnameBn'] ?? 'মোঃ আল আমিন খন্দকার' }}</span></p>
                                </div>
                            </div>
                            <div class="right">
                                <div class="part1">
                                    <p style="font-weight:500">Father<span style="margin-left: 91px;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span style="font-weight:500">{{ $data['fnameEn'] ?? 'Md Al Amin Khandokar' }}</span></p>
                                </div>
                            </div>
                        </div>

                        <div id="fatherNanality_content" style="margin-top: 17px;" class="new_td">
                            <div class="left">
                                <div class="part1">
                                    <p class="bn">পিতার জাতীয়তা<span style="margin-left: 26px;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span class="bn">{{ $data['fNationBn'] ?? 'বাংলাদেশি' }}</span></p>
                                </div>
                            </div>
                            <div class="right">
                                <div class="part1">
                                    <p style="font-weight:500">Nationality<span style="margin-left: 65px;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span style="font-weight:500">{{ $data['fNationEn'] ?? 'Bangladeshi' }}</span></p>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 17px;" class="new_td">
                            <div class="left">
                                <div class="part1">
                                    <p class="bn">জন্মস্থান<span style="margin-left: 78px;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span class="bn">{{ $data['placeOfBirdthBn'] ?? 'পটুয়াখালী, বাংলাদেশ' }}</span></p>
                                </div>
                            </div>
                            <div class="right">
                                <div class="part1">
                                    <p style="width: 153px; font-weight:500">Place of Birth<span style="margin-left: 46px;margin-right: 0;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span style="font-weight:500">{{ $data['placeOfBirdth'] ?? 'Patuakhali, Bangladesh' }}</span></p>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 30px;" class="new_td">
                            <div class="left">
                                <div class="part1">
                                    <p style="width: 146px;" class="bn">স্থায়ী ঠিকানা<span style="margin-left:53px;margin-right: 0;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span class="bn">{{ $data['AddressBn'] ?? 'গ্রাম: নলদোয়ানী, ওয়ার্ড নং - ২, পাঙ্গাসিয়া, দুমকী, পটুয়াখালী' }}</span></p>
                                </div>
                            </div>
                            <div class="right">
                                <div class="part1">
                                    <p style="display:flex; width:154px; font-weight:500">Permanent<br>Address<span style="margin-left: 64px;" class="clone">:</span></p>
                                </div>
                                <div class="part2">
                                    <p><span style="font-weight:500">{{ $data['AddressEn'] ?? 'Noldoyani, Ward - 2, Pangashia, Dumki, Patuakhali' }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </span>

            <div class="mr_footer">
                <div class="top" style="margin-bottom: 57.5px; position: relative;">
                    <div class="left" style="position: relative;">
                        <h2 style="width:10rem; margin-top: 0px;">Seal & Signature</h2>
                        <p style="margin-top: 0px;">Assistant to Registrar</p>
                        <p style="margin-top: 0px;">(Preparation, Verification)</p>
                    </div>

                    <div class="right" style="position: relative;">
                        <h2 style="width:10rem">Seal & Signature</h2>
                        <p>Registrar</p>
                    </div>
                </div>
                
                <div class="bottom">
                    <p>This certificate is generated from bdris.gov.bd, and to verify this certificate, please scan the above QR Code & Bar Code.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
    <script>
        let dob_n = "{{ $brNumber }}";
        if(dob_n) {
            JsBarcode("#barcode", dob_n, {
                format: "CODE128",
                displayValue: false,
            });
        }

        $(document).ready(function() {
            $('#correctedBtn').click(function() {
                $('.correct_duplicate p').text('সংশেোধিত/Corrected');
                $('#a4_page').removeClass('blackwhite');
                $('.correct_duplicate').show();
                setActiveButton($(this));
            });

            $('#duplicateBtn').click(function() {
                $('.correct_duplicate p').text('প্রতিলিপি/Duplicate');
                $('#a4_page').removeClass('blackwhite');
                $('.correct_duplicate').show();
                setActiveButton($(this));
            });

            $('#newBtn').click(function() {
                $('.correct_duplicate').hide();
                $('#a4_page').removeClass('blackwhite');
                setActiveButton($(this));
            });
          
            $('#whiteBlack').click(function() {
                $('.correct_duplicate').hide();
                setActiveButton($(this));
                $('#a4_page').toggleClass('blackwhite');
            });

            $('#printBtn').click(function() {
                window.print();
            });

            function setActiveButton(button) {
                $('.button_group button').removeClass('active');
                button.addClass('active');
            }
        });

        window.onload = function () {
            // Auto trigger print if loaded directly
            setTimeout(function() {
                window.print();
            }, 600);
        };
    </script>
</body>
</html>
