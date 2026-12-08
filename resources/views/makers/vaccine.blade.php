@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" x-data="{
    certNo: 'BD-COV-2022-8172615',
    nidNo: '764658189118',
    passportNo: 'A01928341',
    name: 'MD. RAKIBUL HASAN',
    dob: '1998-05-12',
    gender: 'Male',
    nationality: 'Bangladeshi',
    vaccineName: 'Pfizer (BioNTech)',
    dose1Date: '2021-08-10',
    dose2Date: '2021-09-08',
    boosterDate: '2022-03-15',
    center: 'Dhaka Medical College Hospital',
    totalDoses: '3',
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
                document_type: 'vaccine',
                service_slug: 'vaccine_card',
                identifier_no: this.certNo,
                person_name: this.name,
                data: {
                    certNo: this.certNo,
                    nidNo: this.nidNo,
                    passportNo: this.passportNo,
                    name: this.name,
                    dob: this.dob,
                    gender: this.gender,
                    nationality: this.nationality,
                    vaccineName: this.vaccineName,
                    dose1Date: this.dose1Date,
                    dose2Date: this.dose2Date,
                    boosterDate: this.boosterDate,
                    center: this.center,
                    totalDoses: this.totalDoses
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
                <span>সুরক্ষা কোভিড-১৯ ভ্যাকসিন সার্টিফিকেট মেকার</span>
                <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[11px] font-black">SUROKKHA</span>
            </h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">স্বাস্থ্য অধিদপ্তর ও সুরক্ষা পোর্টাল ফরম্যাটের ভ্যাকসিন কার্ড ও সার্টিফিকেট জেনারেটর</p>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs font-bold px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 border border-blue-200">
                ফি: ৳ {{ number_format($price, 2) }}
            </span>
            <button @click="submitAndDownload()" :disabled="isProcessing" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:bg-slate-400 text-white font-bold rounded-2xl text-xs transition shadow-md shadow-blue-500/25 flex items-center gap-2">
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
                <span>আপনার ওয়ালেটে পর্যাপ্ত ব্যালেন্স নেই (বর্তমান ব্যালেন্স: ৳{{ number_format($user->balance, 2) }})। অর্ডার সম্পন্ন করতে আরও ৳{{ number_format($deficit, 2) }} রিচার্জ করুন।</span>
            </div>
            <button @click="openRecharge = true" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs transition">
                রিচার্জ করুন
            </button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column: Form -->
        <div class="lg:col-span-5 bg-white p-6 sm:p-7 rounded-3xl border border-slate-100 shadow-sm space-y-3.5 text-xs no-print">
            <h3 class="font-extrabold text-slate-900 text-sm border-b pb-2 flex items-center gap-2">
                <i class="fa-solid fa-syringe text-blue-600"></i>
                <span>টিকার তথ্য দিন</span>
            </h3>

            <div>
                <label class="block font-bold text-slate-700 mb-1">সনদ নম্বর (Certificate No)</label>
                <input type="text" x-model="certNo" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold text-blue-700">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">টিকা গ্রহণকারীর পূর্ণ নাম</label>
                <input type="text" x-model="name" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold uppercase">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">NID নম্বর</label>
                    <input type="text" x-model="nidNo" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">পাসপোর্ট নম্বর (ঐচ্ছিক)</label>
                    <input type="text" x-model="passportNo" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono uppercase">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">জন্ম তারিখ</label>
                    <input type="date" x-model="dob" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">লিঙ্গ (Gender)</label>
                    <select x-model="gender" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">টিকার নাম (Vaccine Name)</label>
                <select x-model="vaccineName" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
                    <option value="Pfizer (BioNTech)">Pfizer (BioNTech)</option>
                    <option value="Moderna (mRNA-1273)">Moderna (mRNA-1273)</option>
                    <option value="AstraZeneca (Covishield)">AstraZeneca (Covishield)</option>
                    <option value="Sinopharm (Vero Cell)">Sinopharm (Vero Cell)</option>
                    <option value="Sinovac (CoronaVac)">Sinovac (CoronaVac)</option>
                </select>
            </div>

            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">১ম ডোজ তারিখ</label>
                    <input type="date" x-model="dose1Date" class="w-full px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-[11px]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">২য় ডোজ তারিখ</label>
                    <input type="date" x-model="dose2Date" class="w-full px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-[11px]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">বুস্টার ডোজ</label>
                    <input type="date" x-model="boosterDate" class="w-full px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-[11px]">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">টিকা কেন্দ্রের নাম (Vaccination Center)</label>
                <input type="text" x-model="center" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-medium">
            </div>
        </div>

        <!-- Right Column: Surokkha Card Preview -->
        <div class="lg:col-span-7 flex flex-col items-center">
            
            <div class="w-full bg-white border border-slate-200 rounded-2xl shadow-xl overflow-hidden text-slate-800 text-xs font-sans print:m-0 print:border-none print:shadow-none" style="min-height: 700px;">
                
                <!-- Surokkha Official Header -->
                <div class="bg-gradient-to-r from-emerald-800 to-teal-900 text-white p-5 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('assets/images/bd_logo.png') }}" class="w-12 h-12 object-contain bg-white rounded-full p-1" alt="Gov Seal">
                        <div>
                            <p class="text-[11px] font-medium text-emerald-200 uppercase tracking-wider">Government of the People's Republic of Bangladesh</p>
                            <h3 class="text-sm font-black tracking-wide">Ministry of Health and Family Welfare</h3>
                            <p class="text-[10px] text-emerald-300">COVID-19 Vaccination Certificate</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="px-2.5 py-1 bg-emerald-700/80 rounded-lg text-[10px] font-black border border-emerald-500/50">সুরক্ষা (SUROKKHA)</span>
                    </div>
                </div>

                <!-- Certificate Body -->
                <div class="p-6 space-y-4">
                    
                    <!-- Certificate Bar -->
                    <div class="flex items-center justify-between bg-emerald-50/70 p-3 rounded-xl border border-emerald-200/80">
                        <div>
                            <span class="text-[10px] text-slate-500 uppercase font-bold">Certificate No:</span>
                            <span class="font-mono font-bold text-xs text-emerald-900 ml-1" x-text="certNo"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-500 uppercase font-bold">Total Doses:</span>
                            <span class="font-bold text-xs text-emerald-800 ml-1" x-text="totalDoses + ' Doses (Fully Vaccinated)'"></span>
                        </div>
                    </div>

                    <!-- Beneficiary Details Table -->
                    <div class="border border-slate-200 rounded-xl overflow-hidden">
                        <div class="bg-slate-100 px-4 py-2 font-bold text-xs text-slate-700">Beneficiary Information</div>
                        <div class="divide-y divide-slate-100 text-[11px]">
                            <div class="grid grid-cols-2 p-2.5">
                                <span class="text-slate-500">Name:</span>
                                <span class="font-bold text-slate-900 uppercase" x-text="name"></span>
                            </div>
                            <div class="grid grid-cols-2 p-2.5">
                                <span class="text-slate-500">Date of Birth:</span>
                                <span class="font-mono font-semibold" x-text="dob"></span>
                            </div>
                            <div class="grid grid-cols-2 p-2.5">
                                <span class="text-slate-500">National ID (NID):</span>
                                <span class="font-mono font-bold text-blue-900" x-text="nidNo"></span>
                            </div>
                            <div class="grid grid-cols-2 p-2.5">
                                <span class="text-slate-500">Passport No:</span>
                                <span class="font-mono font-semibold uppercase" x-text="passportNo || 'N/A'"></span>
                            </div>
                            <div class="grid grid-cols-2 p-2.5">
                                <span class="text-slate-500">Nationality & Gender:</span>
                                <span class="font-medium" x-text="nationality + ' | ' + gender"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Vaccination Details Table -->
                    <div class="border border-slate-200 rounded-xl overflow-hidden">
                        <div class="bg-slate-100 px-4 py-2 font-bold text-xs text-slate-700">Vaccination Records</div>
                        <table class="w-full text-left text-[11px] border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold">
                                    <th class="p-2.5">Dose</th>
                                    <th class="p-2.5">Date</th>
                                    <th class="p-2.5">Vaccine Name</th>
                                    <th class="p-2.5">Vaccination Center</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr>
                                    <td class="p-2.5 font-bold text-emerald-800">Dose 1</td>
                                    <td class="p-2.5 font-mono" x-text="dose1Date"></td>
                                    <td class="p-2.5 font-semibold" x-text="vaccineName"></td>
                                    <td class="p-2.5 text-slate-600 truncate max-w-[140px]" x-text="center"></td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-bold text-emerald-800">Dose 2</td>
                                    <td class="p-2.5 font-mono" x-text="dose2Date"></td>
                                    <td class="p-2.5 font-semibold" x-text="vaccineName"></td>
                                    <td class="p-2.5 text-slate-600 truncate max-w-[140px]" x-text="center"></td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-bold text-emerald-800">Booster</td>
                                    <td class="p-2.5 font-mono" x-text="boosterDate"></td>
                                    <td class="p-2.5 font-semibold" x-text="vaccineName"></td>
                                    <td class="p-2.5 text-slate-600 truncate max-w-[140px]" x-text="center"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- QR Code & Verification Note -->
                    <div class="pt-4 flex items-center justify-between border-t border-slate-200">
                        <div class="space-y-1 max-w-sm">
                            <p class="text-[10px] text-slate-500 leading-tight">
                                To verify this certificate, please scan the QR code or visit <strong class="text-blue-600">surokkha.gov.bd</strong>.
                            </p>
                            <p class="text-[9px] text-slate-400">Issued by Directorate General of Health Services (DGHS)</p>
                        </div>
                        <div class="text-center shrink-0">
                            <div class="w-16 h-16 bg-white border-2 border-emerald-700 rounded-lg p-1 flex items-center justify-center overflow-hidden">
                                <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=' + encodeURIComponent('Cert: ' + certNo + ' | Name: ' + name + ' | NID: ' + nidNo)" alt="QR" class="w-full h-full object-contain">
                            </div>
                            <span class="text-[9px] font-bold text-emerald-800 mt-0.5 block">VERIFIED</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    @if(isset($history) && count($history) > 0)
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-3 no-print">
            <h4 class="text-xs font-extrabold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-blue-600"></i>
                <span>সাম্প্রতিক তৈরি করা ভ্যাকসিন কার্ডসমূহ</span>
            </h4>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-semibold">
                            <th class="pb-2">তারিখ</th>
                            <th class="pb-2">সনদ নং</th>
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
                                    <a href="{{ route('maker.vaccine.print', $rec->id) }}" target="_blank" class="px-3 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg font-bold text-[11px] transition inline-flex items-center gap-1">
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

