<div class="min-h-screen relative overflow-hidden bg-[#0a0a0a]" dir="rtl">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * { 
            font-family: 'Cairo', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Ultra-Premium Glass */
        .glass-ultra {
            background: rgba(17, 17, 17, 0.6);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 
                0 0 0 1px rgba(255, 255, 255, 0.02) inset,
                0 20px 40px -10px rgba(0, 0, 0, 0.4);
        }
        
        .glass-card {
            background: rgba(20, 20, 20, 0.5);
            backdrop-filter: blur(16px) saturate(150%);
            border: 1px solid rgba(255, 255, 255, 0.04);
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .glass-card:hover {
            background: rgba(25, 25, 25, 0.7);
            border-color: rgba(99, 102, 241, 0.2);
            transform: translateY(-8px) scale(1.01);
            box-shadow: 
                0 0 0 1px rgba(99, 102, 241, 0.1) inset,
                0 30px 60px -15px rgba(0, 0, 0, 0.5),
                0 0 40px -10px rgba(99, 102, 241, 0.1);
        }

        /* Refined Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-30px) scale(1.05); }
        }
        
        @keyframes pulse-slow {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.1); }
        }
        
        @keyframes shimmer-refined {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        
        .shimmer-refined {
            background: linear-gradient(
                90deg,
                transparent 0%,
                rgba(99, 102, 241, 0.1) 50%,
                transparent 100%
            );
            background-size: 200% 100%;
            animation: shimmer-refined 3s ease-in-out infinite;
        }

        /* Premium Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: rgba(0, 0, 0, 0.2); }
        ::-webkit-scrollbar-thumb { 
            background: rgba(99, 102, 241, 0.3); 
            border-radius: 3px;
            transition: background 0.2s;
        }
        ::-webkit-scrollbar-thumb:hover { background: rgba(99, 102, 241, 0.5); }
        
        /* Selection */
        ::selection {
            background: rgba(99, 102, 241, 0.3);
            color: white;
        }
    </style>

    {{-- Ultra-Premium Background --}}
    <div class="fixed inset-0 z-0">
        {{-- Base gradient --}}
        <div class="absolute inset-0 bg-gradient-to-br from-[#0a0a0a] via-[#111111] to-[#0a0a0a]"></div>
        
        {{-- Mesh gradient overlay --}}
        <div class="absolute inset-0 opacity-30">
            <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-gradient-to-br from-indigo-600/20 via-purple-600/10 to-transparent rounded-full blur-[120px] animate-pulse-slow"></div>
            <div class="absolute bottom-0 right-1/4 w-[500px] h-[500px] bg-gradient-to-tl from-cyan-600/20 via-blue-600/10 to-transparent rounded-full blur-[120px] animate-pulse-slow" style="animation-delay: 3s;"></div>
        </div>
        
        {{-- Subtle grid pattern --}}
        <div class="absolute inset-0 opacity-[0.02]" style="background-image: linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 50px 50px;"></div>
    </div>

    <main class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    @if (!$selectedDocument)
        {{-- HERO SECTION --}}
        <div class="glass-panel rounded-3xl p-12 mb-12 relative overflow-hidden group">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/10 to-purple-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
            
            <div class="relative z-10 text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-gradient-to-br from-indigo-500 to-cyan-500 shadow-[0_0_40px_rgba(99,102,241,0.4)] mb-8 animate-float">
                    <span class="text-4xl font-black text-white">ز</span>
                </div>
                
                <h2 class="text-5xl md:text-6xl font-black text-white mb-6 tracking-tight glow-text">
                    مرحباً بك في المستقبل، <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-400">{{ auth()->user()->name }}</span>
                </h2>
                
                <p class="text-xl text-slate-300 max-w-2xl mx-auto font-light leading-relaxed">
                    مساحة عملك الذكية جاهزة. ارفع ملفاتك ودع الذكاء الاصطناعي يحولها إلى تجربة تعلم استثنائية.
                </p>
            </div>

            {{-- UPLOAD FORM --}}
            <form wire:submit="save" wire:key="{{ $formKey }}" class="max-w-3xl mx-auto mt-16">
                <div class="glass-card rounded-2xl p-1 transition-all duration-300 hover:shadow-[0_0_30px_rgba(99,102,241,0.2)]">
                    <div class="bg-[#0f172a]/80 rounded-xl p-8 backdrop-blur-sm">
                        {{-- Title Input --}}
                        <div class="mb-8">
                            <label class="block text-sm font-bold text-cyan-400 mb-3 uppercase tracking-wider">عنوان المستند</label>
                            <input type="text" wire:model="title"
                                class="w-full bg-slate-800/50 border border-slate-700 rounded-xl px-5 py-4 text-white placeholder-slate-500 focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all text-lg"
                                placeholder="أدخل اسماً مميزاً لمستندك...">
                            @error('title') <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- File Dropzone --}}
                        <div class="mb-8">
                            <label class="block text-sm font-bold text-cyan-400 mb-3 uppercase tracking-wider">ملف PDF</label>
                            <div class="relative border-2 border-dashed border-slate-700 rounded-xl p-12 text-center hover:border-cyan-500/50 hover:bg-slate-800/50 transition-all duration-300 group cursor-pointer">
                                <input type="file" wire:model="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20">
                                
                                <div class="relative z-10 pointer-events-none">
                                    <div class="w-20 h-20 mx-auto bg-slate-800 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                        <svg class="w-10 h-10 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                    </div>
                                    <p class="text-xl font-bold text-white mb-2">اسحب ملفك هنا</p>
                                    <p class="text-slate-400">أو اضغط للتصفح من جهازك</p>
                                </div>
                            </div>
                            @error('file') <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- Submit Button --}}
                        <div wire:loading.remove wire:target="file">
                            @if($file)
                                <button type="submit" wire:loading.attr="disabled"
                                    class="w-full py-5 bg-gradient-to-r from-indigo-600 to-cyan-600 rounded-xl text-white font-bold text-xl shadow-lg hover:shadow-cyan-500/25 hover:scale-[1.02] transition-all duration-300 relative overflow-hidden group">
                                    <div class="absolute inset-0 animate-shimmer"></div>
                                    <span class="relative z-10 flex items-center justify-center gap-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        بدء المعالجة الذكية
                                    </span>
                                </button>
                            @endif
                        </div>
                        
                        {{-- Loading State --}}
                        <div wire:loading wire:target="file" class="w-full py-6 text-center">
                            <div class="inline-flex items-center gap-3 text-cyan-400">
                                <svg class="animate-spin h-6 w-6" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="font-bold">جاري تحليل الملف...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- DOCUMENT LIBRARY --}}
        <div>
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-2xl font-bold text-white flex items-center gap-3">
                    <span class="w-2 h-8 bg-cyan-500 rounded-full"></span>
                    مكتبة المستندات
                </h3>
                <span class="px-4 py-2 bg-slate-800/50 border border-slate-700 text-cyan-400 rounded-full text-sm font-bold backdrop-blur-sm">
                    {{ count($documents) }} ملفات
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($documents as $document)
                    <div class="glass-card rounded-2xl p-6 cursor-pointer group" wire:click="selectDocument({{ $document->id }})">
                        <div class="flex items-start gap-4 mb-6">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-slate-700 to-slate-800 flex items-center justify-center shadow-inner group-hover:from-indigo-600 group-hover:to-cyan-600 transition-all duration-500">
                                <svg class="w-8 h-8 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0 pt-1">
                                <h4 class="text-lg font-bold text-white mb-1 truncate group-hover:text-cyan-400 transition-colors">
                                    {{ $document->title }}
                                </h4>
                                <p class="text-sm text-slate-400 truncate">
                                    {{ $document->original_filename }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-slate-700/50">
                            <span class="text-xs text-slate-500 font-mono">
                                {{ $document->created_at->format('Y-m-d') }}
                            </span>
                            
                            @if($document->status == 'completed')
                                <span class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-500/10 text-emerald-400 text-xs font-bold rounded-full border border-emerald-500/20">
                                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full shadow-[0_0_10px_currentColor]"></span>
                                    جاهز
                                </span>
                            @elseif($document->status == 'processing')
                                <span class="inline-flex items-center gap-2 px-3 py-1 bg-blue-500/10 text-blue-400 text-xs font-bold rounded-full border border-blue-500/20">
                                    <span class="w-1.5 h-1.5 bg-blue-400 rounded-full animate-pulse"></span>
                                    يعالج
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 px-3 py-1 bg-amber-500/10 text-amber-400 text-xs font-bold rounded-full border border-amber-500/20">
                                    <span class="w-1.5 h-1.5 bg-amber-400 rounded-full"></span>
                                    انتظار
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <div class="w-24 h-24 bg-slate-800/50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                        </div>
                        <p class="text-xl text-slate-400 font-medium">المكتبة فارغة حالياً</p>
                        <p class="text-slate-600 mt-2">ابدأ رحلتك برفع أول ملف</p>
                    </div>
                @endforelse
            </div>
        </div>

    @else
        {{-- STUDY ROOM --}}
        <div class="glass-panel rounded-3xl p-8 min-h-[80vh] flex flex-col" x-data="{ activeTab: 'summary' }">
            {{-- Header --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8 pb-8 border-b border-slate-700/50">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <span class="px-3 py-1 bg-indigo-500/20 text-indigo-300 text-xs font-bold rounded-lg border border-indigo-500/30">غرفة المذاكرة</span>
                        <span class="text-slate-500 text-sm">{{ $selectedDocument->created_at->format('d M, Y') }}</span>
                    </div>
                    <h2 class="text-3xl font-bold text-white glow-text">{{ $selectedDocument->title }}</h2>
                </div>
                
                <div class="flex items-center gap-3">
                    <button wire:click="$dispatch('open-export-modal')" class="px-4 py-2 bg-rose-600/10 text-rose-400 hover:bg-rose-600 hover:text-white rounded-xl font-bold transition-all border border-rose-600/20 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        تصدير
                    </button>
                    <button wire:click="selectDocument(null)" 
                        class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white rounded-xl transition-all border border-slate-700 hover:border-slate-600 flex items-center gap-2 font-bold group">
                        <svg class="w-5 h-5" group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                        العودة
                    </button>
                </div>
            </div>
            
            {{-- Tab Navigation --}}
            <div class="flex flex-wrap gap-3 mb-8 border-b border-slate-700/50 pb-4 overflow-x-auto">
                <button @click="activeTab = 'summary'" 
                    :class="{ 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20': activeTab === 'summary', 'bg-slate-800/50 text-slate-400 hover:bg-slate-800 hover:text-white': activeTab !== 'summary' }" 
                    class="px-6 py-3 rounded-xl font-bold transition-all flex items-center gap-2 whitespace-nowrap">
                    <span>📝</span> الملخص
                </button>
                <button @click="activeTab = 'mindmap'" 
                    :class="{ 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/20': activeTab === 'mindmap', 'bg-slate-800/50 text-slate-400 hover:bg-slate-800 hover:text-white': activeTab !== 'mindmap' }" 
                    class="px-6 py-3 rounded-xl font-bold transition-all flex items-center gap-2 whitespace-nowrap">
                    <span>🧠</span> المخطط الذهني
                </button>
                <button @click="activeTab = 'chapters'" 
                    :class="{ 'bg-amber-600 text-white shadow-lg shadow-amber-500/20': activeTab === 'chapters', 'bg-slate-800/50 text-slate-400 hover:bg-slate-800 hover:text-white': activeTab !== 'chapters' }" 
                    class="px-6 py-3 rounded-xl font-bold transition-all flex items-center gap-2 whitespace-nowrap">
                    <span>📑</span> الفصول
                </button>
                <button @click="activeTab = 'quiz'" 
                    :class="{ 'bg-purple-600 text-white shadow-lg shadow-purple-500/20': activeTab === 'quiz', 'bg-slate-800/50 text-slate-400 hover:bg-slate-800 hover:text-white': activeTab !== 'quiz' }" 
                    class="px-6 py-3 rounded-xl font-bold transition-all flex items-center gap-2 whitespace-nowrap">
                    <span>🎯</span> الاختبار
                </button>
            </div>

            {{-- Content Area --}}
            <div class="flex-1 relative">
                
                {{-- Summary Tab --}}
                <div x-show="activeTab === 'summary'" 
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4" 
                     x-transition:enter-end="opacity-100 translate-y-0">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-white flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-indigo-500/20 flex items-center justify-center text-indigo-400">📝</span>
                            الملخص الذكي
                        </h3>
                        <button wire:click="getSummary" wire:loading.attr="disabled"
                            class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-indigo-500/20 flex items-center gap-2">
                            <span wire:loading.remove wire:target="getSummary">✨ توليد / تحديث الملخص</span>
                            <span wire:loading wire:target="getSummary">⏳ جاري العمل...</span>
                        </button>
                    </div>

                    @if($summary)
                        <div class="glass-card rounded-2xl p-8 border-l-4 border-indigo-500 animate-float" style="animation-duration: 10s;">
                            <div class="prose prose-invert prose-lg max-w-none text-slate-300 leading-relaxed">
                                {!! nl2br(e($summary)) !!}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-20 bg-slate-800/30 rounded-3xl border border-dashed border-slate-700">
                            <div class="w-20 h-20 bg-indigo-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-4xl">📝</span>
                            </div>
                            <h4 class="text-xl font-bold text-white mb-2">لا يوجد ملخص بعد</h4>
                            <p class="text-slate-400 mb-6">اضغط على زر التوليد لإنشاء ملخص ذكي للمحتوى</p>
                        </div>
                    @endif
                </div>

                {{-- Mind Map Tab --}}
                <div x-show="activeTab === 'mindmap'" style="display: none;"
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4" 
                     x-transition:enter-end="opacity-100 translate-y-0">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-white flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-emerald-500/20 flex items-center justify-center text-emerald-400">🧠</span>
                            المخطط الذهني
                        </h3>
                        <button wire:click="getMindMap(true)" wire:loading.attr="disabled"
                            class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-2">
                            <span wire:loading.remove wire:target="getMindMap">🔄 تحديث المخطط</span>
                            <span wire:loading wire:target="getMindMap">⏳ جاري التحديث...</span>
                        </button>
                    </div>

                    @if($mindMapMarkdown)
                        <div class="glass-card rounded-2xl p-1 border-l-4 border-emerald-500 h-[700px]">
                            {{-- Markmap Container --}}
                            <div id="markmap-container" class="relative w-full h-full rounded-xl overflow-hidden bg-[#f5f5dc]"
                                 wire:ignore
                                 x-data="{
                                     mm: null,
                                     rootData: null,
                                     
                                     walk(tree, fn, d = 0) {
                                         fn(tree, d);
                                         if (tree.c) tree.c.forEach(c => this.walk(c, fn, d + 1));
                                     },
    
                                     expandAll() {
                                         if (!this.mm || !this.rootData) return;
                                         this.walk(this.rootData, (n) => { n.p = { ...n.p, f: false }; });
                                         this.mm.setData(this.rootData);
                                         this.mm.fit();
                                     },
    
                                     collapseAll() {
                                         if (!this.mm || !this.rootData) return;
                                         this.walk(this.rootData, (n, d) => { 
                                             if (d > 0) {
                                                 n.p = { ...n.p, f: true }; 
                                             } else {
                                                 n.p = { ...n.p, f: false };
                                             }
                                         });
                                         this.mm.setData(this.rootData);
                                         this.mm.fit();
                                     },
                                     
                                     initMarkmap(val) {
                                         if (this.mm) return;
                                         
                                         if (!window.markmap || !window.markmap.Transformer || !window.markmap.Transformer) {
                                             console.error('Markmap libraries not loaded yet.');
                                             return;
                                         }
    
                                         const { Transformer } = window.markmap;
                                         const { Markmap } = window.markmap;
                                         
                                         this.$refs.svg.innerHTML = '';
    
                                         try {
                                             const transformer = new Transformer();
                                             const content = val || @js($mindMapMarkdown);
                                             
                                             if (!content) return;
    
                                             const { root } = transformer.transform(content);
                                             this.rootData = root;
                                             
                                             const palette = ['#6366f1', '#a855f7', '#ec4899', '#f59e0b', '#10b981', '#06b6d4'];
                                             const colorFn = window.d3 ? window.d3.scaleOrdinal(palette) : null;
    
                                             this.mm = Markmap.create(this.$refs.svg, {
                                                 pan: true,
                                                 zoom: true,
                                                 fitRatio: 0.95,
                                                 duration: 500,
                                                 spacingVertical: 10,
                                                 paddingX: 20,
                                                 autoFit: true,
                                                 color: colorFn,
                                                 nodeFont: '16px Cairo, sans-serif',
                                                 nodeMinHeight: 16
                                             }, root);
                                             
                                             // Add CSS for dark text on beige background
                                             const style = document.createElement('style');
                                             style.textContent = `
                                                 #markmap-container svg text { 
                                                     fill: #2d2d2d !important; 
                                                     font-family: 'Cairo', sans-serif;
                                                     font-weight: 600;
                                                 }
                                                 #markmap-container svg .markmap-node text { 
                                                     fill: #2d2d2d !important; 
                                                 }
                                             `;
                                             document.head.appendChild(style);
                                             
                                         } catch (e) {
                                             console.error('Error initializing Markmap:', e);
                                         }
                                     },
                                     
                                     updateMarkmap(val) {
                                         if (!window.markmap) return;
                                         
                                         const content = val;
                                         
                                         if (!content) {
                                             if (this.mm) {
                                                 this.$refs.svg.innerHTML = '';
                                                 this.mm = null;
                                             }
                                             return;
                                         }
    
                                         if (!this.mm) {
                                             this.initMarkmap(content);
                                             return;
                                         }
                                         
                                         try {
                                             const { Transformer } = window.markmap;
                                             const transformer = new Transformer();
                                             const { root } = transformer.transform(content);
                                             this.rootData = root;
                                             this.mm.setData(root);
                                             this.mm.fit();
                                         } catch (e) {
                                             console.error('Error updating Markmap:', e);
                                         }
                                     },
                                     
                                     async loadScripts() {
                                         const loadScript = (src) => {
                                             return new Promise((resolve, reject) => {
                                                 if (document.querySelector(`script[src='${src}']`)) {
                                                     resolve();
                                                     return;
                                                 }
                                                 const script = document.createElement('script');
                                                 script.src = src;
                                                 script.onload = resolve;
                                                 script.onerror = reject;
                                                 document.head.appendChild(script);
                                             });
                                         };
    
                                         try {
                                             if (!window.d3) await loadScript('https://cdn.jsdelivr.net/npm/d3@7');
                                             if (!window.markmap) await loadScript('https://cdn.jsdelivr.net/npm/markmap-autoloader@0.16');
                                             
                                             setTimeout(() => {
                                                 this.initMarkmap();
                                             }, 500);
                                         } catch (e) {
                                             console.error('Failed to load scripts', e);
                                         }
                                     },
                                     
                                     zoomIn() { 
                                         if (this.mm) {
                                             this.mm.svg.transition().call(this.mm.zoom.scaleBy, 1.25);
                                         }
                                     },
                                     zoomOut() { 
                                         if (this.mm) {
                                             this.mm.svg.transition().call(this.mm.zoom.scaleBy, 0.8);
                                         }
                                     },
                                     reset() { this.mm && this.mm.fit() }
                                 }"
                                 x-init="loadScripts()"
                                 @mindmap-updated.window="updateMarkmap($event.detail.content)">
                            
                                {{-- Floating Toolbar --}}
                                <div class="absolute top-4 right-4 z-10 flex flex-col gap-2">
                                    <button @click="expandAll()" 
                                            class="p-2 rounded-full shadow-lg transition-all duration-200 bg-slate-800 text-emerald-400 hover:bg-slate-700 border border-slate-600"
                                            title="Expand All">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                        </svg>
                                    </button>
                                </div>
    
                                <svg x-ref="svg" class="w-full h-full"></svg>
    
                                {{-- Control Buttons --}}
                                <div class="absolute bottom-4 right-4 flex flex-col gap-2 bg-slate-800 p-1.5 rounded-lg shadow-md border border-slate-600 z-10">
                                    <button @click="zoomIn()"
                                            class="p-2 hover:bg-slate-700 rounded-md text-emerald-400 transition-colors" title="تكبير (+)">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                    </button>
                                    <button @click="zoomOut()"
                                            class="p-2 hover:bg-slate-700 rounded-md text-emerald-400 transition-colors" title="تصغير (-)">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </button>
                                    <button @click="reset()"
                                            class="p-2 hover:bg-slate-700 rounded-md text-emerald-400 transition-colors" title="إعادة تعيين">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-20 bg-slate-800/30 rounded-3xl border border-dashed border-slate-700">
                            <div class="w-20 h-20 bg-emerald-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-4xl">🧠</span>
                            </div>
                            <h4 class="text-xl font-bold text-white mb-2">لا يوجد مخطط ذهني</h4>
                            <p class="text-slate-400 mb-6">اضغط على زر التحديث لإنشاء مخطط تفاعلي</p>
                        </div>
                    @endif
                </div>

                {{-- Chapters Tab --}}
                <div x-show="activeTab === 'chapters'" style="display: none;"
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4" 
                     x-transition:enter-end="opacity-100 translate-y-0">
                     
                     <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-white flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-amber-500/20 flex items-center justify-center text-amber-400">📑</span>
                            الفصول المستخرجة
                        </h3>
                        @if(empty($chapters))
                            <button wire:click="extractChapters" wire:loading.attr="disabled"
                                class="px-6 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-amber-500/20 flex items-center gap-2">
                                <span wire:loading.remove wire:target="extractChapters">🔍 استخراج الفصول</span>
                                <span wire:loading wire:target="extractChapters">⏳ جاري الاستخراج...</span>
                            </button>
                        @endif
                    </div>

                    @if($chapters && count($chapters) > 0)
                        <div class="grid gap-6">
                            {{-- Text Selection & Chapter Selection Logic --}}
                            <div class="glass-card rounded-2xl p-6 mb-6">
                                <h4 class="text-lg font-bold text-white mb-4">تخصيص المحتوى</h4>
                                <div class="flex flex-col gap-4">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" 
                                            wire:model.live="useSelectedChapters" 
                                            class="mr-2 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-slate-600 rounded bg-slate-800">
                                        <span class="text-sm font-medium text-slate-300">
                                            استخدام الفصول المختارة (بدلاً من النص الكامل)
                                        </span>
                                    </label>
                                    
                                    @if($useSelectedChapters)
                                        <div class="max-h-60 overflow-y-auto border border-slate-700 rounded-xl p-3 bg-slate-900/50 space-y-2">
                                            @foreach($chapters as $index => $chapter)
                                                <label class="flex items-start p-3 hover:bg-slate-800/50 rounded-lg cursor-pointer border {{ in_array($index, $selectedChapters) ? 'border-indigo-500 bg-indigo-500/10' : 'border-slate-700' }} transition">
                                                    <input type="checkbox" 
                                                        wire:model="selectedChapters" 
                                                        value="{{ $index }}"
                                                        class="mt-1 mr-3 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-slate-600 rounded bg-slate-800">
                                                    <div class="flex-1">
                                                        <p class="font-medium text-white">{{ $chapter['title'] ?? 'فصل ' . ($index + 1) }}</p>
                                                        <p class="text-xs text-slate-400 mt-1">
                                                            {{ mb_substr($chapter['content'] ?? '', 0, 100) }}...
                                                        </p>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                    @endif

                                    <label class="flex items-center cursor-pointer mt-4">
                                        <input type="checkbox" 
                                            wire:model.live="useSelectedText" 
                                            class="mr-2 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-slate-600 rounded bg-slate-800">
                                        <span class="text-sm font-medium text-slate-300">
                                            استخدام جزء محدد من النص (بدلاً من النص الكامل)
                                        </span>
                                    </label>
                                    
                                    @if($useSelectedText)
                                        <div>
                                            <textarea 
                                                wire:model.blur="selectedText" 
                                                rows="4"
                                                placeholder="الصق هنا الجزء من النص الذي تريد العمل عليه..."
                                                class="w-full px-4 py-3 border border-slate-700 rounded-xl bg-slate-800 text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @foreach($chapters as $index => $chapter)
                                <div class="bg-slate-800/50 rounded-xl p-6 border border-slate-700 hover:border-amber-500/30 transition-colors">
                                    <h4 class="text-xl font-bold text-amber-400 mb-3 flex items-center gap-3">
                                        <span class="w-6 h-6 rounded-full bg-amber-500/10 flex items-center justify-center text-sm">{{ $index + 1 }}</span>
                                        {{ $chapter['title'] ?? 'فصل بدون عنوان' }}
                                    </h4>
                                    <p class="text-slate-300 leading-relaxed">
                                        {{ $chapter['content'] ?? 'لا يوجد محتوى' }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                         <div class="text-center py-20 bg-slate-800/30 rounded-3xl border border-dashed border-slate-700">
                            <div class="w-20 h-20 bg-amber-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-4xl">📑</span>
                            </div>
                            <h4 class="text-xl font-bold text-white mb-2">لم يتم استخراج الفصول</h4>
                            <p class="text-slate-400 mb-6">اضغط على زر الاستخراج لتقسيم المستند</p>
                        </div>
                    @endif
                </div>

                {{-- Quiz Tab --}}
                <div x-show="activeTab === 'quiz'" style="display: none;"
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4" 
                     x-transition:enter-end="opacity-100 translate-y-0">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-white flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-purple-500/20 flex items-center justify-center text-purple-400">🎯</span>
                            الاختبار التفاعلي
                        </h3>
                    </div>

                    @if(!$quizInProgress)
                        <div class="glass-card rounded-2xl p-8 border-l-4 border-purple-500">
                            <h4 class="text-xl font-bold text-white mb-6">إعدادات الاختبار الجديد</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-2">عدد الأسئلة (اختيار من متعدد):</label>
                                    <input type="number" wire:model.blur="numberOfQuestions" min="3" max="20"
                                        class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:ring-2 focus:ring-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-300 mb-2">عدد الأسئلة المقالية:</label>
                                    <input type="number" wire:model.blur="numberOfEssayQuestions" min="0" max="10"
                                        class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:ring-2 focus:ring-purple-500">
                                </div>
                            </div>

                            <button wire:click="startQuiz" wire:loading.attr="disabled"
                                class="w-full py-4 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold rounded-xl hover:shadow-lg hover:shadow-purple-500/25 transition-all flex justify-center items-center gap-2">
                                <span wire:loading.remove wire:target="startQuiz">🚀 بدء الاختبار الآن</span>
                                <span wire:loading wire:target="startQuiz">⏳ جاري إعداد الأسئلة...</span>
                            </button>

                            @if($quizLoadingMessage)
                                <p class="mt-4 text-center text-sm {{ str_contains($quizLoadingMessage, 'عذراً') || str_contains($quizLoadingMessage, 'خطأ') ? 'text-red-400' : 'text-indigo-300' }} animate-pulse">
                                    {{ $quizLoadingMessage }}
                                </p>
                            @endif
                        </div>

                        {{-- Quiz History --}}
                        @if(!empty($previousAttempts))
                            <div class="mt-8 glass-card rounded-2xl p-6">
                                <h4 class="text-lg font-bold text-white mb-4">سجل الاختبارات السابقة</h4>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-slate-700">
                                        <thead class="bg-slate-800/50">
                                            <tr>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-400 uppercase tracking-wider">التاريخ</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-400 uppercase tracking-wider">الدرجة</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-400 uppercase tracking-wider">النسبة</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-700">
                                            @foreach($previousAttempts as $attempt)
                                                <tr class="hover:bg-slate-800/30 transition">
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400">
                                                        {{ \Carbon\Carbon::parse($attempt['created_at'])->diffForHumans() }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white font-medium">
                                                        {{ $attempt['score'] }} / {{ $attempt['total_questions'] }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $attempt['percentage'] >= 50 ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' }}">
                                                            {{ $attempt['percentage'] }}%
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-20">
                            <p class="text-xl text-white mb-4">الاختبار قيد التشغيل في وضع ملء الشاشة...</p>
                            <button wire:click="resetQuiz" class="px-6 py-2 bg-red-600 text-white rounded-lg">إلغاء الاختبار</button>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    @endif
    
    {{-- Quiz Section - Full Screen Mode --}}
    @if($quizInProgress && $currentQuestionIndex !== null)
        <div class="fixed inset-0 bg-slate-950 z-40 overflow-y-auto" dir="rtl">
            <div class="min-h-screen p-6">
                {{-- Quiz Header --}}
                <div class="max-w-4xl mx-auto mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-white">الاختبار التفاعلي</h2>
                        <p class="text-slate-400">السؤال {{ $currentQuestionIndex + 1 }} من {{ count($quizQuestions) }}</p>
                    </div>
                    <button wire:click="resetQuiz" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl transition">
                        إنهاء الاختبار
                    </button>
                </div>

                {{-- Question Card --}}
                <div class="max-w-4xl mx-auto glass-ultra rounded-2xl p-8 border border-white/5">
                    @if(isset($quizQuestions[$currentQuestionIndex]))
                        @php $question = $quizQuestions[$currentQuestionIndex]; @endphp
                        
                        <h3 class="text-xl font-bold text-white mb-6">{{ $question['question'] }}</h3>
                        
                        <div class="space-y-3 mb-6">
                            @foreach($question['options'] as $index => $option)
                                @php
                                    $isSelected = $selectedAnswer === $index;
                                    $correctIndex = $question['correct'] ?? $question['correct_answer'] ?? 0;
                                    $isCorrect = $index === $correctIndex;
                                    $showFeedback = isset($questionResults[$currentQuestionIndex]);
                                    
                                    $buttonClass = 'w-full text-right p-4 rounded-xl border-2 transition-all ';
                                    if ($showFeedback) {
                                        if ($isCorrect) {
                                            $buttonClass .= 'bg-emerald-500/20 border-emerald-500 text-emerald-300';
                                        } elseif ($isSelected && !$isCorrect) {
                                            $buttonClass .= 'bg-red-500/20 border-red-500 text-red-300';
                                        } else {
                                            $buttonClass .= 'bg-slate-800/50 border-slate-700 text-slate-400';
                                        }
                                    } else {
                                        if ($isSelected) {
                                            $buttonClass .= 'bg-indigo-500/20 border-indigo-500 text-white';
                                        } else {
                                            $buttonClass .= 'bg-slate-800/50 border-slate-700 text-slate-300 hover:border-indigo-500/50';
                                        }
                                    }
                                @endphp
                                
                                <button 
                                    wire:click="$set('selectedAnswer', {{ $index }})"
                                    @if($showFeedback) disabled @endif
                                    class="{{ $buttonClass }}">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-full flex items-center justify-center {{ $showFeedback && $isCorrect ? 'bg-emerald-500' : ($showFeedback && $isSelected ? 'bg-red-500' : 'bg-slate-700') }} text-white font-bold">
                                            {{ chr(65 + $index) }}
                                        </span>
                                        <span class="flex-1">{{ $option }}</span>
                                        @if($showFeedback && $isCorrect)
                                            <span class="text-emerald-400">✓</span>
                                        @elseif($showFeedback && $isSelected && !$isCorrect)
                                            <span class="text-red-400">✗</span>
                                        @endif
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        {{-- Feedback Message --}}
                        @if(isset($questionResults[$currentQuestionIndex]))
                            @php
                                $correctIndex = $question['correct'] ?? $question['correct_answer'] ?? 0;
                            @endphp
                            <div class="p-4 rounded-xl mb-6 {{ $questionResults[$currentQuestionIndex] ? 'bg-emerald-500/10 border border-emerald-500/30' : 'bg-red-500/10 border border-red-500/30' }}">
                                <p class="font-bold {{ $questionResults[$currentQuestionIndex] ? 'text-emerald-400' : 'text-red-400' }}">
                                    {{ $questionResults[$currentQuestionIndex] ? '✓ إجابة صحيحة!' : '✗ إجابة خاطئة' }}
                                </p>
                                @if(!$questionResults[$currentQuestionIndex])
                                    <p class="text-slate-300 mt-2">الإجابة الصحيحة: {{ $question['options'][$correctIndex] }}</p>
                                @endif
                            </div>
                        @endif

                        {{-- Navigation Buttons --}}
                        <div class="flex gap-3">
                            @if(!isset($questionResults[$currentQuestionIndex]))
                                <button 
                                    wire:click="checkAnswer"
                                    @if($selectedAnswer === null) disabled @endif
                                    class="flex-1 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:from-indigo-700 hover:to-purple-700 disabled:opacity-50 disabled:cursor-not-allowed font-bold transition">
                                    تحقق من الإجابة
                                </button>
                            @else
                                @if($currentQuestionIndex < count($quizQuestions) - 1)
                                    <button 
                                        wire:click="nextQuestion"
                                        class="flex-1 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:from-indigo-700 hover:to-purple-700 font-bold transition">
                                        السؤال التالي →
                                    </button>
                                @else
                                    <button 
                                        wire:click="finishQuiz"
                                        class="flex-1 px-6 py-3 bg-gradient-to-r from-emerald-600 to-cyan-600 text-white rounded-xl hover:from-emerald-700 hover:to-cyan-700 font-bold transition">
                                        إنهاء الاختبار وعرض النتيجة
                                    </button>
                                @endif
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Quiz Results --}}
    @if($quizResults)
        <div class="fixed inset-0 bg-slate-950 z-40 overflow-y-auto" dir="rtl">
            <div class="min-h-screen p-6">
                <div class="max-w-4xl mx-auto">
                    {{-- Results Card --}}
                    <div class="glass-ultra rounded-2xl p-8 border border-white/5 text-center">
                        <div class="mb-6">
                            <div class="w-32 h-32 mx-auto rounded-full bg-gradient-to-br {{ $quizResults['percentage'] >= 50 ? 'from-emerald-500 to-cyan-500' : 'from-red-500 to-orange-500' }} flex items-center justify-center mb-4">
                                <span class="text-4xl font-bold text-white">{{ $quizResults['percentage'] }}%</span>
                            </div>
                            <h2 class="text-3xl font-bold text-white mb-2">
                                {{ $quizResults['percentage'] >= 80 ? 'ممتاز! 🎉' : ($quizResults['percentage'] >= 50 ? 'جيد! 👍' : 'حاول مرة أخرى 💪') }}
                            </h2>
                            <p class="text-slate-400">حصلت على {{ $quizResults['score'] }} من {{ $quizResults['total'] }} درجة</p>
                        </div>

                        {{-- Essay Questions --}}
                        @if(!empty($essayQuestions))
                            <div class="mt-8 text-right">
                                <h3 class="text-xl font-bold text-white mb-4">📝 الأسئلة المقالية</h3>
                                <div class="space-y-6">
                                    @foreach($essayQuestions as $index => $essay)
                                        <div class="glass-card rounded-xl p-6">
                                            <p class="font-bold text-white mb-3">{{ $index + 1 }}. {{ $essay['question'] }}</p>
                                            <div class="bg-slate-800/50 rounded-lg p-4 border border-slate-700">
                                                <p class="text-sm text-slate-400 mb-2">الإجابة النموذجية:</p>
                                                <p class="text-slate-200">{{ $essay['model_answer'] }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <button wire:click="resetQuiz" class="mt-6 px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:from-indigo-700 hover:to-purple-700 font-bold transition">
                            العودة للمذاكرة
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Export Modal --}}
    <div x-data="{ open: false, options: { summary: true, mindmap: true, chapters: true, questions: true } }"
         @open-export-modal.window="open = true"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" @click="open = false"></div>
            
            <div class="relative glass-ultra rounded-2xl p-8 max-w-md w-full border border-white/10" dir="rtl">
                <h3 class="text-2xl font-bold text-white mb-6">تصدير إلى PDF</h3>
                
                <div class="space-y-4 mb-6">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" x-model="options.summary" class="w-5 h-5 rounded bg-slate-800 border-slate-600 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-slate-300">التلخيص الشامل</span>
                    </label>
                    
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" x-model="options.mindmap" class="w-5 h-5 rounded bg-slate-800 border-slate-600 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-slate-300">المخطط الذهني</span>
                    </label>
                    

                    
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" x-model="options.questions" class="w-5 h-5 rounded bg-slate-800 border-slate-600 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-slate-300">الأسئلة والأجوبة</span>
                    </label>
                </div>
                
                <div class="flex gap-3">
                    <button @click="open = false" class="flex-1 px-6 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-xl transition">
                        إلغاء
                    </button>
                    <button @click="$wire.exportToPdf(options); open = false" class="flex-1 px-6 py-3 bg-gradient-to-r from-rose-600 to-pink-600 text-white rounded-xl hover:from-rose-700 hover:to-pink-700 transition">
                        تصدير PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Floating Chat Button --}}
    @if($selectedDocument)
        <div class="fixed bottom-6 left-6 z-50">
            <button wire:click="toggleChat" 
                class="p-4 bg-gradient-to-br from-indigo-600 to-purple-600 text-white rounded-full shadow-2xl hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </button>
        </div>
        
        {{-- Chat Window --}}
        @if($isChatOpen)
            <div class="fixed bottom-24 left-6 w-96 h-[500px] glass-ultra rounded-2xl shadow-2xl z-50 flex flex-col overflow-hidden border border-slate-700">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-4 text-white flex justify-between items-center">
                    <h3 class="font-bold text-lg">🤖الروبوت الفتيق</h3>
                    <button wire:click="toggleChat" class="hover:text-slate-200">✖</button>
                </div>
                
                <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-slate-900/50">
                    @forelse($chatMessages as $msg)
                        <div class="flex {{ $msg['role'] == 'user' ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[85%] p-3 rounded-lg {{ $msg['role'] == 'user' ? 'bg-indigo-600 text-white' : 'bg-slate-800 text-slate-200' }}">
                                <p class="text-sm">{{ $msg['content'] }}</p>
                                <span class="text-xs opacity-70 block mt-1">{{ $msg['timestamp'] }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-slate-400 mt-10">
                            <p>👋 أهلاً بك!</p>
                            <p class="text-sm">اسألني أي سؤال عن الملف</p>
                        </div>
                    @endforelse
                    
                    <div wire:loading wire:target="sendMessage" class="flex justify-start">
                        <div class="bg-slate-800 p-3 rounded-lg animate-pulse">
                            <div class="flex space-x-1">
                                <div class="w-2 h-2 bg-slate-600 rounded-full"></div>
                                <div class="w-2 h-2 bg-slate-600 rounded-full"></div>
                                <div class="w-2 h-2 bg-slate-600 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="p-3 bg-slate-900/80 border-t border-slate-700">
                    <form wire:submit.prevent="sendMessage" class="flex gap-2">
                        <textarea wire:model="userChatInput" 
                            placeholder="اكتب سؤالك..." 
                            rows="1"
                            class="flex-1 bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white placeholder-slate-500 focus:ring-2 focus:ring-indigo-500 resize-none"></textarea>
                        <button type="submit" class="bg-indigo-600 text-white p-2 rounded-full hover:bg-indigo-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    @endif
    
    </main>
</div>