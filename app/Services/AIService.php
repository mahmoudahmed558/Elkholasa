<?php
// app/Services/AIService.php

namespace App\Services;


use OpenAI;
use OpenAI\Client;
use Exception;

class AIService
{
    protected Client $client;

     private const SUMMARY_CHUNK_SIZE = 15000; 
    
    // حجم الجزء للمخطط والأسئلة (أصغر شوية للسرعة)
    private const CHUNK_SIZE = 4000;

    private const MINDMAP_CHUNK_SIZE = 50000;



    // قائمة الموديلات المجانية مرتبة حسب الأفضلية
    private const FREE_MODELS = [
        'google/gemini-2.0-flash-exp:free',          // 1. الأقوى والأحدث
        'google/gemini-exp-1206:free',               // 2. احتياطي قوي
        'google/learnlm-1.5-pro-experimental:free',  // 3. ممتاز للشرح
        'mistralai/mistral-7b-instruct:free',        // 4. مستقر
        'microsoft/phi-3-medium-128k-instruct:free', // 5. سريع
        'huggingfaceh4/zephyr-7b-beta:free',         // 6. جيد جداً
        'openchat/openchat-7b:free',                 // 7. بديل
        'liquid/lfm-40b:free',                       // 8. موديل كبير ومجاني
        'meta-llama/llama-3-8b-instruct:free',       // 9. الأخير
    ];

    public function __construct()
    {
        // (3) بنستخدم مفتاح OpenRouter وعنوان OpenRouter
        $this->client = OpenAI::factory()
            ->withApiKey(config('services.openrouter.secret'))
            ->withBaseUri('https://openrouter.ai/api/v1')
            ->withHttpClient(new \GuzzleHttp\Client(['timeout' => 300])) // زيادة وقت الانتظار لـ 5 دقائق
            ->withHttpHeader('HTTP-Referer', config('app.url') ?? 'http://localhost') 
            ->withHttpHeader('X-Title', config('app.name') ?? 'Zabbad')     
            ->make();
    }

    /**
     * دالة مساعدة لتجربة عدة موديلات في حالة حدوث خطأ
     */
    private function chatWithFallback(array $messages, float $temperature = 0.7)
    {
        $errors = [];

        foreach (self::FREE_MODELS as $model) {
            try {
                $response = $this->client->chat()->create([
                    'model' => $model,
                    'messages' => $messages,
                    'temperature' => $temperature,
                ]);

                // تحقق إضافي: لو الرد فاضي، نعتبره فشل
                 if (empty($response->choices[0]->message->content)) {
                     throw new Exception("Returned empty response.");
                }

                return $response;

            } catch (Exception $e) {
                $msg = $e->getMessage();
                $errors[] = "[$model]: $msg";
                
                // الأخطاء التي يجب التوقف عندها فوراً
                if (str_contains($msg, '401') || str_contains($msg, 'Unauthorized')) {
                    throw new Exception("Error 401: Invalid API Key. Please check your .env file.");
                }

                // نكمل للموديل التالي
                continue; 
            }
        }

        // لو وصلنا هنا، يعني كله فشل. نعرض تقرير كامل
        $errorReport = implode("\n", $errors);
        throw new Exception("فشلت كل المحاولات ($errorReport)");
    }

     public function summarizeText(string $text)
    {
        set_time_limit(600); // 10 دقايق

        try {
            $chunks = mb_str_split($text, self::SUMMARY_CHUNK_SIZE);
            $totalChunks = count($chunks);
            $finalSummary = "";

            foreach ($chunks as $index => $chunk) {
                $partNumber = $index + 1;
                
                $systemPrompt = "أنت أستاذ جامعي ومؤلف كتب دراسية خبير. هذا الجزء رقم ($partNumber من $totalChunks) من مرجع دراسي.
                المهمة: قم بصياغة 'شرح دراسي شامل وتفصيلي' لهذا النص باللغة العربية.
                القواعد الصارمة: 1. اشرح بالتفصيل الممل. 2. اذكر الأمثلة والتواريخ والمصطلحات بوضوح. 3. تجنب المقدمات.";

                $messages = [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $chunk]
                ];
                
                // استخدام دالة الـ Fallback
                $response = $this->chatWithFallback($messages);

                $partSummary = $response->choices[0]->message->content;
                $finalSummary .= "\n\n" . "## 📑 شرح الجزء ($partNumber من $totalChunks)" . "\n" . $partSummary . "\n___";
            }

            return $finalSummary;

        } catch (Exception $e) {
            report($e); 
            return "⚠️ حدث خطأ أثناء التلخيص:\n\n" . $this->friendlyErrorMessage($e->getMessage());
        }
    }

    public function chatWithDocument(string $contextText, array $chatHistory, string $userMessage)
    {
        set_time_limit(120); 
        $systemPrompt = "أنت معلم خصوصي ذكي. جاوب الطالب من النص التالي فقط. النص: " . mb_substr($contextText, 0, 50000);
        
        $messages = [['role' => 'system', 'content' => $systemPrompt]];
        foreach (array_slice($chatHistory, -10) as $msg) {
            $messages[] = ['role' => $msg['role'], 'content' => $msg['content']];
        }
        $messages[] = ['role' => 'user', 'content' => $userMessage];

        try {
            $response = $this->chatWithFallback($messages);
            return $response->choices[0]->message->content;
        } catch (Exception $e) {
            return "عذراً، حدثت مشكلة: " . $this->friendlyErrorMessage($e->getMessage());
        }
    }


    public function generateQuiz(string $text, int $numberOfQuestions = 5, int $numberOfEssayQuestions = 0)
    {
        set_time_limit(180); 
        $truncatedText = mb_substr($text, 0, self::CHUNK_SIZE);
        
        $numberOfQuestions = max(3, min(20, $numberOfQuestions));
        $numberOfEssayQuestions = max(0, min(10, $numberOfEssayQuestions));

        try {
            $systemPrompt = "أنت بروفيسور تضع اختباراً. أنشئ اختباراً صعباً من النص التالي.
            المطلوب:
            1. {$numberOfQuestions} أسئلة اختيار من متعدد (MCQ).
            2. {$numberOfEssayQuestions} أسئلة مقالية (Essay).
            الرد JSON فقط: { \"mcq\": [{\"question\": \"...\", \"options\": [...], \"correct_answer\": 0}], \"essay\": [...] }";

            $messages = [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $truncatedText],
            ];

            $response = $this->chatWithFallback($messages);
            $jsonResponse = $response->choices[0]->message->content;

            // تنظيف الـ JSON
            $jsonResponse = preg_replace('/```json\s*/i', '', $jsonResponse);
            $jsonResponse = preg_replace('/```\s*/', '', $jsonResponse);
            $jsonStart = strpos($jsonResponse, '{');
            $jsonEnd = strrpos($jsonResponse, '}');
            if ($jsonStart !== false && $jsonEnd !== false) {
                $jsonResponse = substr($jsonResponse, $jsonStart, ($jsonEnd - $jsonStart) + 1);
            }
            
            $quizData = json_decode($jsonResponse, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) throw new Exception("فشل تحليل بيانات الاختبار.");
            
            // إصلاح محتمل لو الرد ناقص Essay
            if (!isset($quizData['essay'])) $quizData['essay'] = [];

            return $quizData;

        } catch (Exception $e) {
            report($e);
            return "⚠️ خطأ في توليد الاختبار:\n" . $this->friendlyErrorMessage($e->getMessage());
        }
    }
    
    public function extractChapters(string $text)
    {
        set_time_limit(300);
        $truncatedText = mb_substr($text, 0, 100000); 
        
        try {
            $systemPrompt = 'استخرج قائمة الفصول (Table of Contents) كـ JSON Array فقط: [{"title":"...","content":"...","index":0}]';
            
            $messages = [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $truncatedText],
            ];
            
            $response = $this->chatWithFallback($messages);
            $jsonResponse = $response->choices[0]->message->content;
            
            // تنظيف سريع
            $jsonResponse = preg_replace('/```json|```/', '', $jsonResponse);
            $start = strpos($jsonResponse, '[');
            $end = strrpos($jsonResponse, ']');
            if ($start !== false && $end !== false) $jsonResponse = substr($jsonResponse, $start, ($end - $start) + 1);

            $chapters = json_decode($jsonResponse, true);
            if (!is_array($chapters)) return [['title' => 'Error', 'content' => 'Could not parse chapters.']];

            return $chapters;
            
        } catch (Exception $e) {
            report($e);
            return [['title' => 'Error', 'content' => $this->friendlyErrorMessage($e->getMessage())]];
        }
    }
    
    public function createMindMap(string $text)
    {
        set_time_limit(300); 

        $systemPrompt = 'لخص النص في شكل خريطة ذهنية باستخدام Markdown وتنسيق القوائم النقطية المتداخلة. ركز على الأسباب والمفاهيم.';
        $textContext = mb_substr($text, 0, 100000);

        try {
            $response = $this->chatWithFallback([
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $textContext],
            ]);

            $markdown = $response->choices[0]->message->content;
            return trim(preg_replace('/^```markdown|^```|```$/', '', $markdown));

        } catch (Exception $e) {
            return "# Error\n- " . $this->friendlyErrorMessage($e->getMessage());
        }
    }

    private function friendlyErrorMessage($sysMsg) {
        // لو دي رسالة التقرير المفصل، اعرضها زي ما هي
        if (str_contains($sysMsg, 'فشلت كل المحاولات')) {
            return $sysMsg;
        }

        if (str_contains($sysMsg, '429') || str_contains($sysMsg, 'rate limit')) return "سيرفرات الذكاء الاصطناعي مشغولة (Rate Limit). حاول مرة أخرى.";
        if (str_contains($sysMsg, '401')) return "مفتاح API غير صحيح.";
        return $sysMsg;
    }
}