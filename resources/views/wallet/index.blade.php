@extends('layouts.app')

@section('content')
<div class="space-y-8">
    
    <!-- Top Balance Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Live Balance -->
        <div class="bg-gradient-to-br from-indigo-700 via-indigo-800 to-slate-900 border border-indigo-500/30 text-white p-6 rounded-3xl shadow-xl relative overflow-hidden flex flex-col justify-between">
            <div>
                <span class="text-xs uppercase tracking-wider text-blue-100 font-semibold">আপনার ওয়ালেট ব্যালেন্স</span>
                <p class="text-3xl font-extrabold tracking-tight font-sans mt-2">৳ {{ number_format($user->balance, 2) }}</p>
                <p class="text-xs text-blue-100/80 mt-1">তাৎক্ষণিক যেকোনো সেবায় ব্যবহারযোগ্য</p>
            </div>
            <div class="mt-4 pt-3 border-t border-white/10 flex justify-between items-center text-xs">
                <span>অ্যাকাউন্ট স্ট্যাটাস:</span>
                <span class="px-2 py-0.5 rounded-full bg-white/20 font-bold uppercase">{{ $user->tier }}</span>
            </div>
        </div>

        <!-- Total Recharged -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase">সর্বমোট সফল রিচার্জ</span>
                <p class="text-3xl font-extrabold text-slate-900 tracking-tight font-sans mt-2">৳ {{ number_format($totalRecharged, 2) }}</p>
                <p class="text-xs text-emerald-600 font-medium mt-1">অ্যাপ্রুভড ট্রানজিশনসমূহ</p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
                <a href="{{ route('wallet.ledger') }}" class="text-blue-600 font-bold hover:underline flex items-center gap-1">
                    <span>হিস্টোরি লেজার দেখুন</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <!-- Support Info -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase">পেমেন্ট হেল্পলাইন</span>
                <p class="text-sm font-bold text-slate-800 mt-2">রিচার্জ বা ব্যালেন্স সংক্রান্ত সমস্যায়:</p>
                <div class="mt-2 space-y-1 text-xs text-slate-600">
                    <p><i class="fab fa-whatsapp text-emerald-500 mr-1.5 text-sm"></i> WhatsApp: <strong>{{ \App\Models\Setting::getValue('support_whatsapp', '01351283384') }}</strong></p>
                    <p><i class="fab fa-telegram text-sky-500 mr-1.5 text-sm"></i> Telegram: <strong>{{ '@' . ltrim(\App\Models\Setting::getValue('support_telegram', 'ShohozShebaSupport'), '@') }}</strong></p>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-400">
                ২৪/৭ যেকোনো সহায়তায় আমরা প্রস্তুত
            </div>
        </div>
    </div>

    <!-- Recharge Methods & Form Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Payment Instruction Cards -->
        <div class="lg:col-span-5 space-y-4">
            <h3 class="font-bold text-slate-900 text-base">পেমেন্ট করার নিয়মাবলী</h3>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-xs space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center font-bold">
                        bK
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-slate-800">বিকাশ পার্সোনাল (Send Money)</h4>
                        <span class="font-mono font-bold text-slate-900 select-all bg-slate-50 px-2 py-0.5 rounded border border-slate-200 text-xs">{{ \App\Models\Setting::getValue('bkash_number', '01351283384') }}</span>
                    </div>
                </div>
                <p class="text-xs text-slate-500">বিকাশ অ্যাপ থেকে Send Money করে ফিরতি মেসেজ থেকে TrxID টি কপি করে ডানের ফর্মে বসান।</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-xs space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center font-bold">
                        NG
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-slate-800">নগদ পার্সোনাল (Send Money)</h4>
                        <span class="font-mono font-bold text-slate-900 select-all bg-slate-50 px-2 py-0.5 rounded border border-slate-200 text-xs">{{ \App\Models\Setting::getValue('nagad_number', '01351283384') }}</span>
                    </div>
                </div>
                <p class="text-xs text-slate-500">নগদ অ্যাপ থেকে Send Money করে Transaction ID টি সংগ্রহ করুন।</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-xs space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
                        RK
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-slate-800">রকেট পার্সোনাল (Send Money)</h4>
                        <span class="font-mono font-bold text-slate-900 select-all bg-slate-50 px-2 py-0.5 rounded border border-slate-200 text-xs">{{ \App\Models\Setting::getValue('rocket_number', '01351283384') }}</span>
                    </div>
                </div>
                <p class="text-xs text-slate-500">রকেট থেকে সেন্ট মানি করে ট্রানজিশন আইডি দিয়ে রিকোয়েস্ট পাঠান।</p>
            </div>
        </div>

        <!-- Recharge Form -->
        <div class="lg:col-span-7 bg-white p-7 rounded-3xl border border-slate-100 shadow-sm">
            <h3 class="font-bold text-slate-900 text-base mb-1">রিচার্জ রিকোয়েস্ট পাঠান</h3>
            <p class="text-xs text-slate-400 mb-5">টাকা পাঠানোর পর নিচের তথ্যগুলো সতর্কতার সাথে পূরণ করুন</p>

            <form action="{{ route('wallet.recharge') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">কোন মেথডে টাকা পাঠিয়েছেন?</label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="cursor-pointer border border-slate-200 rounded-xl p-3 flex flex-col items-center gap-1 text-xs font-medium hover:border-blue-500 transition has-checked:border-blue-600 has-checked:bg-blue-50/60">
                            <input type="radio" name="method" value="bkash" class="sr-only" checked>
                            <span class="font-bold text-pink-600 text-sm">bKash</span>
                            <span class="text-[10px] text-slate-400">বিকাশ</span>
                        </label>
                        <label class="cursor-pointer border border-slate-200 rounded-xl p-3 flex flex-col items-center gap-1 text-xs font-medium hover:border-blue-500 transition has-checked:border-blue-600 has-checked:bg-blue-50/60">
                            <input type="radio" name="method" value="nagad" class="sr-only">
                            <span class="font-bold text-orange-600 text-sm">Nagad</span>
                            <span class="text-[10px] text-slate-400">নগদ</span>
                        </label>
                        <label class="cursor-pointer border border-slate-200 rounded-xl p-3 flex flex-col items-center gap-1 text-xs font-medium hover:border-blue-500 transition has-checked:border-blue-600 has-checked:bg-blue-50/60">
                            <input type="radio" name="method" value="rocket" class="sr-only">
                            <span class="font-bold text-purple-600 text-sm">Rocket</span>
                            <span class="text-[10px] text-slate-400">রকেট</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">প্রেরকের মোবাইল নম্বর</label>
                    <input type="text" name="sender_phone" placeholder="01XXXXXXXXX" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">টাকার পরিমাণ (৳)</label>
                        <input type="number" name="amount" min="10" placeholder="500" required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Transaction ID (TrxID)</label>
                        <input type="text" name="transaction_id" placeholder="BH98ZX..." required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm uppercase font-mono font-bold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    </div>
                </div>

                <div class="pt-3">
                    <button type="submit" 
                            class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-sm transition shadow-md shadow-blue-500/20 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>রিচার্জ সাবমিট করুন</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Past Recharge Requests Table -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-base">আপনার রিচার্জ রিকোয়েস্ট তালিকা</h3>
            <span class="text-xs text-slate-400">সর্বশেষ ১০টি রিচার্জ রেকর্ড</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-3.5 px-6">মেথড</th>
                        <th class="py-3.5 px-6">প্রেরক নম্বর</th>
                        <th class="py-3.5 px-6">Transaction ID</th>
                        <th class="py-3.5 px-6">পরিমাণ (৳)</th>
                        <th class="py-3.5 px-6">স্ট্যাটাস</th>
                        <th class="py-3.5 px-6">তারিখ ও সময়</th>
                        <th class="py-3.5 px-6">মন্তব্য</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($recharges as $recharge)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-bold uppercase text-slate-800">
                                {{ $recharge->method }}
                            </td>
                            <td class="py-4 px-6 font-mono text-slate-600">
                                {{ $recharge->sender_phone }}
                            </td>
                            <td class="py-4 px-6 font-mono font-bold text-blue-600">
                                {{ $recharge->transaction_id }}
                            </td>
                            <td class="py-4 px-6 font-sans font-bold text-slate-900">
                                ৳ {{ number_format($recharge->amount, 2) }}
                            </td>
                            <td class="py-4 px-6">
                                @if($recharge->status === 'approved')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        অনুমোদিত (Approved)
                                    </span>
                                @elseif($recharge->status === 'rejected')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        বাতিল (Rejected)
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        অপেক্ষমান (Pending)
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-slate-400 font-sans text-[11px]">
                                {{ $recharge->created_at->format('d M, Y h:i A') }}
                            </td>
                            <td class="py-4 px-6 text-slate-500 text-[11px]">
                                {{ $recharge->admin_note ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">
                                এখনো কোনো রিচার্জ রিকোয়েস্ট নেই।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
