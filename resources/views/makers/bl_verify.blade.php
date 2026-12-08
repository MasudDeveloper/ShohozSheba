@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="{
    phone: '',
    result: null,
    errorMsg: '',

    verify() {
        this.errorMsg = '';
        this.result = null;
        const cleaned = this.phone.replace(/[^0-9]/g, '');
        if (!/^01[49][0-9]{8}$/.test(cleaned)) {
            this.errorMsg = 'সঠিক ১১ ডিজিটের বাংলালিংক মোবাইল নম্বর দিন (019XXXXXXXX বা 014XXXXXXXX)।';
            return;
        }
        const prefix = cleaned.substring(0, 3);
        this.result = {
            number: cleaned,
            operator: 'Banglalink (VEON)',
            series: prefix === '019' ? '019 Primary Series' : '014 Extended Series',
            validFormat: 'Valid BD MSISDN (11 Digits)'
        };
    }
}">
    
    <div>
        <div class="flex items-center gap-2">
            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase">ফ্রি ইউটিলিটি</span>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">বাংলালিংক নম্বর যাচাই (BL Series Check)</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">বাংলালিংক সিমের ১১ ডিজিটের ফরম্যাট ও সিরিজ যাচাই করুন</p>
    </div>

    <div class="bg-white p-7 rounded-3xl border border-slate-100 shadow-sm space-y-5">
        <div class="space-y-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">বাংলালিংক মোবাইল নম্বর</label>
                <input type="text" x-model="phone" placeholder="019XXXXXXXX অথবা 014XXXXXXXX" 
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            </div>

            <template x-if="errorMsg">
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold" x-text="errorMsg"></div>
            </template>

            <div>
                <button @click="verify()" 
                        class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs transition shadow-md shadow-blue-500/20 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>নম্বর ফরম্যাট যাচাই করুন (ফ্রি)</span>
                </button>
            </div>
        </div>

        <template x-if="result">
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs space-y-2.5">
                <div class="flex items-center gap-2 font-bold text-emerald-900 pb-1 border-b border-emerald-200">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>সঠিক বাংলালিংক নম্বর</span>
                </div>
                <div class="grid grid-cols-2 gap-2 text-slate-700 pt-1">
                    <p>নম্বর: <strong class="font-mono" x-text="result.number"></strong></p>
                    <p>অপারেটর: <strong x-text="result.operator"></strong></p>
                    <p>সিরিজ: <strong x-text="result.series"></strong></p>
                    <p>ফরম্যাট: <strong class="text-emerald-700" x-text="result.validFormat"></strong></p>
                </div>
                <div class="pt-2 border-t border-emerald-200/80 flex items-center justify-between gap-2">
                    <span class="text-[11px] text-slate-600">সিমের আসল বায়োমেট্রিক তথ্য জানতে ম্যানুয়াল অর্ডার করুন:</span>
                    <a href="{{ route('service.show', 'bl_bio') }}" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-[11px] transition shrink-0">
                        বাংলালিংক বায়োমেট্রিক অর্ডার &rarr;
                    </a>
                </div>
            </div>
        </template>
    </div>

</div>
@endsection
