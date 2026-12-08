@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.dashboard') }}" class="text-xs text-indigo-400 hover:text-indigo-300 font-bold transition">&larr; কন্ট্রোল সেন্টার</a>
        </div>
        <h2 class="text-2xl font-black text-white tracking-tight mt-1">পেমেন্ট ও সাপোর্ট সেটিংস</h2>
        <p class="text-xs text-slate-400 font-medium mt-0.5">বিকাশ, নগদ, রকেট নম্বর এবং WhatsApp/Telegram হেল্পলাইন এখান থেকে পরিবর্তন করুন</p>
    </div>

    <div class="admin-card bg-slate-900 rounded-3xl border border-slate-800 shadow-xl p-6 sm:p-8">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6 text-xs">
            @csrf

            <div class="space-y-4">
                <h3 class="text-sm font-black text-white border-b border-slate-800 pb-2.5 flex items-center gap-2">
                    <i class="fa-solid fa-money-bill-wave text-emerald-400"></i>
                    <span>মোবাইল ব্যাংকিং পার্সোনাল নম্বরসমূহ</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold text-pink-400 mb-1.5">bKash Personal নম্বর <span class="text-rose-400">*</span></label>
                        <input type="text" name="bkash_number" value="{{ old('bkash_number', $settings['bkash_number']) }}" required
                               class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-mono font-bold text-white focus:outline-none focus:border-pink-500">
                    </div>
                    <div>
                        <label class="block font-bold text-orange-400 mb-1.5">Nagad Personal নম্বর <span class="text-rose-400">*</span></label>
                        <input type="text" name="nagad_number" value="{{ old('nagad_number', $settings['nagad_number']) }}" required
                               class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-mono font-bold text-white focus:outline-none focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block font-bold text-purple-400 mb-1.5">Rocket Personal নম্বর <span class="text-rose-400">*</span></label>
                        <input type="text" name="rocket_number" value="{{ old('rocket_number', $settings['rocket_number']) }}" required
                               class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-mono font-bold text-white focus:outline-none focus:border-purple-500">
                    </div>
                </div>
            </div>

            <div class="space-y-4 pt-2">
                <h3 class="text-sm font-black text-white border-b border-slate-800 pb-2.5 flex items-center gap-2">
                    <i class="fa-solid fa-headset text-sky-400"></i>
                    <span>সাপোর্ট ও হেল্পলাইন</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-emerald-400 mb-1.5">WhatsApp নম্বর <span class="text-rose-400">*</span></label>
                        <input type="text" name="support_whatsapp" value="{{ old('support_whatsapp', $settings['support_whatsapp']) }}" required
                               placeholder="01XXXXXXXXX"
                               class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-mono font-bold text-white focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block font-bold text-sky-400 mb-1.5">Telegram ইউজারনেম (@ ছাড়া) <span class="text-rose-400">*</span></label>
                        <input type="text" name="support_telegram" value="{{ old('support_telegram', $settings['support_telegram']) }}" required
                               placeholder="ShohozShebaSupport"
                               class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-mono font-bold text-white focus:outline-none focus:border-sky-500">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">ওয়ালেট রিচার্জ নির্দেশনা নোট</label>
                    <textarea name="recharge_note" rows="2"
                              class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-indigo-500">{{ old('recharge_note', $settings['recharge_note']) }}</textarea>
                </div>
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-500 hover:to-blue-500 text-white font-black rounded-xl text-xs transition shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>সেটিংস সংরক্ষণ করুন</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
