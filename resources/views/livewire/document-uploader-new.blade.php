<div class="min-h-screen bg-gray-50" dir="rtl">
    {{-- Cairo Font from Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        /* Smooth transitions for all interactive elements */
        button, a, .card {
            transition: all 0.3s ease;
        }
        
        /* Hover effect for cards */
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Button press effect */
        button:active {
            transform: scale(0.98);
        }
        
        /* Pulse animation for processing status */
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .pulse-dot {
            animation: pulse-dot 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        /* Skeleton loading */
        @keyframes skeleton-loading {
            0% { background-position: -200px 0; }
            100% { background-position: calc(200px + 100%) 0; }
        }
        
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 0px, #f8f8f8 40px, #f0f0f0 80px);
            background-size: 200px 100%;
            animation: skeleton-loading 1.5s infinite;
        }
    </style>

    {{-- Header --}}
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-xl">ز</span>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900">زَبّاد</h1>
                </div>
                
                <div class="flex items-center gap-4">
                    @if(auth()->user()->is_premium)
                        <span class="px-3 py-1 bg-gradient-to-r from-purple-600 to-indigo-600 text-white text-sm font-semibold rounded-full">
                            ⭐ Pro
                        </span>
                    @endif
                    <span class="text-gray-700 font-medium">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        @if (!$selectedDocument)
            {{-- Hero & Upload Section --}}
            <div class="bg-white rounded-xl shadow-sm p-8 mb-8">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">
                        مرحباً، {{ auth()->user()->name }} 👋
                    </h2>
                    <p class="text-lg text-gray-600">جاهز لمذاكرة ملف جديد؟</p>
                </div>

                {{-- Upload Form --}}
                <form wire:submit="save" wire:key="{{ $formKey }}" class="max-w-2xl mx-auto">
                    {{-- Title Input --}}
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            عنوان المستند:
                        </label>
                        <input type="text" id="title" wire:model="title"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                            placeholder="مثال: محاضرة الفصل الأول">
                        @error('title') 
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- File Upload Area --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            ملف PDF:
                        </label>
                        
                        <div class="relative border-2 border-dashed border-indigo-300 rounded-xl p-12 text-center bg-indigo-50/30 hover:bg-indigo-50/50 transition cursor-pointer">
                            <input type="file" id="file" wire:model="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            
                            <div class="pointer-events-none">
                                {{-- Cloud Icon --}}
                                <svg class="mx-auto h-16 w-16 text-indigo-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                
                                <p class="text-lg font-medium text-gray-700 mb-1">
                                    اسحب ملف PDF هنا أو اضغط للاختيار
                                </p>
                                <p class="text-sm text-gray-500">
                                    PDF فقط • حجم أقصى 10MB
                                </p>
                            </div>
                        </div>
                        
                        @error('file') 
                            <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Submit Button --}}
                    <div wire:loading.remove wire:target="file">
                        @if($file)
                            <button type="submit" wire:loading.attr="disabled"
                                class="w-full px-6 py-4 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-bold rounded-lg shadow-md hover:from-indigo-700 hover:to-indigo-800 transform hover:scale-[1.02] transition">
                                <span wire:loading.remove wire:target="save">
                                    🚀 رفع ومعالجة الملف
                                </span>
                                <span wire:loading wire:target="save" class="flex items-center justify-center gap-2">
                                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    جاري الرفع...
                                </span>
                            </button>
                        @endif
                    </div>
                    
                    {{-- Loading State --}}
                    <div wire:loading wire:target="file" class="text-center py-4">
                        <div class="inline-flex items-center gap-2 text-indigo-600">
                            <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="font-medium">جاري تحميل الملف...</span>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Document Library --}}
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <span>📚</span>
                    <span>مكتبتك</span>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    @forelse ($documents as $document)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover cursor-pointer"
                             wire:click="selectDocument({{ $document->id }})">
                            
                            {{-- PDF Icon --}}
                            <div class="flex items-start gap-4 mb-4">
                                <div class="flex-shrink-0">
                                    <svg class="w-12 h-12 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/>
                                        <path d="M14 2v6h6M9 13h6M9 17h6M9 9h1"/>
                                    </svg>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-lg font-bold text-gray-900 mb-1 truncate">
                                        {{ $document->title }}
                                    </h4>
                                    <p class="text-sm text-gray-500 truncate">
                                        {{ $document->original_filename }}
                                    </p>
                                </div>
                            </div>

                            {{-- Status Badge --}}
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500">
                                    {{ $document->created_at->diffForHumans() }}
                                </span>
                                
                                @if($document->status == 'completed')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 text-emerald-700 text-sm font-semibold rounded-full">
                                        <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                                        جاهز
                                    </span>
                                @elseif($document->status == 'processing')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-100 text-blue-700 text-sm font-semibold rounded-full">
                                        <span class="w-2 h-2 bg-blue-500 rounded-full pulse-dot"></span>
                                        جاري المعالجة
                                    </span>
                                @elseif($document->status == 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-yellow-100 text-yellow-700 text-sm font-semibold rounded-full">
                                        <span class="w-2 h-2 bg-yellow-500 rounded-full"></span>
                                        قيد الانتظار
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-100 text-red-700 text-sm font-semibold rounded-full">
                                        <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                                        فشل
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                    <div class="text-center py-16 bg-white rounded-xl shadow-sm">
                        <div class="text-6xl mb-4">📄</div>
                        <p class="text-gray-500 text-lg">لم تقم برفع أي مستندات بعد</p>
                        <p class="text-gray-400 text-sm mt-2">ابدأ برفع أول ملف PDF للمذاكرة</p>
                    </div>
                @endforelse
            </div>
        @endif
    </main>
</div>
