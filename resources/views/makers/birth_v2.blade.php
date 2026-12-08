@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" x-data="{
    brNumber: '20257815588119821',
    dateOfBirth: '2023-01-15',
    sex: 'Male',
    dateOfBirthInWord: 'Fifteenth of January Two Thousand Twenty Three',
    dateOfReg: '{{ date('Y-m-d') }}',
    dateOfIssue: '{{ date('Y-m-d') }}',
    nameBn: 'মোঃ ফারহান তানভীর',
    nameEn: 'Md. Farhan Tanvir',
    fnameBn: 'মোঃ রফিকুল ইসলাম',
    fnameEn: 'Md. Rafiqul Islam',
    mNameBn: 'নাজমুন নাহার',
    mNameEn: 'Nazmun Nahar',
    placeOfBirthBn: 'ঢাকা, বাংলাদেশ',
    placeOfBirthEn: 'Dhaka, Bangladesh',
    officeNameBn: 'ঢাকা উত্তর সিটি কর্পোরেশন, অঞ্চল-৫',
    officeNameEn: 'Dhaka North City Corporation, Zone-5',
    fNationBn: 'বাংলাদেশী',
    fNationEn: 'Bangladeshi',
    mNationBn: 'বাংলাদেশী',
    mNationEn: 'Bangladeshi',
    servicePrice: {{ $price ?? 15 }},
    isProcessing: false,

    submitAndDownload() {
        this.isProcessing = true;
        fetch('{{ route('maker.save_debit') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
            },
            body: JSON.stringify({
                document_type: 'birth_v2',
                service_slug: 'birth_reg_v2',
                identifier_no: this.brNumber,
                person_name: this.nameBn,
                data: {
                    brNumber: this.brNumber,
                    dateOfBirth: this.dateOfBirth,
                    sex: this.sex,
                    dateOfBirthInWord: this.dateOfBirthInWord,
                    dateOfReg: this.dateOfReg,
                    dateOfIssue: this.dateOfIssue,
                    nameBn: this.nameBn,
                    nameEn: this.nameEn,
                    fnameBn: this.fnameBn,
                    fnameEn: this.fnameEn,
                    mNameBn: this.mNameBn,
                    mNameEn: this.mNameEn,
                    placeOfBirthBn: this.placeOfBirthBn,
                    placeOfBirthEn: this.placeOfBirthEn,
                    officeNameBn: this.officeNameBn,
                    officeNameEn: this.officeNameEn,
                    fNationBn: this.fNationBn,
                    fNationEn: this.fNationEn,
                    mNationBn: this.mNationBn,
                    mNationEn: this.mNationEn
                }
            })
        })
        .then(res => res.json())
        .then(data => {
            this.isProcessing = false;
            if (data.success) {
                window.location.href = data.redirect_url;
            } else {
                alert(data.message || 'পর্যাপ্ত ব্যালেন্স নেই!');
            }
        })
        .catch(() => {
            this.isProcessing = false;
            alert('সার্ভার যোগাযোগে সমস্যা হয়েছে। আবার চেষ্টা করুন।');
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
                <span>ডিজিটাল জন্ম নিবন্ধন সনদ মেকার (ভার্সন ২ - ২০২৬ আপডেট)</span>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-black">NEW V2</span>
            </h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">সরকারি অফিসিয়াল লেআউট, ভেরিফাইড কিউআর কোড ও ওয়াটারমার্কসহ নতুন ফরম্যাট</p>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs font-bold px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 border border-blue-200">
                ফি: ৳ {{ number_format($price, 2) }}
            </span>
            <button @click="submitAndDownload()" :disabled="isProcessing" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-400 text-white font-bold rounded-2xl text-xs transition shadow-md shadow-emerald-500/25 flex items-center gap-2">
                <i class="fa-solid fa-download"></i>
                <span x-text="isProcessing ? 'প্রস্তুত হচ্ছে...' : 'ডাউনলোড ও প্রিন্ট (৳' + servicePrice + ')'"></span>
            </button>
        </div>
    </div>

    <!-- Balance Check Alert -->
    @php
        $hasBalance = $user->hasSufficientBalance($price);
        $deficit = $price - (float)$user->balance;
    @endphp

    @if(!$hasBalance)
        <div class="p-4 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-900 flex items-center justify-between gap-3 text-xs no-print">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-triangle-exclamation text-rose-600 text-base"></i>
                <span>আপনার ব্যালেন্স ৳{{ number_format($user->balance, 2) }}। এই সার্ভিসের জন্য ৳{{ number_format($price, 2) }} প্রয়োজন (ঘাটতি: ৳{{ number_format($deficit, 2) }})।</span>
            </div>
            <button @click="openRecharge = true" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs transition">
                রিচার্জ করুন
            </button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Form Fields Left Column -->
        <div class="lg:col-span-5 bg-white p-6 sm:p-7 rounded-3xl border border-slate-100 shadow-sm space-y-3.5 text-xs no-print">
            <h3 class="font-extrabold text-slate-900 text-sm border-b pb-2 flex items-center gap-2">
                <i class="fa-solid fa-file-pen text-emerald-600"></i>
                <span>সনদের তথ্য পূরণ করুন</span>
            </h3>

            <div>
                <label class="block font-bold text-slate-700 mb-1">১৭ সংখ্যার জন্ম নিবন্ধন নম্বর</label>
                <input type="text" x-model="brNumber" maxlength="17" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold text-blue-700 focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">জন্ম তারিখ</label>
                    <input type="date" x-model="dateOfBirth" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">লিঙ্গ (Sex)</label>
                    <select x-model="sex" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                        <option value="Male">পুরুষ (Male)</option>
                        <option value="Female">মহিলা (Female)</option>
                        <option value="Other">অন্যান্য</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">ব্যক্তির নাম (বাংলা)</label>
                <input type="text" x-model="nameBn" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">ব্যক্তির নাম (English)</label>
                <input type="text" x-model="nameEn" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold uppercase">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">পিতার নাম (বাংলা)</label>
                    <input type="text" x-model="fnameBn" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">মাতার নাম (বাংলা)</label>
                    <input type="text" x-model="mNameBn" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">পিতার নাম (English)</label>
                    <input type="text" x-model="fnameEn" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl uppercase">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">মাতার নাম (English)</label>
                    <input type="text" x-model="mNameEn" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl uppercase">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">নিবন্ধন কার্যালয়ের নাম</label>
                <input type="text" x-model="officeNameBn" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-medium">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">নিবন্ধন তারিখ</label>
                    <input type="date" x-model="dateOfReg" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">ইস্যুর তারিখ</label>
                    <input type="date" x-model="dateOfIssue" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>
        </div>

        <!-- Live Realistic Certificate Preview (Right Column) -->
        <div class="lg:col-span-7 flex flex-col items-center">
            
            <div class="w-full bg-white border-4 border-emerald-700 p-8 rounded-lg shadow-xl relative text-slate-800 text-xs font-sans print:m-0 print:border-none print:shadow-none" style="min-height: 750px;">
                
                <!-- Watermark Center -->
                <div class="absolute inset-0 flex items-center justify-center opacity-8 pointer-events-none">
                    <img src="{{ asset('assets/images/bd_logo.png') }}" class="w-72 h-72 object-contain" alt="Gov Seal">
                </div>

                <!-- Header -->
                <div class="text-center space-y-1 pb-4 border-b-2 border-emerald-600 relative">
                    <img src="{{ asset('assets/images/bd_logo.png') }}" class="w-14 h-14 mx-auto mb-1" alt="Gov Logo">
                    <p class="text-[11px] font-semibold text-slate-600">গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</p>
                    <p class="text-[10px] text-slate-500">Government of the People's Republic of Bangladesh</p>
                    <h4 class="text-sm font-extrabold text-emerald-800 tracking-wide mt-1" x-text="officeNameBn">ঢাকা উত্তর সিটি কর্পোরেশন</h4>
                    <p class="text-[10px] text-slate-600" x-text="officeNameEn">Dhaka North City Corporation</p>
                    <div class="mt-2 inline-block px-4 py-1 bg-emerald-50 border border-emerald-600 rounded-md">
                        <span class="text-xs font-bold text-emerald-900 tracking-wider">জন্ম নিবন্ধন সনদ / BIRTH REGISTRATION CERTIFICATE</span>
                    </div>
                </div>

                <!-- Registration Details Bar -->
                <div class="mt-4 grid grid-cols-2 gap-2 text-[11px] bg-slate-50 p-2.5 rounded border border-slate-200">
                    <div>
                        <span class="text-slate-500">জন্ম নিবন্ধন নম্বর / BR Number:</span><br>
                        <strong class="font-mono text-sm text-blue-900 tracking-wider" x-text="brNumber"></strong>
                    </div>
                    <div class="text-right">
                        <span class="text-slate-500">লিঙ্গ / Sex:</span>
                        <strong class="font-bold ml-1" x-text="sex"></strong><br>
                        <span class="text-slate-500 text-[10px]">ইস্যুর তারিখ / Date of Issue: </span>
                        <strong class="font-mono text-[10px]" x-text="dateOfIssue"></strong>
                    </div>
                </div>

                <!-- Main Data Grid -->
                <div class="mt-4 space-y-2.5 text-[11px]">
                    <div class="border-b border-slate-100 pb-1.5 flex justify-between">
                        <span class="text-slate-500 w-1/3">জন্ম তারিখ (Date of Birth):</span>
                        <span class="font-mono font-bold w-2/3" x-text="dateOfBirth"></span>
                    </div>
                    <div class="border-b border-slate-100 pb-1.5 flex justify-between">
                        <span class="text-slate-500 w-1/3">কথায় (In Words):</span>
                        <span class="font-semibold w-2/3 italic text-slate-700" x-text="dateOfBirthInWord"></span>
                    </div>
                    <div class="border-b border-slate-100 pb-1.5 flex justify-between">
                        <span class="text-slate-500 w-1/3">নাম (Name):</span>
                        <span class="w-2/3">
                            <strong class="font-bold block text-slate-900 text-xs" x-text="nameBn"></strong>
                            <span class="font-semibold text-slate-600 uppercase" x-text="nameEn"></span>
                        </span>
                    </div>
                    <div class="border-b border-slate-100 pb-1.5 flex justify-between">
                        <span class="text-slate-500 w-1/3">পিতার নাম (Father's Name):</span>
                        <span class="w-2/3">
                            <span class="font-bold block" x-text="fnameBn"></span>
                            <span class="text-slate-600 uppercase" x-text="fnameEn"></span>
                        </span>
                    </div>
                    <div class="border-b border-slate-100 pb-1.5 flex justify-between">
                        <span class="text-slate-500 w-1/3">মাতার নাম (Mother's Name):</span>
                        <span class="w-2/3">
                            <span class="font-bold block" x-text="mNameBn"></span>
                            <span class="text-slate-600 uppercase" x-text="mNameEn"></span>
                        </span>
                    </div>
                    <div class="border-b border-slate-100 pb-1.5 flex justify-between">
                        <span class="text-slate-500 w-1/3">জন্মস্থান (Place of Birth):</span>
                        <span class="w-2/3 font-medium" x-text="placeOfBirthBn + ' / ' + placeOfBirthEn"></span>
                    </div>
                </div>

                <!-- Footer Signatures & QR Code -->
                <div class="mt-12 pt-6 border-t border-slate-200 flex items-end justify-between text-[10px]">
                    <div class="text-center">
                        <div class="w-24 h-8 border-b border-slate-400 mx-auto mb-1"></div>
                        <span class="text-slate-500 block">প্রস্তুতকারীর স্বাক্ষর</span>
                        <span class="text-slate-400">Prepared By</span>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-white border border-slate-300 p-1 rounded mx-auto flex items-center justify-center overflow-hidden">
                            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=' + encodeURIComponent('BRN: ' + brNumber + ' | Name: ' + nameEn)" alt="QR" class="w-full h-full object-contain">
                        </div>
                        <span class="text-[9px] text-slate-400 mt-1 block">অনলাইন যাচাইযোগ্য QR</span>
                    </div>

                    <div class="text-center">
                        <div class="w-24 h-8 border-b border-slate-400 mx-auto mb-1"></div>
                        <span class="text-slate-500 block">নিবন্ধকের স্বাক্ষর ও সিল</span>
                        <span class="text-slate-400">Registrar Signature</span>
                    </div>
                </div>

            </div>

        </div>

    </div>

    @if(isset($history) && count($history) > 0)
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-3 no-print">
            <h4 class="text-xs font-extrabold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-emerald-600"></i>
                <span>সাম্প্রতিক তৈরি করা সনদসমূহ (V2)</span>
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
                                    <a href="{{ route('maker.birth_v2.print', $rec->id) }}" target="_blank" class="px-3 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg font-bold text-[11px] transition inline-flex items-center gap-1">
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

