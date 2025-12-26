<x-app-layout>
    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Profile Header --}}
            <div class="glass-ultra rounded-2xl p-8 border border-white/5">
                <h2 class="text-3xl font-bold text-white mb-2">إعدادات الحساب</h2>
                <p class="text-slate-400">قم بتحديث معلومات حسابك وإعدادات الأمان</p>
            </div>

            {{-- Update Profile Information --}}
            <div class="glass-ultra rounded-2xl p-8 border border-white/5">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            {{-- Update Password --}}
            <div class="glass-ultra rounded-2xl p-8 border border-white/5">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            {{-- Delete Account --}}
            <div class="glass-ultra rounded-2xl p-8 border border-white/5 border-red-500/20">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
