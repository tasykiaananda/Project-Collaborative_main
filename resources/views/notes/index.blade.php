<x-app-layout>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill-cursors@3.1.0/dist/quill-cursors.css" rel="stylesheet">
    
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Collaborative Notes - Real-time Note Sharing') }}</h2>
            <div id="connection-status" class="bg-yellow-100 text-yellow-700 text-xs px-3 py-1 rounded-full font-bold shadow-sm">Menghubungkan ke Reverb...</div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white p-5 rounded-xl shadow-sm mb-6 border border-gray-100">
                <div class="flex gap-4">
                    <input type="text" id="new-note-title" placeholder="Judul Catatan Baru..." class="flex-1 border-gray-300 rounded-lg focus:ring-blue-500" oninput="sendWhisper('new', this.value)">
                    <button type="button" onclick="addNote()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold transition shadow-sm">Tambah</button>
                </div>
            </div>

            <div id="notes-container" class="grid grid-cols-1 gap-6">
                @foreach ($notes as $note)
                    @include('notes.partials.note-card', ['note' => $note])
                @endforeach
            </div>

        </div>
    </div>

    <div id="history-modal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50 flex justify-center items-center backdrop-blur-sm transition-all">
        <div class="bg-white rounded-2xl shadow-xl w-11/12 md:w-3/4 max-w-4xl p-6 relative">
            <div class="flex justify-between items-center mb-5 border-b pb-3">
                <h3 class="text-xl font-bold text-gray-800">Riwayat Perubahan Catatan</h3>
                <button onclick="closeHistoryModal()" class="text-gray-400 hover:text-red-500 font-bold text-2xl transition">&times;</button>
            </div>
            <div id="history-content" class="space-y-4 max-h-[60vh] overflow-y-auto pr-2">
                <p class="text-center text-gray-500">Memuat riwayat...</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill-cursors@3.1.0/dist/quill-cursors.min.js"></script>

    <script type="module">
        Quill.register('modules/cursors', QuillCursors);
        window.quillEditors = {};

        function getCursorColor(userId) {
            const colors = ['#f97316', '#3b82f6', '#10b981', '#ef4444', '#8b5cf6', '#ec4899', '#06b6d4', '#f59e0b'];
            return colors[userId % colors.length];
        }

        window.initQuill = (noteId) => {
            let editorEl = document.querySelector(`#editor-${noteId}`);
            if (!editorEl) return;

            let quill = new Quill(`#editor-${noteId}`, {
                theme: 'snow',
                placeholder: 'Tulis di sini... Jangan lupa klik Simpan Permanen.',
                modules: {
                    cursors: { transformOnTextChange: true, hideDelayMs: 5000, hideSpeedMs: 300 },
                    toolbar: [ ['bold', 'italic', 'underline', 'strike'], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['clean'] ]
                }
            });

            window.quillEditors[noteId] = quill;

            quill.on('text-change', function(delta, oldDelta, source) {
                if (source === 'user') {
                    let range = quill.getSelection(); 
                    if (window.notesChannel && window.Echo.socketId()) {
                        window.notesChannel.whisper('typing-sync', { 
                            id: noteId, delta: delta, range: range,
                            userId: "{{ Auth::id() }}", userName: "{{ Auth::user()->name }}",
                            socketId: window.Echo.socketId()
                        });
                    }
                    clearTimeout(window[`saveTimeout_${noteId}`]);
                    window[`saveTimeout_${noteId}`] = setTimeout(() => {
                        window.updateDatabase(noteId, quill.root.innerHTML);
                    }, 1000);
                }
            });

            quill.on('selection-change', function(range, oldRange, source) {
                if (source === 'user' && range && window.notesChannel && window.Echo.socketId()) {
                    window.notesChannel.whisper('editor-cursor', {
                        id: noteId, range: range, userId: "{{ Auth::id() }}", userName: "{{ Auth::user()->name }}", socketId: window.Echo.socketId()
                    });
                }
            });
        };

        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll('.note-card').forEach(el => window.initQuill(el.getAttribute('data-note-id')));
        });

        window.addNote = function() {
            const input = document.getElementById('new-note-title');
            if(!input.value) return;
            
            fetch("{{ route('notes.store') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ title: input.value }) 
            })
            .then(res => res.json())
            .then(data => {
                input.value = '';
                document.getElementById('notes-container').insertAdjacentHTML('afterbegin', data.html);
                let newCard = document.querySelector('#notes-container .note-card');
                if(newCard) window.initQuill(newCard.getAttribute('data-note-id'));
                if (window.notesChannel && window.Echo.socketId()) window.notesChannel.whisper('note-added', { html: data.html, socketId: window.Echo.socketId() });
            });
        };

        window.updateDatabase = (id, content) => {
            fetch(`/notes/${id}`, { method: 'PATCH', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ content }) })
            .then(() => {
                let historyEl = document.getElementById(`history-${id}`);
                if(historyEl) historyEl.innerText = 'Tersinkronisasi';
            });
        };

        window.saveNoteHistory = (noteId) => {
            let quill = window.quillEditors[noteId];
            let content = quill.root.innerHTML;
            
            fetch(`/notes/${noteId}/history`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ content: content })
            })
            .then(res => res.json())
            .then(data => alert('Berhasil! Catatan ini telah disimpan ke Riwayat Versi.'));
        };

        window.viewHistory = (noteId) => {
            document.getElementById('history-modal').classList.remove('hidden');
            document.getElementById('history-content').innerHTML = '<p class="text-center text-gray-500">Memuat riwayat...</p>';
            
            fetch(`/notes/${noteId}/history`)
            .then(res => res.json())
            .then(data => {
                let html = '';
                if(data.length === 0) {
                    html = '<div class="text-center p-10 text-gray-500 bg-gray-50 rounded-lg">Belum ada riwayat simpanan manual untuk catatan ini. Klik "Simpan Permanen" untuk membuat riwayat.</div>';
                } else {
                    data.forEach(h => {
                        let date = new Date(h.created_at).toLocaleString('id-ID', {day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'});
                        html += `
                        <div class="border border-gray-200 p-4 rounded-xl bg-gray-50 mb-3 hover:shadow-md transition">
                            <div class="flex justify-between items-center mb-3">
                                <span class="font-bold text-blue-600 flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg> Disimpan oleh: ${h.user.name}</span>
                                <span class="text-xs font-medium text-gray-500 bg-gray-200 px-2 py-1 rounded-md">Waktu: ${date}</span>
                            </div>
                            <div class="bg-white p-4 border border-gray-200 rounded-lg text-sm prose max-w-none shadow-inner">${h.content}</div>
                        </div>`;
                    });
                }
                document.getElementById('history-content').innerHTML = html;
            });
        };

        window.closeHistoryModal = () => document.getElementById('history-modal').classList.add('hidden');

        window.deleteNote = (id) => {
            if(!confirm('Hapus catatan ini?')) return;
            fetch(`/notes/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })
            .then(() => {
                document.getElementById(`note-card-${id}`)?.remove();
                if (window.notesChannel && window.Echo.socketId()) window.notesChannel.whisper('note-deleted', { id, socketId: window.Echo.socketId() });
            });
        };

        window.sendWhisper = (id, content) => {
            if(window.notesChannel && window.Echo.socketId()) window.notesChannel.whisper('typing-sync', { id, content, userId: "{{ Auth::id() }}", socketId: window.Echo.socketId() });
        };

        function setStatus(text, color) {
            const el = document.getElementById('connection-status');
            el.innerText = text;
            el.className = `bg-${color}-100 text-${color}-700 text-xs px-3 py-1 rounded-full font-bold shadow-sm`;
        }

        function setupCollaboration() {
            window.notesChannel = window.Echo.join('presence-notes-channel')
                .here((users) => setStatus('Terhubung Real-Time ✅', 'green'))
                .error((error) => setStatus('Koneksi Gagal ❌', 'red'));

            window.notesChannel.listenForWhisper('typing-sync', (e) => {
                if (e.socketId === window.Echo.socketId()) return;
                if (e.id === 'new') {
                    let el = document.getElementById('new-note-title');
                    if (document.activeElement !== el) el.value = e.content; 
                } else {
                    let quill = window.quillEditors[e.id];
                    if (quill && e.delta) {
                        quill.updateContents(e.delta); 
                        if (e.range) {
                            let cursors = quill.getModule('cursors');
                            try { cursors.createCursor(e.userId, e.userName, getCursorColor(parseInt(e.userId))); } catch(err) {} 
                            cursors.moveCursor(e.userId, e.range); cursors.toggleFlag(e.userId, true);
                        }
                    }
                    let historyEl = document.getElementById(`history-${e.id}`);
                    if(historyEl) historyEl.innerText = 'User lain sedang mengetik...';
                }
            });

            window.notesChannel.listenForWhisper('editor-cursor', (e) => {
                if (e.socketId === window.Echo.socketId()) return;
                let quill = window.quillEditors[e.id];
                if (quill && e.range) {
                    let cursors = quill.getModule('cursors');
                    try { cursors.createCursor(e.userId, e.userName, getCursorColor(parseInt(e.userId))); } catch(err) {}
                    cursors.moveCursor(e.userId, e.range); cursors.toggleFlag(e.userId, true);
                }
            });

            let throttle = false; let mouseCursors = {}; 
            document.addEventListener('mousemove', (e) => {
                if (!throttle && window.notesChannel && window.Echo.socketId()) {
                    window.notesChannel.whisper('moving-cursor', { x: e.pageX, y: e.pageY, userId: "{{ Auth::id() }}", userName: "{{ Auth::user()->name }}", socketId: window.Echo.socketId() });
                    throttle = true; setTimeout(() => throttle = false, 25); 
                }
            });
            
            window.notesChannel.listenForWhisper('moving-cursor', (e) => {
                if (e.socketId === window.Echo.socketId()) return;
                
                let cursorId = `mouse-cursor-${e.userId}`;
                let cursor = document.getElementById(cursorId);
                const color = getCursorColor(parseInt(e.userId) || 1);
                
                if (!cursor) {
                    cursor = document.createElement('div'); 
                    cursor.id = cursorId; 
                    cursor.className = 'mouse-cursor';
                    cursor.innerHTML = `<svg width="16" height="20" viewBox="0 0 16 20" style="filter:drop-shadow(1px 2px 2px rgba(0,0,0,0.3));"><path d="M0 0 L16 12 L8 12 L12 20 L8 18 L4 12 L0 16 Z" fill="${color}" stroke="white" stroke-width="1.5"/></svg><span style="background:${color};color:white;font-size:11px;padding:2px 8px;border-radius:4px;margin-left:4px;white-space:nowrap;font-weight:600;box-shadow:0 2px 4px rgba(0,0,0,0.2);">${e.userName}</span>`;
                    document.body.appendChild(cursor);
                }
                
                cursor.style.transform = `translate(${e.x}px, ${e.y}px)`;
                
                clearTimeout(mouseCursors[e.userId]); 
                mouseCursors[e.userId] = setTimeout(() => {
                    if (cursor) cursor.remove();
                }, 3000);
            });

            window.notesChannel.listenForWhisper('note-added', (e) => {
                if (e.socketId === window.Echo.socketId()) return;
                document.getElementById('notes-container').insertAdjacentHTML('afterbegin', e.html);
                let newCard = document.querySelector('#notes-container .note-card');
                if(newCard) window.initQuill(newCard.getAttribute('data-note-id'));
            });

            window.notesChannel.listenForWhisper('note-deleted', (e) => {
                if (e.socketId === window.Echo.socketId()) return;
                document.getElementById(`note-card-${e.id}`)?.remove();
            });
        }

        let echoInitInterval = setInterval(() => {
            if (typeof window.Echo !== 'undefined') { clearInterval(echoInitInterval); setupCollaboration(); }
        }, 200);
    </script>
</x-app-layout>