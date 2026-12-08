<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Order;
use App\Models\OrderMessage;
use App\Models\WalletLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ServiceOrderController extends Controller
{
    public function show(Service $service)
    {
        $user = Auth::user();

        // Check if service is disabled by admin
        if (!$service->is_active) {
            return redirect()->route('dashboard')->with('error', "দুঃখিত! '{$service->name}' সেবাটি বর্তমানে সাময়িকভাবে বন্ধ রয়েছে।");
        }

        // If it's an auto service with route, redirect to maker
        if ($service->type === 'auto' && $service->route_name) {
            return redirect()->route($service->route_name);
        }

        $price = $service->getPriceForUser($user);
        return view('orders.show', compact('service', 'user', 'price'));
    }

    public function store(Request $request, Service $service)
    {
        $user = Auth::user();

        // Check if service is disabled by admin
        if (!$service->is_active) {
            return back()->with('error', "দুঃখিত! '{$service->name}' সেবাটি বর্তমানে সাময়িকভাবে বন্ধ রয়েছে।");
        }

        $price = $service->getPriceForUser($user);

        // Strict balance check
        if (!$user->hasSufficientBalance($price)) {
            $deficit = $price - (float) $user->balance;
            return back()->with('error', "পর্যাপ্ত ব্যালেন্স নেই! এই সার্ভিসের মূল্য ৳" . number_format($price, 2) . ", কিন্তু আপনার বর্তমান ওয়ালেট ব্যালেন্স ৳" . number_format($user->balance, 2) . "। অর্ডার করতে আরও ৳" . number_format($deficit, 2) . " রিচার্জ প্রয়োজন।");
        }

        // Validate inputs based on dynamic fields
        $fields = $service->input_fields ?? [];
        $rules = [];
        foreach ($fields as $f) {
            $fieldName = $f['name'];
            $req = !empty($f['required']) ? 'required' : 'nullable';
            if (($f['type'] ?? '') === 'file') {
                $rules[$fieldName] = "{$req}|file|max:5120"; // 5MB
            } else {
                $rules[$fieldName] = "{$req}|string|max:1000";
            }
        }

        $validated = $request->validate($rules);

        // Process attachments if any
        $attachmentPath = null;
        $inputData = [];

        foreach ($fields as $f) {
            $name = $f['name'];
            if (($f['type'] ?? '') === 'file' && $request->hasFile($name)) {
                $attachmentPath = $request->file($name)->store('orders/attachments', 'public');
                $inputData[$name] = $attachmentPath;
            } else {
                $inputData[$name] = $request->input($name);
            }
        }

        // Atomic transaction: deduct balance, log ledger, create order
        DB::transaction(function () use ($user, $service, $price, $inputData, $attachmentPath) {
            $beforeBalance = (float) $user->balance;
            $afterBalance = $beforeBalance - $price;

            // Deduct
            $user->update(['balance' => $afterBalance]);

            // Create Order
            $minutes = (int) ($service->estimated_minutes ?: 20);
            $order = Order::create([
                'order_no' => 'ORD-' . strtoupper(Str::random(8)),
                'user_id' => $user->id,
                'service_id' => $service->id,
                'price' => $price,
                'estimated_minutes' => $minutes,
                'expected_delivery_at' => now()->addMinutes($minutes),
                'input_data' => $inputData,
                'attachment_path' => $attachmentPath,
                'status' => 'pending',
            ]);

            // Ledger
            WalletLedger::create([
                'user_id' => $user->id,
                'type' => 'debit',
                'amount' => $price,
                'before_balance' => $beforeBalance,
                'after_balance' => $afterBalance,
                'reference_type' => 'order',
                'reference_id' => $order->id,
                'description' => "অর্ডার সার্ভিস: {$service->name} (#{$order->order_no})",
            ]);
        });

        return redirect()->route('orders.history')->with('success', 'আপনার অর্ডারটি সফলভাবে গৃহীত হয়েছে! অতি শীঘ্রই কাজ সম্পন্ন করা হবে।');
    }

    public function customOrderForm()
    {
        $user = Auth::user();

        // Get or create category
        $category = ServiceCategory::firstOrCreate(
            ['slug' => 'custom-services'],
            [
                'name' => 'কাস্টম ও বিশেষ সেবা',
                'icon' => 'sparkles',
                'badge_text' => 'স্পেশাল',
                'badge_color' => 'purple',
                'order_position' => 99,
            ]
        );

        // Get or create custom service
        $service = Service::firstOrCreate(
            ['slug' => 'custom_work_order'],
            [
                'category_id' => $category->id,
                'name' => 'যেকোনো কাজের কাস্টম অর্ডার',
                'type' => 'manual',
                'regular_price' => 50.00,
                'vip_price' => 40.00,
                'delivery_time' => '১-২ ঘণ্টা',
                'notice' => 'ফটোশপ, ডকুমেন্ট কারেকশন, টাইপিং বা অন্যান্য যেকোনো কাজের বিস্তারিত বিবরণ ও ফাইল সংযুক্ত করে অর্ডার করুন।',
                'description' => 'আপনার প্রয়োজনমতো যেকোনো কাজের অর্ডার এখানে দিতে পারবেন। অ্যাডমিন কাজ সম্পন্ন করে ফাইল আপলোড করে দেবেন।',
                'input_fields' => [
                    ['name' => 'task_title', 'label' => 'কাজের বিষয় বা শিরোনাম', 'type' => 'text', 'placeholder' => 'যেমন: ভোটার স্লিপ থেকে ছবি পরিষ্কার ও ক্রপ করা', 'required' => true],
                    ['name' => 'task_details', 'label' => 'কাজের বিস্তারিত বিবরণ ও নির্দেশনা', 'type' => 'textarea', 'placeholder' => 'কীভাবে কাজ সম্পন্ন করতে হবে বিস্তারিত লিখুন...', 'required' => true],
                    ['name' => 'attachment', 'label' => 'প্রয়োজনীয় ডকুমেন্ট বা স্যাম্পল ফাইল (যদি থাকে)', 'type' => 'file', 'required' => false],
                ],
                'is_active' => true,
            ]
        );

        $price = $service->getPriceForUser($user);
        return view('orders.custom', compact('service', 'user', 'price'));
    }

    public function storeCustomOrder(Request $request)
    {
        $user = Auth::user();
        $service = Service::where('slug', 'custom_work_order')->first();

        if (!$service || !$service->is_active) {
            return back()->with('error', 'কাস্টম অর্ডার সার্ভিসটি বর্তমানে সাময়িকভাবে বন্ধ রয়েছে।');
        }

        $price = $service->getPriceForUser($user);

        // Strict balance check
        if (!$user->hasSufficientBalance($price)) {
            $deficit = $price - (float) $user->balance;
            return back()->with('error', "পর্যাপ্ত ব্যালেন্স নেই! কাস্টম অর্ডারের প্রারম্ভিক ফি ৳" . number_format($price, 2) . ", কিন্তু আপনার ব্যালেন্স মাত্র ৳" . number_format($user->balance, 2) . "। অর্ডার করতে আরও ৳" . number_format($deficit, 2) . " রিচার্জ প্রয়োজন।");
        }

        $validated = $request->validate([
            'task_title' => 'required|string|max:255',
            'task_details' => 'required|string|max:2000',
            'attachment' => 'nullable|file|max:10240', // 10MB
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('orders/attachments', 'public');
        }

        $inputData = [
            'task_title' => $validated['task_title'],
            'task_details' => $validated['task_details'],
            'attachment' => $attachmentPath,
        ];

        DB::transaction(function () use ($user, $service, $price, $inputData, $attachmentPath, $validated) {
            $beforeBalance = (float) $user->balance;
            $afterBalance = $beforeBalance - $price;

            $user->update(['balance' => $afterBalance]);

            $minutes = (int) ($service->estimated_minutes ?: 30);
            $order = Order::create([
                'order_no' => 'ORD-' . strtoupper(Str::random(8)),
                'user_id' => $user->id,
                'service_id' => $service->id,
                'price' => $price,
                'estimated_minutes' => $minutes,
                'expected_delivery_at' => now()->addMinutes($minutes),
                'input_data' => $inputData,
                'attachment_path' => $attachmentPath,
                'status' => 'pending',
            ]);

            WalletLedger::create([
                'user_id' => $user->id,
                'type' => 'debit',
                'amount' => $price,
                'before_balance' => $beforeBalance,
                'after_balance' => $afterBalance,
                'reference_type' => 'order',
                'reference_id' => $order->id,
                'description' => "কাস্টম অর্ডার: {$validated['task_title']} (#{$order->order_no})",
            ]);
        });

        return redirect()->route('orders.history')->with('success', 'আপনার কাস্টম অর্ডারটি সফলভাবে জমা হয়েছে! অ্যাডমিন শীঘ্রই কাজ সম্পন্ন করবেন।');
    }

    public function history(Request $request)
    {
        $user = Auth::user();
        $status = $request->get('status');

        $query = Order::with(['service', 'messages.user'])->where('user_id', $user->id);
        if ($status && in_array($status, ['pending', 'processing', 'completed', 'cancelled'])) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(15);
        $ledgers = WalletLedger::where('user_id', $user->id)->latest()->take(20)->get();

        return view('orders.history', compact('orders', 'ledgers', 'status'));
    }

    public function sendMessage(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'অননুমোদিত অ্যাক্সেস।');
        }

        if (in_array($order->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'সম্পন্ন বা বাতিল হওয়া অর্ডারে মেসেজ পাঠানো যাবে না।');
        }

        $hasMessages = $order->messages()->exists();
        $deadlinePassed = $order->expected_delivery_at ? now()->greaterThanOrEqualTo($order->expected_delivery_at) : false;

        if (!$deadlinePassed && !$hasMessages) {
            return back()->with('error', 'নির্ধারিত ডেলিভারি সময় শেষ হওয়ার পরই অ্যাডমিনকে মেসেজ পাঠাতে পারবেন।');
        }

        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        OrderMessage::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'sender_role' => 'shopkeeper',
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        return back()->with('success', "অর্ডার #{$order->order_no} সম্পর্কে আপনার মেসেজ অ্যাডমিনের কাছে পাঠানো হয়েছে!");
    }
}
