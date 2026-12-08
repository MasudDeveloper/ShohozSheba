@extends('layouts.app')

@section('content')
<div class="space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">ওয়ালেট হিসাব খাতা (Passbook Ledger)</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">আপনার অ্যাকাউন্টের প্রতি পয়সার স্বয়ংক্রিয় হিসাব ও ব্যালেন্স ট্রানজিশন</p>
        </div>
        <div class="text-right">
            <span class="text-xs text-slate-400 block font-medium">বর্তমান ব্যালেন্স</span>
            <span class="text-2xl font-black text-blue-600 font-sans">৳ {{ number_format($user->balance, 2) }}</span>
        </div>
    </div>

    <!-- Ledger Table Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-3.5 px-6">বিবরণ (Description)</th>
                        <th class="py-3.5 px-6">পূর্বের ব্যালেন্স</th>
                        <th class="py-3.5 px-6">টাকার পরিমাণ</th>
                        <th class="py-3.5 px-6">পরবর্তী ব্যালেন্স</th>
                        <th class="py-3.5 px-6">ধরন</th>
                        <th class="py-3.5 px-6 text-right">তারিখ ও সময়</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($ledgers as $ledger)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-medium text-slate-800">
                                {{ $ledger->description }}
                            </td>
                            <td class="py-4 px-6 font-sans text-slate-500">
                                ৳ {{ number_format($ledger->before_balance, 2) }}
                            </td>
                            <td class="py-4 px-6 font-sans font-bold {{ $ledger->type === 'credit' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $ledger->type === 'credit' ? '+' : '-' }} ৳ {{ number_format($ledger->amount, 2) }}
                            </td>
                            <td class="py-4 px-6 font-sans font-bold text-slate-900">
                                ৳ {{ number_format($ledger->after_balance, 2) }}
                            </td>
                            <td class="py-4 px-6">
                                @if($ledger->type === 'credit')
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">
                                        Credit (জমা)
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase">
                                        Debit (কর্তন)
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right text-slate-400 font-sans text-[11px]">
                                {{ $ledger->created_at->format('d M, Y h:i:s A') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                এখনো কোনো লেজার এন্ট্রি নেই।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($ledgers->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $ledgers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
