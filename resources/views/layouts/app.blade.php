<!DOCTYPE html>
<html lang="bn" class="h-full bg-slate-50" x-data="{ darkMode: false, soundEnabled: true, mobileSidebarOpen: false, openRecharge: false, searchQuery: '' }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'সহজ সেবা • ডিজিটাল সার্ভিস পয়েন্ট' }}</title>
    
    <!-- Google Fonts: Hind Siliguri (Bangla) & Inter (English) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased font-sans flex overflow-x-hidden" :class="{ 'dark bg-slate-900 text-slate-100': darkMode }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="mobileSidebarOpen" 
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 lg:hidden" 
         @click="mobileSidebarOpen = false" 
         style="display: none;"></div>

    <!-- SIDEBAR (Comprehensive Categorized & Collapsible) -->
    <aside :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200/80 flex flex-col transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 shadow-lg lg:shadow-none"
           x-data="{
               openMenu: '{{ request()->is('maker*') ? 'clone' : (request()->is('service*') ? 'manual' : '') }}'
           }">
        
        <!-- Brand Header with Logo -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-slate-100">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-600 via-indigo-600 to-purple-600 flex items-center justify-center text-white shadow-md shadow-indigo-500/30 font-black text-xl">
                    S
                </div>
                <div>
                    <h1 class="font-extrabold text-base text-slate-900 tracking-tight flex items-center gap-1">
                        <span>সহজ সেবা</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    </h1>
                    <p class="text-[11px] text-slate-400 font-medium">সবার জন্য ডিজিটাল প্ল্যাটফর্ম</p>
                </div>
            </a>
            <button @click="mobileSidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-600 p-1.5">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Navigation Links with Accordion Dropdowns -->
        <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-1 text-xs font-semibold">
            
            <!-- Dashboard Link -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700 font-bold border border-indigo-200 shadow-xs' : 'text-slate-700 hover:bg-slate-100/80 hover:text-slate-900' }}">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-house"></i>
                    </span>
                    <span>ড্যাসবোর্ড (Dashboard)</span>
                </div>
            </a>

            <!-- Custom Any Work Order Link -->
            <a href="{{ route('orders.custom') }}" 
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('orders.custom') ? 'bg-purple-50 text-purple-700 font-bold border border-purple-200 shadow-xs' : 'text-slate-700 hover:bg-slate-100/80 hover:text-slate-900' }}">
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </span>
                    <span>যেকোনো কাজের অর্ডার</span>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[10px] bg-purple-100 text-purple-700 font-bold">কাস্টম</span>
            </a>

            <!-- Dropdown 1: ফোন ও আইডি সার্ভিস -->
            <div class="space-y-1">
                <button @click="openMenu = openMenu === 'phone_id' ? '' : 'phone_id'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-700 hover:bg-slate-100/80">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-phone"></i>
                        </span>
                        <span>ফোন ও NID সার্ভিস</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-blue-50 text-blue-700 font-bold">5টি</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200" :class="openMenu === 'phone_id' ? 'rotate-180' : ''"></i>
                    </div>
                </button>
                <div x-show="openMenu === 'phone_id'" x-collapse class="pl-11 pr-2 space-y-1 py-1 text-[11px] font-medium text-slate-600">
                    <a href="{{ route('service.show', 'phone_nid') }}" class="block py-1.5 hover:text-blue-600 transition">• Number to NID</a>
                    <a href="{{ route('service.show', 'phone_sv') }}" class="block py-1.5 hover:text-blue-600 transition">• ফোন নাম্বার টু সার্ভার কপি</a>
                    <a href="{{ route('service.show', 'robi_airtel_server') }}" class="block py-1.5 hover:text-blue-600 transition">• রবি/এয়ারটেল টু সার্ভার কপি</a>
                    <a href="{{ route('service.show', 'bl_gp_server') }}" class="block py-1.5 hover:text-blue-600 transition">• বাংলালিংক/গ্রামীণ টু সার্ভার কপি</a>
                    <a href="{{ route('service.show', 'unofficial_server_copy') }}" class="block py-1.5 hover:text-blue-600 transition">• আন অফিসিয়াল সার্ভারকপি</a>
                </div>
            </div>

            <!-- Dropdown 2: NID ও সাইন কপি -->
            <div class="space-y-1">
                <button @click="openMenu = openMenu === 'nid_sign' ? '' : 'nid_sign'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-700 hover:bg-slate-100/80">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                        <span>NID ও সাইন কপি</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-purple-50 text-purple-700 font-bold">4টি</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200" :class="openMenu === 'nid_sign' ? 'rotate-180' : ''"></i>
                    </div>
                </button>
                <div x-show="openMenu === 'nid_sign'" x-collapse class="pl-11 pr-2 space-y-1 py-1 text-[11px] font-medium text-slate-600">
                    <a href="{{ route('service.show', '10_13_17_diye_nid') }}" class="block py-1.5 hover:text-purple-600 transition">• ১০/১৩/১৭ দিয়ে NID অটো</a>
                    <a href="{{ route('service.show', 'form_birth_diye_nid') }}" class="block py-1.5 hover:text-purple-600 transition">• ফরম/জন্মনিবন্ধন দিয়ে NID</a>
                    <a href="{{ route('service.show', 'all_diye_sign') }}" class="block py-1.5 hover:text-purple-600 transition">• সকল নং দিয়ে সাইন কপি</a>
                    <a href="{{ route('service.show', 'nid_to_all_numbers') }}" class="block py-1.5 hover:text-purple-600 transition">• NID দিয়ে তোলা সকল নাম্বার</a>
                </div>
            </div>

            <!-- Dropdown 3: বায়োমেট্রিক সিম যাচাই -->
            <div class="space-y-1">
                <button @click="openMenu = openMenu === 'bio' ? '' : 'bio'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-700 hover:bg-slate-100/80">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-fingerprint"></i>
                        </span>
                        <span>বায়োমেট্রিক সিম মালিকানা</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-50 text-emerald-700 font-bold">4টি</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200" :class="openMenu === 'bio' ? 'rotate-180' : ''"></i>
                    </div>
                </button>
                <div x-show="openMenu === 'bio'" x-collapse class="pl-11 pr-2 space-y-1 py-1 text-[11px] font-medium text-slate-600">
                    <a href="{{ route('service.show', 'gp_bio') }}" class="block py-1.5 hover:text-emerald-600 transition">• গ্রামীণফোন বায়োমেট্রিক</a>
                    <a href="{{ route('service.show', 'bl_bio') }}" class="block py-1.5 hover:text-emerald-600 transition">• বাংলালিংক বায়োমেট্রিক</a>
                    <a href="{{ route('service.show', 'robi_airtel_bio') }}" class="block py-1.5 hover:text-emerald-600 transition">• রবি/এয়ারটেল বায়োমেট্রিক</a>
                    <a href="{{ route('service.show', 'teletalk_bio') }}" class="block py-1.5 hover:text-emerald-600 transition">• টেলিটক বায়োমেট্রিক</a>
                </div>
            </div>

            <!-- Dropdown 4: লোকেশন ও IMEI ট্র্যাকিং -->
            <div class="space-y-1">
                <button @click="openMenu = openMenu === 'location' ? '' : 'location'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-700 hover:bg-slate-100/80">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <span>লোকেশন ও IMEI ট্র্যাকিং</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-amber-50 text-amber-700 font-bold">7টি</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200" :class="openMenu === 'location' ? 'rotate-180' : ''"></i>
                    </div>
                </button>
                <div x-show="openMenu === 'location'" x-collapse class="pl-11 pr-2 space-y-1 py-1 text-[11px] font-medium text-slate-600">
                    <a href="{{ route('service.show', 'sim_on_radio_location') }}" class="block py-1.5 hover:text-amber-600 transition">• সিম অন রেডিও লোকেশন (LRL)</a>
                    <a href="{{ route('service.show', 'sim_off_last_location') }}" class="block py-1.5 hover:text-amber-600 transition">• সিম অফ লাস্ট লোকেশন (LCL)</a>
                    <a href="{{ route('service.show', 'sim_on_pinpoint') }}" class="block py-1.5 hover:text-amber-600 transition">• সিম অন PIN POINT লোকেশন</a>
                    <a href="{{ route('service.show', 'cid_sim_on') }}" class="block py-1.5 hover:text-amber-600 transition">• CID লোকেশন সিম অন</a>
                    <a href="{{ route('service.show', 'phone_to_imei') }}" class="block py-1.5 hover:text-amber-600 transition">• ফোন নম্বর টু IMEI</a>
                    <a href="{{ route('service.show', 'imei_to_active_number') }}" class="block py-1.5 hover:text-amber-600 transition">• IMEI টু অ্যাক্টিভ নম্বর</a>
                    <a href="{{ route('service.show', 'imei_full_package') }}" class="block py-1.5 hover:text-amber-600 transition">• IMEI ফুল প্যাকেজ</a>
                </div>
            </div>

            <!-- Dropdown 5: ক্লোন ও অটোমেটেড সনদ মেকার (Most popular) -->
            <div class="space-y-1">
                <button @click="openMenu = openMenu === 'clone' ? '' : 'clone'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-700 hover:bg-slate-100/80"
                        :class="openMenu === 'clone' ? 'bg-rose-50 text-rose-700 font-bold' : ''">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-stamp"></i>
                        </span>
                        <span>ক্লোন ও অটো সনদ মেকার</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-rose-50 text-rose-700 font-bold">১০+</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200" :class="openMenu === 'clone' ? 'rotate-180' : ''"></i>
                    </div>
                </button>
                <div x-show="openMenu === 'clone'" x-collapse class="pl-11 pr-2 space-y-1 py-1 text-[11px] font-medium text-slate-600">
                    <a href="{{ route('maker.nid') }}" class="block py-1.5 hover:text-rose-600 transition">• NID কার্ড মেকার (Old NID)</a>
                    <a href="{{ route('maker.smart_card') }}" class="block py-1.5 hover:text-rose-600 transition">• স্মার্ট NID কার্ড মেকার (New NID V2)</a>
                    <a href="{{ route('maker.birth_v1') }}" class="block py-1.5 hover:text-rose-600 transition">• ডিজিটাল জন্ম নিবন্ধন V1</a>
                    <a href="{{ route('maker.birth_v2') }}" class="block py-1.5 hover:text-rose-600 transition">• ডিজিটাল জন্ম নিবন্ধন V2</a>
                    <a href="{{ route('maker.trade') }}" class="block py-1.5 hover:text-rose-600 transition">• ই-ট্রেড লাইসেন্স (DNCC/DSCC)</a>
                    <a href="{{ route('maker.tin') }}" class="block py-1.5 hover:text-rose-600 transition">• ই-টিন (e-TIN) সার্টিফিকেট</a>
                    <a href="{{ route('maker.marksheet') }}" class="block py-1.5 hover:text-rose-600 transition">• একাডেমিক মার্কশিট জেনারেটর</a>
                    <a href="{{ route('maker.vaccine') }}" class="block py-1.5 hover:text-rose-600 transition">• সুরক্ষা ভ্যাকসিন কার্ড</a>
                </div>
            </div>

            <!-- Free Services -->
            <div class="space-y-1">
                <a href="{{ route('maker.signature') }}" 
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-700 hover:bg-slate-100/80">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-teal-100 text-teal-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-pen-nib"></i>
                        </span>
                        <span>ডিজিটাল স্বাক্ষর মেকার</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-100 text-emerald-800 font-bold uppercase">ফ্রি</span>
                </a>
            </div>

            <!-- Wallet & Work History -->
            <div class="pt-2 border-t border-slate-100 space-y-1">
                <a href="{{ route('wallet.index') }}" 
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('wallet.*') ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-slate-700 hover:bg-slate-100/80' }}">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-wallet"></i>
                        </span>
                        <span>ওয়ালেট ও রিচার্জ</span>
                    </div>
                </a>

                <a href="{{ route('orders.history') }}" 
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('orders.history') ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-slate-700 hover:bg-slate-100/80' }}">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </span>
                        <span>কাজের হিস্টোরি (Orders)</span>
                    </div>
                </a>
            </div>

            @if(Auth::check() && Auth::user()->isSuperAdmin())
                <div class="pt-3 border-t border-slate-100">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-rose-700 bg-rose-50 border border-rose-200/80 font-bold shadow-2xs">
                        <span class="w-7 h-7 rounded-lg bg-rose-600 text-white flex items-center justify-center text-xs">
                            <i class="fa-solid fa-shield-halved"></i>
                        </span>
                        <span>সুপার অ্যাডমিন SaaS</span>
                    </a>
                </div>
            @endif
        </nav>

        <!-- Sidebar User Footer -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/70">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold text-xs shadow-xs">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-slate-800 truncate">{{ Auth::user()->name ?? 'User' }}</p>
                        <p class="text-[10px] text-slate-400 truncate">{{ Auth::user()->shop_name ?? 'Digital Point' }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="লগআউট" class="text-slate-400 hover:text-rose-600 p-2 rounded-lg hover:bg-rose-50 transition">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        
        <!-- TOP NAVBAR (Enhanced with Theme Toggle, Sound Toggle, and Balance Capsule) -->
        <header class="h-16 sm:h-20 bg-white border-b border-slate-200/70 px-3 sm:px-6 lg:px-8 flex items-center justify-between gap-2 sm:gap-4 sticky top-0 z-30 shadow-xs">
            
            <div class="flex items-center gap-2 sm:gap-4 flex-1 min-w-0 max-w-xl">
                <!-- Mobile Menu Button -->
                <button @click="mobileSidebarOpen = true" class="lg:hidden p-2 -ml-1 text-slate-600 hover:text-slate-900 shrink-0">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>

                <!-- Live Search Bar -->
                <div class="relative w-full min-w-0 max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 sm:pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs sm:text-sm"></i>
                    </div>
                    <input type="text" 
                           placeholder="সেবা খুঁজুন..." 
                           class="w-full pl-8 sm:pl-10 pr-3 sm:pr-16 py-2 sm:py-2.5 bg-slate-50 border border-slate-200/80 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition text-slate-800"
                           @input="$dispatch('search-services', $event.target.value)">
                    <div class="hidden sm:flex absolute inset-y-0 right-0 pr-3 items-center pointer-events-none">
                        <span class="text-[10px] font-bold bg-white text-slate-400 border border-slate-200 px-2 py-0.5 rounded-md shadow-2xs font-mono">
                            ⌘K
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right Utilities (Theme Toggle, Sound, Balance Capsule, Avatar) -->
            <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                
                @if(Auth::check() && Auth::user()->isSuperAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="px-2.5 sm:px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-rose-600 via-purple-600 to-indigo-600 text-white text-[11px] sm:text-xs font-black transition shadow-md shadow-indigo-600/20 flex items-center gap-1.5 animate-pulse whitespace-nowrap">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span class="hidden sm:inline">HQ কমান্ড সেন্টার</span>
                        <span class="sm:hidden">HQ</span>
                    </a>
                @endif

                <!-- Dark / Light Theme Toggle -->
                <button @click="darkMode = !darkMode" 
                        title="থিম পরিবর্তন"
                        class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 transition shrink-0">
                    <i class="fa-solid text-xs sm:text-sm" :class="darkMode ? 'fa-sun text-amber-500' : 'fa-moon text-slate-600'"></i>
                </button>

                <!-- Sound Toggle -->
                <button @click="soundEnabled = !soundEnabled" 
                        title="সাউন্ড নোটিফিকেশন"
                        class="hidden xs:flex sm:flex w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 items-center justify-center text-slate-600 transition shrink-0">
                    <i class="fa-solid text-xs sm:text-sm" :class="soundEnabled ? 'fa-volume-high text-blue-600' : 'fa-volume-xmark text-slate-400'"></i>
                </button>

                <!-- Balance Capsule -->
                <div @click="openRecharge = true" 
                     class="cursor-pointer bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl sm:rounded-2xl flex items-center gap-1.5 sm:gap-2 shadow-md shadow-indigo-500/20 transition transform hover:scale-105 select-none whitespace-nowrap shrink-0">
                    <i class="fa-solid fa-wallet text-xs sm:text-sm text-purple-200"></i>
                    <span class="text-xs font-black tracking-tight font-sans">
                        ৳{{ number_format(Auth::user()->balance ?? 0, 0) }}<span class="hidden sm:inline"> টাকা</span>
                    </span>
                    <span class="hidden sm:inline text-[9px] bg-white/20 px-1.5 py-0.5 rounded-md font-bold uppercase tracking-wider">
                        {{ Auth::user() && Auth::user()->isVip() ? 'VIP' : 'Add' }}
                    </span>
                </div>

                <!-- Profile Avatar -->
                <div class="hidden sm:flex w-9 h-9 rounded-full border border-slate-200 bg-slate-100 items-center justify-center font-bold text-blue-600 text-sm shadow-2xs shrink-0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'R', 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Flash Message Alerts -->
        @if(session('success'))
            <div class="mx-6 sm:mx-8 mt-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="mx-6 sm:mx-8 mt-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-triangle-exclamation text-rose-600 text-base"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        <!-- Main Body Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 pb-24 sm:pb-8 min-w-0 overflow-x-hidden">
            @yield('content')
        </main>
    </div>

    <!-- FLOATING WHATSAPP & TELEGRAM BUTTONS (Like original site) -->
    @php
        $tgHandle = ltrim(\App\Models\Setting::getValue('support_telegram', 'ShohozShebaSupport'), '@');
        $waNum = preg_replace('/[^0-9]/', '', \App\Models\Setting::getValue('support_whatsapp', '01351283384'));
        if (str_starts_with($waNum, '0')) { $waNum = '88' . $waNum; }
    @endphp
    <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40 flex flex-col items-center gap-2">
        <a href="https://t.me/{{ $tgHandle }}" target="_blank" 
           title="Telegram সাপোর্ট"
           class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-sky-500 hover:bg-sky-600 text-white flex items-center justify-center shadow-lg shadow-sky-500/30 transition transform hover:scale-110">
            <i class="fab fa-telegram text-lg sm:text-xl"></i>
        </a>
        <a href="https://wa.me/{{ $waNum }}?text=Hello" target="_blank" 
           title="WhatsApp সাপোর্ট"
           class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center shadow-lg shadow-emerald-500/30 transition transform hover:scale-110">
            <i class="fab fa-whatsapp text-xl sm:text-2xl"></i>
        </a>
    </div>

    <!-- GLOBAL RECHARGE MODAL -->
    <div x-show="openRecharge" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs" 
         style="display: none;">
        
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 relative" @click.outside="openRecharge = false">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg shadow-xs">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">ব্যালেন্স রিচার্জ করুন</h3>
                        <p class="text-[11px] text-slate-400">বিকাশ, নগদ বা রকেটে পাঠিয়ে TrxID দিন</p>
                    </div>
                </div>
                <button @click="openRecharge = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Numbers -->
            <div class="my-4 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70 text-xs space-y-2">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-pink-600 flex items-center gap-1.5"><i class="fa-solid fa-circle-dollar-to-slot"></i> bKash Personal:</span>
                    <span class="font-mono font-bold select-all bg-white px-2.5 py-0.5 rounded-lg border border-slate-200 text-xs">{{ \App\Models\Setting::getValue('bkash_number', '01351283384') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-orange-600 flex items-center gap-1.5"><i class="fa-solid fa-circle-dollar-to-slot"></i> Nagad Personal:</span>
                    <span class="font-mono font-bold select-all bg-white px-2.5 py-0.5 rounded-lg border border-slate-200 text-xs">{{ \App\Models\Setting::getValue('nagad_number', '01351283384') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-purple-600 flex items-center gap-1.5"><i class="fa-solid fa-circle-dollar-to-slot"></i> Rocket Personal:</span>
                    <span class="font-mono font-bold select-all bg-white px-2.5 py-0.5 rounded-lg border border-slate-200 text-xs">{{ \App\Models\Setting::getValue('rocket_number', '01351283384') }}</span>
                </div>
            </div>

            <form action="{{ route('wallet.recharge') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">পেমেন্ট মেথড</label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer border border-slate-200 rounded-xl p-2.5 text-center font-bold hover:border-pink-500 has-checked:border-pink-600 has-checked:bg-pink-50 text-pink-700">
                            <input type="radio" name="method" value="bkash" class="sr-only" checked>
                            bKash
                        </label>
                        <label class="cursor-pointer border border-slate-200 rounded-xl p-2.5 text-center font-bold hover:border-orange-500 has-checked:border-orange-600 has-checked:bg-orange-50 text-orange-700">
                            <input type="radio" name="method" value="nagad" class="sr-only">
                            Nagad
                        </label>
                        <label class="cursor-pointer border border-slate-200 rounded-xl p-2.5 text-center font-bold hover:border-purple-500 has-checked:border-purple-600 has-checked:bg-purple-50 text-purple-700">
                            <input type="radio" name="method" value="rocket" class="sr-only">
                            Rocket
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">প্রেরক মোবাইল নম্বর</label>
                    <input type="text" name="sender_phone" placeholder="01XXXXXXXXX" required
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">টাকার পরিমাণ (৳)</label>
                        <input type="number" name="amount" min="10" placeholder="100" required
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold font-mono">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">TrxID (ট্রানজিশন আইডি)</label>
                        <input type="text" name="transaction_id" placeholder="BH8X9..." required
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs uppercase font-mono font-bold">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl text-xs transition shadow-md shadow-blue-500/20 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>রিচার্জ সাবমিট করুন</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
