<?php

namespace App\Livewire;

use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Services\AIService;
use Livewire\WithFileUploads;
use App\Jobs\ProcessPdfJob;
use App\Models\QuizAttempt;

class DocumentUploader extends Component
{
    use WithFileUploads;

    public $title;
    public $file;
    public $formKey;
    public ?Document $selectedDocument = null; // (هيخزن الملف اللي دست عليه)
    public string $summary = "";
    public string $mindMapMarkdown = "";
    public string $selectedText = ""; // النص المحدد للعمل عليه (فصل معين أو جزء)
    public bool $useSelectedText = false; // هل نستخدم النص المحدد أم النص الكامل?

    // الفصول المستخرجة من المستند
    public array $chapters = []; // قائمة الفصول المستخرجة
    public array $selectedChapters = []; // الفصول المختارة (indices)
    public bool $useSelectedChapters = false; // هل نستخدم الفصول المختارة؟
    public bool $extractingChapters = false; // هل جاري استخراج الفصول؟
    public string $chaptersExtractionMessage = ""; // رسالة استخراج الفصول

    public bool $quizInProgress = false; // هل الاختبار شغال؟
    public int $numberOfQuestions = 5; // عدد الأسئلة المطلوبة (افتراضي 5)
    public array $quizQuestions = [];   // قايمة الأسئلة من الـ AI
    public array $userAnswers = [];     // إجابات المستخدم
    public array $questionResults = []; // نتائج كل سؤال (true = صح, false = غلط)
    public ?int $currentQuestionIndex = null; // إحنا في أنهي سؤال
    public ?int $selectedAnswer = null;       // الإجابة اللي اختارها (مؤقت)
    public $quizResults = null;     // النتيجة النهائية
    public string $quizLoadingMessage = ""; // رسالة التحميل
    public int $numberOfEssayQuestions = 2;
    public array $essayQuestions = []; // لتخزين الأسئلة المقالية
    public $previousAttempts = []; // لتخزين المحاولات السابقة
    public array $chatMessages = []; // Stores the conversation
    public string $userChatInput = ""; // Bound to the input field
    public bool $isChatOpen = false; // Toggles the chat window
    public bool $isChatLoading = false;




    public function mount()
    {
        $this->formKey = rand(); // <-- ضيف الدالة دي
    }

    public function updatedSelectedChapters()
    {
        $this->summary = "";
        $this->mindMapMarkdown = "";
        $this->quizQuestions = []; // ونصفر الاختبار كمان
        $this->useSelectedChapters = true; // نفعل الخيار تلقائياً
    }

    public function updatedSelectedText()
    {
        $this->summary = "";
        $this->mindMapMarkdown = "";
        $this->quizQuestions = [];
        $this->useSelectedText = true;
    }

    public function save()
    {

        $validatedData = $this->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf|max:81920',
        ]);

        $path = $this->file->store('documents/user_' . Auth::id(), 'public');

        $document = Document::create([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'original_filename' => $this->file->getClientOriginalName(),
            'storage_path' => $path,
            'status' => 'pending',
        ]);

        ProcessPdfJob::dispatch($document);

        session()->flash('message', 'Document uploaded successfully!');
        $this->reset(['title', 'file']);
        $this->formKey = rand();

    }



    public function selectDocument($id)
    {
        // لو الـ ID null، يعني المستخدم عايز يرجع للمكتبة
        if ($id === null) {
            $this->selectedDocument = null;
            $this->summary = "";
            $this->mindMapMarkdown = "";
            $this->selectedText = "";
            $this->useSelectedText = false;
            $this->chapters = [];
            $this->selectedChapters = [];
            $this->useSelectedChapters = false;
            $this->resetQuiz();
            return;
        }
        
        // هات الملف ده من الداتابيز
        $this->selectedDocument = Document::findOrFail($id);

        // فضي الملخص القديم (لو كان فيه ملخص لملف تاني)
        $this->summary = "";
        $this->mindMapMarkdown = "";
        $this->selectedText = ""; // نفضي النص المحدد
        $this->useSelectedText = false; // نرجع للاستخدام الكامل
        $this->chapters = []; // نفضي الفصول
        $this->selectedChapters = []; // نفضي الفصول المختارة
        $this->useSelectedChapters = false;
        $this->useSelectedChapters = false;
        $this->resetQuiz();
        
        // تحميل المحاولات السابقة
        $this->loadPreviousAttempts();

        // --- تحميل النتائج المحفوظة (Caching) ---
        if (!empty($this->selectedDocument->summary)) {
            $this->summary = $this->selectedDocument->summary;
        }

        if (!empty($this->selectedDocument->mind_map_json)) {
            $this->mindMapMarkdown = $this->selectedDocument->mind_map_json;
        }

        if (!empty($this->selectedDocument->quiz_json)) {
            $quizData = $this->selectedDocument->quiz_json;
            if (is_string($quizData)) {
                $quizData = json_decode($quizData, true);
            }
            
            if (isset($quizData['mcq'])) {
                $this->quizQuestions = $quizData['mcq'];
            }
            if (isset($quizData['essay'])) {
                $this->essayQuestions = $quizData['essay'];
            }
        }

        // (تحديث المخطط الذهني في الفرونت إند)
        $this->dispatch('mindmap-updated', content: $this->mindMapMarkdown);
    }

    public function loadPreviousAttempts()
    {
        if ($this->selectedDocument) {
            $this->previousAttempts = $this->selectedDocument->quizAttempts()
                ->latest()
                ->get()
                ->toArray();
        }
    }

     private function prepareText()
    {
        if (!$this->selectedDocument) return '';

        // 1. لو مختار نص يدوي
        if ($this->useSelectedText && !empty($this->selectedText)) {
            return $this->selectedText;
        }

        // 2. لو مختار فصول معينة
        if ($this->useSelectedChapters && !empty($this->selectedChapters) && !empty($this->chapters)) {
            $combinedText = "";
            foreach ($this->selectedChapters as $index) {
                if (isset($this->chapters[$index]['content'])) {
                    $combinedText .= "\n\n" . "--- الفصل: " . ($this->chapters[$index]['title'] ?? '') . " ---\n";
                    $combinedText .= $this->chapters[$index]['content'];
                }
            }
            return $combinedText ?: ($this->selectedDocument->extracted_text ?? '');
        }

        // 3. النص الكامل (الافتراضي)
        return $this->selectedDocument->extracted_text ?? '';
    }

    /**
     * استخراج الفصول من المستند باستخدام AI
     */
    public function extractChapters(AIService $aiService)
    {
        if (!$this->selectedDocument)
            return;

        if ($this->selectedDocument->status !== 'completed' || empty($this->selectedDocument->extracted_text)) {
            $this->chaptersExtractionMessage = "الملف ده لسه بيتعالج أو فاضي.";
            return;
        }

        $this->extractingChapters = true;
        $this->chaptersExtractionMessage = "جاري استخراج الفصول من المستند...";

        // نطلب من AI استخراج الفصول
        $chapters = $aiService->extractChapters($this->selectedDocument->extracted_text);

        if (is_array($chapters) && !empty($chapters)) {
            $this->chapters = $chapters;
            $this->chaptersExtractionMessage = "تم استخراج " . count($chapters) . " فصل بنجاح!";
        } else {
            $this->chaptersExtractionMessage = is_string($chapters) ? $chapters : "فشل استخراج الفصول. حاول مرة أخرى.";
            $this->chapters = [];
        }

        $this->extractingChapters = false;
    }

    /**
     * استخراج النص المستخدم (الفصول المختارة أو المحدد أو الكامل)
     */
    private function getTextToUse(): string
    {
        if (!$this->selectedDocument || empty($this->selectedDocument->extracted_text)) {
            return "";
        }

        // لو المستخدم اختار فصول معينة
        if ($this->useSelectedChapters && !empty($this->selectedChapters) && !empty($this->chapters)) {
            $selectedText = "";
            foreach ($this->selectedChapters as $chapterIndex) {
                if (isset($this->chapters[$chapterIndex]['content'])) {
                    $selectedText .= "\n\n" . $this->chapters[$chapterIndex]['title'] . "\n" . $this->chapters[$chapterIndex]['content'];
                }
            }
            return trim($selectedText);
        }

        // لو المستخدم حدد نص معين واختار استخدامه
        if ($this->useSelectedText && !empty($this->selectedText)) {
            return $this->selectedText;
        }

        // لو لأ، نرجع النص الكامل
        return $this->selectedDocument->extracted_text;
    }



    public function getSummary(AIService $aiService)
    {
        // اتأكد إن فيه ملف أصلا
        if (!$this->selectedDocument) {
            return;
        }

        // اتأكد إن الملف جاهز (completed)
        if ($this->selectedDocument->status !== 'completed' || empty($this->selectedDocument->extracted_text)) {
            $this->summary = "الملف ده لسه بيتعالج أو فاضي. استنى شوية وجرب تاني.";
            return;
        }

        // نستخدم النص المحدد أو الكامل
        $textToUse = $this->getTextToUse();

        if (empty($textToUse)) {
            $this->summary = "لا يوجد نص للعمل عليه. تأكد من تحديد جزء من النص أو استخدام النص الكامل.";
            return;
        }

        // اعرض رسالة "جاري العمل" الأول
        $this->summary = "جاري تحضير الملخص... لو سمحت انتظر...";

        // ابعت الطلب فعلاً للـ AI وهات الملخص
        $this->summary = $aiService->summarizeText($textToUse);

        // حفظ النتيجة في الداتابيز
        if ($this->selectedDocument) {
            $this->selectedDocument->update([
                'summary' => $this->summary
            ]);
        }
    }

    public function getMindMap($forceRefresh = false)
    {
        $aiService = app(AIService::class);

        if (!$this->selectedDocument)
            return;

        if ($this->selectedDocument->status !== 'completed' || empty($this->selectedDocument->extracted_text)) {
            $this->mindMapMarkdown = "الملف ده لسه بيتعالج أو فاضي.";
            return;
        }

        // نستخدم النص المحدد أو الكامل
        $textToUse = $this->getTextToUse();

        if (empty($textToUse)) {
            $this->mindMapMarkdown = "لا يوجد نص للعمل عليه. تأكد من تحديد جزء من النص أو استخدام النص الكامل.";
            return;
        }

        // لو مش تحديث قسري، والنتيجة موجودة في الداتابيز، استخدمها (إلا لو فاضية)
        if (!$forceRefresh && !empty($this->selectedDocument->mind_map_json) && empty($this->mindMapMarkdown)) {
             $this->mindMapMarkdown = $this->selectedDocument->mind_map_json;
             $this->dispatch('mindmap-generated');
             return;
        }
        
        // تصفير المتغير عشان الـ Frontend يحس بالتغيير
        $this->mindMapMarkdown = "";

        // (6) نادي على العقل المدبر
        $this->mindMapMarkdown = $aiService->createMindMap($textToUse);

        // حفظ النتيجة في الداتابيز
        if ($this->selectedDocument) {
            $this->selectedDocument->update([
                'mind_map_json' => $this->mindMapMarkdown
            ]);
        }

        // (7) السطر السحري: بنبعت "إشارة" للـ JavaScript إننا خلصنا
        $this->dispatch('mindmap-updated', content: $this->mindMapMarkdown);
    }

    public function showPremiumAlert()
    {
        $this->quizLoadingMessage = "⭐️ عذراً، هذه الميزة متاحة للمشتركين فقط (Pro). اشترك الآن!";
    }


    public function startQuiz(AIService $aiService)
    {
        if(!Auth::user()->is_premium){
            $this->quizLoadingMessage = "الميزة دي متاحة للمستخدمين المميزين فقط. اشترك عشان تستخدمها.";
            return;
        }
        $this->quizLoadingMessage = "جاري تحضير الاختبار، ده ممكن ياخد دقيقة...";
        $this->quizInProgress = true;
        $this->quizResults = null;
        $this->userAnswers = [];
        $this->questionResults = []; // نفضي نتائج الأسئلة
        $this->selectedAnswer = null;
        $this->quizQuestions = [];    // تصفير القديم
        $this->essayQuestions = [];   // تصفير القديم
        


        if ($this->selectedDocument->status !== 'completed' || empty($this->selectedDocument->extracted_text)) {
            $this->quizLoadingMessage = "الملف ده لسه بيتعالج أو فاضي. استنى شوية وجرب تاني.";
            return;
        }

        // نستخدم النص المحدد أو الكامل
        $textToUse = $this->getTextToUse();

        if (empty($textToUse)) {
            $this->quizLoadingMessage = "لا يوجد نص للعمل عليه. تأكد من تحديد جزء من النص أو استخدام النص الكامل.";
            return;
        }

        $quizData = $aiService->generateQuiz($textToUse, $this->numberOfQuestions,$this->numberOfEssayQuestions);

        // لو الـ AI مرجعش Array (رجع رسالة خطأ)
        if (!is_array($quizData)) {
            $this->quizLoadingMessage = $quizData; // (اعرض رسالة الخطأ)
            return;
        }

        // هنا التغيير المهم: بنقسم الرد لجزئين
        if (isset($quizData['mcq'])) {
            $this->quizQuestions = $quizData['mcq'];
        } else {
            // دعم للتوافقية لو الرد جه قديم (مصفوفة بس)
            if (isset($quizData[0]['question'])) {
                $this->quizQuestions = $quizData;
            }
        }

        if (isset($quizData['essay'])) {
            $this->essayQuestions = $quizData['essay'];
        }

        // حفظ النتيجة في الداتابيز
        if ($this->selectedDocument) {
            $this->selectedDocument->update([
                'quiz_json' => $quizData
            ]);
        }
        $this->currentQuestionIndex = 0; // (ابدأ من السؤال الأول)
        $this->quizLoadingMessage = ""; // (امسح رسالة التحميل)
    }

    public function updatedSelectedAnswer($value)
    {
        // (هذه الدالة تتنفذ تلقائياً عندما يتغير selectedAnswer)
        // (نحول القيمة لـ int للتأكد)
        if ($value !== null) {
            $this->selectedAnswer = (int) $value;

            // (فحص الإجابة فوراً بعد الاختيار)
            $this->checkAnswer();
        }
    }

    /**
     * فحص الإجابة الحالية وتحديد إذا كانت صحيحة أم خاطئة
     */
    public function checkAnswer()
    {
        if ($this->currentQuestionIndex === null || $this->selectedAnswer === null) {
            return;
        }

        // نخزن الإجابة
        $this->userAnswers[$this->currentQuestionIndex] = (int) $this->selectedAnswer;

        // نقارن بالإجابة الصحيحة
        $correctAnswer = (int) $this->quizQuestions[$this->currentQuestionIndex]['correct_answer'];
        $isCorrect = $this->selectedAnswer === $correctAnswer;

        // نخزن النتيجة
        $this->questionResults[$this->currentQuestionIndex] = $isCorrect;
    }

    public function nextQuestion()
    {
        // (خطوة 1: اتأكد إن المستخدم جاوب)
        if ($this->selectedAnswer === null) {
            // (null يعني لم يختر إجابة)
            return;
        }

        // (الإجابة متخزنة بالفعل في checkAnswer())

        // (خطوة 2: هل ده آخر سؤال؟)
        if ($this->currentQuestionIndex + 1 >= count($this->quizQuestions)) {
            $this->finishQuiz(); // (لو آه، خلص الاختبار)
        } else {
            // (لو لأ، روح للسؤال اللي بعده)
            $this->currentQuestionIndex++;
            $this->selectedAnswer = null; // (فضي الاختيار)
        }
    }

    public function finishQuiz()
    {
        $score = 0;
        foreach ($this->quizQuestions as $index => $question) {
            // قارن الإجابة المتخزنة بالإجابة الصح (استخدم == بدلاً من === للتأكد من المقارنة الصحيحة)
            if (isset($this->userAnswers[$index])) {
                $userAnswer = (int) $this->userAnswers[$index];
                $correctAnswer = (int) ($question['correct'] ?? $question['correct_answer'] ?? 0);
                if ($userAnswer === $correctAnswer) {
                    $score++;
                }
            }
        }

        $total = count($this->quizQuestions);
        $percentage = $total > 0 ? round(($score / $total) * 100) : 0;
        
        // تخزين النتيجة كـ array بدل string
        $this->quizResults = [
            'score' => $score,
            'total' => $total,
            'percentage' => $percentage
        ];
        
        // حفظ النتيجة في قاعدة البيانات
        QuizAttempt::create([
            'user_id' => Auth::id(),
            'document_id' => $this->selectedDocument->id,
            'score' => $score,
            'total_questions' => $total,
            'percentage' => $percentage,
        ]);



        // تحديث القائمة
        $this->loadPreviousAttempts();

        $this->currentQuestionIndex = null; // (اقفل شاشة الأسئلة)
    }

    /**
     * بيرجعنا لـ "غرفة المذاكرة" (الملخص والمخطط)
     */
    public function resetQuiz()
    {
        $this->quizInProgress = false;
        $this->quizResults = null;
        $this->quizQuestions = [];
        $this->userAnswers = [];
        $this->questionResults = []; // نفضي نتائج الأسئلة
        $this->selectedAnswer = null;
        $this->currentQuestionIndex = null;
        $this->quizLoadingMessage = "";

        // (بنفضي الحاجات القديمة عشان منستهلكش الذاكرة)
        $this->summary = "";
        $this->mindMapMarkdown = "";
    }

    public function toggleChat(){
        $this->isChatOpen = !$this->isChatOpen;
    }

    public function sendMessage(AIService $aiService)
    {
        if (empty(trim($this->userChatInput))) return;

         if (!$this->selectedDocument) return;

         // 1. Add User Message to Chat
        $this->chatMessages[] = [
            'role' => 'user',
            'content' => $this->userChatInput,
            'timestamp' => now()->format('H:i')
        ];
        $userQuestion = $this->userChatInput;
        $this->userChatInput = ""; // Clear input
        $this->isChatLoading = true;

        // 2. Get Context (Selected Text or Full Text)
        $context = $this->getTextToUse();

        // 3. Get AI Response
        $aiResponse = $aiService->chatWithDocument($context, $this->chatMessages, $userQuestion);

        $this->chatMessages[] = [
            'role' => 'assistant',
            'content' => $aiResponse,
            'timestamp' => now()->format('H:i')
        ];
        $this->isChatLoading = false;
    }

    public function render()
    {
        $documents = Document::where('user_id', Auth::id())
            ->latest() // ->orderBy('created_at', 'desc')
            ->get();


        return view('livewire.document-uploader', ['documents' => $documents]);
    }
    private function convertMarkdownToHtmlTree($markdown)
    {
        if (empty($markdown)) return '';
        
        $lines = explode("\n", $markdown);
        $html = '<div class="mindmap-text">';
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Determine level and content based on Markdown
            if (str_starts_with($line, '# ')) {
                // Main topic (Root)
                $content = trim(substr($line, 2));
                $html .= '<div class="mm-root">';
                $html .= '<div class="mm-root-content">' . htmlspecialchars($content) . '</div>';
                $html .= '</div>';
            } elseif (str_starts_with($line, '## ')) {
                // Subtopic (Branch)
                $content = trim(substr($line, 3));
                $html .= '<div class="mm-branch">';
                $html .= '<div class="mm-branch-icon">▸</div>';
                $html .= '<div class="mm-branch-content">' . htmlspecialchars($content) . '</div>';
                $html .= '</div>';
            } elseif (str_starts_with($line, '- ')) {
                // Detail (Leaf)
                $content = trim(substr($line, 2));
                $html .= '<div class="mm-leaf">';
                $html .= '<div class="mm-leaf-icon">•</div>';
                $html .= '<div class="mm-leaf-content">' . htmlspecialchars($content) . '</div>';
                $html .= '</div>';
            }
        }

        $html .= '</div>';
        return $html;
    }

    public function exportToPdf($options, $mindMapImage = null)
    {
        if (!$this->selectedDocument) return;

        \Illuminate\Support\Facades\Log::info('ExportToPdf called. Image length: ' . ($mindMapImage ? strlen($mindMapImage) : 'null'));

        // Validate image data
        if ($mindMapImage) {
            $isValidBase64 = str_starts_with($mindMapImage, 'data:image/png;base64,');
            \Illuminate\Support\Facades\Log::info('Image is valid base64: ' . ($isValidBase64 ? 'yes' : 'no'));
            \Illuminate\Support\Facades\Log::info('Image preview: ' . substr($mindMapImage, 0, 100));
        }

        // Always generate HTML version for reliable display
        $mindMapHtml = $this->convertMarkdownToHtmlTree($this->mindMapMarkdown);

        $data = [
            'title' => $this->selectedDocument->title,
            'date' => now()->format('Y-m-d'),
            'summary' => $this->summary,
            'mindMapImage' => $mindMapImage, // Pass the image
            'mindMapHtml' => $mindMapHtml,   // Pass the HTML (fallback)
            'quizData' => [
                'mcq' => $this->quizQuestions,
                'essay' => $this->essayQuestions
            ],
            'options' => $options,
            
        ];
        
        // Debug logging
        \Illuminate\Support\Facades\Log::info('PDF Data - MCQ count: ' . count($this->quizQuestions ?? []));
        \Illuminate\Support\Facades\Log::info('PDF Data - Essay count: ' . count($this->essayQuestions ?? []));
        \Illuminate\Support\Facades\Log::info('PDF Options: ' . json_encode($options));
        
        $data['footerMessage'] = collect([
                '🌟 كمل يبطل وهتوصل , ماعليك الا السعي',
                'سبحان الله والحمد لله ولا اله الا الله والله واكبر',
                'اللهم صلي علي سيدنا محمد وعلي اله وصحبه اجمعين',
                'اللهم ارحم اموات المسلمين اجمعين , اللهم ارحمنا احياء واموات',
                'اعانك الله علي شق دربك والوصل لحلمك يابطل',
                '🚀 كل دقيقة مذاكرة بتقربك لحلمك.',
                '💪 أنت بطل قصتك، استمر!',
                '📚 النجاح مش صدفة، النجاح قرار.',
                '✨ الخُلاصة معاك في كل خطوة.'
            ])->random();

        // Determine selected chapter title for the header
        $selectedChapterTitle = null;
        if ($this->useSelectedChapters && !empty($this->selectedChapters)) {
            // Assuming selectedChapters contains arrays with a 'title' key or similar structure based on extraction
            // Let's grab the first selected chapter's title for context
            $firstChapter = reset($this->selectedChapters);
            if (is_array($firstChapter) && isset($firstChapter['title'])) {
                $selectedChapterTitle = $firstChapter['title'];
            } elseif (is_string($firstChapter)) {
                 $selectedChapterTitle = $firstChapter;
            }
        }

        $data['selectedChapter'] = $selectedChapterTitle;
        $data['documentTitle'] = $this->document->title ?? 'ملخص دراسي';
        $data['date'] = now()->format('Y-m-d');

        $html = view('pdf.study-guide', $data)->render();
        
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 30,
            'margin_bottom' => 20,
            'margin_header' => 10,
            'margin_footer' => 10,
            'default_font' => 'tajawal'
        ]);
        
        $mpdf->WriteHTML($html);
        
        // Clear any previous output buffering to prevent PDF corruption
        if (ob_get_length()) ob_end_clean();
        
        return response()->streamDownload(function () use ($mpdf) {
            echo $mpdf->Output('', 'S');
        }, 'Al-Khulasa_Summary_' . $this->selectedDocument->id . '.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
