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
                                $isCorrect = $index === $question['correct'];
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
                        <div class="p-4 rounded-xl mb-6 {{ $questionResults[$currentQuestionIndex] ? 'bg-emerald-500/10 border border-emerald-500/30' : 'bg-red-500/10 border border-red-500/30' }}">
                            <p class="font-bold {{ $questionResults[$currentQuestionIndex] ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $questionResults[$currentQuestionIndex] ? '✓ إجابة صحيحة!' : '✗ إجابة خاطئة' }}
                            </p>
                            @if(!$questionResults[$currentQuestionIndex])
                                <p class="text-slate-300 mt-2">الإجابة الصحيحة: {{ $question['options'][$question['correct']] }}</p>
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
<div x-data="{ open: false, options: { summary: true, mindmap: true, chapters: true, quiz: false } }"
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
                    <input type="checkbox" x-model="options.chapters" class="w-5 h-5 rounded bg-slate-800 border-slate-600 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-slate-300">الفصول المستخرجة</span>
                </label>
                
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" x-model="options.quiz" class="w-5 h-5 rounded bg-slate-800 border-slate-600 text-indigo-600 focus:ring-indigo-500">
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
