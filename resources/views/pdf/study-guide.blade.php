<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: 'tajawal', 'dejavusans', sans-serif;
            direction: rtl;
            background-color: #f8f9fa;
            color: #2d3748;
            line-height: 2;
            padding: 20px;
            font-size: 15px;
            letter-spacing: 0.3px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #667eea;
            padding-bottom: 15px;
            margin-bottom: 25px;
            background: linear-gradient(to bottom, #ffffff, #f8f9fa);
            padding: 20px;
            border-radius: 10px;
        }
        h1 {
            color: #1a202c;
            font-size: 34px;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: bold;
            letter-spacing: 1px;
        }
        h2 {
            color: #2d3748;
            font-size: 24px;
            margin-top: 25px;
            margin-bottom: 12px;
            padding: 14px 20px;
            background: linear-gradient(to right, #e0e7ff, #f0f4ff);
            border-right: 5px solid #667eea;
            border-radius: 10px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .summary-box {
            background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
            padding: 22px;
            border-radius: 12px;
            margin-top: 15px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            line-height: 2.1;
            text-align: justify;
            font-size: 14px;
        }
        .summary-box p {
            margin: 14px 0;
            color: #4a5568;
        }
        
        .mindmap-box {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 25px;
            margin-top: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        .mindmap-text {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        
        /* Root (Main Topic) */
        .mm-root {
            margin-bottom: 20px;
            text-align: center;
        }
        .mm-root-content {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            border-radius: 30px;
            font-size: 20px;
            font-weight: bold;
            display: inline-block;
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.3);
            letter-spacing: 0.5px;
        }
        
        /* Branch (Subtopics) */
        .mm-branch {
            display: flex;
            align-items: center;
            margin: 12px 0 12px 25px;
            padding: 10px 0;
        }
        .mm-branch-icon {
            color: #667eea;
            font-size: 18px;
            margin-left: 12px;
            font-weight: bold;
        }
        .mm-branch-content {
            background: linear-gradient(to left, #e0e7ff, #eef2ff);
            color: #3730a3;
            padding: 10px 18px;
            border-radius: 18px;
            font-weight: bold;
            font-size: 15px;
            border-right: 4px solid #667eea;
            flex: 1;
            box-shadow: 0 2px 4px rgba(102, 126, 234, 0.15);
        }
        
        /* Leaf (Details) */
        .mm-leaf {
            display: flex;
            align-items: center;
            margin: 8px 0 8px 60px;
            padding: 6px 0;
        }
        .mm-leaf-icon {
            color: #94a3b8;
            font-size: 14px;
            margin-left: 10px;
        }
        .mm-leaf-content {
            background-color: #f8fafc;
            color: #475569;
            padding: 8px 15px;
            border-radius: 10px;
            font-size: 13px;
            border-right: 2px solid #cbd5e1;
            flex: 1;
            line-height: 1.6;
        }
        
        .quiz-section { 
            margin-top: 30px;
        }
        .question { 
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid #e2e8f0;
            border-right: 5px solid #667eea;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 12px;
            page-break-inside: avoid;
            box-shadow: 0 4px 8px rgba(102, 126, 234, 0.1);
        }
        .question strong {
            color: #1a202c;
            font-size: 16px;
            display: block;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e7ff;
        }
        .question ul {
            margin: 15px 0;
            padding-right: 30px;
            list-style: none;
        }
        .question li {
            margin: 10px 0;
            padding: 10px 15px;
            background: linear-gradient(to left, #f8fafc, #ffffff);
            border-right: 3px solid #cbd5e1;
            border-radius: 8px;
            color: #4a5568;
            position: relative;
        }
        .question li::before {
            content: "◆";
            color: #667eea;
            font-weight: bold;
            position: absolute;
            right: -20px;
        }
        .answer-key { 
            color: #065f46;
            font-weight: bold;
            margin-top: 15px;
            display: block;
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            padding: 12px 18px;
            border-radius: 10px;
            border-right: 4px solid #059669;
            box-shadow: 0 2px 4px rgba(5, 150, 105, 0.2);
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 12px;
            color: #667eea;
            border-top: 2px solid #e0e7ff;
            padding-top: 10px;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1>{{ $documentTitle }}</h1>
                @if(!empty($selectedChapter))
                    <h3 style="margin: 5px 0; color: #4a5568;">{{ $selectedChapter }}</h3>
                @endif
            </div>
            <div style="text-align: left;">
                <p style="margin: 0; font-weight: bold; color: #667eea;">منصة الخُلاصة (Al-Khulasa)</p>
                <p style="margin: 5px 0; font-size: 12px; color: #718096;">تاريخ الإنشاء: {{ $date }}</p>
            </div>
        </div>
    </div>

    @if(!empty($options['summary']) && !empty($summary))
        <h2>📝 ملخص المحتوى</h2>
        <div class="summary-box">
            {!! nl2br(e($summary)) !!}
        </div>
    @endif

    @if(!empty($options['mindmap']) && !empty($mindMapHtml))
        <h2>🧠 المخطط الذهني</h2>
        <div class="mindmap-box">
            {!! $mindMapHtml !!}
        </div>
    @endif

    @if(!empty($options['questions']) && !empty($quizData['mcq']))
        <h2>📝 بنك الأسئلة (اختيار من متعدد)</h2>
        <div class="quiz-section">
            @foreach($quizData['mcq'] as $index => $q)
                <div class="question">
                    <strong>
                        <span style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 5px 12px; border-radius: 20px; margin-left: 8px; font-size: 14px;">س{{ $index + 1 }}</span>
                        {{ $q['question'] }}
                    </strong>
                    <ul>
                        @foreach($q['options'] as $optIndex => $option)
                            <li>{{ $option }}</li>
                        @endforeach
                    </ul>
                    <span class="answer-key">✅ الإجابة الصحيحة: {{ $q['options'][$q['correct_answer']] ?? '' }}</span>
                </div>
            @endforeach
        </div>
    @endif

    @if(!empty($options['questions']) && !empty($quizData['essay']))
        <h2>✍️ أسئلة مقالية للتدريب</h2>
        <div class="quiz-section">
            @foreach($quizData['essay'] as $index => $q)
                <div class="question">
                    <strong>
                        <span style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 5px 12px; border-radius: 20px; margin-left: 8px; font-size: 14px;">س{{ $index + 1 }}</span>
                        {{ $q['question'] }}
                    </strong>
                    <div style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); padding: 15px; border-radius: 10px; margin-top: 15px; border-right: 4px solid #059669; box-shadow: 0 2px 4px rgba(5, 150, 105, 0.15);">
                        <strong style="color: #065f46; font-size: 14px; display: block; margin-bottom: 8px;">💡 الإجابة النموذجية:</strong>
                        <span style="color: #047857; line-height: 1.8;">{{ $q['model_answer'] ?? $q['answer'] ?? '' }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="footer">
        {{ $footerMessage }}
    </div>

</body>
</html>
