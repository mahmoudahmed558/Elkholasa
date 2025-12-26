<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Toast notification on login --}}
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    @if(session('status') === 'logged-in')
                        window.dispatchEvent(new CustomEvent('toast', {
                            detail: { message: 'مرحباً بك في الخُلاصة 👋' }
                        }));
                    @endif
                });
            </script>
            
            {{-- Document Uploader Component --}}
            @livewire('document-uploader')
        </div>
    </div>
</x-app-layout>
