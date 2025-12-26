{{-- Toast Notification Component --}}
<div x-data="{
    show: false,
    message: '',
    showToast(msg) {
        this.message = msg;
        this.show = true;
        setTimeout(() => { this.show = false; }, 3000);
    }
}"
@toast.window="showToast($event.detail.message)"
x-show="show"
x-transition:enter="transition ease-out duration-300"
x-transition:enter-start="opacity-0 transform translate-x-full"
x-transition:enter-end="opacity-100 transform translate-x-0"
x-transition:leave="transition ease-in duration-200"
x-transition:leave-start="opacity-100 transform translate-x-0"
x-transition:leave-end="opacity-0 transform translate-x-full"
style="display: none;"
class="fixed top-4 left-4 z-50 max-w-sm">
    
    <div class="bg-white rounded-xl shadow-2xl border border-emerald-200 overflow-hidden">
        {{-- Progress Bar --}}
        <div class="h-1 bg-emerald-500 animate-progress"></div>
        
        <div class="p-4 flex items-center gap-3">
            {{-- Icon --}}
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            
            {{-- Message --}}
            <div class="flex-1">
                <p class="text-sm font-semibold text-gray-900" x-text="message"></p>
            </div>
            
            {{-- Close Button --}}
            <button @click="show = false" class="flex-shrink-0 text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<style>
    @keyframes progress {
        from { width: 100%; }
        to { width: 0%; }
    }
    
    .animate-progress {
        animation: progress 3s linear;
    }
</style>
