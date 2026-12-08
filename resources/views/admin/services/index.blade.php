@extends('layouts.admin')

@section('content')
<div class="space-y-6" x-data="{
    openAddModal: false,
    openEditModal: false,
    editData: {
        id: '',
        name: '',
        category_id: '',
        regular_price: '',
        vip_price: '',
        is_active: '1',
        delivery_time: '',
        estimated_minutes: 20,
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
            delivery_time: service.delivery_time || '২০ মিনিট',
            estimated_minutes: service.estimated_minutes || 20,
            notice: service.notice || '',
            description: service.description || '',
            actionUrl: url
        };
        this.openEditModal = true;
    }
}">
    
    <!-- Top Bar with Stats & Add Button -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-slate-400 hover:text-sky-400 transition flex items-center gap-1 font-semibold">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>কন্ট্রোল সেন্টার</span>
                </a>
            </div>
            <h2 class="text-2xl font-black text-white tracking-tight mt-1 flex items-center gap-2">
                <span>সার্ভিস ও রেট কন্ট্রোল প্যানেল</span>
                <span class="w-2.5 h-2.5 rounded-full bg-sky-500 shadow-sm shadow-sky-500/50"></span>
            </h2>
            <p class="text-xs text-slate-400 font-medium mt-0.5">প্রতিটি সেবার নাম, লাইভ নোটিশ/নির্দেশনা, অন/অফ স্ট্যাটাস ও রেট নিয়ন্ত্রণ করুন</p>
        </div>

        <div class="flex items-center gap-3">
            <button @click="openAddModal = true" class="px-5 py-2.5 bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-600 hover:to-indigo-700 text-white font-bold rounded-2xl text-xs transition shadow-lg shadow-sky-500/20 flex items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i>
                <span>নতুন সেবা যুক্ত করুন</span>
            </button>
        </div>
    </div>

    <!-- Quick Stat Cards -->
    @php
        $totalServices = 0;
        $activeServices = 0;
        foreach($categories as $cat) {
            foreach($cat->services as $s) {
                $totalServices++;
                if($s->is_active) $activeServices++;
            }
        }
        $inactiveServices = $totalServices - $activeServices;
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="admin-card bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between shadow-xl">
            <div>
                <p class="text-xs font-semibold text-slate-400">মোট সার্ভিস</p>
                <p class="text-2xl font-black text-white mt-1">{{ $totalServices }}টি</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-sky-500/10 border border-sky-500/20 text-sky-400 flex items-center justify-center text-lg">
                <i class="fa-solid fa-cubes"></i>
            </div>
        </div>

        <div class="admin-card bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between shadow-xl">
            <div>
                <p class="text-xs font-semibold text-emerald-400">চালু সার্ভিস (Active)</p>
                <p class="text-2xl font-black text-emerald-400 mt-1">{{ $activeServices }}টি</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center text-lg">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <div class="admin-card bg-slate-900 border border-slate-800 p-5 rounded-2xl flex items-center justify-between shadow-xl">
            <div>
                <p class="text-xs font-semibold text-rose-400">সাময়িক বন্ধ (Offline)</p>
                <p class="text-2xl font-black text-rose-400 mt-1">{{ $inactiveServices }}টি</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-center text-lg">
                <i class="fa-solid fa-power-off"></i>
            </div>
        </div>
    </div>

    <!-- Category Grouped Service Tables -->
    @foreach($categories as $category)
        <div class="admin-card bg-slate-900 rounded-3xl border border-slate-800 shadow-xl overflow-hidden space-y-4 p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-sky-500/10 border border-sky-500/20 text-sky-400 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-base flex items-center gap-2">
                            <span>{{ $category->name }}</span>
                            <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-slate-800 border border-slate-700 text-slate-300 font-semibold">
                                {{ count($category->services) }}টি সেবা
                            </span>
                        </h3>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-800 bg-slate-950/40">
                            <th class="py-3 px-3">সেবার বিবরণ ও নির্দেশনা</th>
                            <th class="py-3 px-3">ধরন</th>
                            <th class="py-3 px-3">ডেলিভারি সময়</th>
                            <th class="py-3 px-3">রেগুলার (৳)</th>
                            <th class="py-3 px-3">VIP রেট (৳)</th>
                            <th class="py-3 px-3">অন/অফ স্ট্যাটাস</th>
                            <th class="py-3 px-3 text-right">ম্যানেজ ও এডিট</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @forelse($category->services as $service)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-3.5 px-3">
                                    <div class="font-bold text-white text-sm flex items-center gap-2">
                                        <span>{{ $service->name }}</span>
                                        @if(!$service->is_active)
                                            <span class="px-2 py-0.5 rounded-full bg-rose-500/20 border border-rose-500/30 text-rose-300 text-[10px] font-bold">বন্ধ</span>
                                        @endif
                                    </div>
                                    @if($service->notice)
                                        <div class="mt-1 flex items-start gap-1 text-[11px] text-amber-300 bg-amber-950/40 px-2.5 py-1 rounded-lg border border-amber-800/60 max-w-md">
                                            <i class="fa-solid fa-bullhorn text-[10px] mt-0.5 text-amber-400"></i>
                                            <span class="truncate" title="{{ $service->notice }}"><strong>নোটিশ:</strong> {{ Str::limit($service->notice, 65) }}</span>
                                        </div>
                                    @endif
                                </td>
                                
                                <td class="py-3.5 px-3">
                                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold {{ $service->type === 'auto' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'bg-sky-500/15 text-sky-300 border border-sky-500/30' }}">
                                        {{ $service->type === 'auto' ? 'ইনস্ট্যান্ট অটো' : 'ম্যানুয়াল অর্ডার' }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-3 font-medium text-slate-400">
                                    <span class="flex items-center gap-1.5 text-slate-300 font-semibold">
                                        <i class="fa-regular fa-clock text-[10px] text-sky-400"></i>
                                        <span>{{ $service->estimated_minutes ?? 20 }} মিনিট</span>
                                    </span>
                                    <span class="text-[10px] text-slate-500 block">{{ $service->delivery_time ?? '২০ মিনিট' }}</span>
                                </td>

                                <td class="py-3.5 px-3 font-mono font-bold text-white">
                                    ৳ {{ number_format($service->regular_price, 2) }}
                                </td>

                                <td class="py-3.5 px-3 font-mono font-bold text-amber-400">
                                    ৳ {{ number_format($service->vip_price, 2) }}
                                </td>

                                <td class="py-3.5 px-3">
                                    <form action="{{ route('admin.services.toggle_status', $service->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="px-3 py-1 rounded-full text-[11px] font-bold transition flex items-center gap-1.5 {{ $service->is_active ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 hover:bg-emerald-500/30' : 'bg-slate-800 text-slate-400 border border-slate-700 hover:bg-slate-700' }}">
                                            <span class="w-2 h-2 rounded-full {{ $service->is_active ? 'bg-emerald-400 shadow-sm shadow-emerald-400/50' : 'bg-slate-500' }}"></span>
                                            <span>{{ $service->is_active ? 'সক্রিয় (ON)' : 'বন্ধ (OFF)' }}</span>
                                        </button>
                                    </form>
                                </td>

                                <td class="py-3.5 px-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" 
                                                @click="editService({{ json_encode($service) }}, '{{ route('admin.services.update', $service->id) }}')" 
                                                class="px-3 py-1.5 bg-sky-500/20 hover:bg-sky-500/30 text-sky-300 border border-sky-500/30 font-bold rounded-xl text-xs transition flex items-center gap-1.5">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            <span>এডিট ও নোটিশ</span>
                                        </button>
                                        
                                        <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই সার্ভিসটি মুছে ফেলতে চান?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-400 transition" title="সার্ভিস মুছুন">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-slate-500">এই ক্যাটাগরিতে কোনো সেবা নেই</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

    <!-- Edit & Notice Modal -->
    <div x-show="openEditModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-xs flex items-center justify-center p-4" 
         style="display: none;">
        
        <div @click.away="openEditModal = false" class="admin-card bg-slate-900 rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-slate-800 space-y-5 text-white">
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-sky-500/15 border border-sky-500/30 text-sky-400 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-sliders"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-white text-lg">সার্ভিস এডিট ও নোটিশ কনফিগার</h3>
                        <p class="text-xs text-slate-400">নাম, রেট, অন/অফ এবং গ্রাহকের স্ক্রিনে প্রদর্শিত নোটিশ পরিবর্তন করুন</p>
                    </div>
                </div>
                <button @click="openEditModal = false" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form :action="editData.actionUrl" method="POST" class="space-y-4">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">সার্ভিসের নাম <span class="text-rose-400">*</span></label>
                        <input type="text" name="name" x-model="editData.name" required class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-semibold text-white focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500/30">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">ক্যাটাগরি</label>
                        <select name="category_id" x-model="editData.category_id" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-semibold text-white focus:outline-none">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">রেগুলার রেট (৳) <span class="text-rose-400">*</span></label>
                        <input type="number" step="0.01" name="regular_price" x-model="editData.regular_price" required class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs font-mono font-bold text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">VIP রেট (৳) <span class="text-rose-400">*</span></label>
                        <input type="number" step="0.01" name="vip_price" x-model="editData.vip_price" required class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs font-mono font-bold text-amber-400">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">স্ট্যাটাস (চালু/বন্ধ)</label>
                        <select name="is_active" x-model="editData.is_active" class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs font-bold text-white">
                            <option value="1">সক্রিয় (ON)</option>
                            <option value="0">সাময়িক বন্ধ (OFF)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">ডিফল্ট কাউন্টডাউন সময় (মিনিট) <span class="text-rose-400">*</span></label>
                        <input type="number" min="1" max="10080" name="estimated_minutes" x-model="editData.estimated_minutes" required placeholder="20" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-mono font-bold text-sky-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">ডেলিভারি সময় নোট (যেমন: ২০ মিনিট)</label>
                        <input type="text" name="delivery_time" x-model="editData.delivery_time" placeholder="২০-৩০ মিনিট" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-semibold text-white focus:outline-none">
                    </div>
                </div>

                <div class="p-4 bg-amber-950/30 border border-amber-800/60 rounded-2xl space-y-1.5">
                    <label class="block text-xs font-bold text-amber-300 flex items-center gap-1.5">
                        <i class="fa-solid fa-bullhorn text-amber-400"></i>
                        <span>জরুরি নোটিশ / বিশেষ নির্দেশনা (গ্রাহকের স্ক্রিনে দেখতে পাবে)</span>
                    </label>
                    <textarea name="notice" x-model="editData.notice" rows="2" placeholder="যেমন: সার্ভার স্লো আছে, ১০ মিনিট সময় লাগতে পারে। অথবা: শুধুমাত্র ১০ বা ১৭ ডিজিট এনআইডি দিন..." class="w-full px-3.5 py-2 bg-slate-950 border border-amber-800/60 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-500"></textarea>
                    <p class="text-[11px] text-amber-400/80">এখানে যা লিখবেন, দোকানদার অর্ডার পেজে ঢোকার সাথে সাথে একটি স্পষ্ট হাইলাইট বক্সে দেখতে পাবে।</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">সেবার সাধারণ বিবরণ (ঐচ্ছিক)</label>
                    <textarea name="description" x-model="editData.description" rows="2" placeholder="সেবা সম্পর্কে সংক্ষিপ্ত বর্ণনা..." class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white focus:outline-none"></textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <button type="button" @click="openEditModal = false" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl text-xs transition">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 bg-sky-500 hover:bg-sky-600 text-white font-bold rounded-xl text-xs transition shadow-lg shadow-sky-500/20 flex items-center gap-2">
                        <i class="fa-solid fa-check"></i>
                        <span>পরিবর্তন সংরক্ষণ করুন</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Service Modal -->
    <div x-show="openAddModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-xs flex items-center justify-center p-4" 
         style="display: none;">
        
        <div @click.away="openAddModal = false" class="admin-card bg-slate-900 rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-slate-800 space-y-5 text-white">
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-plus-circle text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-white text-lg">নতুন সেবা তৈরি করুন</h3>
                        <p class="text-xs text-slate-400">যেকোনো নতুন ডিজিটাল সেবা যুক্ত করে রেট ও ইনপুট নির্ধারণ করুন</p>
                    </div>
                </div>
                <button @click="openAddModal = false" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('admin.services.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">ক্যাটাগরি নির্বাচন করুন <span class="text-rose-400">*</span></label>
                    <select name="category_id" required class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-semibold text-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">সার্ভিসের নাম <span class="text-rose-400">*</span></label>
                        <input type="text" name="name" required placeholder="যেমন: নতুন ভোটার সাইন কপি" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-semibold text-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">সার্ভিস টাইপ <span class="text-rose-400">*</span></label>
                        <select name="type" required class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-semibold text-white">
                            <option value="manual">ম্যানুয়াল অর্ডার (দোকানদার ফর্ম পূরণ করবে, এডমিন রেজাল্ট দিবে)</option>
                            <option value="auto">ইনস্ট্যান্ট অটো মেকার (সরাসরি সফটওয়্যার দিয়ে জেনারেট)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">রেগুলার রেট (৳) <span class="text-rose-400">*</span></label>
                        <input type="number" step="0.01" name="regular_price" required placeholder="100.00" class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs font-mono font-bold text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">VIP রেট (৳) <span class="text-rose-400">*</span></label>
                        <input type="number" step="0.01" name="vip_price" required placeholder="80.00" class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs font-mono font-bold text-amber-400">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">কাউন্টডাউন সময় (মিনিট) <span class="text-rose-400">*</span></label>
                        <input type="number" min="1" max="10080" name="estimated_minutes" value="20" required class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs font-mono font-bold text-sky-400">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">ডেলিভারি সময় নোট (ঐচ্ছিক)</label>
                    <input type="text" name="delivery_time" placeholder="২০-৩০ মিনিট" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-semibold text-white">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">প্রয়োজনীয় ইনপুট ফিল্ডসমূহ (কমা দিয়ে লিখুন)</label>
                    <input type="text" name="field_names" placeholder="যেমন: NID নম্বর, জন্ম তারিখ, মোবাইল নম্বর" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white">
                    <p class="text-[11px] text-slate-400 mt-1">দোকানদার অর্ডার দেওয়ার সময় এই ফিল্ডগুলো পূরণ করতে হবে। ফাঁকা রাখলে ডিফল্ট ফিল্ড থাকবে।</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">জরুরি নোটিশ / বিশেষ নির্দেশনা</label>
                    <textarea name="notice" rows="2" placeholder="গ্রাহককে দেখানোর জন্য বিশেষ কোনো নির্দেশনা থাকলে এখানে লিখুন..." class="w-full px-3.5 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white"></textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <button type="button" @click="openAddModal = false" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl text-xs transition">
                        বাতিল
                    </button>
                    <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition shadow-lg shadow-indigo-500/20 flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i>
                        <span>সেবা যুক্ত করুন</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
