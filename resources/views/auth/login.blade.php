<!DOCTYPE html>
<html lang="bn" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>লগইন • সহজ সেবা (Shohoz Sheba)</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex items-center justify-center p-4 bg-slate-50 font-sans">

    <div class="w-full max-w-md space-y-6">
        
        <!-- Brand Header -->
        <div class="text-center">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center text-2xl font-black shadow-lg shadow-blue-500/30 mx-auto mb-3">
                S
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">সহজ সেবা</h1>
            <p class="text-xs text-slate-500 font-medium mt-1">দোকানদার ও ডিজিটাল পয়েন্টের অল-ইন-ওয়ান পোর্টাল</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50">
            
            <h2 class="text-lg font-bold text-slate-800 mb-5">অ্যাকাউন্টে লগইন করুন</h2>

            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">ইমেইল অথবা মোবাইল নম্বর</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-regular fa-envelope text-sm"></i>
                        </div>
                        <input type="text" name="login" value="{{ old('login', 'md.rakib.bms.2003@gmail.com') }}" required autofocus
                               class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition text-slate-800">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">পাসওয়ার্ড</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </div>
                        <input type="password" name="password" value="986776" required
                               class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition text-slate-800">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span>মনে রাখুন</span>
                    </label>
                    <a href="https://wa.me/8801351283384" target="_blank" class="text-blue-600 hover:underline font-medium">সাহায্য দরকার?</a>
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm transition shadow-md shadow-blue-500/20 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>লগইন করুন</span>
                    </button>
                </div>
            </form>

            <!-- Instant One-Click Demo Access for Evaluation -->
            <div class="mt-6 pt-5 border-t border-slate-100 space-y-2.5">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider text-center">এক ক্লিকে ডেমো পরীক্ষা করুন</p>
                <div class="grid grid-cols-2 gap-2.5">
                    <a href="{{ route('login.as', 'shopkeeper') }}" 
                       class="py-2.5 px-3 bg-blue-50 hover:bg-blue-100 border border-blue-200/80 rounded-xl text-xs font-semibold text-blue-700 text-center transition flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-store"></i>
                        <span>দোকানদার ডেমো</span>
                    </a>
                    <a href="{{ route('login.as', 'admin') }}" 
                       class="py-2.5 px-3 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 rounded-xl text-xs font-semibold text-rose-700 text-center transition flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>সুপার অ্যাডমিন</span>
                    </a>
                </div>
            </div>

            <!-- Registration Link -->
            <div class="mt-5 text-center text-xs text-slate-500">
                নতুন দোকানদার? 
                <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">
                    এখনই রেজিস্ট্রেশন করুন
                </a>
            </div>
        </div>
        
    </div>

</body>
</html>
