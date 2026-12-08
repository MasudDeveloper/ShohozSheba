<!DOCTYPE html>
<html lang="bn" class="min-h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>লগইন • সহজ সেবা (Shohoz Sheba)</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-8 sm:py-12 bg-gradient-to-br from-slate-50 via-indigo-50/40 to-slate-100 font-sans antialiased">

    @php
        $waNum = preg_replace('/[^0-9]/', '', \App\Models\Setting::getValue('support_whatsapp', '01351283384'));
        if (str_starts_with($waNum, '0')) { $waNum = '88' . $waNum; }
    @endphp

    <div class="w-full max-w-md space-y-6">
        
        <!-- Brand Header -->
        <div class="text-center">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 via-blue-600 to-purple-600 text-white flex items-center justify-center text-2xl font-black shadow-lg shadow-indigo-500/30 mx-auto mb-3.5">
                S
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">সহজ সেবা</h1>
            <p class="text-xs text-slate-500 font-medium mt-1">দোকানদার ও ডিজিটাল সার্ভিস পয়েন্টের স্মার্ট পোর্টাল</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-200/60 overflow-hidden" x-data="{ showPass: false }">
            <div class="h-1.5 bg-gradient-to-r from-indigo-600 via-blue-600 to-purple-600"></div>

            <div class="p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="text-lg font-extrabold text-slate-900">অ্যাকাউন্টে লগইন করুন</h2>
                    <p class="text-xs text-slate-400 mt-0.5">আপনার নিবন্ধিত ইমেইল বা মোবাইল নম্বর ও পাসওয়ার্ড দিন</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">ইমেইল অথবা মোবাইল নম্বর</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-regular fa-envelope text-sm"></i>
                            </div>
                            <input type="text" name="login" value="{{ old('login') }}" placeholder="01XXXXXXXXX অথবা email@example.com" required autofocus
                                   class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition text-slate-800">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">পাসওয়ার্ড</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </div>
                            <input :type="showPass ? 'text' : 'password'" name="password" placeholder="আপনার পাসওয়ার্ড দিন" required
                                   class="w-full pl-10 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition text-slate-800">
                            <button type="button" @click="showPass = !showPass" tabindex="-1"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                                <i class="fa-regular text-sm" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-600 select-none">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span>মনে রাখুন</span>
                        </label>
                        <a href="https://wa.me/{{ $waNum }}" target="_blank" class="text-indigo-600 hover:text-indigo-700 hover:underline font-semibold flex items-center gap-1">
                            <i class="fab fa-whatsapp text-emerald-500"></i>
                            <span>সাহায্য দরকার?</span>
                        </a>
                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full py-3 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-indigo-500/25 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <span>লগইন করুন</span>
                        </button>
                    </div>
                </form>

                @if(app()->environment('local', 'testing') && Route::has('login.as'))
                    <!-- Instant One-Click Demo Access (Local/Testing Only) -->
                    <div class="mt-6 pt-5 border-t border-slate-100 space-y-2.5">
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider text-center">লোকাল ডেভেলপমেন্ট কুইক লগইন</p>
                        <div class="grid grid-cols-2 gap-2.5">
                            <a href="{{ route('login.as', 'shopkeeper') }}" 
                               class="py-2.5 px-3 bg-blue-50 hover:bg-blue-100 border border-blue-200/80 rounded-xl text-xs font-semibold text-blue-700 text-center transition flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-store"></i>
                                <span>দোকানদার</span>
                            </a>
                            <a href="{{ route('login.as', 'admin') }}" 
                               class="py-2.5 px-3 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 rounded-xl text-xs font-semibold text-rose-700 text-center transition flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>সুপার অ্যাডমিন</span>
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Registration Link -->
                <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-500">
                    নতুন দোকানদার? 
                    <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-indigo-700 hover:underline">
                        এখনই রেজিস্ট্রেশন করুন
                    </a>
                </div>
            </div>
        </div>

        <p class="text-center text-[11px] text-slate-400 font-medium">
            &copy; {{ date('Y') }} সহজ সেবা • সর্বস্বত্ব সংরক্ষিত
        </p>
    </div>

</body>
</html>
