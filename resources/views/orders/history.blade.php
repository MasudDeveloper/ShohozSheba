@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="orderHistoryTracker()">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">কাজের হিস্টোরি (Work History)</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">আপনার সাবমিট করা সকল কাজের লাইভ কাউন্টডাউন, স্ট্যাটাস ও রেজাল্ট</p>
        </div>
        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold transition shadow-sm shadow-blue-500/20 flex items-center gap-1.5 self-start">
            <i class="fa-solid fa-plus"></i>
            <span>নতুন অর্ডার করুন</span>
        </a>
    </div>

    <!-- Filter Pills -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1.5 text-xs">
        <a href="{{ route('orders.history') }}" 
           class="px-3.5 py-2 rounded-xl font-semibold transition whitespace-nowrap shrink-0 {{ empty($status) ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50' }}">
            সকল কাজ
        </a>
        <a href="{{ route('orders.history', ['status' => 'pending']) }}" 
           class="px-3.5 py-2 rounded-xl font-semibold transition whitespace-nowrap shrink-0 {{ $status === 'pending' ? 'bg-amber-600 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50' }}">
            পেন্ডিং (Pending)
        </a>
        <a href="{{ route('orders.history', ['status' => 'processing']) }}" 
           class="px-3.5 py-2 rounded-xl font-semibold transition whitespace-nowrap shrink-0 {{ $status === 'processing' ? 'bg-blue-500 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50' }}">
            প্রক্রিয়াধীন (Processing)
        </a>
        <a href="{{ route('orders.history', ['status' => 'completed']) }}" 
           class="px-3.5 py-2 rounded-xl font-semibold transition whitespace-nowrap shrink-0 {{ $status === 'completed' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50' }}">
            সম্পন্ন (Completed)
        </a>
        <a href="{{ route('orders.history', ['status' => 'cancelled']) }}" 
           class="px-3.5 py-2 rounded-xl font-semibold transition whitespace-nowrap shrink-0 {{ $status === 'cancelled' ? 'bg-rose-600 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50' }}">
            বাতিল / রিফান্ড
        </a>
    </div>

    <!-- Orders Table Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-3.5 px-5"># অর্ডার নং</th>
                        <th class="py-3.5 px-5">সার্ভিসের নাম</th>
                        <th class="py-3.5 px-5">ইনপুট ডাটা</th>
                        <th class="py-3.5 px-5">রেট (৳)</th>
                        <th class="py-3.5 px-5">স্ট্যাটাস ও সময় কাউন্টডাউন</th>
                        <th class="py-3.5 px-5">অ্যাডমিন মেসেজ</th>
                        <th class="py-3.5 px-5 text-right">রেজাল্ট / ফাইল</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($orders as $order)
                        @php
                            $deadlineMs = $order->expected_delivery_at ? $order->expected_delivery_at->timestamp * 1000 : 0;
                            $isActiveOrder = in_array($order->status, ['pending', 'processing']);
                            $msgCount = $order->messages->count();
                            $adminUnread = $order->messages->where('sender_role', 'admin')->where('is_read', false)->count();
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-5 font-mono font-bold text-slate-800 whitespace-nowrap">
                                {{ $order->order_no }}
                                <span class="block text-[10px] font-sans font-normal text-slate-400 mt-0.5">
                                    {{ $order->created_at->format('d M, h:i A') }}
                                </span>
                            </td>
                            <td class="py-4 px-5">
                                <p class="font-bold text-slate-800">{{ $order->service->name ?? 'সেবা' }}</p>
                                <p class="text-[10px] text-slate-400">{{ $order->service->category->name ?? '' }}</p>
                            </td>
                            <td class="py-4 px-5 max-w-xs truncate text-slate-600">
                                @if(is_array($order->input_data))
                                    @foreach($order->input_data as $key => $val)
                                        @if(!is_array($val) && is_string($val) && !str_contains($val, 'orders/'))
                                            <span class="inline-block bg-slate-100 px-1.5 py-0.5 rounded text-[11px] mr-1 text-slate-800 font-medium">{{ $key }}: {{ $val }}</span>
                                        @elseif(!is_array($val) && !is_null($val))
                                            <span class="inline-block bg-slate-100 px-1.5 py-0.5 rounded text-[11px] mr-1 text-slate-800 font-medium">{{ $key }}: {{ $val }}</span>
                                        @endif
                                    @endforeach
                                @else
                                    {{ json_encode($order->input_data) }}
                                @endif
                            </td>
                            <td class="py-4 px-5 font-sans font-bold text-slate-900 whitespace-nowrap">
                                ৳ {{ number_format($order->price, 2) }}
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <div class="space-y-1.5">
                                    @if($order->status === 'completed')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 inline-block">
                                            সম্পন্ন (Done)
                                        </span>
                                    @elseif($order->status === 'processing')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 inline-block">
                                            প্রক্রিয়াধীন
                                        </span>
                                    @elseif($order->status === 'cancelled')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 inline-block">
                                            বাতিল (রিফান্ডেড)
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 inline-block">
                                            পেন্ডিং (অপেক্ষমান)
                                        </span>
                                    @endif

                                    @if($isActiveOrder && $deadlineMs > 0)
                                        <div>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg font-mono font-bold text-[11px] border"
                                                  :class="isExpired({{ $deadlineMs }}) ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-indigo-50 text-indigo-700 border-indigo-200'">
                                                <i class="fa-regular fa-clock text-[10px]" :class="!isExpired({{ $deadlineMs }}) ? 'animate-spin' : ''"></i>
                                                <span x-text="countdownText({{ $deadlineMs }})"></span>
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                @if($isActiveOrder)
                                    @if($deadlineMs > 0)
                                        <template x-if="isExpired({{ $deadlineMs }}) || {{ $msgCount > 0 ? 'true' : 'false' }}">
                                            <button type="button"
                                                    @click="openOrderChat({{ json_encode([
                                                        'id' => $order->id,
                                                        'order_no' => $order->order_no,
                                                        'service_name' => $order->service->name ?? 'সেবা',
                                                        'messages' => $order->messages->map(fn($m) => [
                                                            'id' => $m->id,
                                                            'sender_role' => $m->sender_role,
                                                            'sender_name' => $m->sender_role === 'admin' ? 'সুপার অ্যাডমিন' : 'আপনি',
                                                            'message' => $m->message,
                                                            'time' => $m->created_at->format('d M, h:i A'),
                                                        ])
                                                    ]) }})"
                                                    class="px-3 py-1.5 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white rounded-xl text-[11px] font-bold transition shadow-sm flex items-center gap-1.5">
                                                <i class="fa-regular fa-comment-dots"></i>
                                                <span>অ্যাডমিনকে মেসেজ ({{ $msgCount }})</span>
                                            </button>
                                        </template>
                                        <template x-if="!isExpired({{ $deadlineMs }}) && {{ $msgCount === 0 ? 'true' : 'false' }}">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-500 text-[11px] font-semibold border border-slate-200 cursor-not-allowed"
                                                  title="নির্ধারিত ডেলিভারি সময় শেষ হলে অ্যাডমিনকে মেসেজ পাঠাতে পারবেন">
                                                <i class="fa-solid fa-lock text-[10px]"></i>
                                                <span>সময় শেষে মেসেজ চালু হবে</span>
                                            </span>
                                        </template>
                                    @endif
                                @else
                                    @if($msgCount > 0)
                                        <button type="button"
                                                @click="openOrderChat({{ json_encode([
                                                    'id' => $order->id,
                                                    'order_no' => $order->order_no,
                                                    'service_name' => $order->service->name ?? 'সেবা',
                                                    'read_only' => true,
                                                    'messages' => $order->messages->map(fn($m) => [
                                                        'id' => $m->id,
                                                        'sender_role' => $m->sender_role,
                                                        'sender_name' => $m->sender_role === 'admin' ? 'সুপার অ্যাডমিন' : 'আপনি',
                                                        'message' => $m->message,
                                                        'time' => $m->created_at->format('d M, h:i A'),
                                                    ])
                                                ]) }})"
                                                class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-[11px] font-bold transition inline-flex items-center gap-1.5">
                                            <i class="fa-regular fa-comments"></i>
                                            <span>মেসেজ দেখুন ({{ $msgCount }})</span>
                                        </button>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                @if($order->result_file_path)
                                    <a href="{{ asset('storage/' . $order->result_file_path) }}" target="_blank"
                                       class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 shadow-2xs">
                                        <i class="fa-solid fa-download"></i>
                                        <span>ডাউনলোড</span>
                                    </a>
                                @elseif($order->admin_note)
                                    <span class="text-slate-600 text-[11px] italic" title="{{ $order->admin_note }}">
                                        {{ Str::limit($order->admin_note, 25) }}
                                    </span>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-inbox text-3xl mb-2 block"></i>
                                এখনো কোনো অর্ডার পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <!-- SHOPKEEPER ORDER MESSAGE MODAL -->
    <div x-show="chatModal"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
         style="display: none;">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 space-y-4" @click.outside="chatModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-headset text-indigo-600"></i>
                        <span>অ্যাডমিনের সাথে যোগাযোগ: <span x-text="'#' + (chatOrder?.order_no || '')" class="text-indigo-600 font-mono"></span></span>
                    </h3>
                    <p class="text-[11px] text-slate-400 mt-0.5" x-text="chatOrder?.service_name || ''"></p>
                </div>
                <button @click="chatModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="max-h-72 overflow-y-auto space-y-2.5 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                <template x-if="!chatOrder?.messages || chatOrder.messages.length === 0">
                    <p class="text-center text-slate-500 text-xs py-6">নির্ধারিত সময় পেরিয়ে গেছে। কাজটি সম্পর্কে আপনার মেসেজ নিচে লিখে অ্যাডমিনকে পাঠান।</p>
                </template>
                <template x-for="msg in (chatOrder?.messages || [])" :key="msg.id">
                    <div class="flex flex-col" :class="msg.sender_role === 'shopkeeper' ? 'items-end' : 'items-start'">
                        <div class="max-w-[85%] px-3.5 py-2.5 rounded-2xl text-xs leading-relaxed"
                             :class="msg.sender_role === 'shopkeeper' ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-white text-slate-800 border border-slate-200 rounded-bl-none shadow-2xs'">
                            <p class="text-[10px] font-bold opacity-75 mb-0.5" x-text="msg.sender_name + ' • ' + msg.time"></p>
                            <p x-text="msg.message"></p>
                        </div>
                    </div>
                </template>
            </div>

            <template x-if="!chatOrder?.read_only">
                <form :action="'/orders/' + chatOrder?.id + '/message'" method="POST" class="flex items-center gap-2">
                    @csrf
                    <input type="text" name="message" required placeholder="অ্যাডমিনকে মেসেজ লিখুন (যেমন: কাজটি কখন পাবো?)..." class="flex-1 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition flex items-center gap-1.5 shadow-sm">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>পাঠান</span>
                    </button>
                </form>
            </template>
        </div>
    </div>

</div>

<script>
    function orderHistoryTracker() {
        return {
            nowMs: Date.now(),
            chatModal: false,
            chatOrder: null,

            init() {
                setInterval(() => {
                    this.nowMs = Date.now();
                }, 1000);
            },

            openOrderChat(ord) {
                this.chatOrder = ord;
                this.chatModal = true;
            },

            isExpired(deadlineMs) {
                return this.nowMs >= deadlineMs;
            },

            countdownText(deadlineMs) {
                const diffSec = Math.floor((deadlineMs - this.nowMs) / 1000);
                if (diffSec <= 0) {
                    return 'সময় শেষ — মেসেজ করুন';
                }
                const h = Math.floor(diffSec / 3600);
                const m = Math.floor((diffSec % 3600) / 60);
                const s = diffSec % 60;
                const pad = n => String(n).padStart(2, '0');
                return h > 0 ? `বাকি: ${pad(h)}:${pad(m)}:${pad(s)}` : `বাকি: ${pad(m)}:${pad(s)}`;
            }
        };
    }
</script>
@endsection
