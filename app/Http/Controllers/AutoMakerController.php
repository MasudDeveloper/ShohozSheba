<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\DocumentRecord;
use App\Models\WalletLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AutoMakerController extends Controller
{
    public function nid()
    {
        $service = Service::where('slug', 'nid_card_maker')->first();
        $user = Auth::user();
        $price = $service ? $service->getPriceForUser($user) : 10.00;
        $history = DocumentRecord::where('user_id', $user->id)->where('document_type', 'nid')->latest()->take(10)->get();

        return view('makers.nid', compact('service', 'user', 'price', 'history'));
    }

    public function smartCard()
    {
        $service = Service::where('slug', 'smart_card_maker')->first();
        $user = Auth::user();
        $price = $service ? $service->getPriceForUser($user) : 15.00;
        $history = DocumentRecord::where('user_id', $user->id)->where('document_type', 'smart_card')->latest()->take(10)->get();

        return view('makers.smart_card', compact('service', 'user', 'price', 'history'));
    }

    public function birthV1()
    {
        $service = Service::where('slug', 'birth_reg_v1')->first();
        $user = Auth::user();
        $price = $service ? $service->getPriceForUser($user) : 10.00;
        $history = DocumentRecord::where('user_id', $user->id)->where('document_type', 'birth_v1')->latest()->take(10)->get();

        return view('makers.birth_v1', compact('service', 'user', 'price', 'history'));
    }

    public function birthV2()
    {
        $service = Service::where('slug', 'birth_reg_v2')->first();
        $user = Auth::user();
        $price = $service ? $service->getPriceForUser($user) : 15.00;
        $history = DocumentRecord::where('user_id', $user->id)->where('document_type', 'birth_v2')->latest()->take(10)->get();

        return view('makers.birth_v2', compact('service', 'user', 'price', 'history'));
    }

    public function marksheet()
    {
        $service = Service::where('slug', 'marksheet_maker')->first();
        if ($service && !$service->is_active) {
            return redirect()->route('dashboard')->with('error', 'একাডেমিক মার্কশিট সেবাটি বর্তমানে আপকামিং (অ্যাডমিন কর্তৃক বন্ধ রাখা হয়েছে)।');
        }
        $user = Auth::user();
        $price = $service ? $service->getPriceForUser($user) : 20.00;
        $history = DocumentRecord::where('user_id', $user->id)->where('document_type', 'marksheet')->latest()->take(10)->get();

        return view('makers.marksheet', compact('service', 'user', 'price', 'history'));
    }

    public function tin()
    {
        $service = Service::where('slug', 'tin_certificate')->first();
        if ($service && !$service->is_active) {
            return redirect()->route('dashboard')->with('error', 'ই-টিন (e-TIN) সার্টিফিকেট সেবাটি বর্তমানে আপকামিং (অ্যাডমিন কর্তৃক বন্ধ রাখা হয়েছে)।');
        }
        $user = Auth::user();
        $price = $service ? $service->getPriceForUser($user) : 15.00;
        $history = DocumentRecord::where('user_id', $user->id)->where('document_type', 'tin')->latest()->take(10)->get();

        return view('makers.tin', compact('service', 'user', 'price', 'history'));
    }

    public function trade()
    {
        $service = Service::where('slug', 'trade_license')->first();
        $user = Auth::user();
        $price = $service ? $service->getPriceForUser($user) : 25.00;

        return view('makers.trade', compact('service', 'user', 'price'));
    }

    public function vaccine()
    {
        $service = Service::where('slug', 'vaccine_card')->first();
        if ($service && !$service->is_active) {
            return redirect()->route('dashboard')->with('error', 'সুরক্ষা ভ্যাকসিন কার্ড সেবাটি বর্তমানে বন্ধ রয়েছে।');
        }
        $user = Auth::user();
        $price = $service ? $service->getPriceForUser($user) : 15.00;
        $history = DocumentRecord::where('user_id', $user->id)->where('document_type', 'vaccine')->latest()->take(10)->get();

        return view('makers.vaccine', compact('service', 'user', 'price', 'history'));
    }

    public function signature()
    {
        return view('makers.signature');
    }

    public function blVerify()
    {
        return view('makers.bl_verify');
    }

    public function saveAndDebit(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string',
            'identifier_no' => 'nullable|string',
            'person_name' => 'nullable|string',
            'data' => 'required|array',
            'service_slug' => 'required|string',
        ]);

        $user = Auth::user();
        $service = Service::where('slug', $request->service_slug)->first();
        if ($service && !$service->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'দুঃখিত! এই সেবাটি বর্তমানে আপকামিং / সাময়িকভাবে বন্ধ রয়েছে।',
            ], 403);
        }
        $price = $service ? $service->getPriceForUser($user) : 0.00;

        if ($price > 0 && !$user->hasSufficientBalance($price)) {
            return response()->json([
                'success' => false,
                'message' => "পর্যাপ্ত ব্যালেন্স নেই! এই সেবার মূল্য ৳{$price}, কিন্তু আপনার ব্যালেন্স ৳{$user->balance}।",
            ], 402);
        }

        $record = DB::transaction(function () use ($user, $service, $price, $request) {
            if ($price > 0) {
                $before = (float) $user->balance;
                $after = $before - $price;
                $user->update(['balance' => $after]);

                WalletLedger::create([
                    'user_id' => $user->id,
                    'type' => 'debit',
                    'amount' => $price,
                    'before_balance' => $before,
                    'after_balance' => $after,
                    'reference_type' => 'auto_maker',
                    'description' => "অটো মেকার: {$service->name} (" . ($request->identifier_no ?: 'ইনস্ট্যান্ট') . ")",
                ]);
            }

            return DocumentRecord::create([
                'user_id' => $user->id,
                'document_type' => $request->document_type,
                'identifier_no' => $request->identifier_no,
                'person_name' => $request->person_name,
                'data' => $request->data,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'ডকুমেন্ট সফলভাবে তৈরি ও সংরক্ষিত হয়েছে!',
            'new_balance' => (float) $user->fresh()->balance,
            'record_id' => $record->id,
            'redirect_url' => route("maker.{$request->document_type}.print", $record->id),
        ]);
    }

    public function printBirthV1(DocumentRecord $record)
    {
        $data = $record->data ?? [];
        return view('makers.prints.birth_v1', compact('record', 'data'));
    }

    public function printBirthV2(DocumentRecord $record)
    {
        $data = $record->data ?? [];
        return view('makers.prints.birth_v2', compact('record', 'data'));
    }

    public function printNid(DocumentRecord $record)
    {
        $data = $record->data ?? [];
        return view('makers.prints.nid', compact('record', 'data'));
    }

    public function printSmartCard(DocumentRecord $record)
    {
        $data = $record->data ?? [];
        return view('makers.prints.smart_card', compact('record', 'data'));
    }

    public function printTrade(DocumentRecord $record)
    {
        $data = $record->data ?? [];
        return view('makers.prints.trade', compact('record', 'data'));
    }

    public function printMarksheet(DocumentRecord $record)
    {
        $data = $record->data ?? [];
        return view('makers.prints.marksheet', compact('record', 'data'));
    }

    public function printTin(DocumentRecord $record)
    {
        $data = $record->data ?? [];
        return view('makers.prints.tin', compact('record', 'data'));
    }

    public function printVaccine(DocumentRecord $record)
    {
        $data = $record->data ?? [];
        return view('makers.prints.vaccine', compact('record', 'data'));
    }
}
