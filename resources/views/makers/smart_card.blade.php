@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    nameBn: 'পীযূষ রায়',
    nameEn: 'PIJUSH ROY',
    fatherName: 'চিত্তরঞ্জন রায়',
    motherName: 'কল্পনা রায়',
    nidNo: '3290149669',
    dob: '27 Dec 1987',
    bloodGroup: 'A+',
    birthPlace: 'NARAYANGANJ',
    issueDate: '18 Apr 2017',
    address: 'বাসা/হোল্ডিং: ১৭৮ নং, গ্রাম/রাস্তা: দেওভোগ পাক্কা রোড, দেওভোগ, ডাকঘর: নারায়ণগঞ্জ - ১৪০০, নারায়ণগঞ্জ সদর, নারায়ণগঞ্জ সিটি কর্পোরেশন, নারায়ণগঞ্জ',
    photoUrl: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80',
    signatureText: 'পীযূষ রায়',
    signatureUrl: '',
    servicePrice: {{ $price ?? 15 }},
    isProcessing: false,

    get formattedNid() {
        const clean = this.nidNo.replace(/\s+/g, '');
        if (clean.length === 10) {
            return clean.slice(0, 3) + ' ' + clean.slice(3, 6) + ' ' + clean.slice(6, 10);
        }
        return clean;
    },

    get mrzLines() {
        const cleanNid = this.nidNo.replace(/\s+/g, '');
        const mrzNid = cleanNid.slice(0, 9).padEnd(9, '<');
        const line1 = 'I<BGD' + mrzNid + '<93<<<<<<<<<<<<<<<';

        const parts = this.dob.trim().split(/\s+/);
        let dd = '27', mm = '12', yy = '87';
        if (parts.length === 3) {
            dd = parts[0].padStart(2, '0');
            const m = parts[1].toUpperCase().slice(0, 3);
            const map = { 'JAN':'01','FEB':'02','MAR':'03','APR':'04','MAY':'05','JUN':'06','JUL':'07','AUG':'08','SEP':'09','OCT':'10','NOV':'11','DEC':'12' };
            mm = map[m] || '01';
            yy = parts[2].slice(-2);
        }
        const line2 = yy + mm + dd + '5M3204175BGD<<<<<<<<<<<4';

        const names = this.nameEn.trim().toUpperCase().split(/\s+/);
        const last = names.length > 0 ? names[names.length - 1] : 'ROY';
        const rest = names.slice(0, -1).join('<');
        const rawName = last + '<<' + (rest || 'PIJUSH');
        const line3 = rawName.padEnd(30, '<').slice(0, 30);

        return { line1, line2, line3 };
    },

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
        try {
            if (typeof JsBarcode !== 'undefined') {
                const clean = this.nidNo.replace(/\s+/g, '') || '3290149669';
                JsBarcode('#smart_preview_barcode', clean, {
                    format: 'CODE128',
                    displayValue: false,
                    height: 28,
                    width: 2,
                    margin: 2
                });
            }
        } catch(e) {
            console.log('Barcode error:', e);
        }
    },

    init() {
        this.$nextTick(() => {
            this.renderBarcode();
        });
        this.$watch('nidNo', () => this.renderBarcode());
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
                document_type: 'smart_card',
                service_slug: 'smart_card_maker',
                identifier_no: this.nidNo.replace(/\s+/g, ''),
                person_name: this.nameBn,
                data: {
                    nameBn: this.nameBn,
                    nameEn: this.nameEn,
                    fatherName: this.fatherName,
                    motherName: this.motherName,
                    nid_no: this.nidNo.replace(/\s+/g, ''),
                    dob: this.dob,
                    blood_group: this.bloodGroup,
                    birth_place: this.birthPlace,
                    issue_date: this.issueDate,
                    address: this.address,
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
            alert('সার্ভার যোগাযোগে সমস্যা হয়েছে। আবার চেষ্টা করুন।');
        });
    }
}">

    <link href="https://fonts.maateen.me/solaiman-lipi/font.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>

    <style>
        .smart-card-box-live {
            width: 342px;
            height: 216px;
            border-radius: 12px;
            position: relative;
            box-sizing: border-box;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.18);
            background: #f0fdf4;
            border: 1px solid #cbd5e1;
            user-select: none;
            font-family: 'SolaimanLipi', Arial, sans-serif;
        }

        .guilloche-bg-live {
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(circle at 68% 45%, rgba(248, 113, 113, 0.35) 0%, rgba(248, 113, 113, 0.18) 28%, transparent 55%),
                repeating-linear-gradient(45deg, rgba(167, 243, 208, 0.22) 0px, rgba(167, 243, 208, 0.22) 2px, transparent 2px, transparent 6px),
                repeating-linear-gradient(-45deg, rgba(110, 231, 183, 0.18) 0px, rgba(110, 231, 183, 0.18) 2px, transparent 2px, transparent 6px),
                linear-gradient(135deg, #e6f7ee 0%, #dcfce7 50%, #f0fdf4 100%);
            z-index: 1;
        }

        .guilloche-bg-back-live {
            position: absolute;
            inset: 0;
            background: 
                repeating-linear-gradient(45deg, rgba(167, 243, 208, 0.18) 0px, rgba(167, 243, 208, 0.18) 2px, transparent 2px, transparent 6px),
                repeating-linear-gradient(-45deg, rgba(110, 231, 183, 0.15) 0px, rgba(110, 231, 183, 0.15) 2px, transparent 2px, transparent 6px),
                linear-gradient(135deg, #f0fdf4 0%, #dcfce7 60%, #e6f7ee 100%);
            z-index: 1;
        }

        .card-inner-live {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 8px 10px 6px 10px;
            box-sizing: border-box;
        }

        .mrz-box-live {
            background: #fff;
            border-radius: 5px;
            padding: 3px 6px;
            border: 1px solid #cbd5e1;
            font-family: 'Courier New', Courier, monospace;
            font-size: 10.2px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #000;
            line-height: 1.15;
            text-align: center;
            white-space: nowrap;
        }
    </style>

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <span>স্মার্ট NID কার্ড মেকার (New NID V2)</span>
                <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold uppercase">100% Real Replica</span>
            </h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">ডিজিটাল মাইক্রোচিপ, গিয়োশ ওয়েব প্যাটার্ন, গোস্ট ফটো এবং অফিশিয়াল ৩-লাইন MRZ বারকোড সহ হুবহু নতুন স্মার্ট কার্ড</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs font-bold px-3 py-1.5 rounded-xl bg-purple-50 text-purple-700 border border-purple-200">
                ফি: ৳ {{ number_format($price, 0) }}
            </span>
            <button @click="saveAndPrint()" 
                    :disabled="isProcessing"
                    class="px-5 py-2.5 bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 hover:from-purple-700 text-white font-bold rounded-2xl text-xs transition shadow-md shadow-indigo-500/25 flex items-center gap-2 transform active:scale-95">
                <i class="fa-solid fa-download"></i>
                <span x-text="isProcessing ? 'তৈরি হচ্ছে...' : 'স্মার্ট কার্ড সেভ ও ডাউনলোড'"></span>
            </button>
        </div>
    </div>

    <!-- 2 Column Editor: Left Form, Right Authentic Live Card Preview -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- LEFT: INPUT CONTROLS -->
        <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-md space-y-4 no-print text-xs">
            <h3 class="font-extrabold text-slate-900 text-sm pb-2 border-b border-slate-100 flex items-center gap-2">
                <i class="fa-solid fa-credit-card text-purple-600"></i>
                <span>স্মার্ট কার্ডের তথ্য ইনপুট দিন</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">নাম (বাংলা) <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="nameBn" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Name (English) <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="nameEn" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold uppercase">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">পিতার নাম <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="fatherName" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">মাতার নাম <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="motherName" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">১০ ডিজিট স্মার্ট NID নং <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="nidNo" maxlength="12" placeholder="3290149669" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold text-purple-700">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Date of Birth <span class="text-rose-500">*</span></label>
                    <input type="text" x-model="dob" placeholder="27 Dec 1987" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold text-purple-700">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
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
                    <label class="block font-bold text-slate-700 mb-1">জন্মস্থান</label>
                    <input type="text" x-model="birthPlace" placeholder="NARAYANGANJ" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl uppercase font-bold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">ইস্যু তারিখ</label>
                    <input type="text" x-model="issueDate" placeholder="18 Apr 2017" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">সম্পূর্ণ ঠিকানা (বাংলা)</label>
                <textarea x-model="address" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">ছবি আপলোড</label>
                    <input type="file" @change="handlePhotoUpload($event)" accept="image/*" class="w-full text-[11px] file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-purple-50 file:text-purple-700 file:font-bold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">স্বাক্ষর লিখুন বা ফাইল</label>
                    <div class="flex gap-1.5">
                        <input type="text" x-model="signatureText" placeholder="পীযূষ রায়" class="w-1/2 px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs">
                        <input type="file" @change="handleSignUpload($event)" accept="image/*" class="w-1/2 text-[10px]">
                    </div>
                </div>
            </div>

            <button type="button" @click="saveAndPrint()" 
                    :disabled="isProcessing"
                    class="w-full py-3 bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 hover:from-purple-700 text-white font-bold rounded-2xl text-xs transition shadow-md shadow-indigo-500/25 flex items-center justify-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span x-text="isProcessing ? 'প্রসেসিং হচ্ছে...' : 'স্মার্ট কার্ড সেভ ও প্রিন্ট করুন'"></span>
            </button>
        </div>

        <!-- RIGHT: LIVE AUTHENTIC REPLICA (NEW NID V2) -->
        <div class="lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between bg-slate-100/90 px-4 py-2 rounded-2xl text-xs font-bold text-slate-700 border border-slate-200">
                <span>লাইভ অফিশিয়াল প্রিভিউ (Front & Back Smart Card)</span>
                <span class="text-purple-700"><i class="fa-solid fa-certificate"></i> New NID V2</span>
            </div>

            <div class="bg-slate-200/70 p-6 rounded-3xl border border-slate-300/80 flex flex-col items-center justify-center gap-6 overflow-x-auto">
                
                <!-- FRONT SMART CARD -->
                <div class="smart-card-box-live" style="width: 355px; height: 223px;">
                    <div class="guilloche-bg-live" style="background: radial-gradient(circle at 62% 52%, rgba(244, 63, 94, 0.42) 0%, rgba(251, 113, 133, 0.30) 24%, rgba(253, 164, 175, 0.12) 42%, transparent 58%), radial-gradient(circle at 12% 16%, rgba(34, 197, 94, 0.28) 0%, transparent 40%), repeating-radial-gradient(circle at 62% 52%, transparent 0, transparent 4px, rgba(16, 185, 129, 0.18) 4.5px, transparent 5.5px), repeating-linear-gradient(52deg, rgba(52, 211, 153, 0.32) 0px, rgba(52, 211, 153, 0.32) 1.5px, transparent 1.5px, transparent 6.5px), repeating-linear-gradient(-52deg, rgba(16, 185, 129, 0.28) 0px, rgba(16, 185, 129, 0.28) 1.5px, transparent 1.5px, transparent 6.5px), linear-gradient(135deg, #dcfce7 0%, #bbf7d0 25%, #d1fae5 60%, #e0f2fe 100%);"></div>
                    
                    <div style="position: relative; z-index: 5; width: 100%; height: 100%; display: flex; flex-direction: column; justify-content: space-between; padding: 5px 8px 6px 8px; box-sizing: border-box;">
                        
                        <!-- Authentic Official Header Banner -->
                        <div style="display: flex; align-items: center; justify-content: space-between; height: 48px;">
                            <img src="{{ asset('assets/media/smart/header_official_final.png') }}" style="height: 46px; width: auto; object-fit: contain;" alt="Official Header">
                            
                            <!-- Ghost Photo & DOB in Header Right -->
                            <div style="display: flex; flex-direction: column; align-items: center; width: 32px; flex-shrink: 0; margin-right: 2px; margin-top: 2px;">
                                <img :src="photoUrl" style="width: 27px; height: 33px; object-fit: cover; filter: grayscale(100%) contrast(140%) brightness(95%); opacity: 0.78; mix-blend-mode: multiply; border-radius: 2px;" alt="Ghost Photo">
                                <span style="font-size: 6.8px; font-family: Arial, sans-serif; font-weight: bold; color: #1e293b; white-space: nowrap; letter-spacing: -0.2px; margin-top: 1px; line-height: 1;" x-text="dob"></span>
                            </div>
                        </div>

                        <!-- Main Body: Photo/Sign, Data Fields, and Real Gold Chip -->
                        <div style="display: flex; align-items: stretch; flex: 1; position: relative; margin-top: 1px;">
                            
                            <!-- Left Photo & Signature -->
                            <div style="width: 82px; display: flex; flex-direction: column; align-items: center; flex-shrink: 0;">
                                <img :src="photoUrl" style="width: 78px; height: 94px; object-fit: cover; border-radius: 4px; border: 1px solid #475569; box-shadow: 0 1px 3px rgba(0,0,0,0.25); background: #cbd5e1;" alt="Photo">
                                <div style="width: 78px; height: 28px; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-top: 2px;">
                                    <template x-if="signatureUrl">
                                        <img :src="signatureUrl" style="max-height: 100%; max-width: 100%; object-fit: contain;" alt="Signature">
                                    </template>
                                    <template x-if="!signatureUrl">
                                        <span style="font-family: 'SolaimanLipi', sans-serif; font-size: 13.5px; font-weight: bold; color: #0f172a; transform: rotate(-3deg);" x-text="nameBn"></span>
                                    </template>
                                </div>
                            </div>

                            <!-- Center Text Details -->
                            <div style="flex: 1; padding-left: 10px; display: flex; flex-direction: column; justify-content: flex-start; gap: 2.5px; position: relative; z-index: 6;">
                                <div style="line-height: 1.15; display: flex; flex-direction: column;">
                                    <span style="font-size: 8.5px; color: #334155; font-weight: 600; line-height: 1; margin-bottom: 0.5px;">নাম</span>
                                    <span style="font-size: 12.8px; font-weight: 700; color: #000; letter-spacing: -0.15px; line-height: 1.15;" x-text="nameBn"></span>
                                </div>
                                <div style="line-height: 1.15; display: flex; flex-direction: column;">
                                    <span style="font-size: 8.5px; color: #334155; font-weight: 600; line-height: 1; margin-bottom: 0.5px;">Name</span>
                                    <span style="font-size: 11px; font-family: Arial, Helvetica, sans-serif; font-weight: 800; color: #000; letter-spacing: 0.1px; line-height: 1.15;" x-text="nameEn"></span>
                                </div>
                                <div style="line-height: 1.15; display: flex; flex-direction: column;">
                                    <span style="font-size: 8.5px; color: #334155; font-weight: 600; line-height: 1; margin-bottom: 0.5px;">পিতা</span>
                                    <span style="font-size: 12.2px; font-weight: 700; color: #000; line-height: 1.15;" x-text="fatherName"></span>
                                </div>
                                <div style="line-height: 1.15; display: flex; flex-direction: column;">
                                    <span style="font-size: 8.5px; color: #334155; font-weight: 600; line-height: 1; margin-bottom: 0.5px;">মাতা</span>
                                    <span style="font-size: 12.2px; font-weight: 700; color: #000; line-height: 1.15;" x-text="motherName"></span>
                                </div>
                            </div>

                            <!-- Real Gold Chip -->
                            <div style="width: 48px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; position: absolute; right: 4px; top: 48px; z-index: 7;">
                                <img src="{{ asset('assets/media/smart/chip_official_final.png') }}" style="width: 46px; height: 38px; object-fit: contain; border-radius: 4px; box-shadow: 0 1px 4px rgba(0,0,0,0.4);" alt="Smart Chip">
                            </div>

                        </div>

                        <!-- Footer Strip: Date of Birth and NID No -->
                        <div style="display: flex; align-items: baseline; justify-content: space-between; padding: 3px 2px 1px 86px; position: relative; z-index: 6;">
                            <div style="font-size: 9.5px; color: #1e293b; font-family: Arial, sans-serif; line-height: 1;">
                                <span>Date of Birth</span>
                                <strong style="font-size: 11.5px; font-weight: 800; color: #000; margin-left: 3px;" x-text="dob"></strong>
                            </div>
                            <div style="font-size: 9.5px; color: #1e293b; font-family: Arial, sans-serif; line-height: 1; text-align: right;">
                                <span>NID No.</span>
                                <strong style="font-size: 15px; font-weight: 900; color: #000; letter-spacing: 0.7px; margin-left: 3px; font-family: Arial, sans-serif;" x-text="formattedNid"></strong>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- BACK SMART CARD -->
                <div class="smart-card-box-live" style="width: 355px; height: 223px;">
                    <div class="guilloche-bg-back-live" style="background: radial-gradient(circle at 68% 48%, rgba(244, 63, 94, 0.22) 0%, transparent 38%), repeating-radial-gradient(circle at 50% 50%, transparent 0, transparent 4px, rgba(16, 185, 129, 0.14) 4.5px, transparent 5.5px), repeating-linear-gradient(45deg, rgba(52, 211, 153, 0.24) 0px, rgba(52, 211, 153, 0.24) 1.5px, transparent 1.5px, transparent 6px), repeating-linear-gradient(-45deg, rgba(16, 185, 129, 0.20) 0px, rgba(16, 185, 129, 0.20) 1.5px, transparent 1.5px, transparent 6px), linear-gradient(135deg, #dcfce7 0%, #d1fae5 50%, #e6fffa 100%);"></div>
                    
                    <div style="position: relative; z-index: 5; width: 100%; height: 100%; display: flex; flex-direction: column; justify-content: space-between; padding: 6px 8px 6px 8px; box-sizing: border-box;">
                        
                        <!-- Official 2D Dense Barcode Strip at Top -->
                        <div style="width: 100%; height: 38px; background: #fff; border-radius: 3px; border: 1px solid #64748b; overflow: hidden; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 2px rgba(0,0,0,0.12);">
                            <img src="{{ asset('assets/media/smart/barcode_official_final.png') }}" style="width: 100%; height: 100%; object-fit: fill;" alt="NID Barcode">
                        </div>

                        <!-- Middle Details: Address, Meta Row, Purple Shapla & Ghost Photo -->
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex: 1; padding: 4px 0 2px 0; gap: 6px; position: relative;">
                            
                            <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                                <div style="font-size: 9.2px; line-height: 1.25; color: #000; font-weight: 500;">
                                    <strong style="font-weight: 800;">ঠিকানা:</strong> <span x-text="address"></span>
                                </div>
                                <div style="display: flex; align-items: center; gap: 8px; font-size: 8.5px; font-family: Arial, sans-serif; color: #1e293b; margin-top: 4px;">
                                    <div>Blood Group: <strong style="font-weight: 800; color: #000;" x-text="bloodGroup"></strong></div>
                                    <div>Place of Birth: <strong style="font-weight: 800; color: #000;" x-text="birthPlace"></strong></div>
                                    <div>Issue Date: <strong style="font-weight: 800; color: #000;" x-text="issueDate"></strong></div>
                                </div>
                            </div>

                            <!-- Purple Shapla Emblem & Ghost Photo -->
                            <div style="display: flex; align-items: center; gap: 5px; flex-shrink: 0; padding-right: 2px;">
                                <img src="{{ asset('assets/media/smart/shapla_official_final.png') }}" style="width: 44px; height: 35px; object-fit: contain;" alt="Shapla Emblem">
                                <img :src="photoUrl" style="width: 25px; height: 31px; object-fit: cover; filter: grayscale(100%) contrast(140%) brightness(95%); opacity: 0.78; mix-blend-mode: multiply; border-radius: 2px;" alt="Ghost Photo">
                            </div>

                        </div>

                        <!-- 3-Line ICAO TD1 Machine Readable Zone -->
                        <div style="background: #ffffff; border-radius: 4px; border: 1px solid #64748b; padding: 3px 6px 4px 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.12);">
                            <div style="font-family: 'OCR A Extended', 'Courier New', Courier, monospace; font-size: 10.5px; font-weight: bold; letter-spacing: 1.8px; color: #000; line-height: 1.2; white-space: nowrap; text-align: center;" x-text="mrzLines.line1"></div>
                            <div style="font-family: 'OCR A Extended', 'Courier New', Courier, monospace; font-size: 10.5px; font-weight: bold; letter-spacing: 1.8px; color: #000; line-height: 1.2; white-space: nowrap; text-align: center;" x-text="mrzLines.line2"></div>
                            <div style="font-family: 'OCR A Extended', 'Courier New', Courier, monospace; font-size: 10.5px; font-weight: bold; letter-spacing: 1.8px; color: #000; line-height: 1.2; white-space: nowrap; text-align: center;" x-text="mrzLines.line3"></div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Historical Cards -->
            @if(isset($history) && count($history) > 0)
                <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-2">
                    <h4 class="text-xs font-bold text-slate-800">পূর্বের সেভকৃত স্মার্ট NID কার্ডসমূহ</h4>
                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach($history as $h)
                            <div class="py-2 flex items-center justify-between">
                                <div>
                                    <span class="font-bold font-mono text-slate-800">{{ $h->identifier_no }}</span>
                                    <span class="text-slate-500 ml-2">({{ $h->person_name }})</span>
                                </div>
                                <a href="{{ route('maker.smart_card.print', $h->id) }}" target="_blank" class="px-3 py-1 bg-purple-50 text-purple-700 rounded-lg font-bold text-[11px] hover:bg-purple-100">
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
