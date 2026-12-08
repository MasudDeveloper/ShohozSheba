<!DOCTYPE html>
<html lang="bn" class="h-full bg-slate-900" x-data="adminRealtime()">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'সুপার অ্যাডমিন কমান্ড সেন্টার • সহজ সেবা' }}</title>
    
    <!-- Google Fonts: Hind Siliguri (Bangla) & Inter (English) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body h-full bg-slate-950 text-slate-100 antialiased font-sans flex overflow-hidden">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="mobileSidebarOpen" 
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/80 backdrop-blur-xs z-40 lg:hidden" 
         @click="mobileSidebarOpen = false" 
         style="display: none;"></div>

    <!-- DEDICATED SUPER ADMIN SIDEBAR -->
    <aside :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="admin-sidebar fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 border-r border-slate-800 flex flex-col transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 shadow-2xl">
        
        <!-- Brand Header (HQ Portal) -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-slate-800 bg-slate-950/60">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-rose-600 via-purple-600 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-600/40 font-black text-xl">
                    <i class="fa-solid fa-shield-halved text-base"></i>
                </div>
                <div>
                    <h1 class="font-black text-base text-white tracking-tight flex items-center gap-1.5">
                        <span>সহজ সেবা HQ</span>
                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    </h1>
                    <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded bg-rose-500/25 text-rose-300 border border-rose-500/40">
                        SUPER ADMIN PANEL
                    </span>
                </div>
            </a>
            <button @click="mobileSidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5 text-xs font-semibold">
            
            <div class="px-3 pb-2 text-[11px] font-black uppercase tracking-wider text-slate-400">
                মূল কন্ট্রোল সেন্টার
            </div>

            <!-- Overview Dashboard -->
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center justify-between px-3.5 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-black shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white' : 'bg-slate-800 text-indigo-400' }} flex items-center justify-center text-xs">
                        <i class="fa-solid fa-gauge-high"></i>
                    </span>
                    <span>ড্যাশবোর্ড ওভারভিউ</span>
                </div>
            </a>

            <!-- Shopkeepers Management -->
            <a href="{{ route('admin.shopkeepers.index') }}" 
               class="flex items-center justify-between px-3.5 py-3 rounded-xl transition {{ request()->routeIs('admin.shopkeepers*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-black shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg {{ request()->routeIs('admin.shopkeepers*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-blue-400' }} flex items-center justify-center text-xs">
                        <i class="fa-solid fa-users-gear"></i>
                    </span>
                    <span>দোকানদার ব্যবস্থাপনা</span>
                </div>
            </a>

            <!-- Recharges Approval -->
            @php
                $pendingRechargesBadge = \App\Models\WalletRecharge::where('status', 'pending')->count();
                $pendingOrdersBadge = \App\Models\Order::where('status', 'pending')->count();
            @endphp

            <a href="{{ route('admin.recharges.index') }}" 
               class="flex items-center justify-between px-3.5 py-3 rounded-xl transition {{ request()->routeIs('admin.recharges*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-black shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg {{ request()->routeIs('admin.recharges*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-amber-400' }} flex items-center justify-center text-xs">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                    </span>
                    <span>রিচার্জ অনুমোদন</span>
                </div>
                <span x-show="pendingRecharges > 0" x-text="pendingRecharges" class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-400 text-slate-950 shadow-sm animate-pulse" style="{{ $pendingRechargesBadge > 0 ? '' : 'display: none;' }}">
                    {{ $pendingRechargesBadge }}
                </span>
            </a>

            <!-- Service Orders Fulfillment -->
            <a href="{{ route('admin.orders.index') }}" 
               class="flex items-center justify-between px-3.5 py-3 rounded-xl transition {{ request()->routeIs('admin.orders*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-black shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg {{ request()->routeIs('admin.orders*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-rose-400' }} flex items-center justify-center text-xs">
                        <i class="fa-solid fa-list-check"></i>
                    </span>
                    <span>অর্ডার ফুলফিলমেন্ট</span>
                </div>
                <span x-show="pendingOrders > 0" x-text="pendingOrders" class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white shadow-sm animate-pulse" style="{{ $pendingOrdersBadge > 0 ? '' : 'display: none;' }}">
                    {{ $pendingOrdersBadge }}
                </span>
            </a>

            <div class="pt-4 px-3 pb-2 text-[11px] font-black uppercase tracking-wider text-slate-400">
                কনফিগারেশন ও সার্ভিস
            </div>

            <!-- Dedicated Clone Services Control -->
            <a href="{{ route('admin.clones.index') }}" 
               class="flex items-center justify-between px-3.5 py-3 rounded-xl transition {{ request()->routeIs('admin.clones*') ? 'bg-gradient-to-r from-rose-600 to-pink-600 text-white font-black shadow-lg shadow-rose-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg {{ request()->routeIs('admin.clones*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-rose-400' }} flex items-center justify-center text-xs">
                        <i class="fa-solid fa-stamp"></i>
                    </span>
                    <span>ক্লোন সার্ভিস কন্ট্রোল</span>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-rose-500/20 text-rose-300 border border-rose-500/30">নিজস্ব</span>
            </a>

            <!-- Services, Pricing & Live Notice Control -->
            <a href="{{ route('admin.services.index') }}" 
               class="flex items-center justify-between px-3.5 py-3 rounded-xl transition {{ request()->routeIs('admin.services*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-black shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg {{ request()->routeIs('admin.services*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-purple-400' }} flex items-center justify-center text-xs">
                        <i class="fa-solid fa-sliders"></i>
                    </span>
                    <span>সার্ভিস ও নোটিশ কন্ট্রোল</span>
                </div>
            </a>

            <!-- Payment & Support Settings -->
            <a href="{{ route('admin.settings.index') }}" 
               class="flex items-center justify-between px-3.5 py-3 rounded-xl transition {{ request()->routeIs('admin.settings*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-black shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg {{ request()->routeIs('admin.settings*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-emerald-400' }} flex items-center justify-center text-xs">
                        <i class="fa-solid fa-gear"></i>
                    </span>
                    <span>পেমেন্ট ও সাপোর্ট সেটিংস</span>
                </div>
            </a>

            <!-- Switch to Shopkeeper Storefront -->
            <div class="pt-4 px-3 pb-2 text-[11px] font-black uppercase tracking-wider text-slate-400">
                পোর্টাল সুইচ
            </div>

            <a href="{{ route('dashboard') }}" 
               class="flex items-center justify-between px-3.5 py-3 rounded-xl transition text-slate-300 bg-slate-800/60 border border-slate-700/80 hover:bg-slate-800 hover:text-white">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-store"></i>
                    </span>
                    <span>দোকানদার ভিউতে যান</span>
                </div>
                <i class="fa-solid fa-arrow-up-right-from-square text-xs text-slate-400"></i>
            </a>

        </nav>

        <!-- Admin Profile Pill Footer -->
        <div class="p-4 border-t border-slate-800 bg-slate-950/60 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-rose-500 to-amber-500 text-white flex items-center justify-center font-black text-sm shadow-md">
                    A
                </div>
                <div class="truncate">
                    <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                    <p class="text-[10px] text-rose-400 font-bold">Head Administrator</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="p-2 text-slate-400 hover:text-rose-400 transition" title="লগআউট">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN ADMIN CONTENT WRAPPER -->
    <div class="admin-bg-base flex-1 flex flex-col h-full overflow-hidden bg-slate-950">
        
        <!-- TOP EXECUTIVE NAVBAR -->
        <header class="admin-header h-16 sm:h-20 bg-slate-900 border-b border-slate-800 px-3 sm:px-6 lg:px-8 flex items-center justify-between gap-2 shrink-0 z-30 shadow-md">
            
            <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                <button @click="mobileSidebarOpen = true" class="lg:hidden text-slate-400 hover:text-white p-2 -ml-1">
                    <i class="fa-solid fa-bars-staggered text-lg"></i>
                </button>

                <!-- System Health Pill -->
                <div class="hidden sm:flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-slate-800 border border-slate-700 text-xs whitespace-nowrap">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-slate-300 font-semibold">সিস্টেম স্ট্যাটাস:</span>
                    <span class="text-emerald-400 font-bold">সকল সার্ভিস সক্রিয়</span>
                </div>
            </div>

            <!-- Right Controls -->
            <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                
                <!-- Sound Alert Toggle & Test -->
                <div class="flex items-center bg-slate-800/80 border border-slate-700/80 rounded-xl p-0.5 sm:p-1 text-xs shrink-0">
                    <button type="button" 
                            @click="toggleSound()" 
                            :title="soundEnabled ? 'সাউন্ড অ্যালার্ট চালু আছে (ক্লিক করে বন্ধ করুন)' : 'সাউন্ড অ্যালার্ট বন্ধ আছে (ক্লিক করে চালু করুন)'"
                            class="px-2 sm:px-2.5 py-1.5 rounded-lg flex items-center gap-1.5 font-bold transition select-none whitespace-nowrap"
                            :class="soundEnabled ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-400 hover:text-slate-200'">
                        <i class="fa-solid text-xs" :class="soundEnabled ? 'fa-volume-high' : 'fa-volume-xmark'"></i>
                        <span class="hidden md:inline" x-text="soundEnabled ? 'সাউন্ড সক্রিয়' : 'সাউন্ড বন্ধ'">সাউন্ড সক্রিয়</span>
                    </button>
                    <button type="button" 
                            @click="testSound('recharge')" 
                            title="রিচার্জ অ্যালার্ট সাউন্ড টেস্ট"
                            class="px-2 py-1.5 text-slate-400 hover:text-amber-400 rounded-lg transition text-[11px] font-semibold flex items-center gap-1 whitespace-nowrap"
                            :class="!soundEnabled ? 'opacity-40 pointer-events-none' : ''">
                        <i class="fa-solid fa-play text-[9px]"></i>
                        <span class="hidden sm:inline">টেস্ট</span>
                    </button>
                </div>

                <!-- Pending Alerts Badges -->
                <a href="{{ route('admin.recharges.index') }}" 
                   class="flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-xl bg-amber-500/20 border border-amber-500/40 text-amber-300 hover:bg-amber-500/30 transition text-[11px] sm:text-xs font-bold shadow-sm whitespace-nowrap shrink-0" 
                   title="পেন্ডিং রিচার্জ">
                    <i class="fa-solid fa-receipt text-xs text-amber-400"></i>
                    <span x-text="pendingRecharges + ' রিচার্জ'">{{ $pendingRechargesBadge }} রিচার্জ</span>
                    <span x-show="pendingRecharges > 0" class="hidden sm:inline-block w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                </a>

                <a href="{{ route('admin.orders.index') }}" 
                   class="flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-xl bg-rose-500/20 border border-rose-500/40 text-rose-300 hover:bg-rose-500/30 transition text-[11px] sm:text-xs font-bold shadow-sm whitespace-nowrap shrink-0" 
                   title="পেন্ডিং অর্ডার">
                    <i class="fa-solid fa-clock-rotate-left text-xs text-rose-400"></i>
                    <span x-text="pendingOrders + ' অর্ডার'">{{ $pendingOrdersBadge }} অর্ডার</span>
                    <span x-show="pendingOrders > 0" class="hidden sm:inline-block w-2 h-2 rounded-full bg-rose-400 animate-ping"></span>
                </a>

                <!-- Storefront Switch -->
                <a href="{{ route('dashboard') }}" 
                   class="hidden md:flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 text-xs font-bold transition shadow-sm whitespace-nowrap">
                    <i class="fa-solid fa-store text-emerald-400"></i>
                    <span>শপ ভিউ</span>
                </a>
            </div>

        </header>

        <!-- Real-time Live Alert Toasts (Top Right) -->
        <div class="fixed top-20 left-3 right-3 sm:left-auto sm:right-6 sm:top-24 z-50 space-y-3 sm:max-w-sm sm:w-full pointer-events-none" x-show="notifications.length > 0" x-transition>
            <template x-for="notif in notifications" :key="notif.id">
                <div class="pointer-events-auto transform transition-all duration-300 ease-out p-4 rounded-2xl shadow-2xl border flex items-start gap-3.5 backdrop-blur-md"
                     :class="notif.type === 'recharge' 
                         ? 'bg-slate-900/95 border-amber-500/60 shadow-amber-500/20 text-white' 
                         : 'bg-slate-900/95 border-rose-500/60 shadow-rose-500/20 text-white'">
                    <!-- Icon -->
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 text-base"
                         :class="notif.type === 'recharge' ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30' : 'bg-rose-500/20 text-rose-400 border border-rose-500/30'">
                        <i class="fa-solid" :class="notif.type === 'recharge' ? 'fa-money-bill-wave' : 'fa-bell'"></i>
                    </div>
                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-xs font-black tracking-tight" :class="notif.type === 'recharge' ? 'text-amber-300' : 'text-rose-300'" x-text="notif.title"></h4>
                            <button type="button" @click="removeToast(notif.id)" class="text-slate-400 hover:text-white p-0.5">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>
                        <p class="text-[11px] text-slate-300 font-medium mt-1 leading-snug" x-text="notif.body"></p>
                        <template x-if="notif.url">
                            <div class="mt-2.5">
                                <a :href="notif.url" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider transition"
                                   :class="notif.type === 'recharge' ? 'bg-amber-500 text-slate-950 hover:bg-amber-400' : 'bg-rose-600 text-white hover:bg-rose-500'">
                                    <span>তাৎক্ষণিক দেখুন</span>
                                    <i class="fa-solid fa-arrow-right text-[9px]"></i>
                                </a>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        <!-- SCROLLABLE PAGE BODY -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-8 space-y-6">
            
            <!-- Global Flash Messages -->
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 flex items-center justify-between text-xs font-bold shadow-lg shadow-emerald-950/40">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-400 text-base"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="$el.parentElement.remove()" class="text-emerald-400 hover:text-emerald-200">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-300 flex items-center justify-between text-xs font-bold shadow-lg shadow-rose-950/40">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-rose-400 text-base"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" @click="$el.parentElement.remove()" class="text-rose-400 hover:text-rose-200">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @yield('content')
            
        </main>

    </div>

    <!-- Real-time Admin Script -->
    <script>
        function adminRealtime() {
            return {
                mobileSidebarOpen: false,
                searchGlobal: '',
                soundEnabled: localStorage.getItem('adminSoundEnabled') !== 'false',
                lastRechargeId: {{ \App\Models\WalletRecharge::max('id') ?? 0 }},
                lastOrderId: {{ \App\Models\Order::max('id') ?? 0 }},
                lastMessageId: {{ \App\Models\OrderMessage::where('sender_role', 'shopkeeper')->max('id') ?? 0 }},
                pendingRecharges: {{ $pendingRechargesBadge ?? 0 }},
                pendingOrders: {{ $pendingOrdersBadge ?? 0 }},
                todayOrders: {{ $todayOrders ?? \App\Models\Order::whereDate('created_at', today())->count() }},
                todayRevenue: '{{ number_format(\App\Models\WalletRecharge::where('status', 'approved')->whereDate('updated_at', today())->sum('amount'), 2) }}',
                totalWalletBalance: '{{ number_format(\App\Models\User::where('role', 'shopkeeper')->sum('balance'), 2) }}',
                notifications: [],
                pollTimer: null,

                init() {
                    // Unlock Web Audio API context on first click anywhere
                    const unlockAudio = () => {
                        try {
                            const AudioContext = window.AudioContext || window.webkitAudioContext;
                            if (AudioContext) {
                                const ctx = new AudioContext();
                                if (ctx.state === 'suspended') ctx.resume();
                            }
                        } catch(e) {}
                        window.removeEventListener('click', unlockAudio);
                    };
                    window.addEventListener('click', unlockAudio);

                    // Ask for Desktop Notification permission if supported
                    if ('Notification' in window && Notification.permission === 'default') {
                        setTimeout(() => {
                            Notification.requestPermission();
                        }, 2000);
                    }

                    // Start polling every 4 seconds
                    this.pollTimer = setInterval(() => {
                        this.checkUpdates();
                    }, 4000);
                },

                toggleSound() {
                    this.soundEnabled = !this.soundEnabled;
                    localStorage.setItem('adminSoundEnabled', this.soundEnabled);
                    if (this.soundEnabled) {
                        this.playChime('recharge');
                        this.pushToast({
                            id: 'sound_' + Date.now(),
                            type: 'recharge',
                            title: 'সাউন্ড অ্যালার্ট সক্রিয়',
                            body: 'নতুন টাকা রিচার্জ বা সেবা অর্ডার আসলে শব্দসহ রিয়েলটাইম নোটিফিকেশন পাবেন।'
                        });
                    }
                },

                testSound(type = 'recharge') {
                    this.playChime(type);
                    this.pushToast({
                        id: 'test_' + Date.now(),
                        type: type,
                        title: type === 'recharge' ? 'সাউন্ড টেস্ট: টাকা রিচার্জ' : 'সাউন্ড টেস্ট: কাজের অর্ডার',
                        body: 'রিয়েলটাইম অডিও ইঞ্জিন সঠিকভাবে কাজ করছে।'
                    });
                },

                async checkUpdates() {
                    try {
                        const res = await fetch(`{{ route('admin.realtime_feed') }}?last_recharge_id=${this.lastRechargeId}&last_order_id=${this.lastOrderId}&last_message_id=${this.lastMessageId}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (data.status !== 'success') return;

                        // Synchronize pending and live stats
                        this.pendingRecharges = data.pending_recharges_count;
                        this.pendingOrders = data.pending_orders_count;
                        this.todayOrders = data.today_orders_count;
                        this.todayRevenue = data.today_revenue;
                        this.totalWalletBalance = data.total_wallet_balance;

                        // Check new recharges
                        if (data.new_recharges && data.new_recharges.length > 0) {
                            data.new_recharges.forEach(r => {
                                this.playChime('recharge');
                                this.pushToast({
                                    id: 'rech_' + r.id + '_' + Date.now(),
                                    type: 'recharge',
                                    title: r.title,
                                    body: `${r.shop_name} ৳${r.amount} (${r.method}) রিচার্জ পাঠিয়েছেন। TrxID: ${r.trx_id}`,
                                    url: r.url
                                });
                                this.sendDesktopNotification('💰 নতুন রিচার্জ রিকোয়েস্ট!', `${r.shop_name} ৳${r.amount} পাঠিয়েছেন (${r.method})`);
                            });
                        }

                        // Check new orders
                        if (data.new_orders && data.new_orders.length > 0) {
                            data.new_orders.forEach(o => {
                                this.playChime('order');
                                this.pushToast({
                                    id: 'ord_' + o.id + '_' + Date.now(),
                                    type: 'order',
                                    title: o.title,
                                    body: `${o.service_name} | দোকানদার: ${o.shop_name} (৳${o.price})`,
                                    url: o.url
                                });
                                this.sendDesktopNotification('📦 নতুন সেবার অর্ডার!', `${o.service_name} (${o.order_no}) - ${o.shop_name}`);
                            });
                        }

                        // Check new order messages from shopkeepers
                        if (data.new_messages && data.new_messages.length > 0) {
                            data.new_messages.forEach(m => {
                                this.playChime('order');
                                this.pushToast({
                                    id: 'msg_' + m.id + '_' + Date.now(),
                                    type: 'order',
                                    title: m.title + ' (#' + m.order_no + ')',
                                    body: `${m.shop_name}: "${m.message}"`,
                                    url: m.url
                                });
                                this.sendDesktopNotification('💬 অর্ডার মেসেজ (#' + m.order_no + ')', `${m.shop_name}: ${m.message}`);
                            });
                        }

                        // Advance maximum IDs
                        if (data.current_max_recharge_id > this.lastRechargeId) {
                            this.lastRechargeId = data.current_max_recharge_id;
                        }
                        if (data.current_max_order_id > this.lastOrderId) {
                            this.lastOrderId = data.current_max_order_id;
                        }
                        if (data.current_max_message_id > this.lastMessageId) {
                            this.lastMessageId = data.current_max_message_id;
                        }
                    } catch (e) {
                        // Silent catch on network blip
                    }
                },

                playChime(type) {
                    if (!this.soundEnabled) return;
                    try {
                        const AudioCtx = window.AudioContext || window.webkitAudioContext;
                        if (!AudioCtx) return;
                        const ctx = new AudioCtx();
                        if (ctx.state === 'suspended') {
                            ctx.resume();
                        }

                        if (type === 'recharge') {
                            // High-pitch Cash Register Tone: 3 bright melodic chimes (587Hz -> 880Hz -> 1174Hz)
                            const notes = [
                                { f: 587.33, t: 0, d: 0.18 },
                                { f: 880.00, t: 0.12, d: 0.22 },
                                { f: 1174.66, t: 0.24, d: 0.45 }
                            ];
                            notes.forEach(n => {
                                const osc = ctx.createOscillator();
                                const gain = ctx.createGain();
                                osc.type = 'triangle';
                                osc.frequency.setValueAtTime(n.f, ctx.currentTime + n.t);
                                gain.gain.setValueAtTime(0, ctx.currentTime + n.t);
                                gain.gain.linearRampToValueAtTime(0.3, ctx.currentTime + n.t + 0.02);
                                gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + n.t + n.d);
                                osc.connect(gain);
                                gain.connect(ctx.destination);
                                osc.start(ctx.currentTime + n.t);
                                osc.stop(ctx.currentTime + n.t + n.d);
                            });
                        } else {
                            // Modern Order Bell Tone (Smooth Sine dual harmonic: 523Hz -> 783Hz)
                            const notes = [
                                { f: 523.25, t: 0, d: 0.20 },
                                { f: 783.99, t: 0.15, d: 0.50 }
                            ];
                            notes.forEach(n => {
                                const osc = ctx.createOscillator();
                                const gain = ctx.createGain();
                                osc.type = 'sine';
                                osc.frequency.setValueAtTime(n.f, ctx.currentTime + n.t);
                                gain.gain.setValueAtTime(0, ctx.currentTime + n.t);
                                gain.gain.linearRampToValueAtTime(0.35, ctx.currentTime + n.t + 0.02);
                                gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + n.t + n.d);
                                osc.connect(gain);
                                gain.connect(ctx.destination);
                                osc.start(ctx.currentTime + n.t);
                                osc.stop(ctx.currentTime + n.t + n.d);
                            });
                        }
                    } catch (err) {
                        console.warn('Audio playback error:', err);
                    }
                },

                pushToast(notif) {
                    this.notifications.unshift(notif);
                    if (this.notifications.length > 5) {
                        this.notifications.pop();
                    }
                    setTimeout(() => {
                        this.removeToast(notif.id);
                    }, 10000);
                },

                removeToast(id) {
                    this.notifications = this.notifications.filter(n => n.id !== id);
                },

                sendDesktopNotification(title, body) {
                    if ('Notification' in window && Notification.permission === 'granted') {
                        try {
                            new Notification(title, {
                                body: body
                            });
                        } catch(e) {}
                    }
                }
            };
        }
    </script>
</body>
</html>

