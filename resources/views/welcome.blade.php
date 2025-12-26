<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'الخُلاصة') }} - رفيقك الذكي للدراسة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Cairo', sans-serif; }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .hero-bg {
            background: radial-gradient(circle at 50% 50%, rgba(102, 126, 234, 0.1) 0%, rgba(255, 255, 255, 0) 50%);
        }
        
        .feature-card {
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .floating-shape {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-800">

    {{-- Navigation --}}
    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="الخُلاصة" class="w-20 h-auto">
                    <span class="text-2xl font-bold text-slate-800">الخُلاصة</span>
                </div>
                
                <div class="hidden md:flex items-center gap-8">
                    <a href="#features" class="text-slate-600 hover:text-indigo-600 font-medium transition">المميزات</a>
                    <a href="#how-it-works" class="text-slate-600 hover:text-indigo-600 font-medium transition">كيف يعمل؟</a>
                </div>

                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-6 py-2 bg-indigo-600 text-white rounded-full font-bold hover:bg-indigo-700 transition shadow-lg hover:shadow-indigo-500/30">
                                لوحة التحكم
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-slate-600 hover:text-indigo-600 font-bold transition">دخول</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-full font-bold hover:shadow-lg hover:shadow-indigo-500/30 transition transform hover:-translate-y-0.5">
                                    حساب جديد
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden hero-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <div class="inline-block px-4 py-1 bg-indigo-50 text-indigo-600 rounded-full text-sm font-bold mb-6 border border-indigo-100 animate-bounce">
                    🚀 الذكاء الاصطناعي وصل لدراستك
                </div>
                <h1 class="text-5xl lg:text-7xl font-extrabold text-slate-900 mb-8 leading-tight">
                    ذاكر بذكاء، مش بجهد <br>
                    <span class="gradient-text">مع منصة الخُلاصة</span>
                </h1>
                <p class="text-xl text-slate-600 mb-10 leading-relaxed">
                    حول كتبك ومحاضراتك لملخصات ذكية، مخططات ذهنية تفاعلية، واختبارات فورية في ثواني.
                    رفيقك الذكي لرحلة نجاح أسهل وأسرع.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-lg font-bold rounded-2xl shadow-xl hover:shadow-2xl hover:shadow-indigo-500/40 transition transform hover:-translate-y-1">
                        ابدأ رحلتك مجاناً ✨
                    </a>
                    <a href="#features" class="px-8 py-4 bg-white text-slate-700 text-lg font-bold rounded-2xl shadow-md hover:shadow-lg border border-slate-200 transition">
                        اكتشف المميزات 👇
                    </a>
                </div>
            </div>
        </div>
        
        {{-- Floating Elements --}}
        <div class="absolute top-1/4 left-10 w-20 h-20 bg-purple-200 rounded-full blur-3xl opacity-30 floating-shape" style="animation-delay: 0s;"></div>
        <div class="absolute bottom-1/4 right-10 w-32 h-32 bg-indigo-200 rounded-full blur-3xl opacity-30 floating-shape" style="animation-delay: 2s;"></div>
    </div>

    {{-- How it Works Section --}}
    <div id="how-it-works" class="py-24 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-indigo-600 font-bold tracking-wider uppercase text-sm">خطوات بسيطة</span>
                <h2 class="text-4xl font-bold text-slate-900 mt-2 mb-4">كيف تعمل المنصة؟</h2>
                <p class="text-xl text-slate-600 max-w-2xl mx-auto">
                    ثلاث خطوات تفصلك عن تجربة دراسية استثنائية
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 relative">
                {{-- Connecting Line --}}
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-indigo-100 -translate-y-1/2 z-0"></div>

                {{-- Step 1 --}}
                <div class="relative z-10 bg-white p-8 rounded-3xl shadow-xl border border-indigo-50 text-center feature-card">
                    <div class="w-20 h-20 bg-indigo-600 rounded-2xl flex items-center justify-center text-white text-3xl font-bold mx-auto mb-6 shadow-lg shadow-indigo-500/30">
                        1
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">الذكاء الاصطناعي يستخرج الفصول</h3>
                    <p class="text-slate-600 leading-relaxed">
                        ارفع كتابك أو مذكرتك، وسيقوم الذكاء الاصطناعي بتحليل الملف واستخراج جميع الفصول والعناوين تلقائياً وبدقة عالية.
                    </p>
                </div>

                {{-- Step 2 --}}
                <div class="relative z-10 bg-white p-8 rounded-3xl shadow-xl border border-purple-50 text-center feature-card">
                    <div class="w-20 h-20 bg-purple-600 rounded-2xl flex items-center justify-center text-white text-3xl font-bold mx-auto mb-6 shadow-lg shadow-purple-500/30">
                        2
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">حدد الفصل المطلوب</h3>
                    <p class="text-slate-600 leading-relaxed">
                        اختر الفصل أو الجزء الذي تريد مذاكرته الآن من القائمة المستخرجة، لتركز جهدك على ما يهمك فقط.
                    </p>
                </div>

                {{-- Step 3 --}}
                <div class="relative z-10 bg-white p-8 rounded-3xl shadow-xl border border-pink-50 text-center feature-card">
                    <div class="w-20 h-20 bg-pink-600 rounded-2xl flex items-center justify-center text-white text-3xl font-bold mx-auto mb-6 shadow-lg shadow-pink-500/30">
                        3
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">استخرج ما تريد</h3>
                    <p class="text-slate-600 leading-relaxed">
                        اطلب ما تحتاجه: ملخص شامل، أسئلة متوقعة، أو مخطط ذهني، وسيقوم النظام بتوليده لك فوراً لتذاكر بذكاء.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Features Section --}}
    <div id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-4">كل اللي محتاجه في مكان واحد</h2>
                <p class="text-lg text-slate-600">أدوات ذكية مصممة خصيصاً عشان توفر وقتك وتضاعف استيعابك</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                {{-- Feature 1 --}}
                <div class="feature-card p-8 rounded-3xl bg-slate-50 border border-slate-100">
                    <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center text-3xl mb-6">
                        📑
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">تلخيص ذكي وفوري</h3>
                    <p class="text-slate-600 leading-relaxed">
                        ارفع أي ملف PDF والذكاء الاصطناعي هيلخصهولك في نقط واضحة ومنظمة، وكمان يقسمهولك فصول عشان تذاكر براحتك.
                    </p>
                </div>

                {{-- Feature 2 --}}
                <div class="feature-card p-8 rounded-3xl bg-slate-50 border border-slate-100">
                    <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center text-3xl mb-6">
                        🧠
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">مخططات ذهنية تفاعلية</h3>
                    <p class="text-slate-600 leading-relaxed">
                        حول الكلام النظري لخرائط ذهنية ملونة وتفاعلية تساعدك تربط المعلومات ببعضها وتثبتها في ذاكرتك.
                    </p>
                </div>

                {{-- Feature 3 --}}
                <div class="feature-card p-8 rounded-3xl bg-slate-50 border border-slate-100">
                    <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-3xl mb-6">
                        🎯
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">اختبارات وتدريبات</h3>
                    <p class="text-slate-600 leading-relaxed">
                        اختبر نفسك بعد كل فصل بأسئلة ذكية (MCQ ومقالي) واعرف مستواك فوراً مع تصحيح تلقائي.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- CTA Section --}}
    <div class="py-24">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-indigo-600 to-purple-600 shadow-2xl">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
                <div class="relative z-10 p-12 text-center text-white">
                    <h2 class="text-3xl lg:text-4xl font-bold mb-6">جاهز تغير طريقة مذاكرتك؟</h2>
                    <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
                        انضم لآلاف الطلاب اللي بيستخدموا الخُلاصة عشان يذاكروا بذكاء ويوفروا وقتهم.
                    </p>
                    <a href="{{ route('register') }}" class="inline-block px-10 py-4 bg-white text-indigo-600 text-lg font-bold rounded-full shadow-lg hover:bg-indigo-50 transition transform hover:-translate-y-1">
                        اشترك الآن مجاناً 🚀
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-slate-400 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div class="col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('images/logo.png') }}" alt="الخُلاصة" class="w-16 h-auto rounded-lg">
                        <span class="text-xl font-bold text-white">الخُلاصة</span>
                    </div>
                    <p class="text-sm leading-relaxed max-w-xs">
                        منصتك الأولى للمذاكرة الذكية. بنستخدم أحدث تقنيات الذكاء الاصطناعي عشان نسهل عليك رحلة التعلم.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4">روابط سريعة</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-indigo-400 transition">الرئيسية</a></li>
                        <li><a href="#features" class="hover:text-indigo-400 transition">المميزات</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-indigo-400 transition">تسجيل الدخول</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4">تواصل معنا</h4>
                    <ul class="space-y-2 text-sm">
                        <li>mahmoudahmedo404@gmail.com</li>
                        <li>الاقصر، مصر</li>
                        <li>01114749242</li>
                    </ul>
                </div>
            </div>
            <div class="text-center pt-8 border-t border-slate-800 text-sm">
                &copy; {{ date('Y') }} الخُلاصة. جميع الحقوق محفوظة.
            </div>
        </div>
    </footer>

</body>
</html>
