@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600 transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>ড্যাশবোর্ডে ফিরে যান</span>
        </a>
        <span class="text-xs px-3 py-1 rounded-full bg-purple-50 text-purple-700 font-bold border border-purple-200">
            যেকোনো স্পেশাল কাজ
        </span>
    </div>

    <!-- Order Header Notice -->
    <div class="p-5 rounded-2xl bg-gradient-to-r from-purple-50 to-indigo-50 border-2 border-purple-200 text-purple-950 flex items-start gap-4 shadow-xs">
        <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-purple-500/25">
            <i class="fa-solid fa-wand-magic-sparkles text-lg"></i>
        </div>
        <div class="space-y-1">
            <h3 class="font-black text-sm uppercase tracking-wide text-purple-950">যেকোনো কাজের কাস্টম রিকোয়েস্ট</h3>
            <p class="text-xs text-purple-900 leading-relaxed font-medium">
                তালিকায় নেই এমন যেকোনো কাজ—যেমন: ফটোশপ দিয়ে ছবি এডিট, ব্যাকগ্রাউন্ড চেঞ্জ, এনআইডি বা জন্ম নিবন্ধন সংশোধন ড্রাফট, জটিল টাইপিং, বা বিশেষ কোনো ডকুমেন্টের কাজ থাকলে এখানে বিস্তারিত লিখে ফাইলসহ অর্ডার দিন।
            </p>
        </div>
    </div>

    <!-- Order Card -->
    <div class="bg-white p-7 sm:p-9 rounded-3xl border border-slate-100 shadow-sm space-y-6">
        
        <div class="flex items-start justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">কাস্টম কাজের বিবরণ দিন</h2>
                <p class="text-xs text-slate-400 mt-1">অ্যাডমিন আপনার রিকোয়েস্ট পর্যালোচনা করে কাজ সম্পন্ন করে ডেলিভারি দেবেন।</p>
            </div>
            <div class="text-right shrink-0">
                <span class="text-[11px] text-slate-400 block font-medium">প্রারম্ভিক সার্ভিস ফি</span>
                <span class="text-3xl font-black text-purple-600 font-sans tracking-tight">৳ {{ number_format($price, 2) }}</span>
            </div>
        </div>

        <!-- Strict Balance Check -->
        @php
            $hasBalance = $user->hasSufficientBalance($price);
            $deficit = $price - (float)$user->balance;
        @endphp

        <div class="p-4 sm:p-5 rounded-2xl {{ $hasBalance ? 'bg-emerald-50/70 border border-emerald-200 text-emerald-900' : 'bg-rose-50 border-2 border-rose-300 text-rose-900' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div class="flex items-start sm:items-center gap-3">
                <div class="w-8 h-8 rounded-xl {{ $hasBalance ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }} flex items-center justify-center shrink-0">
                    <i class="fa-solid {{ $hasBalance ? 'fa-check' : 'fa-triangle-exclamation' }}"></i>
                </div>
                <div>
                    @if($hasBalance)
                        <p class="font-bold text-emerald-950">ওয়ালেটে পর্যাপ্ত ব্যালেন্স রয়েছে</p>
                        <p class="text-emerald-700 mt-0.5">
                            আপনার ওয়ালেট ব্যালেন্স: <strong class="font-sans font-bold">৳ {{ number_format($user->balance, 2) }}</strong>
                        </p>
                    @else
                        <p class="font-bold text-rose-950">অর্ডার করার জন্য পর্যাপ্ত ব্যালেন্স নেই!</p>
                        <p class="text-rose-800 mt-0.5">
                            আপনার বর্তমান ব্যালেন্স <strong class="font-sans">৳ {{ number_format($user->balance, 2) }}</strong>। অর্ডার কনফার্ম করতে আরও <strong class="font-sans font-bold text-rose-900">৳ {{ number_format($deficit, 2) }}</strong> ওয়ালেটে যোগ করতে হবে।
                        </p>
                    @endif
                </div>
            </div>

            @if(!$hasBalance)
                <button type="button" 
                        @click="openRecharge = true" 
                        class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs transition shadow-md shadow-rose-500/25 flex items-center justify-center gap-2 shrink-0">
                    <i class="fa-solid fa-wallet"></i>
                    <span>এখনই রিচার্জ করুন</span>
                </button>
            @endif
        </div>

        <!-- Custom Order Form -->
        <form action="{{ route('orders.custom.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    কাজের শিরোনাম / বিষয় <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="task_title" required placeholder="যেমন: ছবির ব্যাকগ্রাউন্ড সাদা করা ও সাইজ ঠিক করা" 
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    কাজের বিস্তারিত বিবরণ ও নির্দেশনা <span class="text-rose-500">*</span>
                </label>
                <textarea name="task_details" rows="4" required placeholder="কীভাবে কাজটি করে দিতে হবে, কী কী তথ্য লিখতে হবে বা বিশেষ কোনো শর্ত থাকলে বিস্তারিত লিখুন..." 
                          class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    প্রয়োজনীয় ডকুমেন্ট বা স্যাম্পল ফাইল (যদি থাকে)
                </label>
                <input type="file" name="attachment" 
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-purple-100 file:text-purple-700 hover:file:bg-purple-200">
                <p class="text-[11px] text-slate-400 mt-1">ছবি, পিডিএফ বা স্ক্যান কপি আপলোড করতে পারবেন (সর্বোচ্চ ১০ এমবি)।</p>
            </div>

            <div class="pt-4">
                @if($hasBalance)
                    <button type="submit" 
                            class="w-full py-4 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-black rounded-2xl text-sm transition shadow-lg shadow-purple-500/25 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>কাস্টম কাজের অর্ডার দিন (ফি: ৳ {{ number_format($price, 2) }})</span>
                    </button>
                @else
                    <button type="button" 
                            @click="openRecharge = true"
                            class="w-full py-4 bg-rose-500 hover:bg-rose-600 text-white font-black rounded-2xl text-sm transition shadow-lg shadow-rose-500/25 flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-lock"></i>
                        <span>অপর্যাপ্ত ব্যালেন্স — অর্ডার করতে রিচার্জ করুন</span>
                    </button>
                    <p class="text-[11px] text-center text-slate-400 mt-2">
                        অর্ডার কনফার্ম করার জন্য আপনার ওয়ালেটে নূন্যতম সার্ভিস মূল্য থাকতে হবে।
                    </p>
                @endif
            </div>
        </form>

    </div>

</div>
@endsection

