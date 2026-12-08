@extends('layouts.admin')

@section('content')
<div class="space-y-6" x-data="{ openCreateShopkeeper: false, balanceModalOpen: false, selectedUser: null, selectedAction: 'add' }">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-indigo-400 hover:text-indigo-300 font-bold transition">&larr; কন্ট্রোল সেন্টার</a>
            </div>
            <h2 class="text-2xl font-black text-white tracking-tight mt-1">দোকানদার / মার্চেন্ট তালিকা</h2>
            <p class="text-xs text-slate-400 font-medium mt-0.5">আপনার প্ল্যাটফর্মে নিবন্ধিত সকল দোকানদারের তথ্য ও ব্যালেন্স নিয়ন্ত্রণ</p>
        </div>

        <button @click="openCreateShopkeeper = true" 
                class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 text-white rounded-xl text-xs font-black transition shadow-lg shadow-indigo-600/30 flex items-center gap-2 self-start">
            <i class="fa-solid fa-plus"></i>
            <span>নতুন দোকানদার তৈরি করুন</span>
        </button>
    </div>

    <!-- Shopkeepers Table -->
    <div class="admin-card bg-slate-900 rounded-3xl border border-slate-800 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-950/60 border-b border-slate-800 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-3.5 px-6">দোকানের নাম ও মালিক</th>
                        <th class="py-3.5 px-6">মোবাইল ও ইমেইল</th>
                        <th class="py-3.5 px-6">টিয়ার</th>
                        <th class="py-3.5 px-6">ব্যালেন্স (৳)</th>
                        <th class="py-3.5 px-6">মোট কাজ</th>
                        <th class="py-3.5 px-6">স্ট্যাটাস</th>
                        <th class="py-3.5 px-6 text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-xs text-slate-300">
                    @forelse($shopkeepers as $shop)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="py-4 px-6">
                                <p class="font-bold text-white text-sm">{{ $shop->shop_name ?? 'Digital Center' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $shop->name }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <p class="font-mono font-bold text-slate-200">{{ $shop->phone }}</p>
                                <p class="text-[10px] text-slate-400">{{ $shop->email }}</p>
                            </td>
                            <td class="py-4 px-6">
                                @if($shop->isVip())
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 uppercase">
                                        VIP Member
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-800 text-slate-300 border border-slate-700 uppercase">
                                        Regular
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-base font-black text-emerald-400 font-sans">
                                    ৳ {{ number_format($shop->balance, 2) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-sans font-bold text-slate-200">
                                {{ $shop->orders_count }} টি
                            </td>
                            <td class="py-4 px-6">
                                @if($shop->isActive())
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                        Suspended
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Balance Adjustment Trigger -->
                                    <button @click="selectedUser = { id: {{ $shop->id }}, name: '{{ $shop->shop_name ?? $shop->name }}', balance: {{ $shop->balance }} }; balanceModalOpen = true"
                                            class="px-3 py-1.5 bg-indigo-600/30 hover:bg-indigo-600 text-indigo-300 hover:text-white rounded-xl text-xs font-bold transition border border-indigo-500/30 flex items-center gap-1" title="ব্যালেন্স যোগ / কাটুন">
                                        <i class="fa-solid fa-coins text-amber-400"></i>
                                        <span>ব্যালেন্স</span>
                                    </button>

                                    <!-- Toggle Status -->
                                    <form action="{{ route('admin.shopkeepers.toggle_status', $shop->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="px-2.5 py-1.5 rounded-xl text-xs font-bold transition {{ $shop->isActive() ? 'bg-slate-800 text-slate-400 hover:bg-rose-500/20 hover:text-rose-300 border border-slate-700' : 'bg-emerald-500/20 text-emerald-300 hover:bg-emerald-600 hover:text-white border border-emerald-500/30' }}">
                                            {{ $shop->isActive() ? 'সাসপেন্ড' : 'সক্রিয় করুন' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-500">
                                কোনো দোকানদার পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($shopkeepers->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $shopkeepers->links() }}
            </div>
        @endif
    </div>

    <!-- CREATE SHOPKEEPER MODAL -->
    <div x-show="openCreateShopkeeper" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/80 backdrop-blur-xs" 
         style="display: none;">
        
        <div class="admin-card bg-slate-900 rounded-3xl max-w-lg w-full p-7 shadow-2xl border border-slate-800 text-white" @click.outside="openCreateShopkeeper = false">
            <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                <h3 class="font-bold text-white text-base">নতুন দোকানদার মার্চেন্ট যুক্ত করুন</h3>
                <button @click="openCreateShopkeeper = false" class="text-slate-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('admin.shopkeepers.store') }}" method="POST" class="space-y-4 mt-5">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">দোকানের নাম</label>
                        <input type="text" name="shop_name" placeholder="যেমন: সেবা টেলিকম" required
                               class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">মালিকের নাম</label>
                        <input type="text" name="name" placeholder="মোঃ রাকিব হোসেন" required
                               class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white focus:border-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">মোবাইল নম্বর (লগইন আইডি)</label>
                        <input type="text" name="phone" placeholder="01XXXXXXXXX" required
                               class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-mono text-white focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">ইমেইল ঠিকানা</label>
                        <input type="email" name="email" placeholder="shop@gmail.com" required
                               class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white focus:border-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">লগইন পাসওয়ার্ড</label>
                        <input type="password" name="password" required minlength="6"
                               class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">টিয়ার (Tier)</label>
                        <select name="tier" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-bold text-white focus:border-indigo-500">
                            <option value="regular">Regular</option>
                            <option value="vip">VIP (ডিসকাউন্ট রেট)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">প্রারম্ভিক ব্যালেন্স (৳)</label>
                        <input type="number" name="initial_balance" value="0" min="0"
                               class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-bold font-mono text-white focus:border-indigo-500">
                    </div>
                </div>

                <div class="pt-3">
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 text-white font-black rounded-xl text-xs transition shadow-lg shadow-indigo-600/30">
                        দোকানদার সেভ করুন
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- BALANCE ADJUSTMENT MODAL -->
    <div x-show="balanceModalOpen" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/80 backdrop-blur-xs" 
         style="display: none;">
        
        <div class="admin-card bg-slate-900 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-800 text-white" @click.outside="balanceModalOpen = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <h3 class="font-bold text-white text-sm">ব্যালেন্স এডজাস্টমেন্ট: <span x-text="selectedUser?.name" class="text-indigo-400"></span></h3>
                <button @click="balanceModalOpen = false" class="text-slate-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form :action="'/admin/shopkeepers/' + selectedUser?.id + '/balance'" method="POST" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">অ্যাকশন নির্বাচন করুন</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer border border-slate-700 rounded-xl p-2.5 text-center text-xs font-bold hover:border-emerald-500 has-checked:border-emerald-500 has-checked:bg-emerald-500/20 text-emerald-400">
                            <input type="radio" name="action" value="add" x-model="selectedAction" class="sr-only" checked>
                            + ব্যালেন্স যোগ করুন
                        </label>
                        <label class="cursor-pointer border border-slate-700 rounded-xl p-2.5 text-center text-xs font-bold hover:border-rose-500 has-checked:border-rose-500 has-checked:bg-rose-500/20 text-rose-400">
                            <input type="radio" name="action" value="deduct" x-model="selectedAction" class="sr-only">
                            - ব্যালেন্স কর্তন করুন
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">টাকার পরিমাণ (৳)</label>
                    <input type="number" name="amount" min="1" step="0.01" required placeholder="500"
                           class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-sm font-bold font-mono text-white focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">মন্তব্য / রেফারেন্স</label>
                    <input type="text" name="note" placeholder="যেমন: ক্যাশ পেমেন্ট বা স্পেশাল বোনাস"
                           class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:border-indigo-500">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 text-white font-black rounded-xl text-xs transition shadow-lg shadow-indigo-600/30">
                        ব্যালেন্স নিশ্চিত করুন
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
