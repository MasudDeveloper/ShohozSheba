<!DOCTYPE html>
<html lang="bn" class="min-h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>নতুন দোকানদার রেজিস্ট্রেশন • সহজ সেবা</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-8 sm:py-12 bg-gradient-to-br from-slate-50 via-indigo-50/40 to-slate-100 font-sans antialiased">

    <div class="w-full max-w-lg space-y-6">
        
        <!-- Brand Header -->
        <div class="text-center">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 via-blue-600 to-purple-600 text-white flex items-center justify-center text-2xl font-black shadow-lg shadow-indigo-500/30 mx-auto mb-3.5">
                S
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">সহজ সেবা</h1>
            <p class="text-xs text-slate-500 font-medium mt-1">আপনার ডিজিটাল শপের জন্য ফ্রি মার্চেন্ট অ্যাকাউন্ট খুলুন</p>
        </div>

        <!-- Registration Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-200/60 overflow-hidden" x-data="{ showPass: false }">
            <div class="h-1.5 bg-gradient-to-r from-indigo-600 via-blue-600 to-purple-600"></div>

            <div class="p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="text-lg font-extrabold text-slate-900">মার্চেন্ট নিবন্ধন ফরম</h2>
                    <p class="text-xs text-slate-400 mt-0.5">সঠিক তথ্য দিয়ে নিবন্ধন সম্পন্ন করুন, সাথে সাথে ড্যাশবোর্ড পাবেন</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">আপনার পূর্ণ নাম <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="মোঃ রফিকুল ইসলাম" required
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition text-slate-800">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">দোকান / সেন্টারের নাম <span class="text-rose-500">*</span></label>
                            <input type="text" name="shop_name" value="{{ old('shop_name') }}" placeholder="ডিজিটাল টেলিকম পয়েন্ট" required
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition text-slate-800">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">মোবাইল নম্বর (লগইন আইডি) <span class="text-rose-500">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition text-slate-800">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">ইমেইল ঠিকানা <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="shop@example.com" required
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition text-slate-800">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর) <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input :type="showPass ? 'text' : 'password'" name="password" placeholder="••••••" required
                                       class="w-full px-3.5 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition text-slate-800">
                                <button type="button" @click="showPass = !showPass" tabindex="-1"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <i class="fa-regular text-xs" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">পাসওয়ার্ড নিশ্চিত করুন <span class="text-rose-500">*</span></label>
                            <input :type="showPass ? 'text' : 'password'" name="password_confirmation" placeholder="••••••" required
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition text-slate-800">
                        </div>
                    </div>

                    <div class="pt-3">
                        <button type="submit" 
                                class="w-full py-3 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-indigo-500/25 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>অ্যাকাউন্ট তৈরি করুন</span>
                        </button>
                    </div>
                </form>

                <!-- Login Link -->
                <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-500">
                    ইতিপূর্বে অ্যাকাউন্ট আছে? 
                    <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-700 hover:underline">
                        লগইন করুন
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
