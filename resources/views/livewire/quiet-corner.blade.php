<div class="py-12 px-4 sm:px-6 lg:px-8 font-sans" dir="rtl">
    
    {{-- Header --}}
    <div class="max-w-7xl mx-auto mb-12 text-center">
        <div class="inline-block p-4 rounded-full bg-white/30 backdrop-blur-sm shadow-xl mb-6 animate-pulse">
            <span class="text-6xl">🌿</span>
        </div>
        <h1 class="text-4xl md:text-5xl font-bold text-emerald-900 mb-4">ركن هادئ</h1>
        <p class="text-xl text-emerald-700 max-w-2xl mx-auto leading-relaxed">
            مساحة للسكينة والطمأنينة.. جدد إيمانك واكتسب حسنات في دقائق معدودة.
        </p>
        
        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-white/50 hover:bg-white text-emerald-800 rounded-full font-bold transition shadow-sm flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                العودة للرئيسية
            </a>
        </div>
    </div>

    <div class="max-w-6xl mx-auto" x-data="{ activeTab: 'sunan' }">
        
        {{-- Navigation Tabs --}}
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <button @click="activeTab = 'sunan'" 
                :class="activeTab === 'sunan' ? 'bg-emerald-600 text-white shadow-lg scale-105' : 'bg-white/60 text-emerald-800 hover:bg-white'"
                class="px-8 py-3 rounded-2xl font-bold transition-all duration-300 flex items-center gap-2">
                <span>✨</span> سنن مهجورة
            </button>
            <button @click="activeTab = 'hadiths'" 
                :class="activeTab === 'hadiths' ? 'bg-amber-600 text-white shadow-lg scale-105' : 'bg-white/60 text-amber-800 hover:bg-white'"
                class="px-8 py-3 rounded-2xl font-bold transition-all duration-300 flex items-center gap-2">
                <span>📜</span> أحاديث مهجورة
            </button>
            <button @click="activeTab = 'athkar'" 
                :class="activeTab === 'athkar' ? 'bg-emerald-600 text-white shadow-lg scale-105' : 'bg-white/60 text-emerald-800 hover:bg-white'"
                class="px-8 py-3 rounded-2xl font-bold transition-all duration-300 flex items-center gap-2">
                <span>📿</span> الأذكار
            </button>
            <button @click="activeTab = 'deeds'" 
                :class="activeTab === 'deeds' ? 'bg-emerald-600 text-white shadow-lg scale-105' : 'bg-white/60 text-emerald-800 hover:bg-white'"
                class="px-8 py-3 rounded-2xl font-bold transition-all duration-300 flex items-center gap-2">
                <span>🌱</span> غراس الجنة
            </button>
        </div>

        {{-- Content Sections --}}
        
        {{-- Sunan Section --}}
        <div x-show="activeTab === 'sunan'" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($sunan as $sunnah)
                <div class="bg-white/80 backdrop-blur-md rounded-3xl p-6 shadow-lg border border-emerald-100 hover:shadow-xl transition hover:-translate-y-1">
                    <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center text-2xl mb-4">
                        ✨
                    </div>
                    <h3 class="text-xl font-bold text-emerald-900 mb-3">{{ $sunnah['title'] }}</h3>
                    <p class="text-emerald-700 mb-4 leading-relaxed">{{ $sunnah['description'] }}</p>
                    <div class="bg-emerald-50 rounded-xl p-3 border border-emerald-100">
                        <span class="text-xs font-bold text-emerald-600 block mb-1">الثواب:</span>
                        <p class="text-sm text-emerald-800 font-medium">{{ $sunnah['benefit'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Hadiths Section --}}
        <div x-show="activeTab === 'hadiths'" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="grid md:grid-cols-2 gap-6">
            @foreach($hadiths as $index => $hadith)
                <div id="hadith-card-{{ $index }}" class="bg-white/80 backdrop-blur-md rounded-3xl p-8 shadow-lg border border-amber-100 hover:shadow-xl transition hover:-translate-y-1 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-amber-100 rounded-bl-full -mr-4 -mt-4 opacity-50 group-hover:scale-110 transition"></div>
                    
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-bold border border-amber-200">
                                {{ $hadith['topic'] }}
                            </span>
                            <span class="text-amber-400 text-sm font-medium">{{ $hadith['source'] }}</span>
                        </div>
                        
                        <div class="mb-6 relative">
                            <span class="absolute -top-4 -right-2 text-6xl text-amber-100 font-serif opacity-50">"</span>
                            <p class="text-xl text-slate-700 font-medium leading-loose relative z-10 font-serif">
                                {{ $hadith['text'] }}
                            </p>
                            <span class="absolute -bottom-8 -left-2 text-6xl text-amber-100 font-serif opacity-50">"</span>
                        </div>
                        
                        <div class="flex items-center justify-end">
                            <button onclick="shareHadith('hadith-card-{{ $index }}')" class="flex items-center gap-2 text-amber-600 hover:text-amber-800 text-sm font-bold opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform translate-y-2 group-hover:translate-y-0 bg-amber-50 px-4 py-2 rounded-full hover:bg-amber-100">
                                <span>حفظ كصورة</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Athkar Section --}}
        <div x-show="activeTab === 'athkar'" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-data="{ time: 'morning' }">
            
            <div class="flex justify-center gap-4 mb-8">
                <button @click="time = 'morning'" :class="time === 'morning' ? 'bg-amber-100 text-amber-800 border-amber-300' : 'bg-white/50 text-slate-600'" class="px-6 py-2 rounded-xl font-bold border transition">☀️ أذكار الصباح</button>
                <button @click="time = 'evening'" :class="time === 'evening' ? 'bg-indigo-100 text-indigo-800 border-indigo-300' : 'bg-white/50 text-slate-600'" class="px-6 py-2 rounded-xl font-bold border transition">🌙 أذكار المساء</button>
            </div>

            <div class="grid gap-4 max-w-3xl mx-auto">
                <template x-if="time === 'morning'">
                    <div class="space-y-4">
                        @foreach($athkar['morning'] as $zekr)
                            <div class="bg-white/90 rounded-2xl p-6 shadow-md border-r-4 border-amber-400">
                                <p class="text-lg text-slate-800 leading-loose font-medium">{{ $zekr }}</p>
                            </div>
                        @endforeach
                    </div>
                </template>
                <template x-if="time === 'evening'">
                    <div class="space-y-4">
                        @foreach($athkar['evening'] as $zekr)
                            <div class="bg-white/90 rounded-2xl p-6 shadow-md border-r-4 border-indigo-400">
                                <p class="text-lg text-slate-800 leading-loose font-medium">{{ $zekr }}</p>
                            </div>
                        @endforeach
                    </div>
                </template>
            </div>
        </div>

        {{-- Deeds Section --}}
        <div x-show="activeTab === 'deeds'" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="max-w-4xl mx-auto">
            <div class="bg-white/60 backdrop-blur-xl rounded-[2rem] p-8 shadow-xl">
                <h3 class="text-2xl font-bold text-center text-emerald-900 mb-8">حصالة الحسنات اليومية</h3>
                <div class="grid gap-4">
                    @foreach($deeds as $deed)
                        <div class="flex items-center justify-between bg-white p-4 rounded-xl shadow-sm hover:shadow-md transition group cursor-pointer">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition">
                                    ✔
                                </div>
                                <span class="text-lg font-bold text-slate-700">{{ $deed['action'] }}</span>
                            </div>
                            <span class="px-4 py-1 bg-yellow-100 text-yellow-700 rounded-lg text-sm font-bold border border-yellow-200">
                                {{ $deed['reward'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script>
    function shareHadith(elementId) {
        const element = document.getElementById(elementId);
        
        // Temporarily modify style for better capture
        const originalTransform = element.style.transform;
        element.style.transform = 'none';
        
        html2canvas(element, {
            backgroundColor: '#ffffff',
            scale: 2, // Higher quality
            logging: false,
            useCORS: true
        }).then(canvas => {
            // Restore style
            element.style.transform = originalTransform;
            
            // Create download link
            const link = document.createElement('a');
            link.download = 'hadith-share.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        });
    }
</script>
