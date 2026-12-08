@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    tinNo: '719283459102',
    name: 'MD. RAKIBUL HASAN',
    father: 'MD. ANISUR RAHMAN',
    mother: 'SALEHA BEGUM',
    circle: 'Taxes Circle-084',
    zone: 'Taxes Zone-04, Dhaka',
    status: 'Individual',
    date: '15/10/2021',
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
                document_type: 'tin',
                service_slug: 'tin_certificate',
                identifier_no: this.tinNo,
                person_name: this.name,
                data: {
                    tinNo: this.tinNo,
                    name: this.name,
                    father: this.father,
                    mother: this.mother,
                    circle: this.circle,
                    zone: this.zone,
                    status: this.status,
                    date: this.date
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
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">ই-টিন (e-TIN) সার্টিফিকেট মেকার</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">জাতীয় রাজস্ব বোর্ড (NBR) ট্যাক্স আইডেন্টিফিকেশন নাম্বার সার্টিফিকেট জেনারেটর</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs font-bold px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 border border-blue-200">
                ফি: ৳ {{ number_format($price ?? 15, 0) }}
            </span>
            <button @click="submitAndDownload()" :disabled="isProcessing" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:bg-slate-400 text-white font-bold rounded-xl text-xs transition shadow-md shadow-blue-500/20 flex items-center gap-2">
                <i class="fa-solid fa-download"></i>
                <span x-text="isProcessing ? 'প্রস্তুত হচ্ছে...' : 'ডাউনলোড ও প্রিন্ট (৳' + servicePrice + ')'"></span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-3 text-xs no-print">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">১২ ডিজিট TIN নম্বর</label>
                <input type="text" x-model="tinNo" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">করদাতার নাম (English)</label>
                <input type="text" x-model="name" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono uppercase font-bold">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">পিতার নাম</label>
                    <input type="text" x-model="father" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono uppercase">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">মাতার নাম</label>
                    <input type="text" x-model="mother" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono uppercase">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">ট্যাক্স সার্কেল</label>
                    <input type="text" x-model="circle" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">ট্যাক্স জোন</label>
                    <input type="text" x-model="zone" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>
        </div>

        <!-- Preview -->
        <div class="lg:col-span-7 flex justify-center">
            <div class="w-full max-w-xl bg-white p-8 rounded-2xl border-4 border-double border-blue-900 shadow-xl print-cert space-y-4 text-xs font-serif select-none">
                <div class="text-center border-b pb-3 space-y-1">
                    <p class="text-xs font-bold text-slate-900">Government of the People's Republic of Bangladesh</p>
                    <p class="text-sm font-black text-blue-950 uppercase">National Board of Revenue</p>
                    <h3 class="text-base font-extrabold text-blue-900 uppercase pt-1">Taxpayer's Identification Number (TIN) Certificate</h3>
                </div>

                <div class="bg-blue-50/60 p-3 rounded-xl border border-blue-200 flex justify-between items-center">
                    <div>
                        <span class="text-[10px] text-slate-500 block">TIN :</span>
                        <span class="font-mono font-black text-slate-900 text-sm tracking-wider" x-text="tinNo"></span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-slate-500 block">Status:</span>
                        <span class="font-bold text-slate-900" x-text="status"></span>
                    </div>
                </div>

                <div class="space-y-2 border p-3.5 rounded-xl font-sans text-xs">
                    <p>Name of Taxpayer: <strong class="text-slate-900" x-text="name"></strong></p>
                    <p>Father's Name: <span x-text="father"></span></p>
                    <p>Mother's Name: <span x-text="mother"></span></p>
                    <p>Taxes Circle: <span x-text="circle"></span>, <span x-text="zone"></span></p>
                </div>

                <div class="flex justify-between items-end pt-4 border-t font-sans">
                    <div class="w-16 h-16 bg-white border rounded p-0.5 flex items-center justify-center overflow-hidden">
                        <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=' + encodeURIComponent('TIN: ' + tinNo + ' | Name: ' + name)" alt="QR" class="w-full h-full object-contain">
                    </div>
                    <div class="text-center text-[10px]">
                        <p class="border-t border-slate-400 px-6 pt-1 font-bold">Deputy Commissioner of Taxes</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @if(isset($history) && count($history) > 0)
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-3 no-print">
            <h4 class="text-xs font-extrabold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-blue-600"></i>
                <span>সাম্প্রতিক তৈরি করা ই-টিন সনদসমূহ</span>
            </h4>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-semibold">
                            <th class="pb-2">তারিখ</th>
                            <th class="pb-2">TIN নম্বর</th>
                            <th class="pb-2">করদাতার নাম</th>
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
                                    <a href="{{ route('maker.tin.print', $rec->id) }}" target="_blank" class="px-3 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg font-bold text-[11px] transition inline-flex items-center gap-1">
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

<style>
@media print {
    body * { visibility: hidden !important; }
    .print-cert, .print-cert * { visibility: visible !important; }
    .print-cert { position: absolute !important; left: 0 !important; top: 0 !important; width: 100% !important; border: 2px solid #1e3a8a !important; }
    .no-print { display: none !important; }
}
</style>
@endsection
