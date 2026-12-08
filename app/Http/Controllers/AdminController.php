<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderMessage;
use App\Models\WalletRecharge;
use App\Models\WalletLedger;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SystemNotice;
use App\Models\Setting;
use App\Models\DocumentRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalShopkeepers = User::where('role', 'shopkeeper')->count();
        $activeShopkeepers = User::where('role', 'shopkeeper')->where('status', 'active')->count();
        $suspendedShopkeepers = User::where('role', 'shopkeeper')->where('status', 'suspended')->count();
        $totalWalletBalance = User::where('role', 'shopkeeper')->sum('balance');

        $pendingRecharges = WalletRecharge::where('status', 'pending')->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $totalOrders = Order::count();

        $totalRevenue = WalletRecharge::where('status', 'approved')->sum('amount');
        $todayRevenue = WalletRecharge::where('status', 'approved')->whereDate('updated_at', today())->sum('amount');
        $todayOrders = Order::whereDate('created_at', today())->count();

        $latestOrders = Order::with(['user', 'service'])->latest()->take(10)->get();
        $latestRecharges = WalletRecharge::with('user')->where('status', 'pending')->latest()->take(10)->get();
        $recentLedgers = WalletLedger::with('user')->latest()->take(8)->get();
        $systemNotice = SystemNotice::where('is_active', true)->first();

        $totalServices = Service::count();
        $activeServices = Service::where('is_active', true)->count();

        return view('admin.dashboard', compact(
            'totalShopkeepers',
            'activeShopkeepers',
            'suspendedShopkeepers',
            'totalWalletBalance',
            'pendingRecharges',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'cancelledOrders',
            'totalOrders',
            'totalRevenue',
            'todayRevenue',
            'todayOrders',
            'latestOrders',
            'latestRecharges',
            'recentLedgers',
            'systemNotice',
            'totalServices',
            'activeServices'
        ));
    }

    public function shopkeepers()
    {
        $shopkeepers = User::where('role', 'shopkeeper')->withCount(['orders', 'recharges'])->latest()->paginate(15);
        return view('admin.shopkeepers.index', compact('shopkeepers'));
    }

    public function storeShopkeeper(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'shop_name' => 'required|string|max:255',
            'phone' => 'required|string|unique:users,phone|max:15',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => 'required|string|min:6',
            'tier' => 'required|in:regular,vip',
            'initial_balance' => 'nullable|numeric|min:0',
        ]);

        $initialBalance = (float) ($validated['initial_balance'] ?? 0.00);

        DB::transaction(function () use ($validated, $initialBalance) {
            $user = User::create([
                'name' => $validated['name'],
                'shop_name' => $validated['shop_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'shopkeeper',
                'tier' => $validated['tier'],
                'balance' => $initialBalance,
                'status' => 'active',
            ]);

            if ($initialBalance > 0) {
                WalletLedger::create([
                    'user_id' => $user->id,
                    'type' => 'credit',
                    'amount' => $initialBalance,
                    'before_balance' => 0.00,
                    'after_balance' => $initialBalance,
                    'reference_type' => 'admin_credit',
                    'description' => 'অ্যাডমিন কর্তৃক অ্যাকাউন্ট ওপেনিং ব্যালেন্স যোগ',
                ]);
            }
        });

        return back()->with('success', 'নতুন দোকানদার অ্যাকাউন্ট সফলভাবে তৈরি করা হয়েছে!');
    }

    public function updateShopkeeperBalance(Request $request, User $user)
    {
        $validated = $request->validate([
            'action' => 'required|in:add,deduct',
            'amount' => 'required|numeric|min:1',
            'note' => 'nullable|string|max:255',
        ]);

        $amount = (float) $validated['amount'];
        $before = (float) $user->balance;

        if ($validated['action'] === 'deduct' && $before < $amount) {
            return back()->with('error', 'দোকানদারের ব্যালেন্স থেকে কর্তনের মতো পর্যাপ্ত টাকা নেই!');
        }

        DB::transaction(function () use ($user, $validated, $amount, $before) {
            if ($validated['action'] === 'add') {
                $after = $before + $amount;
                $user->update(['balance' => $after]);
                WalletLedger::create([
                    'user_id' => $user->id,
                    'type' => 'credit',
                    'amount' => $amount,
                    'before_balance' => $before,
                    'after_balance' => $after,
                    'reference_type' => 'admin_adjustment',
                    'description' => 'অ্যাডমিন কর্তৃক ব্যালেন্স সংযোজন: ' . ($validated['note'] ?: 'ম্যানুয়াল ডিপোজিট'),
                ]);
            } else {
                $after = $before - $amount;
                $user->update(['balance' => $after]);
                WalletLedger::create([
                    'user_id' => $user->id,
                    'type' => 'debit',
                    'amount' => $amount,
                    'before_balance' => $before,
                    'after_balance' => $after,
                    'reference_type' => 'admin_adjustment',
                    'description' => 'অ্যাডমিন কর্তৃক ব্যালেন্স কর্তন: ' . ($validated['note'] ?: 'ম্যানুয়াল অ্যাডজাস্টমেন্ট'),
                ]);
            }
        });

        return back()->with('success', "দোকানদার {$user->name} এর ব্যালেন্স সফলভাবে আপডেট করা হয়েছে।");
    }

    public function toggleShopkeeperStatus(User $user)
    {
        $newStatus = $user->status === 'active' ? 'suspended' : 'active';
        $user->update(['status' => $newStatus]);
        return back()->with('success', "অ্যাকাউন্ট স্ট্যাটাস '{$newStatus}' করা হয়েছে।");
    }

    public function recharges()
    {
        $recharges = WalletRecharge::with('user')->latest()->paginate(20);
        return view('admin.recharges.index', compact('recharges'));
    }

    public function approveRecharge(WalletRecharge $recharge)
    {
        if ($recharge->status !== 'pending') {
            return back()->with('error', 'এই রিচার্জটি ইতোমধ্যে প্রসেস করা হয়েছে!');
        }

        DB::transaction(function () use ($recharge) {
            $user = $recharge->user;
            $before = (float) $user->balance;
            $after = $before + (float) $recharge->amount;

            $user->update(['balance' => $after]);

            $recharge->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
            ]);

            WalletLedger::create([
                'user_id' => $user->id,
                'type' => 'credit',
                'amount' => $recharge->amount,
                'before_balance' => $before,
                'after_balance' => $after,
                'reference_type' => 'recharge_approved',
                'reference_id' => $recharge->id,
                'description' => "রিচার্জ অ্যাপ্রুভড ({$recharge->method} - TrxID: {$recharge->transaction_id})",
            ]);
        });

        return back()->with('success', "রিচার্জ TrxID: {$recharge->transaction_id} সফলভাবে অনুমোদন করা হয়েছে এবং ব্যালেন্স যুক্ত হয়েছে।");
    }

    public function rejectRecharge(Request $request, WalletRecharge $recharge)
    {
        $recharge->update([
            'status' => 'rejected',
            'admin_note' => $request->input('note', 'তথ্য সঠিক নয় বা পেমেন্ট পাওয়া যায়নি।'),
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'রিচার্জ রিকোয়েস্ট বাতিল করা হয়েছে।');
    }

    public function orders(Request $request)
    {
        $status = $request->get('status');
        $query = Order::with(['user', 'service', 'messages.user']);

        if ($status && in_array($status, ['pending', 'processing', 'completed', 'cancelled'])) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(20);
        $shopkeepers = User::where('role', 'shopkeeper')->orderBy('name')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();

        return view('admin.orders.index', compact('orders', 'status', 'shopkeepers', 'services'));
    }

    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'price' => 'required|numeric|min:0',
            'estimated_minutes' => 'required|integer|min:1|max:10080',
            'details' => 'required|string|max:2000',
            'status' => 'required|in:pending,processing,completed',
            'admin_note' => 'nullable|string|max:1000',
            'deduct_balance' => 'nullable|boolean',
            'attachment' => 'nullable|file|max:10240',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $service = Service::findOrFail($validated['service_id']);
        $price = (float) $validated['price'];
        $deductBalance = $request->boolean('deduct_balance');

        if ($deductBalance && $price > 0 && !$user->hasSufficientBalance($price)) {
            return back()->with('error', "দোকানদার '{$user->name}' এর ওয়ালেটে পর্যাপ্ত ব্যালেন্স নেই (ব্যালেন্স: ৳" . number_format($user->balance, 2) . ")।");
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('orders/attachments', 'public');
        }

        $minutes = (int) $validated['estimated_minutes'];

        DB::transaction(function () use ($user, $service, $price, $minutes, $validated, $deductBalance, $attachmentPath) {
            if ($deductBalance && $price > 0) {
                $before = (float) $user->balance;
                $after = $before - $price;
                $user->update(['balance' => $after]);
            }

            $order = Order::create([
                'order_no' => 'ORD-' . strtoupper(Str::random(8)),
                'user_id' => $user->id,
                'service_id' => $service->id,
                'price' => $price,
                'estimated_minutes' => $minutes,
                'expected_delivery_at' => now()->addMinutes($minutes),
                'input_data' => [
                    'বিবরণ' => $validated['details'],
                    'সোর্স' => 'অ্যাডমিন প্যানেল',
                ],
                'attachment_path' => $attachmentPath,
                'status' => $validated['status'],
                'admin_note' => $validated['admin_note'] ?? null,
                'completed_at' => $validated['status'] === 'completed' ? now() : null,
            ]);

            if ($deductBalance && $price > 0) {
                WalletLedger::create([
                    'user_id' => $user->id,
                    'type' => 'debit',
                    'amount' => $price,
                    'before_balance' => $before,
                    'after_balance' => $after,
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'description' => "অ্যাডমিন কর্তৃক অর্ডার: {$service->name} (#{$order->order_no})",
                ]);
            }
        });

        return back()->with('success', 'অ্যাডমিন প্যানেল থেকে নতুন অর্ডার সফলভাবে তৈরি করা হয়েছে!');
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
            'price' => 'nullable|numeric|min:0',
            'estimated_minutes' => 'nullable|integer|min:1|max:10080',
            'reset_timer' => 'nullable|boolean',
            'admin_note' => 'nullable|string',
            'result_file' => 'nullable|file|max:10240', // 10MB
        ]);

        $filePath = $order->result_file_path;
        if ($request->hasFile('result_file')) {
            $filePath = $request->file('result_file')->store('orders/results', 'public');
        }

        // If cancelled, refund balance
        if ($validated['status'] === 'cancelled' && $order->status !== 'cancelled') {
            DB::transaction(function () use ($order, $validated, $filePath) {
                $user = $order->user;
                $before = (float) $user->balance;
                $after = $before + (float) $order->price;

                $user->update(['balance' => $after]);

                WalletLedger::create([
                    'user_id' => $user->id,
                    'type' => 'credit',
                    'amount' => $order->price,
                    'before_balance' => $before,
                    'after_balance' => $after,
                    'reference_type' => 'order_refund',
                    'reference_id' => $order->id,
                    'description' => "অর্ডার রিফান্ড (#{$order->order_no}) - সার্ভিস বাতিল",
                ]);

                $order->update([
                    'status' => 'cancelled',
                    'admin_note' => $validated['admin_note'] ?? 'অর্ডার বাতিল ও ব্যালেন্স রিফান্ড করা হয়েছে।',
                    'result_file_path' => $filePath,
                ]);
            });

            return back()->with('success', 'অর্ডার বাতিল করা হয়েছে এবং দোকানদারের ব্যালেন্স রিফান্ড করা হয়েছে।');
        }

        $minutes = isset($validated['estimated_minutes']) ? (int) $validated['estimated_minutes'] : (int) $order->estimated_minutes;
        $expectedDeliveryAt = $order->expected_delivery_at;
        if ($request->boolean('reset_timer') || ($minutes && $minutes !== (int) $order->estimated_minutes)) {
            $expectedDeliveryAt = now()->addMinutes($minutes);
        }

        $order->update([
            'status' => $validated['status'],
            'price' => isset($validated['price']) ? (float) $validated['price'] : $order->price,
            'estimated_minutes' => $minutes,
            'expected_delivery_at' => $expectedDeliveryAt,
            'admin_note' => $validated['admin_note'],
            'result_file_path' => $filePath,
            'completed_at' => $validated['status'] === 'completed' ? now() : $order->completed_at,
        ]);

        return back()->with('success', "অর্ডারের স্ট্যাটাস ও তথ্য সফলভাবে আপডেট করা হয়েছে।");
    }

    public function destroyOrder(Order $order)
    {
        if ($order->attachment_path) {
            Storage::disk('public')->delete($order->attachment_path);
        }
        if ($order->result_file_path) {
            Storage::disk('public')->delete($order->result_file_path);
        }

        $orderNo = $order->order_no;
        $order->delete();

        return back()->with('success', "অর্ডার #{$orderNo} সফলভাবে ডিলিট করা হয়েছে।");
    }

    public function sendOrderMessage(Request $request, Order $order)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        OrderMessage::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'sender_role' => 'admin',
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        $order->messages()->where('sender_role', 'shopkeeper')->where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', "অর্ডার #{$order->order_no}-এ দোকানদারকে রিপ্লাই পাঠানো হয়েছে।");
    }

    public function markOrderMessagesRead(Order $order)
    {
        $order->messages()->where('sender_role', 'shopkeeper')->where('is_read', false)->update(['is_read' => true]);
        return response()->json(['status' => 'ok']);
    }

    public function services()
    {
        $categories = ServiceCategory::with(['services' => function ($query) {
            $query->orderBy('order_position')->orderBy('id');
        }])->orderBy('order_position')->get();
        return view('admin.services.index', compact('categories'));
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:service_categories,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:manual,auto',
            'regular_price' => 'required|numeric|min:0',
            'vip_price' => 'required|numeric|min:0',
            'notice' => 'nullable|string',
            'delivery_time' => 'nullable|string|max:100',
            'estimated_minutes' => 'nullable|integer|min:1|max:10080',
            'description' => 'nullable|string',
            'field_names' => 'nullable|string',
        ]);

        $slug = Str::slug($validated['name']) . '-' . rand(100, 999);

        // Format dynamic input fields if specified (comma separated or default)
        $inputFields = [];
        if (!empty($validated['field_names'])) {
            $rawFields = explode(',', $validated['field_names']);
            foreach ($rawFields as $rf) {
                $trimmed = trim($rf);
                if ($trimmed) {
                    $inputFields[] = [
                        'name' => Str::slug($trimmed, '_'),
                        'label' => $trimmed,
                        'type' => 'text',
                        'required' => true,
                    ];
                }
            }
        } else {
            // Default fields
            $inputFields = [
                ['name' => 'identifier', 'label' => 'প্রয়োজনীয় নম্বর / তথ্য দিন', 'type' => 'text', 'required' => true],
                ['name' => 'attachment', 'label' => 'ডকুমেন্ট আপলোড (প্রয়োজনে)', 'type' => 'file', 'required' => false],
            ];
        }

        $minutes = (int) ($validated['estimated_minutes'] ?? 20);

        Service::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'type' => $validated['type'],
            'regular_price' => $validated['regular_price'],
            'vip_price' => $validated['vip_price'],
            'notice' => $validated['notice'] ?? null,
            'delivery_time' => $validated['delivery_time'] ?: "{$minutes} মিনিট",
            'estimated_minutes' => $minutes,
            'description' => $validated['description'] ?? null,
            'input_fields' => $inputFields,
            'is_active' => true,
        ]);

        return back()->with('success', "নতুন সেবা '{$validated['name']}' সফলভাবে তৈরি করা হয়েছে!");
    }

    public function updateService(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:service_categories,id',
            'regular_price' => 'required|numeric|min:0',
            'vip_price' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
            'notice' => 'nullable|string',
            'delivery_time' => 'nullable|string|max:100',
            'estimated_minutes' => 'nullable|integer|min:1|max:10080',
            'description' => 'nullable|string',
        ]);

        if (empty($validated['estimated_minutes'])) {
            $validated['estimated_minutes'] = $service->estimated_minutes ?: 20;
        }

        $service->update($validated);
        return back()->with('success', "সার্ভিস '{$service->name}' এর তথ্য, সময় ও নোটিশ সফলভাবে আপডেট করা হয়েছে!");
    }

    public function toggleServiceStatus(Service $service)
    {
        $service->is_active = !$service->is_active;
        $service->save();

        $statusText = $service->is_active ? 'চালু' : 'বন্ধ';
        return back()->with('success', "সার্ভিস '{$service->name}' সফলভাবে {$statusText} করা হয়েছে।");
    }

    public function updateServicePrice(Request $request, Service $service)
    {
        $validated = $request->validate([
            'regular_price' => 'required|numeric|min:0',
            'vip_price' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        $service->update($validated);
        return back()->with('success', "সার্ভিস '{$service->name}' রেট আপডেট করা হয়েছে।");
    }

    public function destroyService(Service $service)
    {
        $name = $service->name;
        $service->delete();
        return back()->with('success', "সার্ভিস '{$name}' মুছে ফেলা হয়েছে।");
    }

    public function updateSystemNotice(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $notice = SystemNotice::first();
        if ($notice) {
            $notice->update([
                'title' => $validated['title'],
                'message' => $validated['message'],
                'is_active' => true,
            ]);
        } else {
            SystemNotice::create([
                'title' => $validated['title'],
                'message' => $validated['message'],
                'type' => 'marquee',
                'is_active' => true,
            ]);
        }

        return back()->with('success', 'সিস্টেম স্ক্রলিং নোটিশ সফলভাবে আপডেট করা হয়েছে!');
    }

    public function realtimeFeed(Request $request)
    {
        $lastRechargeId = (int) $request->input('last_recharge_id', 0);
        $lastOrderId = (int) $request->input('last_order_id', 0);
        $lastMessageId = (int) $request->input('last_message_id', 0);

        $pendingRechargesCount = WalletRecharge::where('status', 'pending')->count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        $unreadMessagesCount = OrderMessage::where('sender_role', 'shopkeeper')->where('is_read', false)->count();
        $todayOrdersCount = Order::whereDate('created_at', today())->count();
        $todayRevenue = WalletRecharge::where('status', 'approved')->whereDate('updated_at', today())->sum('amount');
        $totalWalletBalance = User::where('role', 'shopkeeper')->sum('balance');

        $currentMaxRechargeId = (int) (WalletRecharge::max('id') ?? 0);
        $currentMaxOrderId = (int) (Order::max('id') ?? 0);
        $currentMaxMessageId = (int) (OrderMessage::where('sender_role', 'shopkeeper')->max('id') ?? 0);

        $newRecharges = [];
        $newOrders = [];
        $newMessages = [];

        if ($lastRechargeId > 0 && $currentMaxRechargeId > $lastRechargeId) {
            $newRecharges = WalletRecharge::with('user')
                ->where('id', '>', $lastRechargeId)
                ->where('status', 'pending')
                ->latest('id')
                ->get()
                ->map(function ($r) {
                    return [
                        'id' => $r->id,
                        'type' => 'recharge',
                        'title' => 'নতুন টাকা রিচার্জ রিকোয়েস্ট!',
                        'shop_name' => $r->user->shop_name ?? ($r->user->name ?? 'দোকানদার'),
                        'amount' => number_format($r->amount, 2),
                        'method' => strtoupper($r->method),
                        'trx_id' => $r->transaction_id,
                        'time' => $r->created_at->diffForHumans(),
                        'url' => route('admin.recharges.index'),
                    ];
                });
        }

        if ($lastOrderId > 0 && $currentMaxOrderId > $lastOrderId) {
            $newOrders = Order::with(['user', 'service'])
                ->where('id', '>', $lastOrderId)
                ->latest('id')
                ->get()
                ->map(function ($o) {
                    return [
                        'id' => $o->id,
                        'type' => 'order',
                        'title' => 'নতুন সেবার অর্ডার এসেছে!',
                        'order_no' => $o->order_no,
                        'service_name' => $o->service->name ?? 'কাস্টম কাজ',
                        'shop_name' => $o->user->shop_name ?? ($o->user->name ?? 'দোকানদার'),
                        'price' => number_format($o->price, 2),
                        'time' => $o->created_at->diffForHumans(),
                        'url' => route('admin.orders.index'),
                    ];
                });
        }

        if ($lastMessageId > 0 && $currentMaxMessageId > $lastMessageId) {
            $newMessages = OrderMessage::with(['order', 'user'])
                ->where('id', '>', $lastMessageId)
                ->where('sender_role', 'shopkeeper')
                ->latest('id')
                ->get()
                ->map(function ($m) {
                    return [
                        'id' => $m->id,
                        'type' => 'message',
                        'title' => 'অর্ডার মেসেজ এসেছে!',
                        'order_no' => $m->order->order_no ?? '',
                        'shop_name' => $m->user->shop_name ?? ($m->user->name ?? 'দোকানদার'),
                        'message' => Str::limit($m->message, 80),
                        'url' => route('admin.orders.index'),
                    ];
                });
        }

        return response()->json([
            'status' => 'success',
            'current_max_recharge_id' => $currentMaxRechargeId,
            'current_max_order_id' => $currentMaxOrderId,
            'current_max_message_id' => $currentMaxMessageId,
            'pending_recharges_count' => $pendingRechargesCount,
            'pending_orders_count' => $pendingOrdersCount,
            'unread_messages_count' => $unreadMessagesCount,
            'today_orders_count' => $todayOrdersCount,
            'today_revenue' => number_format($todayRevenue, 2),
            'total_wallet_balance' => number_format($totalWalletBalance, 2),
            'new_recharges' => $newRecharges,
            'new_orders' => $newOrders,
            'new_messages' => $newMessages,
        ]);
    }

    public function settings()
    {
        $settings = [
            'bkash_number' => Setting::getValue('bkash_number', '01351283384'),
            'nagad_number' => Setting::getValue('nagad_number', '01351283384'),
            'rocket_number' => Setting::getValue('rocket_number', '01351283384'),
            'support_whatsapp' => Setting::getValue('support_whatsapp', '01351283384'),
            'support_telegram' => Setting::getValue('support_telegram', 'ShohozShebaSupport'),
            'recharge_note' => Setting::getValue('recharge_note', 'বিকাশ/নগদ/রকেট পার্সোনাল নম্বরে Send Money করে TrxID সাবমিট করুন।'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function clones()
    {
        $cloneServices = Service::where('type', 'auto')
            ->orderBy('order_position')
            ->orderBy('id')
            ->get();

        $totalCloneServices = $cloneServices->count();
        $activeCloneServices = $cloneServices->where('is_active', true)->count();

        $records = DocumentRecord::with('user')->latest()->paginate(20);
        $totalGenerated = DocumentRecord::count();
        $todayGenerated = DocumentRecord::whereDate('created_at', today())->count();

        return view('admin.clones.index', compact(
            'cloneServices',
            'totalCloneServices',
            'activeCloneServices',
            'records',
            'totalGenerated',
            'todayGenerated'
        ));
    }

    public function destroyCloneRecord(DocumentRecord $record)
    {
        $idNo = $record->identifier_no ?? $record->id;
        $record->delete();
        return back()->with('success', "ক্লোন রেকর্ড (#{$idNo}) সফলভাবে ডিলিট করা হয়েছে।");
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'bkash_number' => 'required|string|max:20',
            'nagad_number' => 'required|string|max:20',
            'rocket_number' => 'required|string|max:20',
            'support_whatsapp' => 'required|string|max:25',
            'support_telegram' => 'required|string|max:60',
            'recharge_note' => 'nullable|string|max:500',
        ]);

        foreach ($validated as $key => $val) {
            Setting::setValue($key, trim((string) $val));
        }

        return back()->with('success', 'পেমেন্ট নম্বর ও সাপোর্ট সেটিংস সফলভাবে আপডেট করা হয়েছে!');
    }
}
