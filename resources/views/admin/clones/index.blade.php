@extends('layouts.admin')

@section('content')
<div class="space-y-6" x-data="{
    openEditModal: false,
    editData: {
        id: '',
        name: '',
        category_id: '',
        regular_price: '',
        vip_price: '',
        is_active: '1',
        delivery_time: 'ইনস্ট্যান্ট অটো',
        notice: '',
        description: '',
        actionUrl: ''
    },
    editService(service, url) {
        this.editData = {
            id: service.id,
            name: service.name,
            category_id: service.category_id,
            regular_price: service.regular_price,
            vip_price: service.vip_price,
            is_active: service.is_active ? '1' : '0',
            delivery_time: service.delivery_time || 'ইনস্ট্যান্ট অটো',
            notice: service.notice || '',
            description: service.description || '',
            actionUrl: url
        };
        this.openEditModal = true;
    }
}">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-indigo-400 hover:text-indigo-300 font-bold transition">&larr; কন্ট্রোল সেন্টার</a>
            </div>
            <h2 class="text-2xl font-black text-white tracking-tight mt-1 flex items-center gap-2">
                <span>ক্লোন সার্ভিস ও মেকার কন্ট্রোল</span>
                <span class="px-2.5 py-0.5 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/30 text-[10px] font-black uppercase">নিজস্ব সিস্টেম</span>
            </h2>
            <p class="text-xs text-slate-400 font-medium mt-0.5">আমাদের নিজস্ব অটো ক্লোন সনদ সার্ভিসগুলোর অন/অফ, আপকামিং, রেট ও তৈরি করা ডকুমেন্ট লগ এখান থেকে নিয়ন্ত্রণ করুন</p>
        </div>
    </div>

    <!-- Quick KPIs -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="admin-card bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between shadow-xl">
            <div>
                <p class="text-[11px] font-semibold text-slate-400">মোট ক্লোন সার্ভিস</p>
                <p class="text-2xl font-black text-white mt-1">{{ $totalCloneServices }}টি</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 flex items-center justify-center">
                <i class="fa-solid fa-stamp"></i>
            </div>
        </div>

        <div class="admin-card bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between shadow-xl">
            <div>
                <p class="text-[11px] font-semibold text-emerald-400">চালু (Live)</p>
                <p class="text-2xl font-black text-emerald-400 mt-1">{{ $activeCloneServices }}টি</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <div class="admin-card bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between shadow-xl">
            <div>
                <p class="text-[11px] font-semibold text-amber-400">মোট তৈরি ডকুমেন্ট</p>
                <p class="text-2xl font-black text-amber-400 mt-1">{{ $totalGenerated }}টি</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
        </div>

        <div class="admin-card bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between shadow-xl">
            <div>
                <p class="text-[11px] font-semibold text-sky-400">আজকের জেনারেট</p>
                <p class="text-2xl font-black text-sky-400 mt-1">{{ $todayGenerated }}টি</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-500/15 border border-sky-500/30 text-sky-400 flex items-center justify-center">
                <i class="fa-solid fa-bolt"></i>
            </div>
        </div>
    </div>

    <!-- Section 1: Clone Services Control Table -->
    <div class="admin-card bg-slate-900 rounded-3xl border border-slate-800 shadow-xl overflow-hidden p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 flex items-center justify-center">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <div>
                    <h3 class="font-bold text-white text-base">ক্লোন মেকার সার্ভিস তালিকা ও কন্ট্রোল</h3>
                    <p class="text-[11px] text-slate-400">টিন, মার্কশিট, ভ্যাকসিন কার্ডসহ যেকোনো ক্লোন সার্ভিস এখান থেকে ১ ক্লিকে ON/OFF ও রেট পরিবর্তন করুন</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-800 bg-slate-950/40">
                        <th class="py-3 px-3">সার্ভিসের নাম</th>
                        <th class="py-3 px-3">রেগুলার (৳)</th>
                        <th class="py-3 px-3">VIP রেট (৳)</th>
                        <th class="py-3 px-3">স্ট্যাটাস (ON / OFF)</th>
                        <th class="py-3 px-3 text-right">এডিট</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @foreach($cloneServices as $service)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="py-3.5 px-3">
                                <div class="font-bold text-white text-sm flex flex-wrap items-center gap-2">
                                    <span>{{ $service->name }}</span>
                                    @if(!$service->is_active && in_array($service->slug, ['tin_certificate', 'marksheet_maker']))
                                        <span class="px-2 py-0.5 rounded-full bg-amber-500/20 border border-amber-500/30 text-amber-300 text-[10px] font-bold">আপকামিং</span>
                                    @elseif(!$service->is_active)
                                        <span class="px-2 py-0.5 rounded-full bg-rose-500/20 border border-rose-500/30 text-rose-300 text-[10px] font-bold">বন্ধ</span>
                                    @endif
                                </div>
                                <span class="text-[10px] text-slate-500 font-mono">{{ $service->slug }}</span>
                            </td>
                            <td class="py-3.5 px-3 font-mono font-bold text-white whitespace-nowrap">
                                ৳ {{ number_format($service->regular_price, 2) }}
                            </td>
                            <td class="py-3.5 px-3 font-mono font-bold text-amber-400 whitespace-nowrap">
                                ৳ {{ number_format($service->vip_price, 2) }}
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <form action="{{ route('admin.services.toggle_status', $service->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1 rounded-full text-[11px] font-bold transition flex items-center gap-1.5 {{ $service->is_active ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 hover:bg-emerald-500/30' : 'bg-slate-800 text-slate-400 border border-slate-700 hover:bg-slate-700' }}">
                                        <span class="w-2 h-2 rounded-full {{ $service->is_active ? 'bg-emerald-400' : 'bg-slate-500' }}"></span>
                                        <span>{{ $service->is_active ? 'সক্রিয় (ON)' : 'বন্ধ (OFF)' }}</span>
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                <button type="button"
                                        @click="editService({{ json_encode($service) }}, '{{ route('admin.services.update', $service->id) }}')"
                                        class="px-3 py-1.5 bg-sky-500/20 hover:bg-sky-500/30 text-sky-300 border border-sky-500/30 font-bold rounded-xl text-xs transition inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span>রেট ও নোটিশ</span>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 2: Generated Clone Documents Log -->
    <div class="admin-card bg-slate-900 rounded-3xl border border-slate-800 shadow-xl overflow-hidden p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 flex items-center justify-center">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <h3 class="font-bold text-white text-base">তৈরি করা ক্লোন ডকুমেন্ট হিস্টোরি</h3>
                    <p class="text-[11px] text-slate-400">দোকানদারদের তৈরি করা সব অটো ডকুমেন্ট এখান থেকে প্রিন্ট/ভিউ ও ডিলিট করতে পারবেন</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-800 bg-slate-950/40">
                        <th class="py-3 px-3">তারিখ ও সময়</th>
                        <th class="py-3 px-3">দোকানদার</th>
                        <th class="py-3 px-3">ডকুমেন্ট ধরন</th>
                        <th class="py-3 px-3">নম্বর / আইডি</th>
                        <th class="py-3 px-3">ব্যক্তির নাম</th>
                        <th class="py-3 px-3 text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-slate-300">
                    @forelse($records as $rec)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="py-3.5 px-3 font-mono text-[11px] text-slate-400 whitespace-nowrap">
                                {{ $rec->created_at->format('d M, Y h:i A') }}
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="font-bold text-white">{{ $rec->user->shop_name ?? $rec->user->name ?? 'N/A' }}</span>
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-lg bg-indigo-500/20 border border-indigo-500/30 text-indigo-300 font-bold text-[10px] uppercase">
                                    {{ strtoupper($rec->document_type) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 font-mono font-bold text-sky-300 whitespace-nowrap">
                                {{ $rec->identifier_no ?? '-' }}
                            </td>
                            <td class="py-3.5 px-3 font-semibold text-white">
                                {{ $rec->person_name ?? '-' }}
                            </td>
                            <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    @if(\Illuminate\Support\Facades\Route::has("maker.{$rec->document_type}.print"))
                                        <a href="{{ route("maker.{$rec->document_type}.print", $rec->id) }}" target="_blank"
                                           class="px-3 py-1.5 bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 border border-emerald-500/30 rounded-xl text-xs font-bold transition inline-flex items-center gap-1">
                                            <i class="fa-solid fa-print"></i>
                                            <span>প্রিন্ট ভিউ</span>
                                        </a>
                                    @endif

                                    <form action="{{ route('admin.clones.records.destroy', $rec->id) }}" method="POST" onsubmit="return confirm('এই ক্লোন রেকর্ডটি ডিলিট করতে চান?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 bg-rose-500/15 hover:bg-rose-500/30 text-rose-400 border border-rose-500/30 rounded-xl text-xs transition" title="ডিলিট">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">এখনো কোনো ক্লোন ডকুমেন্ট তৈরি হয়নি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($records->hasPages())
            <div class="pt-3 border-t border-slate-800">
                {{ $records->links() }}
            </div>
        @endif
    </div>

    <!-- Edit Modal -->
    <div x-show="openEditModal"
         class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        <div @click.away="openEditModal = false" class="admin-card bg-slate-900 rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-800 space-y-4 text-white">
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <h3 class="font-extrabold text-white text-base">ক্লোন সার্ভিস এডিট করুন</h3>
                <button @click="openEditModal = false" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form :action="editData.actionUrl" method="POST" class="space-y-4 text-xs">
                @csrf
                <input type="hidden" name="category_id" x-model="editData.category_id">
                <input type="hidden" name="delivery_time" x-model="editData.delivery_time">

                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">সার্ভিসের নাম</label>
                    <input type="text" name="name" x-model="editData.name" required class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white font-semibold">
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1.5">রেগুলার (৳)</label>
                        <input type="number" step="0.01" name="regular_price" x-model="editData.regular_price" required class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-white font-mono font-bold">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1.5">VIP রেট (৳)</label>
                        <input type="number" step="0.01" name="vip_price" x-model="editData.vip_price" required class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-amber-400 font-mono font-bold">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1.5">স্ট্যাটাস</label>
                        <select name="is_active" x-model="editData.is_active" class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-white font-bold">
                            <option value="1">সক্রিয় (ON)</option>
                            <option value="0">বন্ধ / আপকামিং (OFF)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-amber-300 mb-1.5">জরুরি নোটিশ (ঐচ্ছিক)</label>
                    <textarea name="notice" x-model="editData.notice" rows="2" class="w-full px-3.5 py-2 bg-slate-950 border border-slate-700 rounded-xl text-white"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openEditModal = false" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl">বাতিল</button>
                    <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white font-bold rounded-xl">সংরক্ষণ করুন</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
