@extends('layouts.admin')

@section('content')
<div class="space-y-6" x-data="adminOrdersManager()">
    
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-indigo-400 hover:text-indigo-300 font-bold transition">&larr; কন্ট্রোল সেন্টার</a>
            </div>
            <h2 class="text-2xl font-black text-white tracking-tight mt-1">অর্ডার কন্ট্রোল ও ফুলফিলমেন্ট</h2>
            <p class="text-xs text-slate-400 font-medium mt-0.5">সব অর্ডার তৈরি, প্রসেস, টাইম সেট, মেসেজ রিপ্লাই এবং ডিলিট এখান থেকেই নিয়ন্ত্রণ করুন</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Create Order Button -->
            <button type="button" @click="createOrderModal = true"
                    class="px-4 py-2 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-black rounded-xl text-xs transition shadow-lg shadow-emerald-600/20 flex items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i>
                <span>অ্যাডমিন থেকে অর্ডার দিন</span>
            </button>

            <!-- Filter tabs -->
            <div class="flex items-center gap-1.5 bg-slate-900 p-1.5 rounded-xl border border-slate-800 text-xs shadow-sm overflow-x-auto max-w-full">
                <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap shrink-0 {{ empty($status) ? 'bg-indigo-600 text-white font-black shadow-md' : 'text-slate-400 hover:text-white' }}">সব</a>
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap shrink-0 {{ $status === 'pending' ? 'bg-amber-500 text-slate-950 font-black shadow-md' : 'text-slate-400 hover:text-white' }}">পেন্ডিং</a>
                <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap shrink-0 {{ $status === 'processing' ? 'bg-blue-600 text-white font-black shadow-md' : 'text-slate-400 hover:text-white' }}">প্রসেসিং</a>
                <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap shrink-0 {{ $status === 'completed' ? 'bg-emerald-600 text-white font-black shadow-md' : 'text-slate-400 hover:text-white' }}">সম্পন্ন</a>
                <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap shrink-0 {{ $status === 'cancelled' ? 'bg-rose-600 text-white font-black shadow-md' : 'text-slate-400 hover:text-white' }}">বাতিল</a>
            </div>
        </div>
    </div>

    <!-- Orders Table Card -->
    <div class="admin-card bg-slate-900 rounded-3xl border border-slate-800 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-950/60 border-b border-slate-800 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-3.5 px-5"># অর্ডার নং</th>
                        <th class="py-3.5 px-5">দোকানদার</th>
                        <th class="py-3.5 px-5">সার্ভিস ও তথ্য</th>
                        <th class="py-3.5 px-5">রেট (৳)</th>
                        <th class="py-3.5 px-5">নির্ধারিত সময়</th>
                        <th class="py-3.5 px-5">স্ট্যাটাস</th>
                        <th class="py-3.5 px-5 text-right">ম্যানেজ ও মেসেজ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-xs text-slate-300">
                    @forelse($orders as $ord)
                        @php
                            $unreadCount = $ord->messages->where('sender_role', 'shopkeeper')->where('is_read', false)->count();
                            $totalMsgCount = $ord->messages->count();
                            $deadlineMs = $ord->expected_delivery_at ? $ord->expected_delivery_at->timestamp * 1000 : 0;
                        @endphp
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="py-4 px-5 font-mono font-bold text-indigo-400 whitespace-nowrap">
                                #{{ $ord->order_no }}
                                <span class="text-[10px] text-slate-400 block font-sans">{{ $ord->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="py-4 px-5">
                                <p class="font-bold text-white">{{ $ord->user->shop_name ?? $ord->user->name }}</p>
                                <p class="text-[10px] text-slate-400">{{ $ord->user->phone }}</p>
                            </td>
                            <td class="py-4 px-5 max-w-xs">
                                <p class="font-bold text-slate-100 mb-1">{{ $ord->service->name ?? 'কাস্টম কাজ' }}</p>
                                <div class="flex flex-wrap gap-1">
                                    @if(is_array($ord->input_data))
                                        @foreach($ord->input_data as $k => $v)
                                            @if(!is_array($v) && is_string($v) && !str_contains($v, 'orders/'))
                                                <span class="inline-block bg-slate-800 px-2 py-0.5 rounded text-[10px] border border-slate-700 text-slate-300">{{ $k }}: {{ Str::limit($v, 40) }}</span>
                                            @elseif(!is_array($v) && !is_null($v))
                                                <span class="inline-block bg-slate-800 px-2 py-0.5 rounded text-[10px] border border-slate-700 text-slate-300">{{ $k }}: {{ $v }}</span>
                                            @endif
                                        @endforeach
                                    @endif
                                    @if($ord->attachment_path)
                                        <a href="{{ asset('storage/' . $ord->attachment_path) }}" target="_blank" class="text-sky-400 font-bold hover:underline text-[10px]">
                                            [ফাইল দেখুন]
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-5 font-mono font-bold text-emerald-400 text-sm whitespace-nowrap">
                                ৳ {{ number_format($ord->price, 2) }}
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                @if(in_array($ord->status, ['pending', 'processing']) && $deadlineMs > 0)
                                    <div class="space-y-1">
                                        <span class="text-[10px] text-slate-400 block">টার্গেট: {{ $ord->estimated_minutes ?? 20 }} মিনিট</span>
                                        <span class="px-2 py-0.5 rounded-md font-mono font-bold text-[11px] inline-flex items-center gap-1"
                                              :class="isOverdue({{ $deadlineMs }}) ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40 animate-pulse' : 'bg-sky-500/15 text-sky-300 border border-sky-500/30'">
                                            <i class="fa-regular fa-clock text-[10px]"></i>
                                            <span x-text="formatRemaining({{ $deadlineMs }})"></span>
                                        </span>
                                    </div>
                                @else
                                    <span class="text-[11px] text-slate-500">{{ $ord->estimated_minutes ?? 20 }} মিনিট</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                @if($ord->status === 'completed')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                        Completed
                                    </span>
                                @elseif($ord->status === 'processing')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-500/20 text-blue-300 border border-blue-500/30">
                                        Processing
                                    </span>
                                @elseif($ord->status === 'cancelled')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                        Cancelled
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 animate-pulse">
                                        Pending
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Chat / Messages Button -->
                                    <button type="button"
                                            @click="openChat({{ json_encode([
                                                'id' => $ord->id,
                                                'order_no' => $ord->order_no,
                                                'shop_name' => $ord->user->shop_name ?? $ord->user->name,
                                                'service_name' => $ord->service->name ?? 'কাস্টম কাজ',
                                                'messages' => $ord->messages->map(fn($m) => [
                                                    'id' => $m->id,
                                                    'sender_role' => $m->sender_role,
                                                    'sender_name' => $m->sender_role === 'admin' ? 'সুপার অ্যাডমিন' : ($m->user->name ?? 'দোকানদার'),
                                                    'message' => $m->message,
                                                    'time' => $m->created_at->format('d M, h:i A'),
                                                ])
                                            ]) }})"
                                            class="relative px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 border {{ $unreadCount > 0 ? 'bg-amber-500/20 border-amber-500/50 text-amber-300 hover:bg-amber-500/30' : 'bg-slate-800 border-slate-700 text-slate-300 hover:bg-slate-700' }}">
                                        <i class="fa-regular fa-comment-dots"></i>
                                        <span>মেসেজ ({{ $totalMsgCount }})</span>
                                        @if($unreadCount > 0)
                                            <span class="px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[9px] font-black animate-bounce">{{ $unreadCount }}</span>
                                        @endif
                                    </button>

                                    <!-- Edit / Process Button -->
                                    <button type="button"
                                            @click="openManage({{ json_encode([
                                                'id' => $ord->id,
                                                'order_no' => $ord->order_no,
                                                'status' => $ord->status,
                                                'price' => $ord->price,
                                                'estimated_minutes' => $ord->estimated_minutes ?? 20,
                                                'admin_note' => $ord->admin_note ?? ''
                                            ]) }})"
                                            class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold transition shadow-sm">
                                        ম্যানেজ
                                    </button>

                                    <!-- Delete Order Button -->
                                    <form action="{{ route('admin.orders.destroy', $ord->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে অর্ডার #{{ $ord->order_no }} ডিলিট করতে চান?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-xl bg-rose-500/10 hover:bg-rose-500/25 text-rose-400 border border-rose-500/20 transition" title="অর্ডার ডিলিট করুন">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-500">কোনো অর্ডার পাওয়া যায়নি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <!-- CREATE ORDER FROM ADMIN MODAL -->
    <div x-show="createOrderModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/80 backdrop-blur-xs" 
         style="display: none;">
        
        <div class="admin-card bg-slate-900 rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-800 text-white" @click.outside="createOrderModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <h3 class="font-bold text-white text-sm flex items-center gap-2">
                    <i class="fa-solid fa-plus-circle text-emerald-400"></i>
                    <span>অ্যাডমিন প্যানেল থেকে নতুন অর্ডার তৈরি করুন</span>
                </h3>
                <button @click="createOrderModal = false" class="text-slate-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('admin.orders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">দোকানদার নির্বাচন করুন <span class="text-rose-400">*</span></label>
                        <select name="user_id" x-model="newOrder.user_id" @change="syncServiceDefaults()" required class="w-full px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-semibold text-white">
                            <option value="">-- দোকানদার বেছে নিন --</option>
                            @foreach($shopkeepers as $sk)
                                <option value="{{ $sk->id }}" data-tier="{{ $sk->tier }}">
                                    {{ $sk->shop_name ?? $sk->name }} (৳{{ number_format($sk->balance, 0) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">সার্ভিস নির্বাচন করুন <span class="text-rose-400">*</span></label>
                        <select name="service_id" x-model="newOrder.service_id" @change="syncServiceDefaults()" required class="w-full px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-semibold text-white">
                            <option value="">-- সার্ভিস বেছে নিন --</option>
                            @foreach($services as $srv)
                                <option value="{{ $srv->id }}"
                                        data-regular="{{ $srv->regular_price }}"
                                        data-vip="{{ $srv->vip_price }}"
                                        data-minutes="{{ $srv->estimated_minutes ?? 20 }}">
                                    {{ $srv->name }} (৳{{ number_format($srv->regular_price, 0) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">সার্ভিস চার্জ (৳) <span class="text-rose-400">*</span></label>
                        <input type="number" step="0.01" min="0" name="price" x-model="newOrder.price" required class="w-full px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-mono font-bold text-emerald-400">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">সময় (মিনিট) <span class="text-rose-400">*</span></label>
                        <input type="number" min="1" max="10080" name="estimated_minutes" x-model="newOrder.estimated_minutes" required class="w-full px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-mono font-bold text-sky-400">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">প্রাথমিক স্ট্যাটাস</label>
                        <select name="status" class="w-full px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-bold text-white">
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1">কাজের বিবরণ / ইনপুট তথ্য <span class="text-rose-400">*</span></label>
                    <textarea name="details" rows="3" required placeholder="যেমন: মোবাইল নম্বর, NID বা কাজের বিস্তারিত..." class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white placeholder-slate-500"></textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1">সংযুক্ত ফাইল (ঐচ্ছিক)</label>
                    <input type="file" name="attachment" class="w-full text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-800 file:text-sky-300">
                </div>

                <label class="flex items-center gap-2.5 p-3 rounded-xl bg-slate-950/70 border border-slate-800 cursor-pointer">
                    <input type="checkbox" name="deduct_balance" value="1" checked class="rounded border-slate-600 bg-slate-900 text-emerald-500">
                    <span class="font-semibold text-slate-300">দোকানদারের ওয়ালেট থেকে স্বয়ংক্রিয়ভাবে টাকা কাটুন</span>
                </label>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="createOrderModal = false" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl">বাতিল</button>
                    <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-black rounded-xl shadow-lg shadow-emerald-600/20">
                        অর্ডার সাবমিট করুন
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MANAGE / UPDATE ORDER MODAL -->
    <div x-show="manageOrderModal" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/80 backdrop-blur-xs" 
         style="display: none;">
        
        <div class="admin-card bg-slate-900 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-800 text-white" @click.outside="manageOrderModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <h3 class="font-bold text-white text-sm">অর্ডার প্রসেসিং: <span x-text="activeOrder?.order_no" class="text-indigo-400 font-mono"></span></h3>
                <button @click="manageOrderModal = false" class="text-slate-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form :action="'/admin/orders/' + activeOrder?.id + '/status'" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">স্ট্যাটাস পরিবর্তন করুন</label>
                        <select name="status" x-model="activeOrder.status" class="w-full px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-bold text-white focus:border-indigo-500">
                            <option value="pending">পেন্ডিং (Pending)</option>
                            <option value="processing">প্রক্রিয়াধীন (Processing)</option>
                            <option value="completed">সম্পন্ন (Completed)</option>
                            <option value="cancelled">বাতিল ও রিফান্ড (Cancelled)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">চার্জ / রেট (৳)</label>
                        <input type="number" step="0.01" name="price" x-model="activeOrder.price" class="w-full px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl font-mono font-bold text-emerald-400">
                    </div>
                </div>

                <div class="p-3 rounded-2xl bg-slate-950/70 border border-slate-800 space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="font-bold text-slate-300">ডেলিভারি সময় (মিনিট)</label>
                        <input type="number" min="1" max="10080" name="estimated_minutes" x-model="activeOrder.estimated_minutes" class="w-24 px-2.5 py-1.5 bg-slate-900 border border-slate-700 rounded-lg font-mono font-bold text-sky-400 text-center">
                    </div>
                    <label class="flex items-center gap-2 text-[11px] text-slate-400 cursor-pointer">
                        <input type="checkbox" name="reset_timer" value="1" class="rounded border-slate-600 bg-slate-900 text-sky-500">
                        <span>এখন থেকে নতুন করে কাউন্টডাউন শুরু করুন (Reset Timer)</span>
                    </label>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1">রেজাল্ট ফাইল আপলোড (PDF / Image / Zip)</label>
                    <input type="file" name="result_file" class="w-full text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-800 file:text-indigo-300 hover:file:bg-slate-700">
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1">রেজাল্ট ডাটা অথবা অ্যাডমিন নোট</label>
                    <textarea name="admin_note" x-model="activeOrder.admin_note" rows="3" placeholder="যেমন: ফাইল সংযুক্ত করা হয়েছে অথবা NID নম্বর: 19875..." class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:border-indigo-500"></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 text-white font-black rounded-xl text-xs transition shadow-lg shadow-indigo-600/30">
                        সেভ ও ডেলিভারি দিন
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ORDER CHAT / MESSAGE MODAL -->
    <div x-show="chatModal"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/80 backdrop-blur-xs"
         style="display: none;">
        <div class="admin-card bg-slate-900 rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-800 text-white space-y-4" @click.outside="chatModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <div>
                    <h3 class="font-bold text-white text-sm flex items-center gap-2">
                        <i class="fa-solid fa-comments text-amber-400"></i>
                        <span>অর্ডার মেসেজ: <span x-text="'#' + (chatOrder?.order_no || '')" class="text-indigo-400 font-mono"></span></span>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5" x-text="(chatOrder?.shop_name || '') + ' • ' + (chatOrder?.service_name || '')"></p>
                </div>
                <button @click="chatModal = false" class="text-slate-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="max-h-72 overflow-y-auto space-y-2.5 p-3 rounded-2xl bg-slate-950/80 border border-slate-800">
                <template x-if="!chatOrder?.messages || chatOrder.messages.length === 0">
                    <p class="text-center text-slate-500 text-xs py-6">এই অর্ডারে এখনো কোনো মেসেজ নেই।</p>
                </template>
                <template x-for="msg in (chatOrder?.messages || [])" :key="msg.id">
                    <div class="flex flex-col" :class="msg.sender_role === 'admin' ? 'items-end' : 'items-start'">
                        <div class="max-w-[85%] px-3.5 py-2.5 rounded-2xl text-xs leading-relaxed"
                             :class="msg.sender_role === 'admin' ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-slate-800 text-slate-100 border border-slate-700 rounded-bl-none'">
                            <p class="text-[10px] font-bold opacity-75 mb-0.5" x-text="msg.sender_name + ' • ' + msg.time"></p>
                            <p x-text="msg.message"></p>
                        </div>
                    </div>
                </template>
            </div>

            <form :action="'/admin/orders/' + chatOrder?.id + '/message'" method="POST" class="flex items-center gap-2">
                @csrf
                <input type="text" name="message" required placeholder="দোকানদারকে উত্তর লিখুন..." class="flex-1 px-4 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none">
                <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl text-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>পাঠান</span>
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    function adminOrdersManager() {
        return {
            createOrderModal: false,
            manageOrderModal: false,
            chatModal: false,
            activeOrder: { id: '', order_no: '', status: 'pending', price: 0, estimated_minutes: 20, admin_note: '' },
            chatOrder: null,
            nowMs: Date.now(),
            newOrder: {
                user_id: '',
                service_id: '',
                price: 0,
                estimated_minutes: 20
            },

            init() {
                setInterval(() => {
                    this.nowMs = Date.now();
                }, 1000);
            },

            openManage(ord) {
                this.activeOrder = { ...ord };
                this.manageOrderModal = true;
            },

            openChat(ord) {
                this.chatOrder = ord;
                this.chatModal = true;
                fetch(`/admin/orders/${ord.id}/read-messages`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                }).catch(() => {});
            },

            syncServiceDefaults() {
                const userSel = document.querySelector('select[name="user_id"]');
                const srvSel = document.querySelector('select[name="service_id"]');
                if (!srvSel || !srvSel.value) return;
                const opt = srvSel.options[srvSel.selectedIndex];
                const userTier = userSel && userSel.value ? userSel.options[userSel.selectedIndex].dataset.tier : 'regular';
                this.newOrder.price = userTier === 'vip' ? (opt.dataset.vip || 0) : (opt.dataset.regular || 0);
                this.newOrder.estimated_minutes = opt.dataset.minutes || 20;
            },

            isOverdue(deadlineMs) {
                return this.nowMs >= deadlineMs;
            },

            formatRemaining(deadlineMs) {
                const diffSec = Math.floor((deadlineMs - this.nowMs) / 1000);
                if (diffSec <= 0) {
                    const overMin = Math.floor(Math.abs(diffSec) / 60);
                    return `সময় শেষ (+${overMin}মি)`;
                }
                const h = Math.floor(diffSec / 3600);
                const m = Math.floor((diffSec % 3600) / 60);
                const s = diffSec % 60;
                const pad = n => String(n).padStart(2, '0');
                return h > 0 ? `${pad(h)}:${pad(m)}:${pad(s)}` : `${pad(m)}:${pad(s)}`;
            }
        };
    }
</script>
@endsection
