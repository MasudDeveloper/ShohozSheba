@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6" x-data="{
    qrLink: '',
    randomChar: 'EFYA',
    brNumber: '20227815588116753',
    dateOfBirth: '2022-02-22',
    sex: 'Male',
    dateOfBirthInWord: 'Twenty Second of February Two Thousand Twenty Two',
    dateOfReg: '{{ date('Y-m-d') }}',
    dateOfIssue: '{{ date('Y-m-d') }}',
    nameBn: 'আব্দুল মুহাইমিন',
    nameEn: 'Abdul Muhaimin',
    fnameBn: 'মোঃ আল আমিন খন্দকার',
    fnameEn: 'Md Al Amin Khandokar',
    mNameBn: 'মোসাঃ লাকী আকতার',
    mNameEn: 'Mst Lucky Akter',
    placeOfBirdthBn: 'পটুয়াখালী, বাংলাদেশ',
    placeOfBirdth: 'Patuakhali, Bangladesh',
    addressBn: 'খন্দকার বাড়ী, নলদোয়ানী, ওয়ার্ড নং - ২, পাঙ্গাসিয়া, দুমকী, পটুয়াখালী, বরিশাল বিভাগ, বাংলাদেশ',
    addressEn: 'Khandokar Bari, Noldoyani, Ward - 2, Pangashia, Dumki, Patuakhali, Barishal Division, Bangladesh',
    fNationBn: 'বাংলাদেশী',
    fNationEn: 'Bangladeshi',
    mNationBn: 'বাংলাদেশী',
    mNationEn: 'Bangladeshi',
    servicePrice: {{ $price ?? 1 }},
    isProcessing: false,

    init() {
        this.generateRandomChar();
    },

    generateRandomChar() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        let res = '';
        for (let i = 0; i < 4; i++) {
            res += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        this.randomChar = res;
    },

    updateDateInWords() {
        if (!this.dateOfBirth) return;
        const parts = this.dateOfBirth.split('-');
        if (parts.length === 3) {
            const year = parseInt(parts[0]);
            const month = parseInt(parts[1]);
            const day = parseInt(parts[2]);
            const months = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            const days = ['', 'First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth', 'Seventh', 'Eighth', 'Ninth', 'Tenth',
                          'Eleventh', 'Twelfth', 'Thirteenth', 'Fourteenth', 'Fifteenth', 'Sixteenth', 'Seventeenth', 'Eighteenth', 'Nineteenth', 'Twentieth',
                          'Twenty First', 'Twenty Second', 'Twenty Third', 'Twenty Fourth', 'Twenty Fifth', 'Twenty Sixth', 'Twenty Seventh', 'Twenty Eighth', 'Twenty Ninth', 'Thirtieth', 'Thirty First'];
            
            const dayStr = days[day] || day;
            const monthStr = months[month] || '';
            let yearStr = year.toString();
            if (year >= 2000 && year <= 2030) {
                const subYears = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
                                  'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen', 'Twenty',
                                  'Twenty One', 'Twenty Two', 'Twenty Three', 'Twenty Four', 'Twenty Five', 'Twenty Six', 'Twenty Seven', 'Twenty Eight', 'Twenty Nine', 'Thirty'];
                const diff = year - 2000;
                yearStr = diff === 0 ? 'Two Thousand' : 'Two Thousand ' + (subYears[diff] || diff);
            }
            this.dateOfBirthInWord = `${dayStr} of ${monthStr} ${yearStr}`;
        }
    },

    submitAndDownload() {
        this.isProcessing = true;
        fetch('{{ route('maker.save_debit') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
            },
            body: JSON.stringify({
                document_type: 'birth_v1',
                service_slug: 'birth_reg_v1',
                identifier_no: this.brNumber,
                person_name: this.nameBn,
                data: {
                    BrNumber: this.brNumber,
                    qr_link: this.qrLink,
                    randomChar: this.randomChar,
                    dateOfBirth: this.dateOfBirth,
                    Sex: this.sex,
                    dateOfBirthInWord: this.dateOfBirthInWord,
                    DateOfReg: this.dateOfReg,
                    DataOfIssue: this.dateOfIssue,
                    nameBn: this.nameBn,
                    nameEn: this.nameEn,
                    fnameBn: this.fnameBn,
                    fnameEn: this.fnameEn,
                    fNationBn: this.fNationBn,
                    fNationEn: this.fNationEn,
                    mNameBn: this.mNameBn,
                    mNameEn: this.mNameEn,
                    mNationBn: this.mNationBn,
                    mNationEn: this.mNationEn,
                    placeOfBirdthBn: this.placeOfBirdthBn,
                    placeOfBirdth: this.placeOfBirdth,
                    AddressBn: this.addressBn,
                    AddressEn: this.addressEn
                }
            })
        })
        .then(res => res.json())
        .then(data => {
            this.isProcessing = false;
            if(data.success) {
                window.location.href = data.redirect_url;
            } else {
                alert(data.message || 'পর্যাপ্ত ব্যালেন্স নেই!');
            }
        })
        .catch(err => {
            this.isProcessing = false;
            alert('সার্ভার যোগাযোগে সমস্যা হয়েছে। আবার চেষ্টা করুন।');
        });
    }
}">

    <!-- Top Alert Box (Matching screenshot) -->
    <div class="bg-amber-100/80 border border-amber-300 text-amber-900 px-5 py-3 rounded-2xl flex items-center gap-3 text-xs font-semibold shadow-xs">
        <i class="fa-solid fa-circle-exclamation text-amber-600 text-sm"></i>
        <span>নতুন PDF এডিট করলে QR কোড লিংক দিন, পুরাতন হলে খালি রাখুন</span>
    </div>

    <!-- Main Generator Form Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-md p-6 sm:p-8 space-y-6">

        <!-- Header: QR Code Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pb-6 border-b border-slate-100">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-link text-blue-500"></i>
                    <span>QR লিংক (যদি থাকে)</span>
                </label>
                <div class="relative">
                    <input type="text" x-model="qrLink" placeholder="https://bdris.gov.bd/certificate/verify?key=..." 
                           class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <i class="fa-solid fa-qrcode absolute left-3 top-3 text-slate-400 text-xs"></i>
                </div>
                <p class="text-[10px] text-slate-400 mt-1">সম্পূর্ণ URL লিংক দিন</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-font text-blue-500"></i>
                    <span>QR কোড লেটার <span class="text-rose-500">*</span></span>
                </label>
                <div class="relative flex gap-2">
                    <input type="text" x-model="randomChar" 
                           class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold uppercase focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <i class="fa-solid fa-font absolute left-3 top-3 text-slate-400 text-xs"></i>
                    <button type="button" @click="generateRandomChar()" title="নতুন কোড জেনারেট করুন" class="px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs transition">
                        <i class="fa-solid fa-arrows-rotate"></i>
                    </button>
                </div>
                <p class="text-[10px] text-emerald-600 font-medium mt-1">
                    <i class="fa-solid fa-check text-[9px]"></i> স্বয়ংক্রিয়ভাবে জেনারেট করা হয়েছে
                </p>
            </div>
        </div>

        <!-- Section 1: ব্যক্তিগত তথ্য -->
        <div class="space-y-4">
            <h4 class="text-sm font-extrabold text-slate-900 flex items-center gap-2 pb-2 border-b border-slate-100">
                <i class="fa-solid fa-user text-blue-600"></i>
                <span>ব্যক্তিগত তথ্য</span>
            </h4>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-6">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        নিবন্ধন নাম্বার <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="brNumber" maxlength="17" placeholder="১৭ ডিজিট জন্ম নিবন্ধন নম্বর" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-regular fa-id-card absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        জন্ম তারিখ <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="date" x-model="dateOfBirth" @change="updateDateInWords()" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-regular fa-calendar absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        লিঙ্গ <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <select x-model="sex" class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="Male">Male (পুরুষ)</option>
                            <option value="Female">Female (মহিলা)</option>
                            <option value="Other">Other (অন্যান্য)</option>
                        </select>
                        <i class="fa-solid fa-venus-mars absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>
            </div>

            <!-- Date of Birth in Words -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    জন্ম তারিখ (ইংরেজিতে) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input type="text" x-model="dateOfBirthInWord" 
                           class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 italic focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <i class="fa-solid fa-language absolute left-3 top-3 text-slate-400 text-xs"></i>
                </div>
                <p class="text-[10px] text-blue-600 font-medium mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-wand-magic-sparkles text-[9px]"></i> স্বয়ংক্রিয়ভাবে রূপান্তরিত হয়েছে
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        রেজিঃ তারিখ <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="date" x-model="dateOfReg" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-regular fa-calendar-plus absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        ইস্যু তারিখ <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="date" x-model="dateOfIssue" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-regular fa-calendar-check absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: নামের তথ্য -->
        <div class="space-y-4 pt-3 border-t border-slate-100">
            <h4 class="text-sm font-extrabold text-slate-900 flex items-center gap-2 pb-2 border-b border-slate-100">
                <i class="fa-solid fa-id-badge text-blue-600"></i>
                <span>নামের তথ্য</span>
            </h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        নাম (বাংলা) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="nameBn" placeholder="বাংলা নাম লিখুন" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-solid fa-user absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        নাম (ইংরেজি) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="nameEn" placeholder="NAME IN ENGLISH" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 uppercase focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-regular fa-user absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: পিতামাতার তথ্য -->
        <div class="space-y-4 pt-3 border-t border-slate-100">
            <h4 class="text-sm font-extrabold text-slate-900 flex items-center gap-2 pb-2 border-b border-slate-100">
                <i class="fa-solid fa-users text-blue-600"></i>
                <span>পিতামাতার তথ্য</span>
            </h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        পিতার নাম (বাংলা) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="fnameBn" placeholder="পিতার বাংলা নাম" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-solid fa-person absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        পিতার নাম (ইংরেজি) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="fnameEn" placeholder="FATHER'S NAME IN ENGLISH" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-solid fa-person absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        মাতার নাম (বাংলা) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="mNameBn" placeholder="মাতার বাংলা নাম" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-solid fa-person-dress absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        মাতার নাম (ইংরেজি) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="mNameEn" placeholder="MOTHER'S NAME IN ENGLISH" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-solid fa-person-dress absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: স্থান ও ঠিকানা -->
        <div class="space-y-4 pt-3 border-t border-slate-100">
            <h4 class="text-sm font-extrabold text-slate-900 flex items-center gap-2 pb-2 border-b border-slate-100">
                <i class="fa-solid fa-location-dot text-blue-600"></i>
                <span>স্থান ও ঠিকানা</span>
            </h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        জন্মস্থান (বাংলা) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="placeOfBirdthBn" placeholder="জন্মস্থান বাংলায়" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-solid fa-map-pin absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        জন্মস্থান (ইংরেজি) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="placeOfBirdth" placeholder="PLACE OF BIRTH IN ENGLISH" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-solid fa-map-pin absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        ঠিকানা (বাংলা) <span class="text-rose-500">*</span>
                    </label>
                    <textarea x-model="addressBn" rows="2" 
                              class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        ঠিকানা (ইংরেজি) <span class="text-rose-500">*</span>
                    </label>
                    <textarea x-model="addressEn" rows="2" 
                              class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                </div>
            </div>
        </div>

        <!-- Section 5: জাতীয়তা তথ্য -->
        <div class="space-y-4 pt-3 border-t border-slate-100">
            <h4 class="text-sm font-extrabold text-slate-900 flex items-center gap-2 pb-2 border-b border-slate-100">
                <i class="fa-solid fa-flag text-blue-600"></i>
                <span>জাতীয়তা তথ্য</span>
            </h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        পিতার জাতীয়তা (বাংলা) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="fNationBn" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-regular fa-flag absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        পিতার জাতীয়তা (ইংরেজি) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="fNationEn" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-regular fa-flag absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        মাতার জাতীয়তা (বাংলা) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="mNationBn" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-regular fa-flag absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        মাতার জাতীয়তা (ইংরেজি) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" x-model="mNationEn" 
                               class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <i class="fa-regular fa-flag absolute left-3 top-3 text-slate-400 text-xs"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- VIP Cost Notice & Action Button (Matching original screenshot) -->
        <div class="pt-4 border-t border-slate-100 text-center space-y-3">
            <div class="text-xs font-bold text-amber-700 flex items-center justify-center gap-2">
                <span>আপনার একাউন্ট থেকে <strong>{{ number_format($price, 0) }}</strong> টাকা কেটে নেওয়া হবে।</span>
                <span class="line-through text-slate-400 font-normal">১০ টাকা</span>
                <span class="px-2 py-0.5 rounded-full bg-amber-200 text-amber-900 font-black text-[10px] uppercase">VIP</span>
            </div>

            <button type="button" @click="submitAndDownload()" 
                    :disabled="isProcessing"
                    class="w-full py-3.5 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 disabled:bg-slate-300 text-white rounded-2xl font-bold text-sm transition shadow-lg shadow-teal-600/25 flex items-center justify-center gap-2 transform active:scale-98">
                <i class="fa-solid fa-download"></i>
                <span x-text="isProcessing ? 'সার্টিফিকেট প্রস্তুত হচ্ছে...' : 'সার্টিফিকেট ডাউনলোড করুন'"></span>
            </button>
        </div>

    </div>

    <!-- History of Generated Certificates -->
    @if(isset($history) && count($history) > 0)
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-3">
            <h4 class="text-xs font-extrabold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-teal-600"></i>
                <span>সাম্প্রতিক তৈরি করা সনদসমূহ</span>
            </h4>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-semibold">
                            <th class="pb-2">তারিখ</th>
                            <th class="pb-2">নিবন্ধন নং</th>
                            <th class="pb-2">নাম</th>
                            <th class="pb-2 text-right">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($history as $rec)
                            <tr>
                                <td class="py-2.5 text-slate-500 font-mono">{{ $rec->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-2.5 font-bold font-mono text-slate-800">{{ $rec->identifier_no }}</td>
                                <td class="py-2.5 font-semibold text-slate-700">{{ $rec->person_name }}</td>
                                <td class="py-2.5 text-right">
                                    <a href="{{ route('maker.birth_v1.print', $rec->id) }}" target="_blank" class="px-3 py-1 bg-teal-50 hover:bg-teal-100 text-teal-700 rounded-lg font-bold text-[11px] transition inline-flex items-center gap-1">
                                        <i class="fa-solid fa-print"></i>
                                        <span>প্রিন্ট</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
