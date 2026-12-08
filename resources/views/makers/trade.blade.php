@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    corpType: 'dncc', // 'dncc' or 'dscc'
    corpTitle: 'ঢাকা উত্তর সিটি কর্পোরেশন',
    corpWebsite: 'www.dncc.gov.bd',
    licenseNo: 'TRD/DNCC/341553/2022',
    issueDate: '20/09/2022',
    issueTime: '10:19:27',
    logoUrl: '{{ asset('assets/media/trade/dncc_logo.png') }}',
    sealUrl: '{{ asset('assets/media/trade/seal_dncc.png') }}',
    signSupUrl: '{{ asset('assets/media/trade/sign_sup_dncc.png') }}',
    signOffUrl: '{{ asset('assets/media/trade/sign_off_dncc.png') }}',
    wmUrl: '{{ asset('assets/media/trade/wm_dncc.png') }}',
    photoUrl: '{{ asset('assets/media/trade/sample_photo_dncc.jpg') }}',

    businessName: 'অহিকন টেকনোলজী এন্ড কম্পিউটার জোন',
    ownerName: 'সাহিদুর রহমান',
    fatherHusbandName: 'খোরশেদ আলম',
    motherName: 'রোকেয়া',
    businessNature: 'তথ্য প্রযুক্তি',
    businessType: 'কম্পিউটার প্রশিক্ষণ',
    businessAddress: 'সুভাস্তু নজর ভ্যালি, ৪র্থ তলা, শাহাজাদপুর, ঢাকা-১২১২',
    zone: '৪',
    ward: 'সুভাস্তু নজর ভ্যালি',
    area: 'শাহাজাদপুর/বাড্ডা',
    nid: '৫১১৫৮৫১৫৪৭০০২',
    bin: '',
    email: 'bcs.sani@gmail.com',
    phone: '০১৮১২৪০১৩০৬',
    fiscalYear: '২০২২-২০২৩ (নবায়নকৃত)',
    startDate: '০১/১০/২০০৯',

    // Present Address
    preHolding: '৩০৯/৪/২',
    preRoad: 'মেইন রোড',
    preVillage: 'শাহাজাদপুর',
    prePostcode: '১২১২',
    preThana: 'বাড্ডা',
    preDistrict: 'ঢাকা',
    preDivision: 'ঢাকা',

    // Permanent Address
    perHolding: 'হাজী বাদশা মিয়া বাড়ী',
    perRoad: 'শহীদ মোস্তফা মিয়া',
    perVillage: 'উত্তর কেরোয়া',
    perPostcode: '৩৭১০',
    perThana: 'রায়পুর',
    perDistrict: 'লক্ষ্মীপুর',
    perDivision: 'চট্টগ্রাম',

    // Fees
    feeLicense: '১০০০',
    feeSurcharge: '১২০০',
    feeTax: '৩০০০',
    feeArrears: '১৪৮০',
    feeAmendment: '০.০০',
    feeSignboard: '৪৪০',
    feeVat: '৬২৮',
    feeForm: '১০০',
    feeTotal: '১০৮৮৪.০০',
    validityDate: '৩০ শে জুন, ২০২৩ পর্যন্ত',

    servicePrice: {{ $price ?? 25 }},
    isProcessing: false,

    switchCorp(type) {
        this.corpType = type;
        if(type === 'dncc') {
            this.corpTitle = 'ঢাকা উত্তর সিটি কর্পোরেশন';
            this.corpWebsite = 'www.dncc.gov.bd';
            this.licenseNo = 'TRD/DNCC/341553/2022';
            this.logoUrl = '{{ asset('assets/media/trade/dncc_logo.png') }}';
            this.sealUrl = '{{ asset('assets/media/trade/seal_dncc.png') }}';
            this.signSupUrl = '{{ asset('assets/media/trade/sign_sup_dncc.png') }}';
            this.signOffUrl = '{{ asset('assets/media/trade/sign_off_dncc.png') }}';
            this.wmUrl = '{{ asset('assets/media/trade/wm_dncc.png') }}';
            this.photoUrl = '{{ asset('assets/media/trade/sample_photo_dncc.jpg') }}';
            this.zone = '৪';
            this.ward = 'সুভাস্তু নজর ভ্যালি';
            this.area = 'শাহাজাদপুর/বাড্ডা';
            this.businessName = 'অহিকন টেকনোলজী এন্ড কম্পিউটার জোন';
            this.ownerName = 'সাহিদুর রহমান';
            this.fatherHusbandName = 'খোরশেদ আলম';
            this.motherName = 'রোকেয়া';
            this.businessNature = 'তথ্য প্রযুক্তি';
            this.businessType = 'কম্পিউটার প্রশিক্ষণ';
            this.businessAddress = 'সুভাস্তু নজর ভ্যালি, ৪র্থ তলা, শাহাজাদপুর, ঢাকা-১২১২';
            this.feeLicense = '১০০০';
            this.feeSurcharge = '১২০০';
            this.feeTax = '৩০০০';
            this.feeArrears = '১৪৮০';
            this.feeSignboard = '৪৪০';
            this.feeVat = '৬২৮';
            this.feeForm = '১০০';
            this.feeTotal = '১০৮৮৪.০০';
            this.validityDate = '৩০ শে জুন, ২০২৩ পর্যন্ত';
        } else {
            this.corpTitle = 'ঢাকা দক্ষিণ সিটি কর্পোরেশন';
            this.corpWebsite = 'www.dscc.gov.bd';
            this.licenseNo = 'TRD/DSCC/004873/2021';
            this.logoUrl = '{{ asset('assets/media/trade/dscc_logo.png') }}';
            this.sealUrl = '{{ asset('assets/media/trade/seal_dscc.png') }}';
            this.signSupUrl = '{{ asset('assets/media/trade/sign_sup_dscc.png') }}';
            this.signOffUrl = '{{ asset('assets/media/trade/sign_off_dscc.png') }}';
            this.wmUrl = '{{ asset('assets/media/trade/wm_dscc.png') }}';
            this.photoUrl = '{{ asset('assets/media/trade/sample_photo_dscc.jpg') }}';
            this.zone = '১';
            this.ward = '১৫';
            this.area = 'ধানমন্ডি';
            this.businessName = 'ক্যাপিটাল কর্পোরেশন';
            this.ownerName = 'অাহিদ আশরাফ সামি';
            this.fatherHusbandName = 'মোঃ আশরাফুজ্জামান';
            this.motherName = 'সালেহা আশরাফ';
            this.businessNature = 'অন্যান্য - একক';
            this.businessType = 'আমদানী (অফিস)';
            this.businessAddress = 'বাড়ী নং-৩২, রোড-২, বীর উত্তম এম এ রব সড়ক ধানমন্ডি, ঢাকা-১২০৯';
            this.nid = '৬৪৮৬৪৯২২০৫২';
            this.phone = '০১৮৪২০২৫৫৩৮';
            this.fiscalYear = '২০২১-২০২২ [নতুন]';
            this.startDate = '২৬/০৮/২০২১';
            this.issueDate = '২৬/০৮/২০২১';
            this.issueTime = '১৩:৪৯:৪৫';
            this.preHolding = '৫১';
            this.preRoad = 'সার্কুলার রোড';
            this.preThana = 'ধানমন্ডি';
            this.preDistrict = 'ঢাকা';
            this.perVillage = 'পাংশুরমাদারবাড়ীয়া';
            this.perPostcode = 'মহেশপুর';
            this.perThana = 'ঝিনাইদহ';
            this.perDistrict = 'খুলনা';
            this.feeLicense = '২০০০';
            this.feeSurcharge = '০';
            this.feeTax = '০';
            this.feeArrears = '০';
            this.feeSignboard = '৬৪০';
            this.feeVat = '৩৯৬';
            this.feeForm = '৫০.০০';
            this.feeTotal = '৩০৮৬.০০';
            this.validityDate = '৩০ শে জুন, ২০২২ পর্যন্ত';
        }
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

    calculateTotal() {
        const n = (val) => parseFloat(val) || 0;
        const tot = n(this.feeLicense) + n(this.feeSurcharge) + n(this.feeTax) + n(this.feeArrears) + n(this.feeAmendment) + n(this.feeSignboard) + n(this.feeVat) + n(this.feeForm);
        this.feeTotal = tot.toFixed(2);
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
                document_type: 'trade',
                service_slug: 'trade_license',
                identifier_no: this.licenseNo,
                person_name: this.ownerName,
                data: {
                    corp_type: this.corpType,
                    corp_title: this.corpTitle,
                    corp_website: this.corpWebsite,
                    license_no: this.licenseNo,
                    issue_date: this.issueDate,
                    issue_time: this.issueTime,
                    photo_url: this.photoUrl,
                    business_name: this.businessName,
                    owner_name: this.ownerName,
                    father_husband_name: this.fatherHusbandName,
                    mother_name: this.motherName,
                    business_nature: this.businessNature,
                    business_type: this.businessType,
                    business_address: this.businessAddress,
                    zone: this.zone,
                    ward: this.ward,
                    area: this.area,
                    nid: this.nid,
                    bin: this.bin,
                    email: this.email,
                    phone: this.phone,
                    fiscal_year: this.fiscalYear,
                    start_date: this.startDate,
                    pre_holding: this.preHolding,
                    pre_road: this.preRoad,
                    pre_village: this.preVillage,
                    pre_postcode: this.prePostcode,
                    pre_thana: this.preThana,
                    pre_district: this.preDistrict,
                    pre_division: this.preDivision,
                    per_holding: this.perHolding,
                    per_road: this.perRoad,
                    per_village: this.perVillage,
                    per_postcode: this.perPostcode,
                    per_thana: this.perThana,
                    per_district: this.perDistrict,
                    per_division: this.perDivision,
                    fee_license: this.feeLicense,
                    fee_surcharge: this.feeSurcharge,
                    fee_tax: this.feeTax,
                    fee_arrears: this.feeArrears,
                    fee_amendment: this.feeAmendment,
                    fee_signboard: this.feeSignboard,
                    fee_vat: this.feeVat,
                    fee_form: this.feeForm,
                    fee_total: this.feeTotal,
                    validity_date: this.validityDate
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
            alert('সার্ভার যোগাযোগে সমস্যা হয়েছে!');
        });
    }
}">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard') }}" class="text-xs text-slate-400 hover:text-blue-600 transition">&larr; ড্যাশবোর্ড</a>
            </div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight mt-1 flex items-center gap-2">
                <span>ই-ট্রেড লাইসেন্স ক্লোন মেকার (DNCC & DSCC)</span>
                <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold uppercase">হুবহু আসল ফরম্যাট</span>
            </h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">ঢাকা উত্তর ও দক্ষিণ সিটি কর্পোরেশনের অফিশিয়াল কিউআর ও সিলযুক্ত ই-ট্রেড লাইসেন্স</p>
        </div>
        
        <div class="flex items-center gap-3">
            <span class="text-xs font-bold px-3 py-1.5 rounded-xl bg-amber-50 text-amber-700 border border-amber-200">
                ফি: ৳ {{ number_format($price, 0) }}
            </span>
            <button @click="saveAndPrint()" 
                    :disabled="isProcessing"
                    class="px-5 py-2.5 bg-gradient-to-r from-blue-700 to-indigo-700 hover:from-blue-800 text-white font-bold rounded-2xl text-xs transition shadow-md shadow-blue-600/20 flex items-center gap-2">
                <i class="fa-solid fa-download"></i>
                <span x-text="isProcessing ? 'তৈরি হচ্ছে...' : 'লাইসেন্স সেভ ও প্রিন্ট ভিউ'"></span>
            </button>
        </div>
    </div>

    <!-- Balance Warning -->
    @php
        $currentUser = $user ?? auth()->user();
        $hasBalance = $currentUser ? $currentUser->hasSufficientBalance($price) : true;
        $deficit = $currentUser ? max(0, $price - (float)$currentUser->balance) : 0;
    @endphp

    @if($currentUser && !$hasBalance)
        <div class="p-4 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-900 flex items-center justify-between gap-3 text-xs no-print">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-triangle-exclamation text-rose-600 text-base"></i>
                <span>আপনার ওয়ালেটে পর্যাপ্ত ব্যালেন্স নেই (বর্তমান ব্যালেন্স: ৳{{ number_format($currentUser->balance, 2) }})। লাইসেন্স সেভ ও ডাউনলোডের জন্য আরও ৳{{ number_format($deficit, 2) }} রিচার্জ করুন।</span>
            </div>
            <button @click="openRecharge = true" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs transition">
                রিচার্জ করুন
            </button>
        </div>
    @endif

    <!-- City Corporation Selector Pill Tabs -->
    <div class="bg-white p-2 rounded-2xl border border-slate-200 flex items-center gap-2 max-w-md no-print">
        <button type="button" 
                @click="switchCorp('dncc')"
                :class="corpType === 'dncc' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                class="flex-1 py-2 px-3 rounded-xl font-bold text-xs transition flex items-center justify-center gap-2">
            <img src="{{ asset('assets/media/trade/dncc_logo.png') }}" class="w-5 h-5 rounded-full bg-white p-0.5" alt="DNCC">
            <span>ঢাকা উত্তর (DNCC)</span>
        </button>
        <button type="button" 
                @click="switchCorp('dscc')"
                :class="corpType === 'dscc' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                class="flex-1 py-2 px-3 rounded-xl font-bold text-xs transition flex items-center justify-center gap-2">
            <img src="{{ asset('assets/media/trade/dscc_logo.png') }}" class="w-5 h-5 rounded-full bg-white p-0.5" alt="DSCC">
            <span>ঢাকা দক্ষিণ (DSCC)</span>
        </button>
    </div>

    <!-- Main Workspace (Editor Left + Exact Replica Preview Right) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Form Controls -->
        <div class="xl:col-span-5 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4 text-xs no-print max-h-[850px] overflow-y-auto">
            
            <div class="border-b pb-3 flex items-center justify-between">
                <span class="font-bold text-slate-800 text-sm">লাইসেন্স ডাটা এন্ট্রি</span>
                <span class="text-[11px] text-blue-600 font-semibold" x-text="corpTitle"></span>
            </div>

            <!-- Header Info -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">লাইসেন্স নং</label>
                    <input type="text" x-model="licenseNo" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold text-blue-900">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">অর্থ বছর</label>
                    <input type="text" x-model="fiscalYear" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">ইস্যুর তারিখ</label>
                    <input type="text" x-model="issueDate" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">ইস্যুর সময়</label>
                    <input type="text" x-model="issueTime" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <!-- Owner Photo Upload -->
            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200">
                <label class="block font-bold text-slate-700 mb-1">মালিকের ছবি পরিবর্তন (Passport Photo)</label>
                <input type="file" @change="handlePhotoUpload" accept="image/*" class="w-full text-xs file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-blue-100 file:text-blue-700 font-medium">
            </div>

            <!-- Business & Owner Details -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">১। ব্যবসা প্রতিষ্ঠানের নাম</label>
                <input type="text" x-model="businessName" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">২। প্রতিষ্ঠানের মালিকের নাম</label>
                    <input type="text" x-model="ownerName" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">৩। পিতা / স্বামীর নাম</label>
                    <input type="text" x-model="fatherHusbandName" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">৪। মাতার নাম</label>
                    <input type="text" x-model="motherName" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">৫। ব্যবসার প্রকৃতি</label>
                    <input type="text" x-model="businessNature" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">৬। ব্যবসার ধরণ</label>
                    <input type="text" x-model="businessType" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">ব্যবসা শুরুর তারিখ</label>
                    <input type="text" x-model="startDate" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">৭। প্রতিষ্ঠানের ঠিকানা</label>
                <input type="text" x-model="businessAddress" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
            </div>

            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">৮। অঞ্চল / বাজার</label>
                    <input type="text" x-model="zone" class="w-full px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">ওয়ার্ড / মার্কেট</label>
                    <input type="text" x-model="ward" class="w-full px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">এলাকা</label>
                    <input type="text" x-model="area" class="w-full px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">৯। এনআইডি/জন্মনিবন্ধন নং</label>
                    <input type="text" x-model="nid" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">টিআইএন/বিআইএন নং</label>
                    <input type="text" x-model="bin" placeholder="ঐচ্ছিক" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">মোবাইল ফোন</label>
                    <input type="text" x-model="phone" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">ই-মেইল</label>
                    <input type="text" x-model="email" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <!-- Present Address Section -->
            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                <span class="font-bold text-slate-800 block">১১। মালিকের বর্তমান ঠিকানা</span>
                <div class="grid grid-cols-3 gap-2">
                    <input type="text" x-model="preHolding" placeholder="হোল্ডিং নং" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                    <input type="text" x-model="preRoad" placeholder="রোড নং" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                    <input type="text" x-model="preVillage" placeholder="গ্রাম / মহল্লা" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                </div>
                <div class="grid grid-cols-4 gap-2">
                    <input type="text" x-model="prePostcode" placeholder="পোস্টকোড" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                    <input type="text" x-model="preThana" placeholder="থানা" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                    <input type="text" x-model="preDistrict" placeholder="জেলা" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                    <input type="text" x-model="preDivision" placeholder="বিভাগ" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                </div>
            </div>

            <!-- Permanent Address Section -->
            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                <span class="font-bold text-slate-800 block">মালিকের স্থায়ী ঠিকানা</span>
                <div class="grid grid-cols-3 gap-2">
                    <input type="text" x-model="perHolding" placeholder="হোল্ডিং নং" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                    <input type="text" x-model="perRoad" placeholder="রোড নং" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                    <input type="text" x-model="perVillage" placeholder="গ্রাম / মহল্লা" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                </div>
                <div class="grid grid-cols-4 gap-2">
                    <input type="text" x-model="perPostcode" placeholder="পোস্টকোড" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                    <input type="text" x-model="perThana" placeholder="থানা" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                    <input type="text" x-model="perDistrict" placeholder="জেলা" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                    <input type="text" x-model="perDivision" placeholder="বিভাগ" class="px-2 py-1 bg-white border rounded-lg text-[11px]">
                </div>
            </div>

            <!-- Fees Section -->
            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                <span class="font-bold text-slate-800 block">১২। ট্রেড লাইসেন্স ফি (বার্ষিক)</span>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-[10px] text-slate-500">লাইসেন্স ফি</label>
                        <input type="text" x-model="feeLicense" @input="calculateTotal()" class="w-full px-2 py-1 bg-white border rounded-lg text-[11px]">
                    </div>
                    <div>
                        <label class="text-[10px] text-slate-500">সারচার্জ</label>
                        <input type="text" x-model="feeSurcharge" @input="calculateTotal()" class="w-full px-2 py-1 bg-white border rounded-lg text-[11px]">
                    </div>
                    <div>
                        <label class="text-[10px] text-slate-500">আয়কর/উৎসকর</label>
                        <input type="text" x-model="feeTax" @input="calculateTotal()" class="w-full px-2 py-1 bg-white border rounded-lg text-[11px]">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-[10px] text-slate-500">সাইনবোর্ড কর</label>
                        <input type="text" x-model="feeSignboard" @input="calculateTotal()" class="w-full px-2 py-1 bg-white border rounded-lg text-[11px]">
                    </div>
                    <div>
                        <label class="text-[10px] text-slate-500">ভ্যাট</label>
                        <input type="text" x-model="feeVat" @input="calculateTotal()" class="w-full px-2 py-1 bg-white border rounded-lg text-[11px]">
                    </div>
                    <div>
                        <label class="text-[10px] text-slate-500">ফর্ম ফি</label>
                        <input type="text" x-model="feeForm" @input="calculateTotal()" class="w-full px-2 py-1 bg-white border rounded-lg text-[11px]">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-1 border-t">
                    <div>
                        <label class="text-[10px] text-slate-500">বকেয়া</label>
                        <input type="text" x-model="feeArrears" @input="calculateTotal()" class="w-full px-2 py-1 bg-white border rounded-lg text-[11px]">
                    </div>
                    <div>
                        <label class="text-[10px] text-slate-500 font-bold">সর্বমোট (৳)</label>
                        <input type="text" x-model="feeTotal" class="w-full px-2 py-1 bg-emerald-50 border border-emerald-300 rounded-lg text-[11px] font-bold text-emerald-900 font-mono">
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">মেয়াদ শেষ তারিখ টেক্সট</label>
                <input type="text" x-model="validityDate" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl">
            </div>

        </div>

        <!-- Right: Live Realistic Certificate Replica -->
        <div class="xl:col-span-7 flex flex-col items-center">
            
            <div class="w-full bg-white p-5 sm:p-7 text-black shadow-2xl relative select-none" 
                 style="font-family: 'SolaimanLipi', 'Hind Siliguri', Arial, sans-serif; max-width: 710px; min-height: 980px;">
                
                <!-- 1. Top Corporation Header (Completely Borderless) -->
                <div>
                    <h2 class="text-2xl font-black text-center tracking-wide text-black" x-text="corpTitle"></h2>
                    <p class="text-xs font-semibold text-center text-slate-800" x-text="corpWebsite"></p>
                </div>

                <!-- 3-Column Header (QR Left, Logo/Title Center, Photo Right) -->
                <div class="mt-2 grid grid-cols-12 items-end gap-2">
                    
                    <!-- Left: QR Code & Issue Details -->
                    <div class="col-span-4 space-y-1">
                        <div class="w-19 h-19 bg-white border border-slate-300 p-1 flex items-center justify-center shadow-2xs" style="width: 76px; height: 76px;">
                            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=' + encodeURIComponent(corpWebsite + '/verify?lic=' + licenseNo)" 
                                 class="w-full h-full object-contain" alt="QR">
                        </div>
                        <div class="text-[11px] leading-tight">
                            <span class="underline font-bold block mb-0.5">লাইসেন্স ইস্যুর বিবরণ</span>
                            <div class="flex gap-1 text-[10px]">
                                <span class="text-slate-600">ইস্যুর তারিখ</span>
                                <span>: <strong x-text="issueDate"></strong></span>
                            </div>
                            <div class="flex gap-1 text-[10px]">
                                <span class="text-slate-600">ইস্যুর সময়</span>
                                <span>: <strong x-text="issueTime"></strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Center: Corporation Logo & Trade License Text -->
                    <div class="col-span-5 text-center">
                        <img :src="logoUrl" class="w-16 h-16 mx-auto object-contain" alt="Logo">
                        <h3 class="text-lg font-black mt-1 text-black tracking-tight">ই-ট্রেড লাইসেন্স</h3>
                        <p class="text-xs font-bold mt-1 text-black">
                            লাইসেন্স নং : <span class="font-mono text-[11px]" x-text="licenseNo"></span>
                        </p>
                    </div>

                    <!-- Right: Owner Photo -->
                    <div class="col-span-3 flex justify-end">
                        <div class="w-24 h-28 border border-slate-400 p-0.5 bg-white shadow-xs" style="width: 100px; height: 120px;">
                            <img :src="photoUrl" class="w-full h-full object-cover" alt="Owner Photo">
                        </div>
                    </div>

                </div>

                <!-- 2. Statutory Law Notice Box (Single Border) -->
                <div class="mt-3 border border-black p-1 text-[9.5px] leading-snug text-justify font-medium">
                    স্থানীয় সরকার (সিটি কর্পোরেশন) আইন, ২০০৯ (২০০৯ সনের ৬০ নং আইন) এর ধারা-৮৪-তে প্রদত্ত ক্ষমতাবলে সরকার প্রণীত আদর্শ কর তফসিল ২০১৬ এর ১০ অনুচ্ছেদ অনুযায়ী ব্যবসা,বৃত্তি,পেশা বা শিল্প প্রতিষ্ঠানের উপর আরোপিত কর আদায়ের লক্ষ্যে নিম্নে বর্ণিত ব্যক্তি/প্রতিষ্ঠানের অনুকূলে অত্র ট্রেড লাইসেন্সটি ইস্যু করা হলো।
                </div>

                <!-- 3. Main Data Table Box (Contains rows 1-12, validity & signatures) -->
                <div class="mt-1 border border-black text-[10.5px] leading-snug relative">
                    
                    <!-- Table Watermark -->
                    <img :src="wmUrl" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-6 w-68 h-68 object-contain pointer-events-none" alt="Watermark">

                    <div class="relative z-10">
                        <!-- Rows 1 to 8 -->
                        <div class="p-2 space-y-0.5">
                            <div class="flex">
                                <span class="w-52 font-medium">১। ব্যবসা প্রতিষ্ঠানের নাম</span>
                                <span class="w-3 text-center">:</span>
                                <span class="flex-1 font-bold text-black" x-text="businessName"></span>
                            </div>
                            <div class="flex">
                                <span class="w-52 font-medium">২। প্রতিষ্ঠানের মালিকের নাম</span>
                                <span class="w-3 text-center">:</span>
                                <span class="flex-1 font-bold text-black" x-text="ownerName"></span>
                            </div>
                            <div class="flex">
                                <span class="w-52 font-medium">৩। পিতা / স্বামীর নাম</span>
                                <span class="w-3 text-center">:</span>
                                <span class="flex-1" x-text="fatherHusbandName"></span>
                            </div>
                            <div class="flex">
                                <span class="w-52 font-medium">৪। মাতার নাম</span>
                                <span class="w-3 text-center">:</span>
                                <span class="flex-1" x-text="motherName"></span>
                            </div>
                            <div class="flex">
                                <span class="w-52 font-medium">৫। ব্যবসার প্রকৃতি</span>
                                <span class="w-3 text-center">:</span>
                                <span class="flex-1" x-text="businessNature"></span>
                            </div>
                            <div class="flex">
                                <span class="w-52 font-medium">৬। ব্যবসার ধরণ</span>
                                <span class="w-3 text-center">:</span>
                                <span class="flex-1" x-text="businessType"></span>
                            </div>
                            <div class="flex">
                                <span class="w-52 font-medium">৭। প্রতিষ্ঠানের ঠিকানা</span>
                                <span class="w-3 text-center">:</span>
                                <span class="flex-1" x-text="businessAddress"></span>
                            </div>
                            <div class="grid grid-cols-12">
                                <div class="col-span-7 flex">
                                    <span class="w-52 font-medium">৮। অঞ্চল / বাজার শাখা</span>
                                    <span class="w-3 text-center">:</span>
                                    <span class="flex-1 font-bold" x-text="zone"></span>
                                </div>
                                <div class="col-span-5 flex">
                                    <span class="w-26 font-medium">ওয়ার্ড / মার্কেট</span>
                                    <span class="w-3 text-center">:</span>
                                    <span class="flex-1" x-text="ward"></span>
                                </div>
                            </div>
                            <div class="flex">
                                <span class="w-52 font-medium pl-4">এলাকা</span>
                                <span class="w-3 text-center">:</span>
                                <span class="flex-1" x-text="area"></span>
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="border-t border-black"></div>

                        <!-- Rows 9 to 11 with Addresses -->
                        <div class="p-2 space-y-0.5">
                            <div class="grid grid-cols-12">
                                <div class="col-span-7 flex">
                                    <span class="w-52 font-medium">৯। এনআইডি/পাসপোর্ট/জন্ম নিবং নং</span>
                                    <span class="w-3 text-center">:</span>
                                    <span class="flex-1 font-mono font-bold" x-text="nid"></span>
                                </div>
                                <div class="col-span-5 flex">
                                    <span class="w-26 font-medium">বিআইএন নং</span>
                                    <span class="w-3 text-center">:</span>
                                    <span class="flex-1 font-mono" x-text="bin || ''"></span>
                                </div>
                            </div>
                            <div class="grid grid-cols-12">
                                <div class="col-span-7 flex">
                                    <span class="w-52 font-medium pl-4">ফোন</span>
                                    <span class="w-3 text-center">:</span>
                                    <span class="flex-1 font-mono" x-text="phone"></span>
                                </div>
                                <div class="col-span-5 flex">
                                    <span class="w-26 font-medium">ই-মেইল</span>
                                    <span class="w-3 text-center">:</span>
                                    <span class="flex-1 font-mono text-[9.5px]" x-text="email"></span>
                                </div>
                            </div>
                            <div class="grid grid-cols-12">
                                <div class="col-span-7 flex">
                                    <span class="w-52 font-medium">১০। অর্থ বছর</span>
                                    <span class="w-3 text-center">:</span>
                                    <span class="flex-1 font-bold" x-text="fiscalYear"></span>
                                </div>
                                <div class="col-span-5 flex">
                                    <span class="w-26 font-medium">ব্যবসা শুরুর তারিখ</span>
                                    <span class="w-3 text-center">:</span>
                                    <span class="flex-1 font-mono" x-text="startDate"></span>
                                </div>
                            </div>

                            <!-- Addresses 2 Columns -->
                            <div class="pt-1 grid grid-cols-2 gap-4">
                                <!-- Present Address -->
                                <div>
                                    <div class="font-bold underline mb-0.5">১১। মালিকের বর্তমান ঠিকানা</div>
                                    <div class="space-y-0.5 pl-2">
                                        <div class="flex"><span class="w-20">হোল্ডিং নং</span><span>: <span x-text="preHolding"></span></span></div>
                                        <div class="flex"><span class="w-20">রোড নং</span><span>: <span x-text="preRoad"></span></span></div>
                                        <div class="flex"><span class="w-20">গ্রাম / মহল্লা</span><span>: <span x-text="preVillage"></span></span></div>
                                        <div class="flex"><span class="w-20">পোস্টকোড</span><span>: <span class="font-mono" x-text="prePostcode"></span></span></div>
                                        <div class="flex"><span class="w-20">থানা</span><span>: <span x-text="preThana"></span></span></div>
                                        <div class="flex"><span class="w-20">জেলা</span><span>: <span x-text="preDistrict"></span></span></div>
                                        <div class="flex"><span class="w-20">বিভাগ</span><span>: <span x-text="preDivision"></span></span></div>
                                    </div>
                                </div>

                                <!-- Permanent Address -->
                                <div>
                                    <div class="font-bold underline mb-0.5">মালিকের স্থায়ী ঠিকানা</div>
                                    <div class="space-y-0.5 pl-2">
                                        <div class="flex"><span class="w-20">হোল্ডিং নং</span><span>: <span x-text="perHolding"></span></span></div>
                                        <div class="flex"><span class="w-20">রোড নং</span><span>: <span x-text="perRoad"></span></span></div>
                                        <div class="flex"><span class="w-20">গ্রাম / মহল্লা</span><span>: <span x-text="perVillage"></span></span></div>
                                        <div class="flex"><span class="w-20">পোস্টকোড</span><span>: <span class="font-mono" x-text="perPostcode"></span></span></div>
                                        <div class="flex"><span class="w-20">থানা</span><span>: <span x-text="perThana"></span></span></div>
                                        <div class="flex"><span class="w-20">জেলা</span><span>: <span x-text="perDistrict"></span></span></div>
                                        <div class="flex"><span class="w-20">বিভাগ</span><span>: <span x-text="perDivision"></span></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="border-t border-black"></div>

                        <!-- Row 12: Fees Grid -->
                        <div class="p-2">
                            <div class="font-bold mb-1">১২। ট্রেড লাইসেন্স/নবায়ন ফি (বার্ষিক)</div>
                            <div class="grid grid-cols-2 gap-4 pl-2">
                                <div class="space-y-0.5">
                                    <div class="flex justify-between pr-4"><span>লাইসেন্স/নবায়ন ফি</span><span>: <strong class="font-mono" x-text="feeLicense"></strong></span></div>
                                    <div class="flex justify-between pr-4"><span>সারচার্জ</span><span>: <strong class="font-mono" x-text="feeSurcharge"></strong></span></div>
                                    <div class="flex justify-between pr-4"><span>আয়কর / উৎসকর</span><span>: <strong class="font-mono" x-text="feeTax"></strong></span></div>
                                    <div class="flex justify-between pr-4"><span>বকেয়া (২০২১-২০২২)</span><span>: <strong class="font-mono" x-text="feeArrears"></strong></span></div>
                                    <div class="flex justify-between pr-4"><span>সংশোধনী ফি</span><span>: <strong class="font-mono" x-text="feeAmendment"></strong></span></div>
                                </div>
                                <div class="space-y-0.5">
                                    <div class="flex justify-between"><span>সাইনবোর্ড কর</span><span>: <strong class="font-mono" x-text="feeSignboard"></strong></span></div>
                                    <div class="flex justify-between"><span>ভ্যাট</span><span>: <strong class="font-mono" x-text="feeVat"></strong></span></div>
                                    <div class="flex justify-between"><span>ফর্ম ফি</span><span>: <strong class="font-mono" x-text="feeForm"></strong></span></div>
                                    <div class="flex justify-between pt-1 border-t border-slate-300 font-bold">
                                        <span>সর্বমোট</span>
                                        <span>: <strong class="font-mono text-sm text-black" x-text="feeTotal"></strong></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Validity Sentence Inside Table -->
                        <div class="border-t border-black text-center py-1.5 font-bold text-xs" x-text="'অত্র ট্রেড লাইসেন্স এর মেয়াদ ' + validityDate">
                        </div>

                        <!-- 4. Bottom Signatures & Seal Section (Inside Table Box at Bottom) -->
                        <div class="border-t border-black px-6 py-2 flex items-center justify-between text-center text-xs" style="min-height: 96px;">
                            
                            <!-- Left: Supervisor -->
                            <div class="w-44">
                                <div class="h-11 flex items-end justify-center mb-1">
                                    <img :src="signSupUrl" class="max-h-10 max-w-[140px] object-contain" alt="Supervisor Sign">
                                </div>
                                <div class="border-t border-black w-36 mx-auto mb-0.5"></div>
                                <div class="font-bold text-[10.5px]">
                                    লাইসেন্স ও বিজ্ঞাপন সুপারভাইজার
                                </div>
                            </div>

                            <!-- Center: Official Seal Stamp -->
                            <div class="w-24 flex items-center justify-center">
                                <img :src="sealUrl" class="w-19 h-19 object-contain" style="width: 76px; height: 76px;" alt="Official Seal">
                            </div>

                            <!-- Right: Tax Officer -->
                            <div class="w-44">
                                <div class="h-11 flex items-end justify-center mb-1">
                                    <img :src="signOffUrl" class="max-h-10 max-w-[140px] object-contain" alt="Tax Officer Sign">
                                </div>
                                <div class="border-t border-black w-36 mx-auto mb-0.5"></div>
                                <div class="font-bold text-[10.5px]">
                                    কর কর্মকর্তা
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection
