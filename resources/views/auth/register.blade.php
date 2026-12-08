<!DOCTYPE html>
<html lang="bn" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>নতুন দোকানদার রেজিস্ট্রেশন • সহজ সেবা</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex items-center justify-center p-4 py-10 bg-slate-50 font-sans">

    <div class="w-full max-w-lg space-y-6">
        
        <!-- Brand Header -->
        <div class="text-center">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center text-2xl font-black shadow-lg shadow-blue-500/30 mx-auto mb-3">
                S
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">সহজ সেবা SaaS</h1>
            <p class="text-xs text-slate-500 font-medium mt-1">আপনার ডিজিটাল শপের জন্য ফ্রি মার্চেন্ট অ্যাকাউন্ট খুলুন</p>
        </div>

        <!-- Registration Card -->
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50">
            
            <h2 class="text-lg font-bold text-slate-800 mb-5">মার্চেন্ট নিবন্ধন ফরম</h2>

            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">আপনার পূর্ণ নাম</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="মোঃ রফিকুল ইসলাম" required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">দোকান / সেন্টারের নাম</label>
                        <input type="text" name="shop_name" value="{{ old('shop_name') }}" placeholder="ডিজিটাল টেলিকম পয়েন্ট" required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">মোবাইল নম্বর (লগইন আইডি)</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">ইমেইল ঠিকানা</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="shop@example.com" required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)</label>
                        <input type="password" name="password" required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">পাসওয়ার্ড নিশ্চিত করুন</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                    </div>
                </div>

                <div class="pt-3">
                    <button type="submit" 
                            class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm transition shadow-md shadow-blue-500/20 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>অ্যাকাউন্ট তৈরি করুন</span>
                    </button>
                </div>
            </form>

            <!-- Login Link -->
            <div class="mt-5 text-center text-xs text-slate-500">
                ইতিপূর্বে অ্যাকাউন্ট আছে? 
                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">
                    লগইন করুন
                </a>
            </div>
        </div>
        
    </div>

</body>
</html>
