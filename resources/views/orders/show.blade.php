@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600 transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>ড্যাশবোর্ডে ফিরে যান</span>
        </a>
        <div class="flex items-center gap-2">
            <span class="text-xs px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-bold border border-blue-200">
                {{ $service->category->name ?? 'অনলাইন সেবা' }}
            </span>
            @if($service->delivery_time || $service->estimated_minutes)
                <span class="text-xs px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-semibold flex items-center gap-1">
                    <i class="fa-regular fa-clock text-[10px] text-blue-600"></i>
                    <span>কাউন্টডাউন: {{ $service->estimated_minutes ?? 20 }} মিনিট {{ $service->delivery_time ? "({$service->delivery_time})" : '' }}</span>
                </span>
            @endif
        </div>
    </div>

    <!-- Admin Custom Notice Banner ("kontay ki lekha dibe") -->
    @if(!empty($service->notice))
        <div class="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-amber-50 to-orange-50 border-2 border-amber-300 text-amber-900 shadow-xs flex items-start gap-3.5">
            <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-sm mt-0.5">
                <i class="fa-solid fa-bullhorn text-sm"></i>
            </div>
            <div class="space-y-0.5">
                <h4 class="font-bold text-xs uppercase tracking-wider text-amber-950 flex items-center gap-2">
                    <span>বিশেষ নির্দেশনা ও জরুরি নোটিশ</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-ping"></span>
                </h4>
                <p class="text-xs sm:text-sm font-medium leading-relaxed text-amber-900">
                    {{ $service->notice }}
                </p>
            </div>
        </div>
    @endif

    <!-- Order Card -->
    <div class="bg-white p-7 sm:p-9 rounded-3xl border border-slate-100 shadow-sm space-y-6">
        
        <div class="flex items-start justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span>{{ $service->name }}</span>
                    @if($user->isVip())
                        <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 text-[10px] font-black border border-amber-200">VIP RATE</span>
                    @endif
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $service->description ?? 'প্রয়োজনীয় সঠিক তথ্য পূরণ করে সাবমিট করুন। অ্যাডমিন ফাইল প্রস্তুত করে আপলোড করবেন।' }}
                </p>
            </div>
            <div class="text-right shrink-0">
                <span class="text-[11px] text-slate-400 block font-medium">নির্ধারিত সার্ভিস ফি</span>
                <span class="text-3xl font-black text-blue-600 font-sans tracking-tight">৳ {{ number_format($price, 2) }}</span>
            </div>
        </div>

        <!-- Strict Balance Indicator & Warning -->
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
                        <p class="font-bold text-emerald-950">ব্যালেন্স পর্যাপ্ত রয়েছে</p>
                        <p class="text-emerald-700 mt-0.5">
                            আপনার ওয়ালেট ব্যালেন্স: <strong class="font-sans font-bold">৳ {{ number_format($user->balance, 2) }}</strong> (অর্ডার করার পর অবশিষ্ট থাকবে: ৳ {{ number_format($user->balance - $price, 2) }})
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

        <!-- Dynamic Form Fields -->
        <form action="{{ route('service.order', $service->slug) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            @if(!empty($service->input_fields))
                @foreach($service->input_fields as $field)
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">
                            {{ $field['label'] }}
                            @if(!empty($field['required']))
                                <span class="text-rose-500">*</span>
                            @endif
                        </label>

                        @if(($field['type'] ?? 'text') === 'file')
                            <div class="relative">
                                <input type="file" name="{{ $field['name'] }}" {{ !empty($field['required']) ? 'required' : '' }}
                                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200">
                            </div>
                        @elseif(($field['type'] ?? 'text') === 'textarea')
                            <textarea name="{{ $field['name'] }}" rows="3" placeholder="{{ $field['placeholder'] ?? 'বিস্তারিত তথ্য লিখুন...' }}" {{ !empty($field['required']) ? 'required' : '' }}
                                      class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"></textarea>
                        @elseif(($field['type'] ?? 'text') === 'date')
                            <input type="date" name="{{ $field['name'] }}" {{ !empty($field['required']) ? 'required' : '' }}
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                        @else
                            <input type="text" name="{{ $field['name'] }}" placeholder="{{ $field['placeholder'] ?? 'সঠিক তথ্য লিখুন' }}" {{ !empty($field['required']) ? 'required' : '' }}
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 font-medium">
                        @endif
                    </div>
                @endforeach
            @else
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">প্রয়োজনীয় তথ্য বা নম্বর দিন <span class="text-rose-500">*</span></label>
                    <textarea name="details" rows="3" required placeholder="প্রয়োজনীয় সকল তথ্য পরিষ্কারভাবে লিখুন..."
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"></textarea>
                </div>
            @endif

            <div class="pt-4">
                @if($hasBalance)
                    <button type="submit" 
                            class="w-full py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-black rounded-2xl text-sm transition shadow-lg shadow-blue-500/25 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>অর্ডার কনফার্ম করুন (ফি: ৳ {{ number_format($price, 2) }})</span>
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
