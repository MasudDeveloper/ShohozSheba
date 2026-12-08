@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{
    board: 'DHAKA',
    exam: 'HSC',
    year: '2022',
    roll: '109823',
    reg: '1710928341',
    name: 'MD. HASIBUL ISLAM',
    father: 'MD. ABDUR RAHIM',
    mother: 'HASINA BEGUM',
    gpa: '5.00',
    institute: 'DHAKA RESIDENTIAL MODEL COLLEGE',
    servicePrice: {{ $price }},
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
                document_type: 'marksheet',
                service_slug: 'marksheet_maker',
                identifier_no: this.roll,
                person_name: this.name,
                data: {
                    board: this.board,
                    exam: this.exam,
                    year: this.year,
                    roll: this.roll,
                    reg: this.reg,
                    name: this.name,
                    father: this.father,
                    mother: this.mother,
                    gpa: this.gpa,
                    institute: this.institute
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
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">একাডেমিক মার্কশিট ও রেজাল্ট মেকার</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">JSC, SSC ও HSC একাডেমিক ট্রান্সক্রিপ্ট এবং গ্রেডশিট জেনারেটর</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs font-semibold px-3 py-1.5 rounded-xl bg-pink-50 text-pink-700 border border-pink-200">
                ফি: ৳ {{ number_format($price, 0) }}
            </span>
            <button @click="submitAndDownload()" :disabled="isProcessing" class="px-5 py-2.5 bg-pink-600 hover:bg-pink-700 disabled:bg-slate-400 text-white font-bold rounded-xl text-xs transition shadow-md shadow-pink-500/20 flex items-center gap-2">
                <i class="fa-solid fa-download"></i>
                <span x-text="isProcessing ? 'প্রস্তুত হচ্ছে...' : 'ডাউনলোড ও প্রিন্ট (৳' + servicePrice + ')'"></span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-3 text-xs no-print">
            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">পরীক্ষা</label>
                    <select x-model="exam" class="w-full px-2.5 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                        <option value="HSC">HSC</option>
                        <option value="SSC">SSC</option>
                        <option value="JSC">JSC</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">শিক্ষা বোর্ড</label>
                    <select x-model="board" class="w-full px-2.5 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                        <option value="DHAKA">DHAKA</option>
                        <option value="RAJSHAHI">RAJSHAHI</option>
                        <option value="CHITTAGONG">CHITTAGONG</option>
                        <option value="JESSORE">JESSORE</option>
                        <option value="COMILLA">COMILLA</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">পাশের সন</label>
                    <input type="text" x-model="year" class="w-full px-2.5 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">রোল নম্বর</label>
                    <input type="text" x-model="roll" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">রেজিস্ট্রেশন নম্বর</label>
                    <input type="text" x-model="reg" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">শিক্ষার্থীর নাম (English)</label>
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
                    <label class="block font-semibold text-slate-700 mb-1">শিক্ষা প্রতিষ্ঠান</label>
                    <input type="text" x-model="institute" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono uppercase">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">প্রাপ্ত GPA</label>
                    <input type="text" x-model="gpa" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold text-emerald-700">
                </div>
            </div>
        </div>

        <!-- Print Canvas -->
        <div class="lg:col-span-7 flex justify-center">
            <div class="w-full max-w-xl bg-white p-7 rounded-2xl border-2 border-slate-800 shadow-xl print-cert space-y-4 text-xs font-mono select-none">
                <div class="text-center border-b pb-2 space-y-0.5">
                    <p class="font-bold text-sm text-slate-900">BOARD OF INTERMEDIATE AND SECONDARY EDUCATION, <span x-text="board"></span></p>
                    <p class="text-[10px] text-slate-600">BANGLADESH</p>
                    <h3 class="font-black text-sm uppercase pt-1 text-slate-900">ACADEMIC TRANSCRIPT</h3>
                </div>

                <div class="space-y-1 text-[11px] border p-3 rounded-lg bg-slate-50/50">
                    <p>Name of Student: <strong class="text-slate-900" x-text="name"></strong></p>
                    <p>Father's Name: <span x-text="father"></span></p>
                    <p>Mother's Name: <span x-text="mother"></span></p>
                    <div class="grid grid-cols-3 gap-2 pt-1 border-t">
                        <p>Roll No: <strong x-text="roll"></strong></p>
                        <p>Reg No: <strong x-text="reg"></strong></p>
                        <p>Passing Year: <strong x-text="year"></strong></p>
                    </div>
                    <p class="pt-1">Institution: <span x-text="institute"></span></p>
                </div>

                <div class="border rounded-lg overflow-hidden">
                    <table class="w-full text-left text-[10px] border-collapse">
                        <thead class="bg-slate-100 border-b">
                            <tr>
                                <th class="p-1.5">Subject</th>
                                <th class="p-1.5 text-center">Marks</th>
                                <th class="p-1.5 text-center">Letter Grade</th>
                                <th class="p-1.5 text-right">Grade Point</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr><td class="p-1.5">Bangla</td><td class="p-1.5 text-center">165</td><td class="p-1.5 text-center font-bold">A+</td><td class="p-1.5 text-right">5.0</td></tr>
                            <tr><td class="p-1.5">English</td><td class="p-1.5 text-center">158</td><td class="p-1.5 text-center font-bold">A+</td><td class="p-1.5 text-right">5.0</td></tr>
                            <tr><td class="p-1.5">Information & Communication Tech</td><td class="p-1.5 text-center">88</td><td class="p-1.5 text-center font-bold">A+</td><td class="p-1.5 text-right">5.0</td></tr>
                            <tr><td class="p-1.5">Physics / Economics</td><td class="p-1.5 text-center">172</td><td class="p-1.5 text-center font-bold">A+</td><td class="p-1.5 text-right">5.0</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="p-2.5 rounded-lg bg-emerald-50 border border-emerald-200 flex justify-between items-center text-xs">
                    <span class="font-bold text-emerald-950">Grade Point Average (GPA):</span>
                    <span class="text-base font-black text-emerald-700 font-mono" x-text="gpa"></span>
                </div>

                <div class="flex justify-between items-end pt-3 border-t">
                    <span class="text-[9px] text-slate-500">Date of Publication: 08-02-2023</span>
                    <span class="border-t border-slate-700 px-4 pt-0.5 text-[9px] font-bold">Controller of Examinations</span>
                </div>
            </div>
        </div>

    </div>

    @if(isset($history) && count($history) > 0)
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-3 no-print">
            <h4 class="text-xs font-extrabold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-pink-600"></i>
                <span>সাম্প্রতিক তৈরি করা মার্কশিটসমূহ</span>
            </h4>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-semibold">
                            <th class="pb-2">তারিখ</th>
                            <th class="pb-2">রোল নং</th>
                            <th class="pb-2">শিক্ষার্থীর নাম</th>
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
                                    <a href="{{ route('maker.marksheet.print', $rec->id) }}" target="_blank" class="px-3 py-1 bg-pink-50 hover:bg-pink-100 text-pink-700 rounded-lg font-bold text-[11px] transition inline-flex items-center gap-1">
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
    .print-cert { position: absolute !important; left: 0 !important; top: 0 !important; width: 100% !important; border: 2px solid #000 !important; }
    .no-print { display: none !important; }
}
</style>
@endsection
