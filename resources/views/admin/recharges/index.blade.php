@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-indigo-400 hover:text-indigo-300 font-bold transition">&larr; কন্ট্রোল সেন্টার</a>
            </div>
            <h2 class="text-2xl font-black text-white tracking-tight mt-1">রিচার্জ অনুমোদন ও হিস্টোরি</h2>
            <p class="text-xs text-slate-400 font-medium mt-0.5">দোকানদারদের পাঠানো বিকাশ, নগদ ও রকেট পেমেন্ট ভেরিফাই করে ব্যালেন্স যোগ করুন</p>
        </div>
    </div>

    <!-- Recharges Table Card -->
    <div class="admin-card bg-slate-900 rounded-3xl border border-slate-800 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-950/60 border-b border-slate-800 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-3.5 px-6">দোকানদার</th>
                        <th class="py-3.5 px-6">মেথড</th>
                        <th class="py-3.5 px-6">প্রেরক মোবাইল</th>
                        <th class="py-3.5 px-6">Transaction ID</th>
                        <th class="py-3.5 px-6">টাকার পরিমাণ (৳)</th>
                        <th class="py-3.5 px-6">স্ট্যাটাস</th>
                        <th class="py-3.5 px-6">তারিখ</th>
                        <th class="py-3.5 px-6 text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-xs text-slate-300">
                    @forelse($recharges as $recharge)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="py-4 px-6">
                                <p class="font-bold text-white">{{ $recharge->user->shop_name ?? $recharge->user->name }}</p>
                                <p class="text-[10px] text-slate-400">{{ $recharge->user->phone }}</p>
                            </td>
                            <td class="py-4 px-6 font-bold uppercase">
                                <span class="px-2 py-0.5 rounded text-[10px] {{ $recharge->method === 'bkash' ? 'bg-pink-500/20 text-pink-300 border border-pink-500/30' : ($recharge->method === 'nagad' ? 'bg-orange-500/20 text-orange-300 border border-orange-500/30' : 'bg-purple-500/20 text-purple-300 border border-purple-500/30') }}">
                                    {{ $recharge->method }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-mono text-slate-300 font-semibold">
                                {{ $recharge->sender_phone }}
                            </td>
                            <td class="py-4 px-6 font-mono font-bold text-amber-400 text-sm">
                                {{ $recharge->transaction_id }}
                            </td>
                            <td class="py-4 px-6 font-sans font-black text-emerald-400 text-base">
                                ৳ {{ number_format($recharge->amount, 2) }}
                            </td>
                            <td class="py-4 px-6">
                                @if($recharge->status === 'approved')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                        Approved
                                    </span>
                                @elseif($recharge->status === 'rejected')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                        Rejected
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 animate-pulse">
                                        Pending
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-slate-400 font-sans text-[11px]">
                                {{ $recharge->created_at->format('d M, Y h:i A') }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if($recharge->status === 'pending')
                                    <div class="flex items-center justify-end gap-2">
                                        <form action="{{ route('admin.recharges.approve', $recharge->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl font-bold text-xs transition shadow-sm">
                                                অনুমোদন
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.recharges.reject', $recharge->id) }}" method="POST" onsubmit="return confirm('এই রিচার্জ রিকোয়েস্ট বাতিল করতে চান?');">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1.5 bg-rose-500/20 hover:bg-rose-600 text-rose-300 hover:text-white rounded-xl font-bold text-xs transition border border-rose-500/30">
                                                বাতিল
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-slate-500 text-[11px]">নিষ্পন্ন</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-500">
                                কোনো রিচার্জ রেকর্ড পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($recharges->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $recharges->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
