@extends('layouts.admin')

@section('content')
<div class="space-y-8" x-data="{
    openNoticeModal: false,
    openAddShopkeeperModal: false
}">
    
    <!-- Top Executive Header Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 p-7 sm:p-8 rounded-3xl border border-slate-800 shadow-2xl">
        <div class="absolute -right-10 -bottom-10 w-80 h-80 bg-indigo-600/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-40 top-0 w-60 h-60 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2.5">
                    <span class="px-2.5 py-0.5 rounded-lg bg-indigo-500/20 text-indigo-300 text-[11px] font-black tracking-wider uppercase border border-indigo-500/30">
                        EXECUTIVE CONTROL
                    </span>
                    <span class="text-xs text-slate-400 font-medium">সহজ সেবা সেন্ট্রাল সিস্টেম</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    স্বাগতম, সুপার অ্যাডমিন
                </h2>
                <p class="text-xs sm:text-sm text-slate-400 max-w-xl font-medium">
                    সকল দোকানদার হিসাব, তাৎক্ষণিক রিচার্জ অনুমোদন, সেবা অর্ডার ও সিস্টেমের লাইভ কার্যক্রম এক নজরে নিয়ন্ত্রণ করুন।
                </p>
            </div>

            <!-- Header Quick Action Buttons -->
            <div class="flex flex-wrap items-center gap-3">
                <button @click="openNoticeModal = true" class="px-4 py-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-700 text-slate-200 text-xs font-bold transition border border-slate-700 flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-bullhorn text-amber-400"></i>
                    <span>লাইভ নোটিশ এডিট</span>
                </button>

                <a href="{{ route('admin.services.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-700 text-slate-200 text-xs font-bold transition border border-slate-700 flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-sliders text-purple-400"></i>
                    <span>সার্ভিস রেট ও নোটিশ</span>
                </a>

                <a href="{{ route('admin.shopkeepers.index') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-black transition shadow-lg shadow-indigo-600/30 flex items-center gap-2">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>দোকানদার অ্যাকাউন্ট</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 4 High-Impact KPI Financial & Operational Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        
        <!-- Total Revenue -->
        <div class="admin-card bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl relative overflow-hidden group hover:border-slate-700 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">মোট রিচার্জ আয় (অনুমোদিত)</span>
                <div class="w-10 h-10 rounded-2xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-base border border-emerald-500/40 shadow-sm">
                    <i class="fa-solid fa-vault"></i>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-3xl font-black text-white tracking-tight font-sans">৳ {{ number_format($totalRevenue, 2) }}</p>
                <div class="mt-2.5 flex items-center gap-2 text-xs">
                    <span class="px-2 py-0.5 rounded-md bg-emerald-500/25 text-emerald-300 font-bold font-mono border border-emerald-500/30">
                        +৳{{ number_format($todayRevenue, 0) }}
                    </span>
                    <span class="text-slate-300 font-medium">আজকের রিচার্জ</span>
                </div>
            </div>
        </div>

        <!-- Shopkeeper Balance Liability -->
        <div class="admin-card bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl relative overflow-hidden group hover:border-slate-700 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">দোকানদার ওয়ালেট তহবিল</span>
                <div class="w-10 h-10 rounded-2xl bg-sky-500/20 text-sky-400 flex items-center justify-center text-base border border-sky-500/40 shadow-sm">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-3xl font-black text-sky-400 tracking-tight font-sans">৳ <span x-text="totalWalletBalance">{{ number_format($totalWalletBalance, 2) }}</span></p>
                <p class="mt-2.5 text-xs text-slate-300 font-medium">
                    সিস্টেমের মোট সার্কুলেটেড ওয়ালেট ব্যালেন্স
                </p>
            </div>
        </div>

        <!-- Pending Recharges KPI -->
        <div class="admin-card bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl relative overflow-hidden group hover:border-slate-700 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">পেন্ডিং রিচার্জ রিকোয়েস্ট</span>
                <div class="w-10 h-10 rounded-2xl bg-amber-500/20 text-amber-400 flex items-center justify-center text-base border border-amber-500/40 shadow-sm">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <p class="text-3xl font-black text-amber-400 tracking-tight font-sans"><span x-text="pendingRecharges">{{ $pendingRecharges }}</span> <span class="text-sm font-semibold text-slate-300">টি</span></p>
                <a href="{{ route('admin.recharges.index') }}" class="text-xs font-bold text-amber-300 hover:text-amber-200 flex items-center gap-1.5 bg-amber-500/20 px-3 py-1 rounded-xl border border-amber-500/30 transition">
                    <span>যাচাই করুন</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            <p class="mt-2.5 text-xs text-slate-300 font-medium">
                দোকানদারদের পাঠানো ট্রানজেকশন পেন্ডিং
            </p>
        </div>

        <!-- Pending Orders KPI -->
        <div class="admin-card bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl relative overflow-hidden group hover:border-slate-700 transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">পেন্ডিং সেবা অর্ডার</span>
                <div class="w-10 h-10 rounded-2xl bg-rose-500/20 text-rose-400 flex items-center justify-center text-base border border-rose-500/40 shadow-sm">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <p class="text-3xl font-black text-rose-400 tracking-tight font-sans"><span x-text="pendingOrders">{{ $pendingOrders }}</span> <span class="text-sm font-semibold text-slate-300">টি</span></p>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-rose-300 hover:text-rose-200 flex items-center gap-1.5 bg-rose-500/20 px-3 py-1 rounded-xl border border-rose-500/30 transition">
                    <span>প্রসেস করুন</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            <p class="mt-2.5 text-xs text-slate-300 font-medium">
                কাজ সম্পন্ন করে রেজাল্ট ফাইল আপলোড করুন
            </p>
        </div>

    </div>

    <!-- Secondary Status Metrics Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        
        <div class="admin-card bg-slate-900/90 p-4 rounded-2xl border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-[11px] text-slate-400 font-semibold block">সক্রিয় দোকানদার</span>
                <span class="text-xl font-black text-white font-sans mt-0.5 block">{{ $activeShopkeepers }} জন</span>
            </div>
            <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-bold border border-emerald-500/30">
                মোট {{ $totalShopkeepers }}
            </span>
        </div>

        <div class="admin-card bg-slate-900/90 p-4 rounded-2xl border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-[11px] text-slate-400 font-semibold block">আজকের অর্ডার</span>
                <span class="text-xl font-black text-white font-sans mt-0.5 block"><span x-text="todayOrders">{{ $todayOrders }}</span> টি</span>
            </div>
            <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-indigo-500/20 text-indigo-300 font-bold border border-indigo-500/30">
                মোট {{ $totalOrders }}
            </span>
        </div>

        <div class="admin-card bg-slate-900/90 p-4 rounded-2xl border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-[11px] text-slate-400 font-semibold block">প্রসেসিং হচ্ছে</span>
                <span class="text-xl font-black text-white font-sans mt-0.5 block">{{ $processingOrders }} টি</span>
            </div>
            <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-purple-500/20 text-purple-300 font-bold border border-purple-500/30">
                রানিং
            </span>
        </div>

        <div class="admin-card bg-slate-900/90 p-4 rounded-2xl border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-[11px] text-slate-400 font-semibold block">সম্পূর্ণ অর্ডার</span>
                <span class="text-xl font-black text-white font-sans mt-0.5 block">{{ $completedOrders }} টি</span>
            </div>
            <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-bold border border-emerald-500/30">
                সফল
            </span>
        </div>

    </div>

    <!-- Live Pending Recharges Quick Action Table -->
    <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-xl overflow-hidden space-y-4 p-6">
        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold text-xs">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div>
                    <h3 class="font-bold text-white text-base">পেন্ডিং রিচার্জ রিকোয়েস্ট তালিকা</h3>
                    <p class="text-xs text-slate-400">TrxID যাচাই করে এক ক্লিকে অনুমোদন বা বাতিল করুন</p>
                </div>
            </div>
            <a href="{{ route('admin.recharges.index') }}" class="text-xs text-amber-400 hover:text-amber-300 font-bold transition flex items-center gap-1">
                <span>সব রিচার্জ দেখুন ({{ $pendingRecharges }})</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-800">
                        <th class="pb-3 px-3">দোকানদার ও শপ</th>
                        <th class="pb-3 px-3">পদ্ধতি ও প্রেরক নম্বর</th>
                        <th class="pb-3 px-3">ট্রানজেকশন আইডি (TrxID)</th>
                        <th class="pb-3 px-3">পরিমাণ</th>
                        <th class="pb-3 px-3">সময়</th>
                        <th class="pb-3 px-3 text-right">তাৎক্ষণিক অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-slate-300">
                    @forelse($latestRecharges as $rech)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="py-3 px-3">
                                <span class="font-bold text-white block">{{ $rech->user->name ?? 'User' }}</span>
                                <span class="text-[10px] text-slate-400">{{ $rech->user->shop_name ?? 'Shop' }} • {{ $rech->user->phone ?? '' }}</span>
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded font-bold uppercase text-[10px] {{ $rech->method === 'bkash' ? 'bg-pink-500/20 text-pink-400 border border-pink-500/30' : ($rech->method === 'nagad' ? 'bg-orange-500/20 text-orange-400 border border-orange-500/30' : 'bg-purple-500/20 text-purple-400 border border-purple-500/30') }}">
                                        {{ $rech->method }}
                                    </span>
                                    <span class="font-mono text-slate-300 font-bold">{{ $rech->sender_phone }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-3 font-mono font-bold text-amber-400">
                                {{ $rech->transaction_id }}
                            </td>
                            <td class="py-3 px-3 font-mono font-bold text-emerald-400 text-sm">
                                ৳ {{ number_format($rech->amount, 2) }}
                            </td>
                            <td class="py-3 px-3 text-[11px] text-slate-400">
                                {{ $rech->created_at->diffForHumans() }}
                            </td>
                            <td class="py-3 px-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <form action="{{ route('admin.recharges.approve', $rech->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl font-bold text-[11px] transition shadow-sm flex items-center gap-1">
                                            <i class="fa-solid fa-check"></i>
                                            <span>অনুমোদন</span>
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('admin.recharges.reject', $rech->id) }}" method="POST" onsubmit="return confirm('এই রিচার্জ রিকোয়েস্ট বাতিল করতে চান?');">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-rose-600/30 hover:bg-rose-600 text-rose-300 hover:text-white rounded-xl font-bold text-[11px] transition border border-rose-500/30">
                                            বাতিল
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">
                                <i class="fa-solid fa-circle-check text-2xl text-slate-700 mb-2 block"></i>
                                কোনো পেন্ডিং রিচার্জ রিকোয়েস্ট নেই!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Live Recent Orders Fulfillment Table -->
    <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-xl overflow-hidden space-y-4 p-6">
        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-xs">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <div>
                    <h3 class="font-bold text-white text-base">সাম্প্রতিক সার্ভিস অর্ডারসমূহ</h3>
                    <p class="text-xs text-slate-400">অর্ডার স্ট্যাটাস আপডেট ও রেজাল্ট ফাইল প্রদান</p>
                </div>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-indigo-400 hover:text-indigo-300 font-bold transition flex items-center gap-1">
                <span>সব অর্ডার দেখুন ({{ $totalOrders }})</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-800">
                        <th class="pb-3 px-3">অর্ডার নং</th>
                        <th class="pb-3 px-3">দোকানদার</th>
                        <th class="pb-3 px-3">সার্ভিস নাম</th>
                        <th class="pb-3 px-3">ফি</th>
                        <th class="pb-3 px-3">স্ট্যাটাস</th>
                        <th class="pb-3 px-3">অ্যাটাচমেন্ট</th>
                        <th class="pb-3 px-3 text-right">ম্যানেজ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-slate-300">
                    @forelse($latestOrders as $ord)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="py-3 px-3 font-mono font-bold text-indigo-400">
                                #{{ $ord->order_no }}
                                <span class="text-[10px] text-slate-500 block font-sans">{{ $ord->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="font-bold text-white block">{{ $ord->user->name ?? 'User' }}</span>
                                <span class="text-[10px] text-slate-400">{{ $ord->user->shop_name ?? '' }}</span>
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-200">
                                {{ $ord->service->name ?? 'Custom Service' }}
                            </td>
                            <td class="py-3 px-3 font-mono font-bold text-slate-200">
                                ৳ {{ number_format($ord->price, 2) }}
                            </td>
                            <td class="py-3 px-3">
                                @if($ord->status === 'pending')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                        পেন্ডিং
                                    </span>
                                @elseif($ord->status === 'processing')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-500/30">
                                        চলমান
                                    </span>
                                @elseif($ord->status === 'completed')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                        সম্পন্ন
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                        বাতিল
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3">
                                @if($ord->attachment_path)
                                    <a href="{{ asset('storage/' . $ord->attachment_path) }}" target="_blank" class="px-2 py-1 bg-slate-800 hover:bg-slate-700 text-blue-400 rounded-lg text-[10px] font-bold border border-slate-700 inline-flex items-center gap-1">
                                        <i class="fa-solid fa-download"></i>
                                        <span>ফাইল</span>
                                    </a>
                                @else
                                    <span class="text-slate-500 text-[10px]">নেই</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right">
                                <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-bold text-[11px] transition border border-slate-700 inline-flex items-center gap-1">
                                    <i class="fa-solid fa-gear"></i>
                                    <span>প্রসেস</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-500">
                                কোনো অর্ডার পাওয়া যায়নি
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Scrolling Marquee System Notice Modal -->
    <div x-show="openNoticeModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4" 
         style="display: none;">
        
        <div @click.away="openNoticeModal = false" class="bg-slate-900 rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-800 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-white text-base">সিস্টেম নোটিশ ও স্ক্রলিং ব্যানার</h3>
                        <p class="text-xs text-slate-400">দোকানদার ড্যাশবোর্ডের স্ক্রলিং বার্তার লেখা পরিবর্তন করুন</p>
                    </div>
                </div>
                <button @click="openNoticeModal = false" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('admin.notice.update') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                
                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">নোটিশ শিরোনাম</label>
                    <input type="text" name="title" value="{{ $systemNotice->title ?? 'সার্ভার নোটিশ' }}" required 
                           class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white font-semibold focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">স্ক্রলিং নোটিশ বার্তা</label>
                    <textarea name="message" rows="4" required 
                              class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white leading-relaxed focus:outline-none focus:border-indigo-500">{{ $systemNotice->message ?? 'সহজ সেবা প্ল্যাটফর্মে আপনাকে স্বাগতম! আমাদের সকল সার্ভার সক্রিয় এবং নিরবচ্ছিন্ন রয়েছে।' }}</textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <button type="button" @click="openNoticeModal = false" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl text-xs transition">
                        বাতিল
                    </button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl text-xs transition shadow-md shadow-indigo-600/30 flex items-center gap-2">
                        <i class="fa-solid fa-check"></i>
                        <span>নোটিশ আপডেট করুন</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
