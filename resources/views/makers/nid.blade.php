@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    nameBn: 'মোঃ সোহাগ ইসলাম',
    nameEn: 'MD Sohag Islam',
    guardianLabel: 'পিতা:',
    fatherName: 'মোঃ ফেরদৌস আলম',
    motherName: 'মোছাঃ সহিদা বেগম',
    nidNo: '764658189118',
    dob: '02-06-2002',
    bloodGroup: 'A+',
    address: 'বাসা/হোল্ডিং: বেংমারি ডংগাপাড়া, নীলফামারী',
    issueDate: '05-08-2021',
    photoUrl: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80',
    signatureText: 'Sohag',
    signatureUrl: '',
    servicePrice: {{ $price ?? 10 }},
    isProcessing: false,

    handlePhotoUpload(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (event) => {
                this.photoUrl = event.target.result;
            };
            reader.readAsDataURL(file);
        }
    },

    handleSignUpload(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (event) => {
                this.signatureUrl = event.target.result;
            };
            reader.readAsDataURL(file);
        }
    },

    renderBarcode() {
        const hub3_code = '<pin>' + this.nidNo + '</pin><name>' + this.nameEn + '</name><DOB>' + this.dob + '</DOB><FP></FP><F>Right Index</F><TYPE></TYPE><V>2.0</V><ds>302c0214103fc01240542ed736c0b48858c1c03d80006215021416e73728de9618fedcd368c88d8f3a2e72096d</ds>';
        try {
            if (typeof PDF417 !== 'undefined') {
                PDF417.init(hub3_code);
                const barcode = PDF417.getBarcodeArray();
                const bw = 2;
                const bh = 2;
                const canvas = document.createElement('canvas');
                canvas.width = bw * barcode['num_cols'];
                canvas.height = bh * barcode['num_rows'];
                const container = document.getElementById('preview_barcode');
                if (container) {
                    container.innerHTML = '';
                    container.appendChild(canvas);
                    const ctx = canvas.getContext('2d');
                    let y = 0;
                    for (let r = 0; r < barcode['num_rows']; ++r) {
                        let x = 0;
                        for (let c = 0; c < barcode['num_cols']; ++c) {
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
            console.log('Barcode render error:', e);
        }
    },

    init() {
        this.$nextTick(() => {
            this.renderBarcode();
        });
        this.$watch('nidNo', () => this.renderBarcode());
        this.$watch('nameEn', () => this.renderBarcode());
        this.$watch('dob', () => this.renderBarcode());
    },

    saveAndPrint() {
        this.isProcessing = true;
        fetch('{{ route('maker.save_debit') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
            },
            body: JSON.stringify({
                document_type: 'nid',
                service_slug: 'nid_card_maker',
                identifier_no: this.nidNo,
                person_name: this.nameBn,
                data: {
                    nameBn: this.nameBn,
                    nameEn: this.nameEn,
                    guardian_label: this.guardianLabel,
                    fatherName: this.fatherName,
                    motherName: this.motherName,
                    nid_no: this.nidNo,
                    dob: this.dob,
                    blood_group: this.bloodGroup,
                    address: this.address,
                    issue_date: this.issueDate,
                    photo: this.photoUrl,
                    signature: this.signatureUrl || this.signatureText
                }
            })
        })
        .then(res => res.json())
        .then(data => {
            this.isProcessing = false;
            if(data.success) {
                window.location.href = data.redirect_url;
            } else {
                alert(data.message || 'ব্যালেন্স অপর্যাপ্ত!');
            }
        })
        .catch(err => {
            this.isProcessing = false;
            alert('সার্ভার যোগাযোগে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।');
        });
    }
}">

    <link href="https://fonts.maateen.me/solaiman-lipi/font.css" rel="stylesheet">
    <script src="{{ asset('assets/js/bcmath-min.js') }}"></script>
    <script src="{{ asset('assets/js/pdf417-min.js') }}"></script>

    <style>
        .nid-laminate-card-live {
            width: 326px;
            height: 208px;
            background: #ffffff;
            border-radius: 12px;
            padding: 4px;
            box-sizing: border-box;
            box-shadow: 0 4px 15px rgba(0,0,0,0.18);
            position: relative;
            user-select: none;
            font-family: 'SolaimanLipi', Arial, sans-serif;
        }

        .nid-dashed-border-live {
            width: 100%;
            height: 100%;
            border: 1px dashed #718096;
            border-radius: 8px;
            padding: 2.5px;
            box-sizing: border-box;
        }

        .nid-solid-card-live {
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

        .barcode-canvas-live canvas {
            width: 98% !important;
            height: 44px !important;
        }
    </style>

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <span>NID কার্ড মেকার (Old NID / V1)</span>
                <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold uppercase">100% Real Replica</span>
            </h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">অরিজিনাল লেমিনেটিং পাউচ, লাল রঙের হেডার ও আইডি নম্বর, এবং ফুল বারকোড সহ হুবহু সরকারি কপি</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs font-bold px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 border border-blue-200">
                ফি: ৳ {{ number_format($price, 0) }}
            </span>
            <button @click="saveAndPrint()" 
                    :disabled="isProcessing"
                    class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 disabled:bg-slate-300 text-white font-bold rounded-2xl text-xs transition shadow-md shadow-indigo-500/20 flex items-center gap-2 transform active:scale-95">
                <i class="fa-solid fa-download"></i>
                <span x-text="isProcessing ? 'তৈরি হচ্ছে...' : 'কার্ড সেভ ও ডাউনলোড'"></span>
            </button>
        </div>
    </div>

    <!-- 2 Column Editor: Left Form, Right Authentic Live Card Preview -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- LEFT: INPUT CONTROLS -->
        <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-md space-y-4 no-print text-xs">
            <h3 class="font-extrabold text-slate-900 text-sm pb-2 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-id-card text-blue-600"></i>
                <span>NID V1 কার্ডের তথ্য পূরণ করুন</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">নাম (বাংলা) <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="nameBn" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Name (English) <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="nameEn" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-4">
                    <label class="block font-bold text-slate-700 mb-1">অভিভাবক</label>
                    <select x-model="guardianLabel" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                        <option value="পিতা:">পিতা:</option>
                        <option value="স্বামী:">স্বামী:</option>
                    </select>
                </div>
                <div class="md:col-span-8">
                    <label class="block font-bold text-slate-700 mb-1">পিতা / স্বামীর নাম <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="fatherName" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">মাতার নাম <span class="text-rose-500">*</span></label>
                <input type="text" x-model="motherName" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">ID NO <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="nidNo" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold text-rose-600">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Date Of Birth <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="dob" placeholder="02-06-2002" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold text-rose-600">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">রক্তের গ্রুপ</label>
                    <select x-model="bloodGroup" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold text-rose-600">
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">প্রদানের তারিখ</label>
                    <input type="text" x-model="issueDate" placeholder="05-08-2021" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">ঠিকানা (বাংলা)</label>
                <textarea x-model="address" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">ছবি আপলোড</label>
                    <input type="file" @change="handlePhotoUpload($event)" accept="image/*" class="w-full text-[11px] file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-bold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">স্বাক্ষর লিখুন বা ফাইল</label>
                    <div class="flex gap-1.5">
                        <input type="text" x-model="signatureText" placeholder="Sohag" class="w-1/2 px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs">
                        <input type="file" @change="handleSignUpload($event)" accept="image/*" class="w-1/2 text-[10px]">
                    </div>
                </div>
            </div>

            <button type="button" @click="saveAndPrint()" 
                    :disabled="isProcessing"
                    class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 text-white font-bold rounded-2xl text-xs transition shadow-md shadow-blue-500/25 flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span x-text="isProcessing ? 'প্রসেসিং হচ্ছে...' : 'কার্ড সেভ ও ডাউনলোড করুন'"></span>
            </button>
        </div>

        <!-- RIGHT: LIVE AUTHENTIC REPLICA (EXACT MATCH TO USER PHOTO) -->
        <div class="lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between bg-slate-100/90 px-4 py-2 rounded-2xl text-xs font-bold text-slate-700 border border-slate-200">
                <span>লাইভ অফিশিয়াল প্রিভিউ (Front & Back Replica)</span>
                <span class="text-emerald-700"><i class="fa-solid fa-circle-check"></i> 100% হুবহু ফরম্যাট</span>
            </div>

            <div class="bg-slate-200/70 p-6 rounded-3xl border border-slate-300/80 flex flex-col items-center justify-center gap-6 overflow-x-auto">
                
                <!-- FRONT CARD -->
                <div class="nid-laminate-card-live">
                    <div class="nid-dashed-border-live">
                        <div class="nid-solid-card-live">
                            
                            <!-- Header -->
                            <div style="height: 48px; display: flex; align-items: center; padding: 2px 4px; position: relative; z-index: 2;">
                                <img src="{{ asset('assets/media/card/map-logo.jpg') }}" style="width: 38px; height: 38px; position: absolute; left: 4px; top: 5px;" alt="EC Logo">
                                <div style="width: 100%; text-align: center; padding-left: 36px;">
                                    <h3 style="font-size: 14px; font-weight: bold; color: #000; line-height: 1.1; margin: 0; letter-spacing: -0.2px;">গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</h3>
                                    <p style="font-size: 8.8px; font-family: Arial, sans-serif; font-weight: 600; color: #15803d; line-height: 1.15; margin: 0;">Government of the People's Republic of Bangladesh</p>
                                    <p style="font-size: 9.5px; line-height: 1.1; margin: 0; margin-top: 1px;">
                                        <span style="color: #dc2626; font-weight: bold; font-family: Arial, sans-serif; font-size: 9px;">NATIONAL ID CARD</span> <span style="font-size: 11px;">/</span> <span style="font-weight: bold; color: #000; font-size: 11px;">জাতীয় পরিচয় পত্র</span>
                                    </p>
                                </div>
                            </div>

                            <div style="width: 100%; height: 1.2px; background: #000;"></div>

                            <!-- Body -->
                            <div style="flex: 1; display: flex; position: relative; padding: 3px 4px 2px 4px;">
                                <!-- Watermark Emblem (Centered) -->
                                <img src="{{ asset('assets/media/card/flower-logo.png') }}" style="position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); width: 135px; height: 135px; opacity: 0.85; pointer-events: none; z-index: 1;" alt="Watermark">

                                <!-- Photo & Signature -->
                                <div style="width: 68px; display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2; padding-right: 2px;">
                                    <img :src="photoUrl" style="width: 64px; height: 76px; object-fit: cover; border: 1px solid #475569; background: #e2e8f0; display: block;" alt="Photo">
                                    <div style="width: 64px; height: 38px; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-top: 1px;">
                                        <template x-if="signatureUrl">
                                            <img :src="signatureUrl" style="max-height: 100%; max-width: 100%; object-fit: contain;" alt="Signature">
                                        </template>
                                        <template x-if="!signatureUrl">
                                            <span style="font-family: 'Brush Script MT', cursive, sans-serif; font-size: 17px; color: #0f172a; transform: rotate(-4deg);" x-text="signatureText"></span>
                                        </template>
                                    </div>
                                </div>

                                <!-- Info Column -->
                                <div style="flex: 1; padding-left: 6px; position: relative; z-index: 2; display: flex; flex-direction: column; justify-content: space-around;">
                                    <div style="font-size: 11.2px; color: #000; line-height: 1.2; display: flex; align-items: baseline;">
                                        <span style="font-weight: bold; margin-right: 4px;">নাম:</span>
                                        <span style="font-weight: 500;" x-text="nameBn"></span>
                                    </div>
                                    <div style="font-size: 11.2px; color: #000; line-height: 1.2; display: flex; align-items: baseline;">
                                        <span style="font-weight: bold; margin-right: 4px; font-family: Arial, sans-serif;">Name:</span>
                                        <span style="font-family: Arial, sans-serif; font-size: 10.5px; font-weight: 500;" x-text="nameEn"></span>
                                    </div>
                                    <div style="font-size: 11.2px; color: #000; line-height: 1.2; display: flex; align-items: baseline;">
                                        <span style="font-weight: bold; margin-right: 4px;" x-text="guardianLabel"></span>
                                        <span style="font-weight: 500;" x-text="fatherName"></span>
                                    </div>
                                    <div style="font-size: 11.2px; color: #000; line-height: 1.2; display: flex; align-items: baseline;">
                                        <span style="font-weight: bold; margin-right: 4px;">মাতা:</span>
                                        <span style="font-weight: 500;" x-text="motherName"></span>
                                    </div>
                                    <div style="font-size: 11px; line-height: 1.2; display: flex; align-items: baseline; color: #dc2626; font-weight: bold; font-family: Arial, sans-serif; margin-top: 1px;">
                                        <span>Date Of Birth:</span>&nbsp;<span x-text="dob"></span>
                                    </div>
                                    <div style="font-size: 12.5px; line-height: 1.2; display: flex; align-items: baseline; color: #dc2626; font-weight: bold; font-family: Arial, sans-serif; margin-top: 1px;">
                                        <span>ID NO:</span><span x-text="nidNo"></span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- BACK CARD -->
                <div class="nid-laminate-card-live">
                    <div class="nid-dashed-border-live">
                        <div class="nid-solid-card-live">
                            
                            <!-- Notice -->
                            <div style="padding: 3px 6px; text-align: center; font-size: 8.8px; line-height: 1.25; color: #111; flex-shrink: 0;">
                                এই কার্ডটি গণপ্রজাতন্ত্রী বাংলাদেশ সরকারের সম্পত্তি। কার্ডটি ব্যবহারকারী ব্যতীত অন্য কোথাও পাওয়া গেলে নিকটস্থ পোস্ট অফিসে জমা দেয়ার জন্য অনুরোধ করা হলো।
                            </div>

                            <div style="width: 100%; height: 1.2px; background: #000; flex-shrink: 0;"></div>

                            <!-- Address & Blood Group (Takes all remaining flexible space, gap is between address and blood group) -->
                            <div style="padding: 4px 6px 3px 6px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                                <div style="font-size: 9.8px; line-height: 1.25; color: #000;">
                                    <strong>ঠিকানা:</strong> <span x-text="address"></span>
                                </div>
                                <div style="font-size: 10px; font-weight: bold; color: #000; margin-top: auto; padding-top: 2px; display: flex; align-items: center;">
                                    <span>রক্তের গ্রুপ / Blood Group:</span>
                                    <span style="color: #dc2626; font-weight: bold; font-size: 13px; font-family: Arial, sans-serif; margin-left: 4px;" x-text="bloodGroup"></span>
                                </div>
                            </div>

                            <div style="width: 100%; height: 1.2px; background: #000; flex-shrink: 0;"></div>

                            <!-- Signatures (Tight to barcode, no gap below) -->
                            <div style="padding: 2px 8px 1px 8px; display: flex; justify-content: space-between; align-items: flex-end; flex-shrink: 0;">
                                <div>
                                    <img src="{{ asset('assets/media/card/start_from_27_01_2025.png') }}" style="height: 18px; margin-bottom: -3px;" alt="Sign">
                                    <div style="font-size: 9.2px; color: #000; line-height: 1.1;">প্রদানকারী কর্তৃপক্ষের স্বাক্ষর</div>
                                </div>
                                <div style="font-size: 9.2px; color: #000; line-height: 1.1; padding-bottom: 2px;">
                                    প্রদানের তারিখ: <span x-text="issueDate"></span>
                                </div>
                            </div>

                            <!-- Dividing line immediately above barcode -->
                            <div style="width: 100%; height: 1.2px; background: #000; flex-shrink: 0;"></div>

                            <!-- Barcode flush to bottom, no gap -->
                            <div class="barcode-canvas-live" id="preview_barcode" style="width: 100%; height: 46px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #fff; padding: 0; flex-shrink: 0; box-sizing: border-box;">
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Historical Cards -->
            @if(isset($history) && count($history) > 0)
                <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-2">
                    <h4 class="text-xs font-bold text-slate-800">পূর্বের সেভকৃত NID কার্ডসমূহ</h4>
                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach($history as $h)
                            <div class="py-2 flex items-center justify-between">
                                <div>
                                    <span class="font-bold font-mono text-slate-800">{{ $h->identifier_no }}</span>
                                    <span class="text-slate-500 ml-2">({{ $h->person_name }})</span>
                                </div>
                                <a href="{{ route('maker.nid.print', $h->id) }}" target="_blank" class="px-3 py-1 bg-blue-50 text-blue-700 rounded-lg font-bold text-[11px] hover:bg-blue-100">
                                    <i class="fa-solid fa-print mr-1"></i> প্রিন্ট ভিউ
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

    </div>

</div>
@endsection
