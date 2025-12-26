<div>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    {{-- (1) الفورم اللي عملناه في الأول --}}
    <form wire:submit="save" wire:key="{{ $formKey }}">

        <!-- حقل العنوان -->
        <div>
            <label for="title" class="block font-medium text-sm text-gray-700">Document Title:</label>
            <input type="text" id="title" wire:model="title"
                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-4">
            <label for="file" class="block font-medium text-sm text-gray-700">Document (PDF only):</label>
            <input type="file" id="file" wire:model="file" class="block mt-1 w-full">
            @error('file') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-4">
            <!-- الزرار اللي بيقفل وهو بيرفع -->
            <button type="submit" wire:loading.attr="disabled" wire:target="file"
                class="px-4 py-2 bg-indigo-600 text-white rounded-md shadow-sm hover:bg-indigo-700 disabled:opacity-50">

                <!-- النص اللي هيظهر وقت التحميل (لما $file بيترفع) -->
                <span wire:loading wire:target="file">
                    Uploading file... (جاري رفع الملف...)
                </span>

                <!-- النص اللي هيظهر في الحالة العادية (التحميل خلص) -->
                <span wire:loading.remove wire:target="file">
                    Upload and Process
                </span>
            </button>
        </div>
    </form>

    {{-- (2) فاصل بسيط --}}
    <hr class="my-6">

    {{-- (3) الجزء الجديد: عرض المستندات --}}
    <h3 class="text-lg font-semibold text-gray-900">My Documents:</h3>

    <div class="mt-4 space-y-4">
        @forelse ($documents as $document)
            <div class="p-4 bg-gray-50 rounded-md shadow-sm border border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <!-- (4) ده اللينك اللي بينادي دالة selectDocument -->
                        <a wire:click.prevent="selectDocument({{ $document->id }})" href="#"
                            class="text-lg font-semibold text-indigo-600 hover:underline" style="cursor: pointer;">
                            {{ $document->title }}
                        </a>
                        <span class="text-sm text-gray-500 ml-2">({{ $document->original_filename }})</span>
                    </div>
                    <span class="text-sm font-medium
                                    @if($document->status == 'completed') text-green-600 bg-green-100 px-2 py-1 rounded-full @endif
                                    @if($document->status == 'pending') text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full @endif
                                    @if($document->status == 'processing') text-blue-600 bg-blue-100 px-2 py-1 rounded-full @endif
                                    @if($document->status == 'failed') text-red-600 bg-red-100 px-2 py-1 rounded-full @endif
                                ">
                        Status: {{ $document->status }}
                    </span>
                </div>
                <small class="text-gray-500">Uploaded: {{ $document->created_at->diffForHumans() }}</small>
            </div>
        @empty
            <p class="text-gray-500">You haven't uploaded any documents yet.</p>
        @endforelse
    </div>


    {{-- =============================================== --}}
    {{-- (5) السكشن الديناميكي (غرفة المذاكرة) --}}
    {{-- =============================================== --}}

    @if ($selectedDocument)
        <div class="mt-8 p-6 border-t border-gray-200 bg-white rounded-lg shadow-lg">

            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-semibold text-gray-900">
                    غرفة المذاكرة: {{ $selectedDocument->title }}
                </h3>
                
                <!-- Export PDF Button -->
                <button @click="$dispatch('open-export-modal')" 
                        class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>تحميل PDF</span>
                </button>
            </div>

            <!-- Export PDF Modal -->
            <div x-data="{ 
                    open: false, 
                    options: { summary: true, mindmap: true, questions: true },
                    isExporting: false,
                    
                    async exportPdf() {
                        this.isExporting = true;
                        let mindMapImage = null;
                        
                        if (this.options.mindmap) {
                            try {
                                const container = document.getElementById('markmap-container');
                                const svg = container ? container.querySelector('svg') : null;
                                
                                if (svg) {
                                    console.log('Found SVG, converting to image...');
                                    
                                    // Get SVG dimensions
                                    const bbox = svg.getBoundingClientRect();
                                    const svgData = new XMLSerializer().serializeToString(svg);
                                    
                                    // Create a canvas
                                    const canvas = document.createElement('canvas');
                                    const ctx = canvas.getContext('2d');
                                    const scale = 2; // For higher quality
                                    
                                    canvas.width = bbox.width * scale;
                                    canvas.height = bbox.height * scale;
                                    
                                    // Create image from SVG
                                    const img = new Image();
                                    const svgBlob = new Blob([svgData], { type: 'image/svg+xml;charset=utf-8' });
                                    const url = URL.createObjectURL(svgBlob);
                                    
                                    // Wait for image to load
                                    await new Promise((resolve, reject) => {
                                        img.onload = () => {
                                            // Fill white background
                                            ctx.fillStyle = '#ffffff';
                                            ctx.fillRect(0, 0, canvas.width, canvas.height);
                                            
                                            // Draw SVG
                                            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                                            URL.revokeObjectURL(url);
                                            resolve();
                                        };
                                        img.onerror = (err) => {
                                            console.error('Image load error:', err);
                                            URL.revokeObjectURL(url);
                                            reject(err);
                                        };
                                        img.src = url;
                                    });
                                    
                                    mindMapImage = canvas.toDataURL('image/png', 1.0);
                                    console.log('Successfully captured SVG. Image length:', mindMapImage.length);
                                } else {
                                    console.error('SVG element not found in container');
                                }
                            } catch (e) {
                                console.error('Failed to capture mind map:', e);
                            }
                        }
                        
                        console.log('Sending to backend...');
                        // Call Livewire method
                        @this.exportToPdf(this.options, mindMapImage).then(() => {
                            console.log('Backend returned.');
                            this.isExporting = false;
                            this.open = false;
                        }).catch(err => {
                            console.error('Export failed:', err);
                            this.isExporting = false;
                        });
                    }
                }"
                @open-export-modal.window="open = true"
                x-show="open" 
                style="display: none;"
                class="fixed inset-0 z-50 overflow-y-auto" 
                aria-labelledby="modal-title" 
                role="dialog" 
                aria-modal="true">
                
                <!-- Backdrop -->
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0" 
                     x-transition:enter-end="opacity-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100" 
                     x-transition:leave-end="opacity-0" 
                     class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" 
                     @click="open = false"></div>

                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <div x-show="open" 
                         x-transition:enter="ease-out duration-300" 
                         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                         x-transition:leave="ease-in duration-200" 
                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                         class="inline-block align-bottom bg-white rounded-lg text-right overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                        
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:mt-0 sm:mr-4 sm:text-right w-full">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        تصدير ملف PDF
                                    </h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500 mb-4">
                                            اختر المحتويات التي تريد إضافتها في الملف:
                                        </p>
                                        
                                        <div class="space-y-3">
                                            <label class="flex items-center cursor-pointer p-3 border rounded-lg hover:bg-gray-50 transition-colors">
                                                <input type="checkbox" x-model="options.summary" class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                                <span class="mr-3 font-medium text-gray-700">📝 الملخص التفصيلي</span>
                                            </label>
                                            
                                            <label class="flex items-center cursor-pointer p-3 border rounded-lg hover:bg-gray-50 transition-colors">
                                                <input type="checkbox" x-model="options.mindmap" class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                                <span class="mr-3 font-medium text-gray-700">🧠 المخطط الذهني</span>
                                            </label>
                                            
                                            <label class="flex items-center cursor-pointer p-3 border rounded-lg hover:bg-gray-50 transition-colors">
                                                <input type="checkbox" x-model="options.questions" class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                                <span class="mr-3 font-medium text-gray-700">❓ الأسئلة والإجابات</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button @click="exportPdf()" 
                                    :disabled="isExporting"
                                    type="button" 
                                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="!isExporting">تأكيد وتحميل</span>
                                <span x-show="isExporting" class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    جاري المعالجة...
                                </span>
                            </button>
                            <button @click="open = false" 
                                    :disabled="isExporting"
                                    type="button" 
                                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                إلغاء
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Load html2canvas -->
            <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
            <!-- Load dom-to-image for better SVG support -->
            <script src="https://cdn.jsdelivr.net/npm/dom-to-image@2.6.0/dist/dom-to-image.min.js"></script>

            {{-- (6) --- (التبديل بين المذاكرة والاختبار) --- --}}

            @if ($quizInProgress)

                {{-- (7) --- (شاشة الاختبار) --- --}}
                <div wire:key="quiz-section">

                    {{-- (7أ) - شاشة تحميل الأسئلة --}}
                    <div wire:loading wire:target="startQuiz" class="w-full text-center p-4">
                        <span class="text-lg text-gray-600">{{ $quizLoadingMessage }}</span>
                        <!-- (أيقونة تحميل) -->
                        <svg class="animate-spin h-8 w-8 text-blue-500 mx-auto mt-2"
                            xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </div>

                    {{-- (7ب) - شاشة عرض الأسئلة --}}
                    @if($quizQuestions && $currentQuestionIndex !== null && !$quizResults)
                        <div wire:key="question-{{ $currentQuestionIndex }}">
                            <h4 class="text-xl font-semibold mb-4">
                                (السؤال {{ $currentQuestionIndex + 1 }} / {{ count($quizQuestions) }})
                            </h4>
                            <p class="text-lg text-gray-800 mb-4">{{ $quizQuestions[$currentQuestionIndex]['question'] }}</p>

                            <!-- (الاختيارات) -->
                            <div class="space-y-3">
                                @php
                                    $hasAnswered = isset($questionResults[$currentQuestionIndex]);
                                    $isCorrect = $hasAnswered && $questionResults[$currentQuestionIndex];
                                    $correctAnswer = $quizQuestions[$currentQuestionIndex]['correct_answer'];
                                @endphp
                                
                                @foreach ($quizQuestions[$currentQuestionIndex]['options'] as $index => $option)
                                    @php
                                        $isSelected = $selectedAnswer == $index;
                                        $isCorrectOption = $index == $correctAnswer;
                                        
                                        // تحديد الألوان
                                        if ($hasAnswered) {
                                            // بعد الإجابة
                                            if ($isSelected && $isCorrect) {
                                                // الإجابة المختارة صحيحة
                                                $bgColor = 'bg-green-100';
                                                $borderColor = 'border-green-500';
                                                $textColor = 'text-green-800';
                                            } elseif ($isSelected && !$isCorrect) {
                                                // الإجابة المختارة خاطئة
                                                $bgColor = 'bg-red-100';
                                                $borderColor = 'border-red-500';
                                                $textColor = 'text-red-800';
                                            } elseif ($isCorrectOption) {
                                                // الإجابة الصحيحة (لو المستخدم اختار غلط)
                                                $bgColor = 'bg-green-100';
                                                $borderColor = 'border-green-500';
                                                $textColor = 'text-green-800';
                                            } else {
                                                // باقي الاختيارات
                                                $bgColor = 'bg-gray-50';
                                                $borderColor = 'border-gray-300';
                                                $textColor = 'text-gray-700';
                                            }
                                        } else {
                                            // قبل الإجابة
                                            if ($isSelected) {
                                                $bgColor = 'bg-indigo-100';
                                                $borderColor = 'border-indigo-300';
                                                $textColor = 'text-gray-800';
                                            } else {
                                                $bgColor = 'bg-white';
                                                $borderColor = 'border-gray-300';
                                                $textColor = 'text-gray-700';
                                            }
                                        }
                                    @endphp
                                    
                                    <label class="block w-full p-4 border-2 rounded-md cursor-pointer transition-all duration-200 {{ $bgColor }} {{ $borderColor }} {{ $textColor }} {{ $hasAnswered ? '' : 'hover:bg-gray-100' }}">
                                        <div class="flex items-center">
                                            <input type="radio" 
                                                   name="quiz_answer_{{ $currentQuestionIndex }}"
                                                   wire:model.live="selectedAnswer" 
                                                   value="{{ $index }}" 
                                                   class="mr-3"
                                                   @if($hasAnswered) disabled @endif>
                                            <span class="flex-1">{{ $option }}</span>
                                            
                                            @if($hasAnswered)
                                                @if($isSelected && $isCorrect)
                                                    <span class="ml-2 text-green-600 font-bold">✓ صحيح</span>
                                                @elseif($isSelected && !$isCorrect)
                                                    <span class="ml-2 text-red-600 font-bold">✗ خطأ</span>
                                                @elseif($isCorrectOption)
                                                    <span class="ml-2 text-green-600 font-bold">✓ الإجابة الصحيحة</span>
                                                @endif
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            
                            @if($hasAnswered)
                                <div class="mt-4 p-3 rounded-md {{ $isCorrect ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
                                    <p class="text-sm font-medium {{ $isCorrect ? 'text-green-800' : 'text-red-800' }}">
                                        @if($isCorrect)
                                            🎉 ممتاز! إجابتك صحيحة
                                        @else
                                            ❌ إجابتك خاطئة. الإجابة الصحيحة هي: "{{ $quizQuestions[$currentQuestionIndex]['options'][$correctAnswer] }}"
                                        @endif
                                    </p>
                                </div>
                            @endif

                            <!-- (زرار التالي) -->
                            <button wire:click="nextQuestion" wire:loading.attr="disabled" wire:target="nextQuestion"
                                @disabled($selectedAnswer === null)
                                class="mt-6 px-6 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                                <span wire:loading.remove wire:target="nextQuestion">
                                    {{-- (لو ده آخر سؤال، غير النص) --}}
                                    @if ($currentQuestionIndex + 1 == count($quizQuestions))
                                        Finish Quiz (إنهاء الاختبار)
                                    @else
                                        Next Question (السؤال التالي)
                                    @endif
                                </span>
                                <span wire:loading wire:target="nextQuestion">
                                    جاري الانتقال...
                                </span>
                            </button>
                        </div>
                    @endif

                    {{-- (7ج) - شاشة النتيجة --}}
                    @if ($quizResults)
                        <div wire:key="results-section" class="text-center">
                            <h3 class="text-3xl font-bold text-green-600 mb-4">انتهى الاختبار!</h3>
                            <p class="text-2xl text-gray-800 mb-6">{{ $quizResults }}</p>

                            {{-- عرض الأسئلة المقالية (إن وجدت) --}}
                            @if(!empty($essayQuestions))
                                <div class="mt-8 text-right border-t pt-6 mb-6">
                                    <h4 class="text-xl font-bold text-gray-800 mb-4">📝 أسئلة مقالية للتفكير:</h4>
                                    <div class="space-y-4 text-right">
                                        @foreach($essayQuestions as $index => $essay)
                                            <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg" x-data="{ showAnswer: false }">
                                                <p class="font-semibold text-lg mb-2 text-gray-900">
                                                    س{{ $index + 1 }}: {{ $essay['question'] }}
                                                </p>
                                                
                                                <button @click="showAnswer = !showAnswer" type="button" class="text-indigo-600 text-sm hover:underline font-medium focus:outline-none">
                                                    <span x-show="!showAnswer">👁️ عرض الإجابة النموذجية</span>
                                                    <span x-show="showAnswer">🙈 إخفاء الإجابة</span>
                                                </button>
                                                
                                                <div x-show="showAnswer" x-transition class="mt-3 p-3 bg-white rounded border border-gray-200 text-gray-700">
                                                    <strong>💡 الإجابة:</strong> {{ $essay['model_answer'] }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <button wire:click="startQuiz" class="px-6 py-2 bg-blue-500 text-white rounded hover:bg-blue-700">
                                أعد الاختبار
                            </button>
                            <button wire:click="resetQuiz" class="ml-2 px-6 py-2 bg-gray-500 text-white rounded hover:bg-gray-700">
                                العودة للمذاكرة
                            </button>
                        </div>
                    @endif

                    {{-- (7د) - شاشة خطأ تحميل الأسئلة --}}
                    @if (!$quizQuestions && $quizLoadingMessage && !$quizResults)
                        <div wire:loading.remove wire:target="startQuiz">
                            <p class="text-red-500">{{ $quizLoadingMessage }}</p>
                            <button wire:click="resetQuiz" class="mt-4 px-6 py-2 bg-gray-500 text-white rounded hover:bg-gray-700">
                                العودة
                            </button>
                        </div>
                    @endif

                </div>

            @else

                {{-- (8) --- (شاشة المذاكرة: الملخص والمخطط) --- --}}
                <div wire:key="study-section">

               
                    <!-- (قسم استخراج واختيار الفصول) -->
                    <div class="mb-6 p-4 bg-purple-50 rounded-lg border border-purple-200">
                        <h4 class="text-lg font-semibold text-gray-800 mb-3">📚 استخراج واختيار الفصول</h4>
                        
                        @if(empty($chapters))
                            <!-- زر استخراج الفصول -->
                            <button wire:click="extractChapters" 
                                    wire:loading.attr="disabled"
                                    wire:target="extractChapters"
                                    class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 disabled:opacity-50">
                                <span wire:loading.remove wire:target="extractChapters">
                                    🔍 استخرج الفصول من المستند
                                </span>
                                <span wire:loading wire:target="extractChapters">
                                    جاري الاستخراج...
                                </span>
                            </button>
                            
                            @if($chaptersExtractionMessage)
                                <p class="mt-2 text-sm {{ str_contains($chaptersExtractionMessage, 'نجاح') ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $chaptersExtractionMessage }}
                                </p>
                            @endif
                        @else
                            <!-- عرض الفصول المستخرجة -->
                            <div class="mb-3">
                                <p class="text-sm text-gray-600 mb-2">
                                    تم استخراج <strong>{{ count($chapters) }}</strong> فصل من المستند
                                </p>
                                
                                <label class="flex items-center cursor-pointer mb-3">
                                    <input type="checkbox" 
                                           wire:model.live="useSelectedChapters" 
                                           class="mr-2 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <span class="text-sm font-medium text-gray-700">
                                        استخدام الفصول المختارة (بدلاً من النص الكامل)
                                    </span>
                                </label>
                                
                                @if($useSelectedChapters)
                                    <div class="mt-3 max-h-60 overflow-y-auto border border-gray-200 rounded-md p-3 bg-white">
                                        @foreach($chapters as $index => $chapter)
                                            <label class="flex items-start mb-3 p-2 hover:bg-gray-50 rounded cursor-pointer border {{ in_array($index, $selectedChapters) ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200' }}">
                                                <input type="checkbox" 
                                                       wire:model="selectedChapters" 
                                                       value="{{ $index }}"
                                                       class="mt-1 mr-3 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                                <div class="flex-1">
                                                    <p class="font-medium text-gray-800">{{ $chapter['title'] ?? 'فصل ' . ($index + 1) }}</p>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        {{ mb_substr($chapter['content'] ?? '', 0, 100) }}...
                                                    </p>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                    
                                    @if(!empty($selectedChapters))
                                        <p class="mt-2 text-sm text-green-600">
                                            ✓ تم اختيار {{ count($selectedChapters) }} فصل
                                        </p>
                                    @else
                                        <p class="mt-2 text-sm text-yellow-600">
                                            ⚠️ يرجى اختيار فصل واحد على الأقل
                                        </p>
                                    @endif
                                @else
                                    <div class="mt-3 p-3 bg-white rounded border border-gray-200">
                                        <p class="text-sm text-gray-600">
                                            <strong>سيتم استخدام النص الكامل</strong> من المستند
                                        </p>
                                    </div>
                                @endif
                            </div>
                            
                            <button wire:click="extractChapters" 
                                    wire:loading.attr="disabled"
                                    wire:target="extractChapters"
                                    class="text-sm px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 disabled:opacity-50">
                                <span wire:loading.remove wire:target="extractChapters">
                                    إعادة استخراج الفصول
                                </span>
                                <span wire:loading wire:target="extractChapters">
                                    جاري...
                                </span>
                            </button>
                        @endif
                    </div>
                    <!-- (نهاية قسم الفصول) -->
                    
                    <!-- (قسم اختيار جزء من النص) -->
                    <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <h4 class="text-lg font-semibold text-gray-800 mb-3">📝 اختيار جزء من النص للعمل عليه</h4>
                        
                        <div class="mb-3">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" 
                                       wire:model.live="useSelectedText" 
                                       class="mr-2 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <span class="text-sm font-medium text-gray-700">
                                    استخدام جزء محدد من النص (بدلاً من النص الكامل)
                                </span>
                            </label>
                            <p class="text-xs text-gray-600 mt-1 ml-6">
                                مفيد إذا أردت التركيز على فصل أو جزء معين من المستند
                            </p>
                        </div>
                        
                        @if($useSelectedText)
                            <div class="mt-4">
                                <label for="selectedText" class="block text-sm font-medium text-gray-700 mb-2">
                                    الصق أو اكتب الجزء الذي تريد العمل عليه:
                                </label>
                                <textarea 
                                    id="selectedText"
                                    wire:model.live="selectedText" 
                                    rows="6"
                                    placeholder="الصق هنا الجزء من النص الذي تريد عمل ملخص أو مخطط أو أسئلة عليه..."
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"></textarea>
                                <p class="text-xs text-gray-500 mt-1">
                                    عدد الأحرف: {{ mb_strlen($selectedText) }} حرف
                                </p>
                            </div>
                        @else
                            <div class="mt-3 p-3 bg-white rounded border border-gray-200">
                                <p class="text-sm text-gray-600">
                                    <strong>سيتم استخدام النص الكامل</strong> من المستند لجميع العمليات (الملخص، المخطط الذهني، والأسئلة)
                                </p>
                            </div>
                        @endif
                    </div>
                    <!-- (نهاية قسم اختيار جزء من النص) -->
                    
                    <!-- (حقل اختيار عدد الأسئلة) -->
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <label for="numberOfQuestions" class="block text-sm font-medium text-gray-700 mb-2">
                            عدد الأسئلة:
                        </label>
                        <div class="flex items-center gap-4">
                            <input type="number" id="numberOfQuestions" wire:model.live="numberOfQuestions" min="3" max="20"
                                class="w-24 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <span class="text-sm text-gray-600">
                                (من 3 إلى 20 سؤال)
                            </span>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">
                            اختر عدد الأسئلة التي تريدها في الاختبار
                        </p>
                    </div>
                    <!-- (نهاية حقل عدد الأسئلة) -->

                                        <!-- (حقل اختيار عدد الأسئلة المقالية) -->
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200 mt-4">
                        <label for="numberOfEssayQuestions" class="block text-sm font-medium text-gray-700 mb-2">
                            عدد الأسئلة المقالية:
                        </label>
                        <div class="flex items-center gap-4">
                            <input type="number" id="numberOfEssayQuestions" wire:model.live="numberOfEssayQuestions" min="0" max="10"
                                class="w-24 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <span class="text-sm text-gray-600">
                                (من 0 إلى 10 أسئلة)
                            </span>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">
                            اختر عدد الأسئلة المقالية التي تريدها في الاختبار
                        </p>
                    </div>
                    <!-- (نهاية حقل عدد الأسئلة المقالية) -->

                    <!-- (الزرار الجديد) -->
                     <div class="mb-6">
        @if(auth()->user()->is_premium)
            {{-- (1) للمستخدم البريميوم: زرار شغال --}}
            <button wire:click="startQuiz" 
                    wire:loading.attr="disabled"
                    wire:target="startQuiz"
                    class="w-full px-4 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold rounded-lg shadow-md hover:from-purple-700 hover:to-indigo-700 transition duration-150 transform hover:scale-105 flex justify-center items-center gap-2">
                
                <span wire:loading.remove wire:target="startQuiz">
                    🚀 ابدأ اختبار تفاعلي (Pro)
                </span>
                <span wire:loading wire:target="startQuiz">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    جاري التحضير...
                </span>
            </button>
        @else
            {{-- (2) للمستخدم المجاني: زرار ينادي دالة التنبيه --}}
            <button wire:click="showPremiumAlert" 
                    class="w-full px-4 py-3 bg-gray-100 text-gray-500 font-bold rounded-lg border-2 border-gray-200 hover:bg-gray-200 hover:text-gray-700 transition duration-150 flex justify-center items-center gap-2 cursor-pointer group relative">
                
                <span>🔒 ابدأ اختبار تفاعلي (ميزة Pro)</span>
            </button>
            
            {{-- (3) رسالة التنبيه --}}
            @if($quizLoadingMessage && !$quizInProgress)
                <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-md text-sm text-center shadow-sm animate-pulse">
                    {{ $quizLoadingMessage }}
                </div>
            @endif
        @endif
    </div>
                    <!-- (نهاية الزرار الجديد) -->

                    {{-- (9) --- (سجل الاختبارات السابق) --- --}}
                    @if(!empty($previousAttempts))
                        <div class="mt-8 border-t pt-6">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">📜 سجلك السابق في هذا الاختبار</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 border rounded-lg">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">التاريخ</th>
                                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الدرجة</th>
                                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">النسبة</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($previousAttempts as $attempt)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ \Carbon\Carbon::parse($attempt['created_at'])->diffForHumans() }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                                    {{ $attempt['score'] }} / {{ $attempt['total_questions'] }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $attempt['percentage'] >= 50 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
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


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- (قسم التلخيص) -->
                        <div>
                            <label for="summary_output" class="block text-lg font-semibold text-gray-700">Summary
                                (الملخص):</label>

                            <button wire:click="getSummary" wire:loading.attr="disabled" wire:target="getSummary"
                                class="my-2 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 disabled:opacity-50">
                                <span wire:loading.remove wire:target="getSummary">
                                    Generate Summary (اعمل ملخص)
                                </span>
                                <span wire:loading wire:target="getSummary">
                                    Generating... (جاري العمل...)
                                </span>
                            </button>

                            <textarea id="summary_output" wire:model.live="summary" readonly rows="20"
                                class="w-full mt-2 p-3 border border-gray-300 rounded-md bg-gray-50 shadow-inner"
                                placeholder="... الملخص هيظهر هنا لما تضغط على الزرار"></textarea>
                        </div>

                        <!-- (قسم المخطط الذهني) -->
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <label class="block text-lg font-semibold text-gray-700">Mind Map (المخطط الذهني):</label>
                                
                                <!-- زر إعادة التوليد (Refresh) -->
                                <button wire:click="getMindMap(true)" wire:loading.attr="disabled" wire:target="getMindMap"
                                    class="text-sm px-3 py-1 bg-indigo-100 text-indigo-700 rounded hover:bg-indigo-200 disabled:opacity-50 flex items-center gap-1 transition-colors">
                                    <span wire:loading.remove wire:target="getMindMap">
                                        🔄 تحديث المخطط
                                    </span>
                                    <span wire:loading wire:target="getMindMap">
                                        ⏳ جاري التحديث...
                                    </span>
                                </button>
                            </div>

                            <div wire:loading.remove wire:target="getMindMap">
                                @if(!$mindMapMarkdown)
                                    <button wire:click="getMindMap" wire:loading.attr="disabled" wire:target="getMindMap"
                                        class="my-2 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 disabled:opacity-50 w-full md:w-auto shadow-sm transition-transform transform hover:scale-105">
                                        <span>
                                            ✨ إنشاء مخطط ذهني
                                        </span>
                                    </button>
                                @endif
                            </div>
                            
                            <div wire:loading wire:target="getMindMap" class="w-full text-center p-4">
                                <span class="text-indigo-600 font-semibold">
                                    Generating... (جاري العمل...)
                                </span>
                            </div>

                            <!-- ("السبورة" اللي هنرسم عليها) -->
                            <div id="markmap-container" class="relative w-full h-[600px] border rounded-lg overflow-hidden bg-gray-50 border-gray-200"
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
                                             // Fold everything except depth 0 (root)
                                             if (d > 0) {
                                                 n.p = { ...n.p, f: true }; 
                                             } else {
                                                 n.p = { ...n.p, f: false };
                                             }
                                         });
                                         this.mm.setData(this.rootData);
                                         this.mm.fit();
                                     },
                                     mm: null,
                                     isLoading: false,
                                     initMarkmap(val) {
                                         if (this.mm) return;
                                         
                                         // Check if libraries are loaded
                                         if (!window.markmap || !window.markmap.Transformer || !window.markmap.Markmap) {
                                             console.error('Markmap libraries not loaded yet.');
                                             return;
                                         }

                                         const { Transformer } = window.markmap;
                                         const { Markmap } = window.markmap;
                                         
                                         // Clear existing SVG content
                                         this.$refs.svg.innerHTML = '';

                                         try {
                                             const transformer = new Transformer();
                                             // Default content if empty
                                             const content = val || @js($mindMapMarkdown);
                                             
                                             if (!content) return;

                                             const { root } = transformer.transform(content);
                                             this.rootData = root;
                                             
                                             // Custom Color Palette
                                             const palette = ['#2563eb', '#7c3aed', '#db2777', '#ea580c', '#16a34a', '#0891b2'];
                                             const colorFn = window.d3 ? window.d3.scaleOrdinal(palette) : null;

                                             this.mm = Markmap.create(this.$refs.svg, {
                                                 pan: true,
                                                 zoom: true,
                                                 fitRatio: 0.95,
                                                 duration: 500,
                                                 spacingVertical: 10,
                                                 paddingX: 20,
                                                 autoFit: true,
                                                 color: colorFn, // Apply custom colors if d3 is available
                                             }, root);
                                             

                                         } catch (e) {
                                             console.error('Error initializing Markmap:', e);
                                         }
                                     },
                                     updateMarkmap(val) {
                                         if (!window.markmap) return;
                                         
                                         const content = val;
                                         
                                         if (!content) {
                                             // Clear map if content is empty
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
                                             
                                             // Wait a bit for markmap to fully initialize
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
                                        class="p-2 rounded-full shadow-lg transition-all duration-200 bg-white text-blue-600 hover:bg-gray-100"
                                        title="Expand All">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                    </svg>
                                </button>
                            </div>

                            <svg x-ref="svg" class="w-full h-full"></svg>

                                <!-- أدوات التحكم العائمة -->
                                <div class="absolute bottom-4 right-4 flex flex-col gap-2 bg-white p-1.5 rounded-lg shadow-md border border-gray-200 z-10">
                                    <button @click="zoomIn()"
                                            class="p-2 hover:bg-gray-100 rounded-md text-gray-700 transition-colors" title="تكبير (+)">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                    </button>
                                    <button @click="zoomOut()"
                                            class="p-2 hover:bg-gray-100 rounded-md text-gray-700 transition-colors" title="تصغير (-)">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </button>
                                    <button @click="reset()"
                                            class="p-2 hover:bg-gray-100 rounded-md text-gray-700 transition-colors" title="إعادة تعيين">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @endif

        </div>

        <!-- Floating Chat Button -->
        <div class="fixed bottom-6 right-6 z-50">
            <button wire:click="toggleChat" 
                    class="p-4 bg-indigo-600 text-white rounded-full shadow-lg hover:bg-indigo-700 transition-all transform hover:scale-110 flex items-center justify-center">
                <!-- Icon -->
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            </button>
        </div>

        <!-- Chat Window -->
        @if($isChatOpen)
            <div class="fixed bottom-24 right-6 w-80 md:w-96 h-[500px] bg-white rounded-xl shadow-2xl border border-gray-200 z-50 flex flex-col overflow-hidden"
                 x-data="{ scrollBottom() { $el.querySelector('.chat-body').scrollTop = $el.querySelector('.chat-body').scrollHeight } }"
                 x-init="scrollBottom()"
                 @chat-updated.window="setTimeout(() => scrollBottom(), 100)">
                
                <!-- Header -->
                <div class="bg-indigo-600 p-4 text-white flex justify-between items-center">
                    <h3 class="font-bold text-lg">🤖 المعلم الذكي</h3>
                    <button wire:click="toggleChat" class="hover:text-gray-200">✖</button>
                </div>

                <!-- Body (Messages) -->
                <div class="chat-body flex-1 overflow-y-auto p-4 bg-gray-50 space-y-4">
                    @if(empty($chatMessages))
                        <div class="text-center text-gray-500 mt-10">
                            <p>👋 أهلاً بك!</p>
                            <p class="text-sm">اسألني أي سؤال عن الملف وهشرحلك.</p>
                        </div>
                    @endif

                    @foreach($chatMessages as $msg)
                        <div class="flex {{ $msg['role'] == 'user' ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[85%] p-3 rounded-lg text-sm break-words whitespace-pre-wrap {{ $msg['role'] == 'user' ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-white border border-gray-200 text-gray-800 rounded-bl-none shadow-sm' }}">
                                <p>{{ $msg['content'] }}</p>
                                <span class="text-xs opacity-70 block mt-1 {{ $msg['role'] == 'user' ? 'text-indigo-200' : 'text-gray-400' }}">
                                    {{ $msg['timestamp'] }}
                                </span>
                            </div>
                        </div>
                    @endforeach

                    <!-- Loading Indicator -->
                    <div wire:loading wire:target="sendMessage" class="flex justify-start">
                        <div class="bg-gray-200 p-3 rounded-lg rounded-bl-none animate-pulse">
                            <div class="flex space-x-1">
                                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer (Input) -->
                <div class="p-3 bg-white border-t border-gray-200">
                    <form wire:submit.prevent="sendMessage" class="flex gap-2 items-end">
                        <div class="flex-1 relative">
                            <textarea wire:model="userChatInput" 
                                      placeholder="اكتب سؤالك هنا..." 
                                      rows="1"
                                      class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 resize-none overflow-hidden min-h-[44px] max-h-[120px]"
                                      x-data="{ resize() { $el.style.height = 'auto'; $el.style.height = $el.scrollHeight + 'px' } }"
                                      x-init="resize()"
                                      @input="resize()"
                                      @keydown.enter.prevent="if(!$event.shiftKey) { $wire.sendMessage(); $nextTick(() => { $el.value = ''; resize(); }); }"></textarea>
                        </div>
                        
                        <button type="submit" class="bg-indigo-600 text-white p-3 rounded-full hover:bg-indigo-700 transition-colors disabled:opacity-50 flex-shrink-0 mb-1"
                                wire:loading.attr="disabled">
                            <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        @endif

    @endif
</div>