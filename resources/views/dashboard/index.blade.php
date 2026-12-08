@extends('layouts.app')

@section('content')
<div class="space-y-8" x-data="{ 
    activeCategory: 'all', 
    searchKeyword: '',
    matchService(name, catSlug) {
        if (this.activeCategory !== 'all' && this.activeCategory !== catSlug) return false;
        if (!this.searchKeyword) return true;
        return name.toLowerCase().includes(this.searchKeyword.toLowerCase());
    }
}" @search-services.window="searchKeyword = $event.detail">

    @php
        $hour = (int) date('H');
        if ($hour < 12) {
            $greeting = 'শুভ সকাল';
            $greetingIcon = 'fa-sun text-amber-500';
        } elseif ($hour < 16) {
            $greeting = 'শুভ দুপুর';
            $greetingIcon = 'fa-sun text-amber-400';
        } elseif ($hour < 19) {
            $greeting = 'শুভ বিকেল';
            $greetingIcon = 'fa-cloud-sun text-orange-400';
        } else {
            $greeting = 'শুভ রাত্রি';
            $greetingIcon = 'fa-moon text-indigo-400';
        }

        // Distinct icon & color mapping dictionary for each service
        $serviceIcons = [
            'phone_nid' => ['icon' => 'fa-phone-volume', 'bg' => 'from-blue-600 to-indigo-600', 'light' => 'bg-blue-50 text-blue-600 border-blue-200'],
            'phone_sv' => ['icon' => 'fa-server', 'bg' => 'from-cyan-600 to-blue-600', 'light' => 'bg-cyan-50 text-cyan-600 border-cyan-200'],
            'robi_airtel_server' => ['icon' => 'fa-tower-cell', 'bg' => 'from-rose-500 to-red-600', 'light' => 'bg-rose-50 text-rose-600 border-rose-200'],
            'bl_gp_server' => ['icon' => 'fa-signal', 'bg' => 'from-amber-500 to-orange-600', 'light' => 'bg-amber-50 text-amber-600 border-amber-200'],
            'unofficial_server_copy' => ['icon' => 'fa-shield-halved', 'bg' => 'from-purple-600 to-indigo-600', 'light' => 'bg-purple-50 text-purple-600 border-purple-200'],
            '10_13_17_diye_nid' => ['icon' => 'fa-id-card-clip', 'bg' => 'from-indigo-600 to-violet-600', 'light' => 'bg-indigo-50 text-indigo-600 border-indigo-200'],
            'form_birth_diye_nid' => ['icon' => 'fa-file-invoice', 'bg' => 'from-fuchsia-600 to-pink-600', 'light' => 'bg-fuchsia-50 text-fuchsia-600 border-fuchsia-200'],
            'all_diye_sign' => ['icon' => 'fa-signature', 'bg' => 'from-violet-600 to-purple-600', 'light' => 'bg-violet-50 text-violet-600 border-violet-200'],
            'nid_to_all_numbers' => ['icon' => 'fa-address-book', 'bg' => 'from-slate-700 to-slate-900', 'light' => 'bg-slate-100 text-slate-700 border-slate-300'],
            'gp_bio' => ['icon' => 'fa-fingerprint', 'bg' => 'from-blue-500 to-sky-600', 'light' => 'bg-sky-50 text-sky-600 border-sky-200'],
            'bl_bio' => ['icon' => 'fa-fingerprint', 'bg' => 'from-orange-500 to-amber-600', 'light' => 'bg-orange-50 text-orange-600 border-orange-200'],
            'robi_airtel_bio' => ['icon' => 'fa-fingerprint', 'bg' => 'from-red-600 to-rose-600', 'light' => 'bg-red-50 text-red-600 border-red-200'],
            'teletalk_bio' => ['icon' => 'fa-fingerprint', 'bg' => 'from-emerald-600 to-teal-600', 'light' => 'bg-emerald-50 text-emerald-600 border-emerald-200'],
            'sim_on_radio_location' => ['icon' => 'fa-radio', 'bg' => 'from-amber-600 to-yellow-500', 'light' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'sim_off_last_location' => ['icon' => 'fa-location-crosshairs', 'bg' => 'from-orange-600 to-red-500', 'light' => 'bg-orange-50 text-orange-700 border-orange-200'],
            'sim_on_pinpoint' => ['icon' => 'fa-crosshairs', 'bg' => 'from-teal-600 to-cyan-600', 'light' => 'bg-teal-50 text-teal-700 border-teal-200'],
            'cid_sim_on' => ['icon' => 'fa-user-secret', 'bg' => 'from-purple-700 to-indigo-800', 'light' => 'bg-purple-50 text-purple-700 border-purple-200'],
            'phone_to_imei' => ['icon' => 'fa-mobile-screen', 'bg' => 'from-slate-600 to-slate-800', 'light' => 'bg-slate-50 text-slate-700 border-slate-200'],
            'imei_to_active_number' => ['icon' => 'fa-satellite-dish', 'bg' => 'from-indigo-600 to-blue-700', 'light' => 'bg-indigo-50 text-indigo-700 border-indigo-200'],
            'imei_full_package' => ['icon' => 'fa-box-archive', 'bg' => 'from-blue-600 to-indigo-800', 'light' => 'bg-blue-50 text-blue-800 border-blue-200'],
            'birth_reg_v1' => ['icon' => 'fa-certificate', 'bg' => 'from-emerald-600 to-teal-600', 'light' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'birth_reg_v2' => ['icon' => 'fa-file-shield', 'bg' => 'from-teal-600 to-emerald-700', 'light' => 'bg-teal-50 text-teal-700 border-teal-200'],
            'nid_card_maker' => ['icon' => 'fa-id-card', 'bg' => 'from-indigo-600 to-blue-600', 'light' => 'bg-indigo-50 text-indigo-700 border-indigo-200'],
            'smart_card_maker' => ['icon' => 'fa-credit-card', 'bg' => 'from-violet-600 to-fuchsia-600', 'light' => 'bg-violet-50 text-violet-700 border-violet-200'],
            'tin_certificate' => ['icon' => 'fa-receipt', 'bg' => 'from-amber-500 to-orange-600', 'light' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'trade_license' => ['icon' => 'fa-building-columns', 'bg' => 'from-blue-700 to-indigo-700', 'light' => 'bg-blue-50 text-blue-700 border-blue-200'],
            'marksheet_maker' => ['icon' => 'fa-graduation-cap', 'bg' => 'from-purple-600 to-pink-600', 'light' => 'bg-purple-50 text-purple-700 border-purple-200'],
            'vaccine_card' => ['icon' => 'fa-syringe', 'bg' => 'from-rose-600 to-pink-600', 'light' => 'bg-rose-50 text-rose-700 border-rose-200'],
            'signature_maker' => ['icon' => 'fa-pen-fancy', 'bg' => 'from-emerald-600 to-green-600', 'light' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'bl_verify' => ['icon' => 'fa-circle-check', 'bg' => 'from-teal-600 to-cyan-600', 'light' => 'bg-teal-50 text-teal-700 border-teal-200'],
        ];
    @endphp

    <!-- TOP HEADER: ANIMATED GREETING & AMBIENT BAR -->
    <div class="relative overflow-hidden bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white p-7 sm:p-9 rounded-3xl shadow-xl border border-indigo-900/50">
        <!-- Glowing background orbs -->
        <div class="absolute -right-10 -top-10 w-64 h-64 rounded-full bg-indigo-500/20 blur-3xl pointer-events-none animate-pulse"></div>
        <div class="absolute right-1/3 -bottom-10 w-52 h-52 rounded-full bg-purple-500/20 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-[11px] font-bold text-indigo-200 border border-white/10">
                        <i class="fa-solid {{ $greetingIcon }}"></i>
                        <span>{{ $greeting }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-extrabold border border-emerald-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                        সার্ভার অনলাইন
                    </span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white flex items-center gap-3">
                    <span>{{ $user->shop_name ?? 'সহজ সেবা পয়েন্ট' }}</span>
                    <span class="text-xs px-2.5 py-0.5 rounded-lg bg-amber-400/20 text-amber-300 font-extrabold border border-amber-400/30">
                        {{ $user->isVip() ? 'VIP SHOP' : 'PRO' }}
                    </span>
                </h2>
                <p class="text-xs text-indigo-200/80 font-medium mt-1">
                    আজকের তারিখ: <strong class="text-white">{{ date('d F, Y') }}</strong> • ৩২টি স্বয়ংক্রিয় সেবা সক্রিয় রয়েছে
                </p>
            </div>

            <!-- Header Quick Actions -->
            <div class="flex items-center gap-3">
                <a href="{{ route('orders.history') }}" 
                   class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white rounded-2xl text-xs font-bold transition backdrop-blur-md border border-white/15 flex items-center gap-2 transform hover:scale-105">
                    <i class="fa-solid fa-clock-rotate-left text-indigo-300"></i>
                    <span>কাজের হিস্টোরি</span>
                </a>
                <button @click="openRecharge = true" 
                        class="px-5 py-2.5 bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 hover:from-amber-600 hover:to-orange-600 text-white rounded-2xl text-xs font-black transition shadow-lg shadow-orange-500/30 flex items-center gap-2 transform hover:scale-105">
                    <i class="fa-solid fa-bolt"></i>
                    <span>ব্যালেন্স রিচার্জ</span>
                </button>
            </div>
        </div>

        <!-- Marquee Announcement -->
        @if(count($notices) > 0)
            <div class="mt-6 pt-4 border-t border-white/10 flex items-center gap-3 text-xs text-indigo-100">
                <span class="px-2 py-0.5 bg-rose-500 text-white font-black rounded-lg text-[10px] uppercase shrink-0">
                    জরুরি নোটিশ
                </span>
                <div class="overflow-hidden whitespace-nowrap flex-1">
                    <div class="inline-block animate-marquee font-medium">
                        @foreach($notices as $n)
                            <span class="mr-12"><i class="fa-solid fa-circle-info mr-1 text-amber-300"></i> {{ $n->message }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- ROW 1: PROFESSIONAL SMART WALLET & 4 CLEAN FINTECH KPI TILES -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- WALLET CARD (Clean Royal Executive Fintech) -->
        <div class="lg:col-span-5 bg-gradient-to-br from-indigo-700 via-indigo-800 to-slate-900 text-white p-7 rounded-3xl relative overflow-hidden flex flex-col justify-between shadow-xl transition transform hover:scale-[1.01] border border-indigo-500/30">
            <div class="absolute -right-8 -top-8 w-44 h-44 rounded-full bg-indigo-500/20 blur-2xl pointer-events-none"></div>
            <div class="absolute -left-8 -bottom-8 w-36 h-36 rounded-full bg-purple-500/20 blur-xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white text-base shadow-sm">
                            <i class="fa-solid fa-wallet"></i>
                        </span>
                        <div>
                            <span class="text-xs font-black uppercase tracking-wider text-indigo-100 block">স্মার্ট ওয়ালেট</span>
                            <span class="text-[10px] text-indigo-200">Live Balance</span>
                        </div>
                    </div>
                    <span class="text-xs px-3 py-1 rounded-full bg-white/20 backdrop-blur-md font-black text-white shadow-sm border border-white/30 flex items-center gap-1.5">
                        <i class="fa-solid fa-crown text-amber-300 text-xs"></i>
                        <span>{{ $user->isVip() ? 'VIP মেম্বার' : 'সাধারণ গ্রাহক' }}</span>
                    </span>
                </div>

                <div class="mt-6">
                    <span class="text-xs text-indigo-200 font-semibold">ব্যবহারযোগ্য মোট ব্যালেন্স:</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span class="text-4xl sm:text-5xl font-black tracking-tight font-sans text-white drop-shadow-sm">
                            ৳ {{ number_format($user->balance, 2) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons inside Wallet -->
            <div class="mt-7 grid grid-cols-2 gap-3 pt-2 relative z-10">
                <button @click="openRecharge = true" 
                        class="py-3 px-4 bg-white hover:bg-slate-100 text-indigo-900 font-black rounded-2xl text-xs transition flex items-center justify-center gap-2 shadow-lg shadow-black/15 transform active:scale-95">
                    <i class="fa-solid fa-circle-plus text-indigo-600 text-sm"></i>
                    <span>রিচার্জ করুন</span>
                </button>
                <a href="{{ route('wallet.ledger') }}" 
                   class="py-3 px-4 bg-white/15 hover:bg-white/25 text-white border border-white/25 font-bold rounded-2xl text-xs transition flex items-center justify-center gap-2 backdrop-blur-md transform active:scale-95">
                    <i class="fa-solid fa-receipt text-sm"></i>
                    <span>লেনদেন বিবরণী</span>
                </a>
            </div>
        </div>

        <!-- 4 KPI TILES (Clean High-Contrast Professional Cards) -->
        <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-4">
            
            <!-- Tile 1: সর্বমোট অর্ডার -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-slate-300 flex flex-col justify-between group">
                <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center text-lg mb-3 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <div>
                    <p class="text-3xl font-black text-slate-900 tracking-tight font-sans">{{ $totalOrders }}</p>
                    <p class="text-xs font-bold text-slate-700 mt-1">সর্বমোট কাজ</p>
                    <p class="text-[10px] text-slate-400 font-semibold">Total Orders</p>
                </div>
            </div>

            <!-- Tile 2: পেন্ডিং কাজ -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-slate-300 flex flex-col justify-between group">
                <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center text-lg mb-3 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <div>
                    <p class="text-3xl font-black text-amber-600 tracking-tight font-sans">{{ $pendingOrders }}</p>
                    <p class="text-xs font-bold text-slate-700 mt-1">পেন্ডিং অর্ডার</p>
                    <p class="text-[10px] text-amber-500 font-semibold">In Progress</p>
                </div>
            </div>

            <!-- Tile 3: সম্পন্ন কাজ -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-slate-300 flex flex-col justify-between group">
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-lg mb-3 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <p class="text-3xl font-black text-emerald-600 tracking-tight font-sans">{{ $completedOrders }}</p>
                    <p class="text-xs font-bold text-slate-700 mt-1">সম্পন্ন কাজ</p>
                    <p class="text-[10px] text-emerald-600 font-semibold">100% Delivery</p>
                </div>
            </div>

            <!-- Tile 4: আজকের কাজ -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:border-slate-300 flex flex-col justify-between group">
                <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center text-lg mb-3 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-bolt-lightning"></i>
                </div>
                <div>
                    <p class="text-3xl font-black text-blue-600 tracking-tight font-sans">{{ $todayOrders }}</p>
                    <p class="text-xs font-bold text-slate-700 mt-1">আজকের সার্ভিস</p>
                    <p class="text-[10px] text-blue-500 font-semibold">Today's Activity</p>
                </div>
            </div>

        </div>
    </div>

    <!-- ROW 2: COLORFUL QUICK LAUNCHER TILES -->
    <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-md space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-black text-slate-900 text-lg flex items-center gap-2">
                    <i class="fa-solid fa-wand-magic-sparkles text-indigo-600"></i>
                    <span>জনপ্রিয় ইনস্ট্যান্ট সার্ভিসসমূহ</span>
                </h3>
                <p class="text-xs text-slate-500">১-ক্লিকে ফর্ম ও অফিশিয়াল মেকারে প্রবেশ করুন</p>
            </div>
            <button @click="activeCategory = 'all'" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition">
                সবগুলো রিসেট করুন
            </button>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3.5 pt-1">
            
            <!-- Launcher 1: হুবহু NID মেকার -->
            <a href="{{ route('maker.nid') }}" 
               class="p-4 rounded-2xl bg-gradient-to-b from-indigo-50/80 to-white hover:from-indigo-100 border border-indigo-200/80 hover:border-indigo-400 flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-1 shadow-sm group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-blue-600 text-white flex items-center justify-center text-xl mb-2.5 shadow-md shadow-indigo-500/25 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <span class="font-black text-xs text-slate-900">NID কার্ড মেকার</span>
                <span class="text-[10px] font-bold text-indigo-600 mt-0.5">হুবহু সরকারি কপি</span>
            </a>

            <!-- Launcher 2: জন্ম নিবন্ধন V1 -->
            <a href="{{ route('maker.birth_v1') }}" 
               class="p-4 rounded-2xl bg-gradient-to-b from-emerald-50/80 to-white hover:from-emerald-100 border border-emerald-200/80 hover:border-emerald-400 flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-1 shadow-sm group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-600 text-white flex items-center justify-center text-xl mb-2.5 shadow-md shadow-emerald-500/25 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-certificate"></i>
                </div>
                <span class="font-black text-xs text-slate-900">জন্ম নিবন্ধন V1</span>
                <span class="text-[10px] font-bold text-emerald-600 mt-0.5">১৭ ডিজিট সনদ</span>
            </a>

            <!-- Launcher 3: ই-ট্রেড লাইসেন্স -->
            <a href="{{ route('maker.trade') }}" 
               class="p-4 rounded-2xl bg-gradient-to-b from-blue-50/80 to-white hover:from-blue-100 border border-blue-200/80 hover:border-blue-400 flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-1 shadow-sm group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-700 to-indigo-800 text-white flex items-center justify-center text-xl mb-2.5 shadow-md shadow-blue-600/25 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
                <span class="font-black text-xs text-slate-900">ট্রেড লাইসেন্স</span>
                <span class="text-[10px] font-bold text-blue-700 mt-0.5">DNCC / DSCC</span>
            </a>

            <!-- Launcher 4: বায়োমেট্রিক সিম -->
            <button @click="activeCategory = 'biometric-verification'" 
                    class="p-4 rounded-2xl bg-gradient-to-b from-amber-50/80 to-white hover:from-amber-100 border border-amber-200/80 hover:border-amber-400 flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-1 shadow-sm group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-600 text-white flex items-center justify-center text-xl mb-2.5 shadow-md shadow-amber-500/25 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-fingerprint"></i>
                </div>
                <span class="font-black text-xs text-slate-900">বায়োমেট্রিক সিম</span>
                <span class="text-[10px] font-bold text-amber-700 mt-0.5">GP/BL/Robi</span>
            </button>

            <!-- Launcher 5: লোকেশন ট্র্যাকিং -->
            <button @click="activeCategory = 'location-tracking'" 
                    class="p-4 rounded-2xl bg-gradient-to-b from-teal-50/80 to-white hover:from-teal-100 border border-teal-200/80 hover:border-teal-400 flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-1 shadow-sm group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-teal-600 to-cyan-600 text-white flex items-center justify-center text-xl mb-2.5 shadow-md shadow-teal-500/25 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-tower-broadcast"></i>
                </div>
                <span class="font-black text-xs text-slate-900">টাওয়ার লোকেশন</span>
                <span class="text-[10px] font-bold text-teal-700 mt-0.5">পিন পয়েন্ট ট্র্যাকিং</span>
            </button>

            <!-- Launcher 6: স্মার্ট কার্ড মেকার -->
            <a href="{{ route('maker.smart_card') }}" 
               class="p-4 rounded-2xl bg-gradient-to-b from-purple-50/80 to-white hover:from-purple-100 border border-purple-200/80 hover:border-purple-400 flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-1 shadow-sm group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-purple-600 to-pink-600 text-white flex items-center justify-center text-xl mb-2.5 shadow-md shadow-purple-500/25 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <span class="font-black text-xs text-slate-900">স্মার্ট কার্ড</span>
                <span class="text-[10px] font-bold text-purple-700 mt-0.5">নতুন চিপ কার্ড</span>
            </a>

        </div>
    </div>

    <!-- ROW 3: FULL SERVICE DIRECTORY WITH VIBRANT CARDS & CUSTOM ICONS -->
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span>সকল অনলাইন সেবাসমূহ (৩২টি সার্ভিস)</span>
                </h3>
                <p class="text-xs text-slate-500 font-medium">নিখুঁত সেবা পেতে নির্দিষ্ট সার্ভিসে ক্লিক করে অর্ডার বা জেনারেট করুন</p>
            </div>

            <!-- Filter Buttons -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs">
                <button @click="activeCategory = 'all'" 
                        :class="activeCategory === 'all' ? 'bg-indigo-600 text-white font-bold shadow-md shadow-indigo-500/20' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                        class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap">
                    সকল সার্ভিস
                </button>
                @foreach($categories as $cat)
                    <button @click="activeCategory = '{{ $cat->slug }}'" 
                            :class="activeCategory === '{{ $cat->slug }}' ? 'bg-indigo-600 text-white font-bold shadow-md shadow-indigo-500/20' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap">
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>
        </div>

        @foreach($categories as $category)
            <div class="space-y-3.5" x-show="activeCategory === 'all' || activeCategory === '{{ $category->slug }}'">
                
                <!-- Category Heading Ribbon -->
                <div class="flex items-center justify-between px-5 py-3 rounded-2xl border shadow-xs {{ $category->slug === 'phone-to-nid' ? 'bg-blue-50/70 border-blue-200 text-blue-900' : ($category->slug === 'nid-and-sign' ? 'bg-purple-50/70 border-purple-200 text-purple-900' : ($category->slug === 'biometric-verification' ? 'bg-emerald-50/70 border-emerald-200 text-emerald-900' : ($category->slug === 'location-tracking' ? 'bg-amber-50/70 border-amber-200 text-amber-900' : 'bg-rose-50/70 border-rose-200 text-rose-900'))) }}">
                    <div class="flex items-center gap-3">
                        <span class="w-3.5 h-3.5 rounded-full {{ $category->slug === 'phone-to-nid' ? 'bg-blue-600' : ($category->slug === 'nid-and-sign' ? 'bg-purple-600' : ($category->slug === 'biometric-verification' ? 'bg-emerald-600' : ($category->slug === 'location-tracking' ? 'bg-amber-600' : 'bg-rose-600'))) }}"></span>
                        <h4 class="font-black text-sm">{{ $category->name }}</h4>
                    </div>
                    <span class="text-[11px] px-3 py-0.5 rounded-xl bg-white border border-slate-200 font-black font-mono">
                        {{ count($category->services) }}টি সেবা
                    </span>
                </div>

                <!-- Grid of Beautiful Service Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach($category->services as $service)
                        @php
                            $cfg = $serviceIcons[$service->slug] ?? ['icon' => 'fa-bolt', 'bg' => 'from-indigo-600 to-blue-600', 'light' => 'bg-indigo-50 text-indigo-700 border-indigo-200'];
                        @endphp

                        <div x-show="matchService('{{ $service->name }}', '{{ $category->slug }}')"
                             class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:border-indigo-300 flex flex-col justify-between group">
                            
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    
                                    <!-- Distinct Gradient Icon Container -->
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr {{ $cfg['bg'] }} text-white flex items-center justify-center text-xl shadow-md group-hover:scale-110 transition-transform">
                                        <i class="fa-solid {{ $cfg['icon'] }}"></i>
                                    </div>

                                    @if(!$service->is_active)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-50 text-amber-700 border border-amber-200 uppercase flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            আপকামিং
                                        </span>
                                    @elseif($service->type === 'auto')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200 uppercase flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            অটো মেকার
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-blue-50 text-blue-700 border border-blue-200 uppercase flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                            ম্যানুয়াল
                                        </span>
                                    @endif
                                </div>

                                <h5 class="font-extrabold text-slate-900 text-sm mt-4 group-hover:text-indigo-600 transition-colors">
                                    {{ $service->name }}
                                </h5>
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                    {{ $service->description ?? 'অফিশিয়াল নির্ভুল প্রসেসিং ও হাই কোয়ালিটি রেজাল্ট ফাইল ডেলিভারি।' }}
                                </p>
                            </div>

                            <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] text-slate-400 block font-bold">সার্ভিস ফি</span>
                                    <div class="flex items-baseline gap-1.5">
                                        <span class="text-base font-black text-slate-900 font-sans">
                                            ৳ {{ $user->isVip() ? number_format($service->vip_price, 0) : number_format($service->regular_price, 0) }}
                                        </span>
                                        @if($user->isVip() && $service->regular_price > $service->vip_price)
                                            <span class="text-[10px] line-through text-slate-400 font-sans">৳{{ number_format($service->regular_price, 0) }}</span>
                                        @endif
                                    </div>
                                </div>

                                @if(!$service->is_active)
                                    <span class="px-4 py-2 bg-amber-50 text-amber-700 border border-amber-200 rounded-xl text-xs font-bold flex items-center gap-1.5 cursor-not-allowed">
                                        <i class="fa-regular fa-clock text-[10px]"></i>
                                        <span>শীঘ্রই আসছে</span>
                                    </span>
                                @elseif($service->type === 'auto' && $service->route_name)
                                    <a href="{{ route($service->route_name) }}" 
                                       class="px-4 py-2 bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-700 text-white rounded-xl text-xs font-bold transition shadow-sm shadow-rose-500/20 flex items-center gap-1.5 transform active:scale-95">
                                        <span>মেক করুন</span>
                                        <i class="fa-solid fa-wand-magic-sparkles text-[10px]"></i>
                                    </a>
                                @else
                                    <a href="{{ route('service.show', $service->slug) }}" 
                                       class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm shadow-indigo-500/20 flex items-center gap-1.5 transform active:scale-95">
                                        <span>অর্ডার দিন</span>
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
