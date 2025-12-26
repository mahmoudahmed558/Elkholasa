<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    
    <style>
        * { font-family: 'Cairo', sans-serif; }
        
        @keyframes gradient-animation {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .animated-bg {
            background: linear-gradient(-45deg, #f8fafc, #f1f5f9, #e0e7ff, #ede9fe, #fce7f3);
            background-size: 400% 400%;
            animation: gradient-animation 20s ease infinite;
        }
        
        @keyframes float-particle {
            0%, 100% { transform: translateY(0) translateX(0); opacity: 0.3; }
            50% { transform: translateY(-30px) translateX(10px); opacity: 0.6; }
        }
        
        .particle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.3), rgba(168, 85, 247, 0.3));
            animation: float-particle 8s ease-in-out infinite;
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen animated-bg relative overflow-hidden">
        {{-- Floating particles --}}
        <div class="particle" style="width: 100px; height: 100px; top: 10%; left: 10%; animation-delay: 0s;"></div>
        <div class="particle" style="width: 150px; height: 150px; top: 60%; left: 80%; animation-delay: 2s;"></div>
        <div class="particle" style="width: 80px; height: 80px; top: 80%; left: 20%; animation-delay: 4s;"></div>
        <div class="particle" style="width: 120px; height: 120px; top: 30%; left: 70%; animation-delay: 1s;"></div>
        
        <div class="relative z-10">
            <livewire:layout.navigation />

            {{-- Page Heading --}}
            @if (isset($header))
                <header class="bg-white/80 backdrop-blur-lg shadow-sm">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            {{-- Page Content --}}
            <main>
                {{ $slot }}
            </main>
            
            {{-- Footer --}}
            <x-footer />
            
            {{-- Toast Notification --}}
            <x-toast />
        </div>
    </div>
    <script type="module">
        import mermaid from 'https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.esm.min.mjs';

        // إعدادات Mermaid مع Animation والثيمات الجميلة
        mermaid.initialize({
            startOnLoad: false,
            theme: 'default',
            themeVariables: {
                primaryColor: '#4f46e5',
                primaryTextColor: '#fff',
                primaryBorderColor: '#6366f1',
                lineColor: '#8b5cf6',
                secondaryColor: '#f3f4f6',
                tertiaryColor: '#e5e7eb',
                background: '#ffffff',
                mainBkg: '#ffffff',
                textColor: '#1f2937',
                edgeLabelBackground: '#ffffff',
                clusterBkg: '#f9fafb',
                clusterBorder: '#d1d5db',
                defaultLinkColor: '#6366f1',
                titleColor: '#1f2937',
                actorBorder: '#6366f1',
                actorBkg: '#eef2ff',
                actorTextColor: '#1f2937',
                actorLineColor: '#6366f1',
                signalColor: '#6366f1',
                signalTextColor: '#1f2937',
                labelBoxBkgColor: '#eef2ff',
                labelBoxBorderColor: '#6366f1',
                labelTextColor: '#1f2937',
                loopTextColor: '#1f2937',
                noteBorderColor: '#6366f1',
                noteBkgColor: '#fef3c7',
                noteTextColor: '#1f2937',
                activationBorderColor: '#6366f1',
                activationBkgColor: '#eef2ff',
                sequenceNumberColor: '#ffffff',
                sectionBkgColor: '#f3f4f6',
                altSectionBkgColor: '#e5e7eb',
                excludeBkgColor: '#fee2e2',
                taskBorderColor: '#6366f1',
                taskBkgColor: '#eef2ff',
                taskTextLightColor: '#ffffff',
                taskTextColor: '#1f2937',
                taskTextDarkColor: '#1f2937',
                taskTextOutsideColor: '#1f2937',
                taskTextClickableColor: '#6366f1',
                activeTaskBorderColor: '#4f46e5',
                activeTaskBkgColor: '#c7d2fe',
                gridColor: '#d1d5db',
                doneTaskBkgColor: '#d1fae5',
                doneTaskBorderColor: '#10b981',
                critBorderColor: '#ef4444',
                critBkgColor: '#fee2e2',
                taskTextLightColor: '#ffffff',
                todayLineColor: '#ef4444',
                labelColor: '#1f2937',
                errorBkgColor: '#fee2e2',
                errorTextColor: '#991b1b'
            },
            flowchart: {
                useMaxWidth: true,
                htmlLabels: true,
                curve: 'basis',
                padding: 20,
                nodeSpacing: 50,
                rankSpacing: 50
            },
            gantt: {
                useMaxWidth: true
            },
            sequence: {
                useMaxWidth: true,
                diagramMarginX: 50,
                diagramMarginY: 10,
                actorMargin: 50,
                width: 150,
                height: 65,
                boxMargin: 10,
                boxTextMargin: 5,
                noteMargin: 10,
                messageMargin: 35,
                mirrorActors: true,
                bottomMarginAdj: 1,
                useMaxWidth: true,
                rightAngles: false,
                showSequenceNumbers: false
            }
        });

        // دالة لرسم Mermaid بدون Animation معقدة لتجنب مشاكل الاختفاء
        function renderMermaidWithAnimation(element) {
            if (!element) return;

            // نرسم المخطط
            mermaid.run({
                nodes: [element]
            }).then(() => {
                // تم الرسم بنجاح
                const svg = element.querySelector('svg');
                if (svg) {
                    svg.style.opacity = '1'; // تأكيد الظهور
                }
            }).catch((error) => {
                console.error('Mermaid rendering error:', error);
                element.innerHTML = `
                    <div class="p-4 bg-red-50 border border-red-200 rounded-md text-red-800">
                        <p class="font-semibold">⚠️ خطأ في رسم المخطط</p>
                        <p class="text-sm mt-2">${error.message || 'Syntax error'}</p>
                    </div>
                `;
            });
        }

        // بنقول للايف واير: "بعد ما تخلص أي تحديث في الصفحة،
        // شغل الرسام بتاع Mermaid تاني"
        Livewire.hook('element.updated', ({ el }) => {
            const mermaidElements = el.querySelectorAll ? el.querySelectorAll('.mermaid') : document.querySelectorAll('.mermaid');
            if (mermaidElements.length > 0) {
                mermaidElements.forEach(element => {
                    renderMermaidWithAnimation(element);
                });
            }
        });

        // استمع لحدث mindmap-generated
        Livewire.on('mindmap-generated', () => {
            setTimeout(() => {
                document.querySelectorAll('.mermaid').forEach(element => {
                    renderMermaidWithAnimation(element);
                });
            }, 200);
        });

        // (احتياطي) بنشغله مرة أول ما الصفحة تحمل
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                document.querySelectorAll('.mermaid').forEach(element => {
                    renderMermaidWithAnimation(element);
                });
            }, 500);
        });
    </script>

    <style>
        /* Animation للـ Mermaid */
        .mermaid-animated {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Zoom Container */
        .mermaid-zoom-container {
            position: relative;
            overflow: hidden;
            cursor: grab;
        }

        .mermaid-zoom-container:active {
            cursor: grabbing;
        }

        .mermaid-zoom-container svg {
            transition: transform 0.3s ease;
            transform-origin: center center;
        }

        /* Zoom Controls */
        .mermaid-zoom-controls {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
            display: flex;
            flex-direction: column;
            gap: 5px;
            background: rgba(255, 255, 255, 0.9);
            padding: 8px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .mermaid-zoom-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #d1d5db;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.2s;
        }

        .mermaid-zoom-btn:hover {
            background: #f3f4f6;
            border-color: #6366f1;
        }

        .mermaid-zoom-btn:active {
            transform: scale(0.95);
        }
    </style>
    @livewireScripts
</body>

</html>