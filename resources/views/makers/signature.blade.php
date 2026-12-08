@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="{
    penColor: '#000000',
    penWidth: 3,
    isDrawing: false,
    ctx: null,

    init() {
        const canvas = document.getElementById('sig-canvas');
        this.ctx = canvas.getContext('2d');
        this.ctx.lineCap = 'round';
        this.ctx.lineJoin = 'round';
    },

    startDrawing(e) {
        this.isDrawing = true;
        this.ctx.beginPath();
        const rect = e.target.getBoundingClientRect();
        this.ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
    },

    draw(e) {
        if (!this.isDrawing) return;
        this.ctx.strokeStyle = this.penColor;
        this.ctx.lineWidth = this.penWidth;
        const rect = e.target.getBoundingClientRect();
        this.ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
        this.ctx.stroke();
    },

    stopDrawing() {
        this.isDrawing = false;
    },

    clearCanvas() {
        const canvas = document.getElementById('sig-canvas');
        this.ctx.clearRect(0, 0, canvas.width, canvas.height);
    },

    downloadPNG() {
        const canvas = document.getElementById('sig-canvas');
        const link = document.createElement('a');
        link.download = 'signature.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    }
}">
    
    <div>
        <div class="flex items-center gap-2">
            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase">১০০% ফ্রি টুল</span>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-1">Bangla Digital Signature Maker</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">মাউস বা টাচস্ক্রিন দিয়ে নিখুঁত বাংলা ও ইংরেজি ডিজিটাল স্বাক্ষর আঁকুন এবং ট্রান্সপারেন্ট PNG হিসেবে ডাউনলোড করুন</p>
    </div>

    <div class="bg-white p-7 rounded-3xl border border-slate-100 shadow-sm space-y-4">
        
        <!-- Controls -->
        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100 text-xs">
            <div class="flex items-center gap-3">
                <span class="font-semibold text-slate-700">কালার:</span>
                <div class="flex items-center gap-1.5">
                    <button @click="penColor = '#000000'" :class="penColor === '#000000' ? 'ring-2 ring-blue-500 scale-110' : ''" class="w-6 h-6 rounded-full bg-black transition"></button>
                    <button @click="penColor = '#1d4ed8'" :class="penColor === '#1d4ed8' ? 'ring-2 ring-blue-500 scale-110' : ''" class="w-6 h-6 rounded-full bg-blue-700 transition"></button>
                    <button @click="penColor = '#047857'" :class="penColor === '#047857' ? 'ring-2 ring-blue-500 scale-110' : ''" class="w-6 h-6 rounded-full bg-emerald-700 transition"></button>
                    <button @click="penColor = '#b91c1c'" :class="penColor === '#b91c1c' ? 'ring-2 ring-blue-500 scale-110' : ''" class="w-6 h-6 rounded-full bg-rose-700 transition"></button>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button @click="clearCanvas()" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition">
                    <i class="fa-solid fa-rotate-left mr-1"></i> মুছুন
                </button>
                <button @click="downloadPNG()" class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg transition shadow-2xs">
                    <i class="fa-solid fa-download mr-1"></i> PNG ডাউনলোড
                </button>
            </div>
        </div>

        <!-- Canvas -->
        <div class="border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50/50 flex items-center justify-center p-2 cursor-crosshair">
            <canvas id="sig-canvas" width="600" height="250" 
                    @mousedown="startDrawing($event)"
                    @mousemove="draw($event)"
                    @mouseup="stopDrawing()"
                    @mouseleave="stopDrawing()"
                    class="w-full bg-transparent touch-none"></canvas>
        </div>

        <p class="text-center text-[11px] text-slate-400">স্বাক্ষর শেষ হলে উপরে "PNG ডাউনলোড" বাটনে ক্লিক করে ফাইলটি সংরক্ষণ করুন।</p>
    </div>

</div>
@endsection
