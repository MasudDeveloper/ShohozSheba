<?php

namespace App\Http\Controllers;

use App\Models\WalletRecharge;
use App\Models\WalletLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $recharges = WalletRecharge::where('user_id', $user->id)->latest()->paginate(10);
        $totalRecharged = WalletRecharge::where('user_id', $user->id)->where('status', 'approved')->sum('amount');

        return view('wallet.index', compact('user', 'recharges', 'totalRecharged'));
    }

    public function recharge(Request $request)
    {
        $validated = $request->validate([
            'method' => 'required|in:bkash,nagad,rocket',
            'sender_phone' => 'required|string|min:11|max:15',
            'transaction_id' => 'required|string|unique:wallet_recharges,transaction_id|min:6|max:30',
            'amount' => 'required|numeric|min:10|max:50000',
        ], [
            'transaction_id.unique' => 'এই ট্রানজিশন আইডিটি (TrxID) ইতিপূর্বে ব্যবহার করা হয়েছে!',
            'amount.min' => 'সর্বনিম্ন রিচার্জ পরিমাণ ১০ টাকা।',
        ]);

        WalletRecharge::create([
            'user_id' => Auth::id(),
            'method' => $validated['method'],
            'sender_phone' => $validated['sender_phone'],
            'transaction_id' => strtoupper(trim($validated['transaction_id'])),
            'amount' => $validated['amount'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'আপনার রিচার্জ রিকোয়েস্ট সফলভাবে পাঠানো হয়েছে! এডমিন যাচাই করে কয়েক মিনিটের মধ্যে ব্যালেন্স যুক্ত করবেন।');
    }

    public function ledger()
    {
        $user = Auth::user();
        $ledgers = WalletLedger::where('user_id', $user->id)->latest()->paginate(20);
        return view('wallet.ledger', compact('user', 'ledgers'));
    }
}
