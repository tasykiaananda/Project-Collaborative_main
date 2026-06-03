<div id="note-card-{{ $note->id }}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200 note-card" data-note-id="{{ $note->id }}" data-date="{{ $note->created_at->format('Y-m-d') }}">
    
    <div class="flex justify-between items-center mb-3">
        <h3 class="font-bold text-gray-800 note-title">{{ $note->title }}</h3>
        
        <div class="flex gap-1">
            <button type="button" onclick="deleteNote('{{ $note->id }}')" class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition" title="Hapus Catatan">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
            </button>
        </div>
    </div>

    <div class="mb-1">
        <div id="editor-{{ $note->id }}">{!! $note->content !!}</div>
    </div>

    <div class="mt-3 flex justify-between items-center border-t pt-3">
        <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1.5 rounded-lg border border-gray-200 flex items-center">
            <svg class="w-4 h-4 text-gray-400 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span id="history-{{ $note->id }}">Ketik untuk auto-sync</span>
        </div>
        <div class="flex gap-2">
            <button type="button" onclick="viewHistory('{{ $note->id }}')" class="text-xs font-bold bg-blue-50 text-blue-600 hover:bg-blue-100 px-4 py-2 rounded-lg transition">Lihat Riwayat</button>
            <button type="button" onclick="saveNoteHistory('{{ $note->id }}')" class="text-xs font-bold bg-green-600 text-white hover:bg-green-700 px-4 py-2 rounded-lg transition shadow-sm">Simpan Permanen</button>
        </div>
    </div>
</div>