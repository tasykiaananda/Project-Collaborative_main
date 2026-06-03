<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <!-- Kartu Putih Utama yang Lega -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100">
                <div class="p-10 text-center sm:p-16">
                    
                    <!-- Ikon Dekorasi Sederhana -->
                    <div class="mx-auto w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-6 border border-gray-100 shadow-sm">
                        <svg class="w-10 h-10 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    
                    <!-- Teks Sambutan -->
                    <h3 class="text-3xl font-bold text-gray-900 mb-3 tracking-tight">Halo, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-500 mb-10 max-w-lg mx-auto text-lg">
                        Selamat datang di ruang kerja Anda. Mulai menulis dan berkolaborasi secara real-time sekarang juga.
                    </p>

                    <!-- Tombol Navigasi -->
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        <a href="{{ route('notes.index') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-gray-900 border border-transparent rounded-xl font-bold text-white hover:bg-black transition-all shadow-md hover:shadow-lg">
                            📝 Buka Collaborative Notes
                        </a>
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-white border border-gray-200 rounded-xl font-bold text-gray-700 hover:bg-gray-50 transition-all shadow-sm">
                            ⚙️ Pengaturan Profil
                        </a>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>